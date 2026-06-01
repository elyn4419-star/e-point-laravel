@extends('layouts.app')

@section('title', 'Data Guru')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Data Guru</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Master Data</li>
                    <li class="breadcrumb-item active">Guru</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
            </div>
        @endif
        
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Guru</h3>
                <div class="card-tools">
                    <a href="{{ route('master-data.guru.create') }}" class="btn btn-primary btn-sm">
                        Tambah Guru
                    </a>
                </div>
            </div>

            <div class="card-body">
                <form method="GET" action="{{ route('master-data.guru.index') }}" class="row mb-3">
                    <div class="col-md-4">
                        <select name="jenis_kelamin" class="form-select">
                            <option value="">Semua Jenis Kelamin</option>
                            <option value="L" {{ request('jenis_kelamin')=='L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ request('jenis_kelamin')=='P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Cari nama/NIP..." value="{{ request('search') }}">
                    </div>

                    <div class="col-md-4">
                        <button class="btn btn-primary">Cari</button>
                        <a href="{{ route('master-data.guru.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </form>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">NIP</th>
                                <th width="25%">Nama Lengkap</th>
                                <th width="10%">L/P</th>
                                <th width="10%">No. Telp</th>
                                <th width="15%">Jabatan</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($guru as $item)
                            <tr>
                                <td>{{ $guru->firstItem() + $loop->index }}</td>
                                <td>{{ $item->nip }}</td>
                                <td><strong>{{ $item->nama_lengkap }}</strong></td>
                                <td>{{ $item->jenis_kelamin }}</td>
                                <td>{{ $item->no_telp }}</td>
                                <td>{{ $item->jabatan }}</td>
                                <td>
                                    <a href="{{ route('master-data.guru.show', $item->id) }}" 
                                       class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('master-data.guru.edit', $item->id) }}" 
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('master-data.guru.destroy', $item->id) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin hapus guru {{ $item->nama_lengkap }}?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                    <a href="{{ route('master-data.guru.reset-password', $item->id) }}" 
                                       class="btn btn-sm btn-secondary"
                                       onclick="return confirm('Reset password untuk {{ $item->nama_lengkap }}?')">
                                        <i class="bi bi-key"></i>
                                    </a>
                                </td>
                            </tr>

                            @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    Tidak ada data guru.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-end mt-3">
                    {{ $guru->appends(request()->query())->links() }}
                </div>

            </div>
        </div>
    </div>
</div>
@endsection