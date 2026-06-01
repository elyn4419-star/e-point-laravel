<?php

namespace App\Http\Controllers\ManagementAccess;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\MasterData\Guru;
use App\Models\MasterData\Siswa;
use App\Models\Operasional\LogAktivitas;

class UserController extends Controller
{
    /**
     * Constructor with middleware.
     */
    public function __construct()
    {
        $this->middleware('auth');
        
        // Middleware untuk akses berdasarkan hak_akses
        $this->middleware(function ($request, $next) {
            // Superadmin dan admin bisa akses semua method
            if (in_array(Auth::user()->hak_akses, ['superadmin', 'admin'])) {
                return $next($request);
            }
            
            // User lain hanya bisa melihat profil sendiri
            if ($request->route('user') && $request->route('user')->id != Auth::id()) {
                abort(403, 'Anda tidak memiliki akses ke data user lain.');
            }
            
            return $next($request);
        });
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Hanya superadmin dan admin yang bisa melihat daftar semua user
        if (!in_array(Auth::user()->hak_akses, ['superadmin', 'admin'])) {
            abort(403, 'Anda tidak memiliki akses untuk melihat daftar user.');
        }

        $query = User::query();

        // Search
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nama', 'LIKE', "%{$request->search}%")
                  ->orWhere('username', 'LIKE', "%{$request->search}%")
                  ->orWhere('email', 'LIKE', "%{$request->search}%");
            });
        }

        // Filter by hak_akses
        if ($request->filled('hak_akses')) {
            $query->where('hak_akses', $request->hak_akses);
        }

        // Filter by active status
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        
        // Daftar hak akses untuk filter
        $hakAksesList = [
            'superadmin' => 'Super Admin',
            'admin' => 'Admin',
            'guru' => 'Guru',
            'bk' => 'Guru BK',
            'siswa' => 'Siswa',
            'ortu' => 'Orang Tua'
        ];

        return view('management-access.users.index', compact('users', 'hakAksesList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Hanya superadmin dan admin yang bisa membuat user baru
        if (!in_array(Auth::user()->hak_akses, ['superadmin', 'admin'])) {
            abort(403, 'Anda tidak memiliki akses untuk menambah user.');
        }

        $hakAksesList = [
            'superadmin' => 'Super Admin',
            'admin' => 'Admin',
            'guru' => 'Guru',
            'bk' => 'Guru BK',
            'siswa' => 'Siswa',
            'ortu' => 'Orang Tua'
        ];

        return view('management-access.users.create', compact('hakAksesList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Hanya superadmin dan admin yang bisa membuat user baru
        if (!in_array(Auth::user()->hak_akses, ['superadmin', 'admin'])) {
            abort(403, 'Anda tidak memiliki akses untuk menambah user.');
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username',
            'email' => 'nullable|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'hak_akses' => 'required|in:superadmin,admin,guru,bk,siswa,ortu',
            'no_telp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        // Validasi khusus: hanya superadmin yang bisa membuat user superadmin
        if ($request->hak_akses === 'superadmin' && Auth::user()->hak_akses !== 'superadmin') {
            return back()->withErrors(['hak_akses' => 'Hanya Super Admin yang dapat membuat user Super Admin.'])->withInput();
        }

        $user = User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'hak_akses' => $request->hak_akses,
            'no_telp' => $request->no_telp,
            'alamat' => $request->alamat,
            'is_active' => $request->boolean('is_active', true),
        ]);

        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aktivitas' => 'Menambah user: ' . $user->username . ' (' . $user->hak_akses . ')',
            'modul' => 'USER_MANAGEMENT',
            'data' => json_encode($user->toArray()),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Redirect ke halaman yang sesuai berdasarkan tipe user
        if ($request->hak_akses === 'guru' || $request->hak_akses === 'bk') {
            return redirect()->route('management-access.guru.create', ['user_id' => $user->id])
                ->with('success', 'User berhasil ditambahkan. Silakan lengkapi data guru.');
        } elseif ($request->hak_akses === 'siswa') {
            return redirect()->route('management-access.siswa.create', ['user_id' => $user->id])
                ->with('success', 'User berhasil ditambahkan. Silakan lengkapi data siswa.');
        }

        return redirect()->route('management-access.users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        // Cek akses: superadmin/admin bisa lihat semua, user lain hanya lihat dirinya sendiri
        if (!in_array(Auth::user()->hak_akses, ['superadmin', 'admin']) && Auth::id() !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk melihat data user ini.');
        }

        // Load relasi yang sesuai
        if ($user->hak_akses === 'guru' || $user->hak_akses === 'bk') {
            $user->load('guru');
        } elseif ($user->hak_akses === 'siswa') {
            $user->load(['siswa', 'siswa.kelasSiswa.kelas']);
        }

        return view('management-access.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        // Cek akses: superadmin/admin bisa edit semua, user lain hanya edit dirinya sendiri
        if (!in_array(Auth::user()->hak_akses, ['superadmin', 'admin']) && Auth::id() !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit user ini.');
        }

        $hakAksesList = [
            'superadmin' => 'Super Admin',
            'admin' => 'Admin',
            'guru' => 'Guru',
            'bk' => 'Guru BK',
            'siswa' => 'Siswa',
            'ortu' => 'Orang Tua'
        ];

        return view('management-access.users.edit', compact('user', 'hakAksesList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        // Cek akses: superadmin/admin bisa update semua, user lain hanya update dirinya sendiri
        if (!in_array(Auth::user()->hak_akses, ['superadmin', 'admin']) && Auth::id() !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk mengupdate user ini.');
        }

        $rules = [
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username,' . $user->id,
            'email' => 'nullable|email|unique:users,email,' . $user->id,
            'no_telp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ];

        // Hanya superadmin/admin yang bisa mengubah hak_akses
        if (in_array(Auth::user()->hak_akses, ['superadmin', 'admin'])) {
            $rules['hak_akses'] = 'required|in:superadmin,admin,guru,bk,siswa,ortu';
        }

        // Password hanya diisi jika ingin diganti
        if ($request->filled('password')) {
            $rules['password'] = 'string|min:8|confirmed';
        }

        $request->validate($rules);

        // Validasi khusus: hanya superadmin yang bisa mengubah ke superadmin
        if ($request->has('hak_akses') && $request->hak_akses === 'superadmin' && Auth::user()->hak_akses !== 'superadmin') {
            return back()->withErrors(['hak_akses' => 'Hanya Super Admin yang dapat mengubah user menjadi Super Admin.'])->withInput();
        }

        // Validasi: tidak bisa mengubah superadmin terakhir
        if ($user->hak_akses === 'superadmin' && $request->has('hak_akses') && $request->hak_akses !== 'superadmin') {
            $superadminCount = User::where('hak_akses', 'superadmin')->count();
            if ($superadminCount <= 1) {
                return back()->withErrors(['hak_akses' => 'Tidak dapat mengubah Super Admin terakhir.'])->withInput();
            }
        }

        $data = [
            'nama' => $request->nama,
            'username' => $request->username,
            'email' => $request->email,
            'no_telp' => $request->no_telp,
            'alamat' => $request->alamat,
            'is_active' => $request->boolean('is_active', true),
        ];

        // Update hak_akses hanya jika diisi (hanya untuk superadmin/admin)
        if ($request->has('hak_akses') && in_array(Auth::user()->hak_akses, ['superadmin', 'admin'])) {
            $data['hak_akses'] = $request->hak_akses;
        }

        // Update password jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aktivitas' => 'Mengupdate user: ' . $user->username,
            'modul' => 'USER_MANAGEMENT',
            'data' => json_encode($request->except(['password', 'password_confirmation'])),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Redirect berdasarkan akses
        if (in_array(Auth::user()->hak_akses, ['superadmin', 'admin'])) {
            return redirect()->route('management-access.users.index')
                ->with('success', 'User berhasil diperbarui.');
        }

        return redirect()->route('management-access.users.show', $user->id)
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, User $user)
    {
        // Hanya superadmin dan admin yang bisa menghapus user
        if (!in_array(Auth::user()->hak_akses, ['superadmin', 'admin'])) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus user.');
        }

        // Cek apakah user memiliki relasi
        if ($user->guru) {
            return redirect()->route('management-access.users.index')
                ->with('error', 'User tidak dapat dihapus karena masih terhubung dengan data guru.');
        }

        if ($user->siswa) {
            return redirect()->route('management-access.users.index')
                ->with('error', 'User tidak dapat dihapus karena masih terhubung dengan data siswa.');
        }

        // Cek jika user adalah superadmin terakhir
        if ($user->hak_akses === 'superadmin') {
            $superadminCount = User::where('hak_akses', 'superadmin')->count();
            
            if ($superadminCount <= 1) {
                return redirect()->route('management-access.users.index')
                    ->with('error', 'Tidak dapat menghapus Super Admin terakhir.');
            }
        }

        // Cek jika menghapus diri sendiri
        if ($user->id === Auth::id()) {
            return redirect()->route('management-access.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $username = $user->username;
        $user->delete();

        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aktivitas' => 'Menghapus user: ' . $username,
            'modul' => 'USER_MANAGEMENT',
            'data' => json_encode(['deleted_user_id' => $user->id]),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('management-access.users.index')
            ->with('success', 'User berhasil dihapus.');
    }

    /**
     * Toggle user active status.
     */
    public function toggleActive(Request $request, User $user)
    {
        // Hanya superadmin dan admin yang bisa mengubah status
        if (!in_array(Auth::user()->hak_akses, ['superadmin', 'admin'])) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah status user.');
        }

        // Cek jika mengubah status diri sendiri
        if ($user->id === Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat mengubah status akun Anda sendiri.'
            ], 400);
        }

        // Cek jika user adalah superadmin terakhir
        if ($user->hak_akses === 'superadmin') {
            $superadminCount = User::where('hak_akses', 'superadmin')->count();
            if ($superadminCount <= 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menonaktifkan Super Admin terakhir.'
                ], 400);
            }
        }

        $user->is_active = !$user->is_active;
        $user->save();

        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aktivitas' => ($user->is_active ? 'Mengaktifkan' : 'Menonaktifkan') . ' user: ' . $user->username,
            'modul' => 'USER_MANAGEMENT',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'is_active' => $user->is_active,
            'message' => 'Status user berhasil diubah.'
        ]);
    }


}