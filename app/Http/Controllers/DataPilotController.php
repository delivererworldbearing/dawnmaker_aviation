<?php

namespace App\Http\Controllers;

use App\Models\DataPilot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DataPilotController extends Controller
{
    private function cekAdmin(): void
    {
        abort_unless(Auth::user()->role === 'admin', 403, 'Akses khusus Admin.');
    }

    private function pesanValidasi(): array
    {
        return [
            'nomor_lisensi.required' => 'Nomor lisensi wajib diisi! Tidak boleh kosong.',
            'nomor_lisensi.max'      => 'Nomor lisensi maksimal 20 karakter.',
            'nomor_lisensi.unique'   => 'Nomor lisensi ini sudah digunakan oleh pilot lain!',
            'nama.required'          => 'Nama pilot wajib diisi! Tidak boleh kosong.',
            'nama.max'               => 'Nama pilot maksimal 100 karakter.',
            'pangkat.required'       => 'Pangkat wajib dipilih!',
            'jenis_lisensi.required' => 'Jenis lisensi wajib dipilih!',
            'jam_terbang.required'   => 'Jam terbang wajib diisi! Tidak boleh kosong.',
            'jam_terbang.integer'    => 'Jam terbang harus berupa angka bulat.',
            'jam_terbang.min'        => 'Jam terbang tidak boleh negatif.',
            'no_hp.required'         => 'Nomor HP wajib diisi! Tidak boleh kosong.',
            'no_hp.max'              => 'Nomor HP maksimal 20 karakter.',
        ];
    }

    public function index()
    {
        $this->cekAdmin();
        $pilots = DataPilot::orderBy('nama', 'asc')->get();

        return view('pilot.index', compact('pilots'));
    }

    public function create()
    {
        $this->cekAdmin();

        return view('pilot.create');
    }

    public function store(Request $request)
    {
        $this->cekAdmin();

        $validated = $request->validate([
            'nomor_lisensi' => 'required|string|max:20|unique:data_pilot,nomor_lisensi',
            'nama'          => 'required|string|max:100',
            'pangkat'       => 'required|string|max:30',
            'jenis_lisensi' => 'required|string|max:10',
            'jam_terbang'   => 'required|integer|min:0',
            'no_hp'         => 'required|string|max:20',
        ], $this->pesanValidasi());

        $validated['status'] = $request->boolean('status');

        DataPilot::create($validated);

        return redirect()
            ->route('pilot.index')
            ->with('success', 'Data pilot berhasil ditambahkan.');
    }

    public function edit(DataPilot $pilot)
    {
        $this->cekAdmin();

        return view('pilot.edit', compact('pilot'));
    }

    public function update(Request $request, DataPilot $pilot)
    {
        $this->cekAdmin();

        $validated = $request->validate([
            'nomor_lisensi' => 'required|string|max:20|unique:data_pilot,nomor_lisensi,' . $pilot->id,
            'nama'          => 'required|string|max:100',
            'pangkat'       => 'required|string|max:30',
            'jenis_lisensi' => 'required|string|max:10',
            'jam_terbang'   => 'required|integer|min:0',
            'no_hp'         => 'required|string|max:20',
        ], $this->pesanValidasi());

        $validated['status'] = $request->boolean('status');

        $pilot->update($validated);

        return redirect()
            ->route('pilot.index')
            ->with('success', 'Data pilot berhasil diperbarui.');
    }

    public function destroy(DataPilot $pilot)
    {
        $this->cekAdmin();
        $pilot->delete();

        return redirect()
            ->route('pilot.index')
            ->with('success', 'Data pilot berhasil dihapus.');
    }

    // Khusus Role Pilot: lihat & edit profil diri sendiri
    public function editProfil()
    {
        $pilot = DataPilot::where('user_id', Auth::id())->firstOrFail();

        return view('pilot.profil', compact('pilot'));
    }

    public function updateProfil(Request $request)
    {
        $pilot = DataPilot::where('user_id', Auth::id())->firstOrFail();

        $validated = $request->validate([
            'nomor_lisensi' => 'required|string|max:20|unique:data_pilot,nomor_lisensi,' . $pilot->id,
            'nama'          => 'required|string|max:100',
            'jam_terbang'   => 'required|integer|min:0',
            'no_hp'         => 'required|string|max:20',
        ], $this->pesanValidasi());

        $pilot->update($validated);

        return redirect()
            ->route('profil.edit')
            ->with('success', 'Profil pilot Anda berhasil diperbarui.');
    }
}
