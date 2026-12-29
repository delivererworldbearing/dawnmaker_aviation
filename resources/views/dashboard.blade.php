@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <h3 class="mb-0">
            <i class="bi bi-compass me-1" style="color: #f59e0b;"></i>
            Dashboard &mdash; Dawnmaker Aviation
        </h3>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        @if (auth()->user()->role === 'admin')
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card dm-stat-card p-3">
                        <div class="text-muted small">Total Pilot</div>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <h2 class="mb-0 fw-bold">{{ $totalPilot }}</h2>
                            <i class="bi bi-people-fill fs-1 text-primary opacity-75"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card dm-stat-card p-3">
                        <div class="text-muted small">Pilot Aktif</div>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <h2 class="mb-0 fw-bold text-success">{{ $pilotAktif }}</h2>
                            <i class="bi bi-check-circle-fill fs-1 text-success opacity-75"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card dm-stat-card p-3">
                        <div class="text-muted small">Total Jam Terbang</div>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <h2 class="mb-0 fw-bold">{{ number_format($totalJamTerbang, 0, ',', '.') }} jam</h2>
                            <i class="bi bi-airplane-fill fs-1 opacity-75" style="color: #f59e0b;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1">Selamat datang, {{ auth()->user()->name }}!</h5>
                        <p class="text-muted mb-0">Kelola data awak penerbang, lisensi, dan status aktif melalui menu Data Pilot.</p>
                    </div>
                    <a href="{{ route('pilot.index') }}" class="btn btn-dawn">
                        <i class="bi bi-airplane me-1"></i> Kelola Data Pilot
                    </a>
                </div>
            </div>
        @else
            <div class="card dm-stat-card">
                <div class="card-body">
                    <h5 class="mb-3">Selamat bertugas, {{ $pilotSaya->nama ?? auth()->user()->name }}!</h5>
                    @if ($pilotSaya)
                        <div class="row g-3 mb-3">
                            <div class="col-sm-4">
                                <div class="text-muted small">Nomor Lisensi</div>
                                <div class="fw-bold">{{ $pilotSaya->nomor_lisensi }}</div>
                            </div>
                            <div class="col-sm-4">
                                <div class="text-muted small">Pangkat & Lisensi</div>
                                <div class="fw-bold">{{ $pilotSaya->pangkat }} ({{ $pilotSaya->jenis_lisensi }})</div>
                            </div>
                            <div class="col-sm-4">
                                <div class="text-muted small">Jam Terbang</div>
                                <div class="fw-bold">{{ number_format($pilotSaya->jam_terbang, 0, ',', '.') }} jam</div>
                            </div>
                        </div>
                        <a href="{{ route('profil.edit') }}" class="btn btn-dawn">
                            <i class="bi bi-pencil-square me-1"></i> Edit Profil Saya
                        </a>
                    @else
                        <p class="text-muted mb-0">Data pilot Anda belum terhubung. Hubungi Admin.</p>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
