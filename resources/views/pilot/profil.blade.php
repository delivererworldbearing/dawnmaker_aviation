@extends('layouts.app')

@section('title', 'Profil Pilot Saya')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <h3 class="mb-0">Profil Pilot Saya</h3>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card dm-stat-card">
            <div class="card-header">
                <h3 class="card-title mb-0">Edit Data Pribadi ({{ $pilot->pangkat }} &mdash; {{ $pilot->jenis_lisensi }})</h3>
            </div>
            <form action="{{ route('profil.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nomor_lisensi" class="form-label">Nomor Lisensi</label>
                            <input type="text" name="nomor_lisensi" id="nomor_lisensi"
                                   class="form-control @error('nomor_lisensi') is-invalid @enderror"
                                   value="{{ old('nomor_lisensi', $pilot->nomor_lisensi) }}">
                            @error('nomor_lisensi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" id="nama"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   value="{{ old('nama', $pilot->nama) }}">
                            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="jam_terbang" class="form-label">Jam Terbang</label>
                            <input type="number" name="jam_terbang" id="jam_terbang"
                                   class="form-control @error('jam_terbang') is-invalid @enderror"
                                   value="{{ old('jam_terbang', $pilot->jam_terbang) }}">
                            @error('jam_terbang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="no_hp" class="form-label">Nomor HP</label>
                            <input type="text" name="no_hp" id="no_hp"
                                   class="form-control @error('no_hp') is-invalid @enderror"
                                   value="{{ old('no_hp', $pilot->no_hp) }}">
                            @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-dawn">Simpan Profil</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
