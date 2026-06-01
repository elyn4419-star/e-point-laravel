@extends('layouts.app')

@section('title', 'Edit Guru')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Edit Guru</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('master-data.guru.index') }}">Guru</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Edit Guru</h3>
                <div class="card-tools">
                    <a href="{{ route('master-data.guru.index') }}" class="btn btn-secondary btn-sm">
                        Kembali
                    </a>
                </div>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('master-data.guru.update', $guru->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <label>NIP</label>
                            <input type="text" name="nip" class="form-control"
                                   value="{{ old('nip', $guru->nip) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label>NUPTK</label>
                            <input type="text" name="nuptk" class="form-control"
                                   value="{{ old('nuptk', $guru->nuptk) }}">
                        </div>
                    </div>

                    <div class="mt-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control"
                               value="{{ old('nama_lengkap', $guru->nama_lengkap) }}" required>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label>Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control"
                                   value="{{ old('tempat_lahir', $guru->tempat_lahir) }}">
                        </div>

                        <div class="col-md-6">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control"
                                   value="{{ old('tanggal_lahir', $guru->tanggal_lahir ? $guru->tanggal_lahir->format('Y-m-d') : '') }}">
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-4">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select">
                                <option value="">Pilih</option>
                                <option value="L" {{ old('jenis_kelamin', $guru->jenis_kelamin)=='L'?'selected':'' }}>L</option>
                                <option value="P" {{ old('jenis_kelamin', $guru->jenis_kelamin)=='P'?'selected':'' }}>P</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label>Agama</label>
                            <select name="agama" class="form-select">
                                <option value="">Pilih</option>
                                @foreach(['Islam','Kristen','Katolik','Hindu','Budha','Konghucu'] as $a)
                                    <option value="{{ $a }}" {{ old('agama', $guru->agama)==$a?'selected':'' }}>
                                        {{ $a }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label>Pendidikan</label>
                            <select name="pendidikan_terakhir" class="form-select">
                                <option value="">Pilih</option>
                                @foreach(['SMA','D3','S1','S2','S3'] as $p)
                                    <option value="{{ $p }}" {{ old('pendidikan_terakhir', $guru->pendidikan_terakhir)==$p?'selected':'' }}>
                                        {{ $p }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label>Jabatan</label>
                        <input type="text" name="jabatan" class="form-control"
                               value="{{ old('jabatan', $guru->jabatan) }}">
                    </div>

                    <div class="mt-3">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control">{{ old('alamat', $guru->alamat) }}</textarea>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label>No Telp</label>
                            <input type="text" name="no_telp" class="form-control"
                                   value="{{ old('no_telp', $guru->no_telp) }}">
                        </div>

                        <div class="col-md-6">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="{{ old('email', $guru->email ?? '') }}">
                        </div>
                    </div>

                    <div class="mt-3">
                        <label>Username</label>
                        <input type="text" class="form-control"
                               value="{{ $guru->username ?? '' }}" readonly>
                    </div>

                    <div class="mt-3">
                        <button class="btn btn-primary">Update</button>
                        <a href="{{ route('master-data.guru.index') }}" class="btn btn-secondary">Batal</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection