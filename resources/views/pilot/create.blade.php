@extends('layouts.app')

@section('title', 'Tambah Pilot')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <h3 class="mb-0">Tambah Pilot</h3>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title mb-0">Form Tambah Data Pilot</h3>
            </div>
            <form action="{{ route('pilot.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nomor_lisensi" class="form-label">Nomor Lisensi</label>
                            <input type="text" name="nomor_lisensi" id="nomor_lisensi"
                                   class="form-control @error('nomor_lisensi') is-invalid @enderror"
                                   value="{{ old('nomor_lisensi') }}" placeholder="Contoh: ATPL-006">
                            @error('nomor_lisensi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" id="nama"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   value="{{ old('nama') }}" placeholder="Nama lengkap pilot">
                            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="pangkat" class="form-label">Pangkat</label>
                            <select name="pangkat" id="pangkat" class="form-select @error('pangkat') is-invalid @enderror">
                                <option value="">-- Pilih Pangkat --</option>
                                @foreach (['Captain', 'First Officer', 'Cadet'] as $p)
                                    <option value="{{ $p }}" {{ old('pangkat') === $p ? 'selected' : '' }}>{{ $p }}</option>
                                @endforeach
                            </select>
                            @error('pangkat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="jenis_lisensi" class="form-label">Jenis Lisensi</label>
                            <select name="jenis_lisensi" id="jenis_lisensi" class="form-select @error('jenis_lisensi') is-invalid @enderror">
                                <option value="">-- Pilih Lisensi --</option>
                                @foreach (['ATPL', 'CPL', 'PPL'] as $l)
                                    <option value="{{ $l }}" {{ old('jenis_lisensi') === $l ? 'selected' : '' }}>{{ $l }}</option>
                                @endforeach
                            </select>
                            @error('jenis_lisensi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="jam_terbang" class="form-label">Jam Terbang</label>
                            <input type="number" name="jam_terbang" id="jam_terbang"
                                   class="form-control @error('jam_terbang') is-invalid @enderror"
                                   value="{{ old('jam_terbang') }}" placeholder="Contoh: 1500">
                            @error('jam_terbang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="no_hp" class="form-label">Nomor HP</label>
                            <input type="text" name="no_hp" id="no_hp"
                                   class="form-control @error('no_hp') is-invalid @enderror"
                                   value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx">
                            @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 d-flex align-items-end pb-2">
                            <div class="form-check form-switch">
                                <input type="hidden" name="status" value="0">
                                <input class="form-check-input" type="checkbox" role="switch" id="status" name="status" value="1"
                                       {{ old('status', 1) ? 'checked' : '' }}>
                                <label class="form-check-label" for="status">Status Aktif</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-dawn">Simpan</button>
                    <a href="{{ route('pilot.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
