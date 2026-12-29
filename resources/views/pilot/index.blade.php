@extends('layouts.app')

@section('title', 'Data Pilot')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <h3 class="mb-0">Data Pilot</h3>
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

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Daftar Pilot ({{ $pilots->count() }})</h3>
                <a href="{{ route('pilot.create') }}" class="btn btn-dawn btn-sm ms-auto">
                    <i class="bi bi-plus-lg"></i> Tambah Pilot
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 55px;">No</th>
                                <th>No. Lisensi</th>
                                <th>Nama</th>
                                <th>Pangkat</th>
                                <th>Lisensi</th>
                                <th>Jam Terbang</th>
                                <th>No. HP</th>
                                <th>Status</th>
                                <th style="width: 115px;">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pilots as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><code>{{ $item->nomor_lisensi }}</code></td>
                                    <td>{{ $item->nama }}</td>
                                    <td>
                                        @php
                                            $badgeClass = match($item->pangkat) {
                                                'Captain' => 'badge-captain',
                                                'First Officer' => 'badge-fo',
                                                default => 'badge-cadet',
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ $item->pangkat }}</span>
                                    </td>
                                    <td>{{ $item->jenis_lisensi }}</td>
                                    <td>{{ number_format($item->jam_terbang, 0, ',', '.') }} jam</td>
                                    <td>{{ $item->no_hp }}</td>
                                    <td>
                                        @if ($item->status)
                                            <span class="badge text-bg-success">Aktif</span>
                                        @else
                                            <span class="badge text-bg-secondary">Tidak aktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('pilot.edit', $item->id) }}" class="btn btn-warning btn-sm" title="Ubah">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <button type="button"
                                                class="btn btn-danger btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalHapus{{ $item->id }}"
                                                title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                        <div class="modal fade" id="modalHapus{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        Apakah Anda yakin ingin menghapus data pilot <strong>{{ $item->nama }}</strong> ({{ $item->nomor_lisensi }})?
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <form action="{{ route('pilot.destroy', $item->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">Belum ada data pilot.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
