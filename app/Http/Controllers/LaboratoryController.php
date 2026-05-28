<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lab;
use App\Models\Pc;
use App\Models\Aset;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class LaboratoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $labs = Lab::with(['users', 'pcs', 'asets'])
            ->when($search, function ($query) use ($search) {
                $query->where('nama_lab', 'like', "%{$search}%")
                    ->orWhereHas('users', function ($q) use ($search) {
                        $q->where('nama', 'like', "%{$search}%");
                    });
            })->get();

        $allUsers = User::with('lab')->where('status_aktif', true)->get();

        // Siapkan data dalam format JSON untuk Alpine.js
        $labsJson = $labs->map(function ($lab) {
            return [
                'lab_id'    => $lab->lab_id,
                'nama_lab'  => $lab->nama_lab,
                'kapasitas' => $lab->kapasitas,
                'pcs'       => $lab->pcs->map(fn ($pc) => [
                    'id'          => $pc->id,
                    'nomor_pc'    => $pc->nomor_pc,
                    'nama_pc'     => $pc->nama_pc ?? '',
                    'status_pc'   => $pc->status_pc,
                    'processor'   => $pc->processor ?? '',
                    'ram'         => $pc->ram ?? '',
                    'ssd'         => $pc->ssd ?? '',
                    'vga'         => $pc->vga ?? '',
                    'motherboard' => $pc->motherboard ?? '',
                    'cpu_fan'     => $pc->cpu_fan ?? '',
                    'keterangan'  => $pc->keterangan ?? '',
                ])->values()->all(),
                'asets' => $lab->asets->map(fn ($a) => [
                    'id'          => $a->id,
                    'nama_aset'   => $a->nama_aset,
                    'jumlah_aset' => $a->jumlah_aset,
                    'kategori'    => $a->kategori,
                    'lokasi'      => $a->lokasi,
                ])->values()->all(),
                'users' => $lab->users->map(fn ($u) => [
                    'user_id' => $u->user_id,
                    'nama'    => $u->nama,
                    'role'    => $u->role,
                ])->values()->all(),
            ];
        })->values()->all();

        $activeMenu = 'laboratory';
        $allUsersJson = $allUsers->map(fn($u) => [
        'user_id' => $u->user_id,
        'nama'    => $u->nama,
        'role'    => $u->role,
        ])->values()->all();

        return view('dashboard.laboratory.index', compact(
        'labs', 'allUsers', 'search', 'labsJson', 'allUsersJson', 'activeMenu'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lab'               => 'required|string|max:255',
            'kapasitas'              => 'required|integer|min:1',
            'assets'                 => 'required|array|min:1',
            'assets.*.nama_aset'     => 'required|string|max:255',
            'assets.*.jumlah_aset'   => 'required|integer|min:0',
            'assets.*.kategori'      => 'required|string',
            'user_ids'               => 'required|array|min:1',
            'user_ids.*'             => 'exists:users,user_id',
        ]);

        $lab = Lab::create([
            'nama_lab'  => $request->nama_lab,
            'kapasitas' => $request->kapasitas,
        ]);

        foreach ($request->assets as $assetData) {
            Aset::create([
                'lab_id'            => $lab->lab_id,
                'nama_aset'         => $assetData['nama_aset'],
                'jumlah_aset'       => $assetData['jumlah_aset'],
                'jumlah_aset_rusak' => 0,
                'kategori'          => $assetData['kategori'],
                'lokasi'            => 'Lab',
            ]);
        }

        User::whereIn('user_id', $request->user_ids)
            ->update(['lab_id' => $lab->lab_id]);

        return redirect()->route('laboratory.index')
            ->with('success', 'Laboratorium baru berhasil dibuat!');
    }

    public function update(Request $request, $lab_id)
    {
        $lab = Lab::findOrFail($lab_id);
        $isAnyChanged = false;

        // Hapus aset yang ditandai untuk dihapus
        if ($request->has('delete_asset_ids') && is_array($request->delete_asset_ids)) {
            $deleted = Aset::whereIn('id', $request->delete_asset_ids)
                ->where('lab_id', $lab->lab_id)
                ->delete();
            if ($deleted > 0) {
                $isAnyChanged = true;
            }
        }

        // Update kapasitas (Step 1)
        if ($request->filled('kapasitas') && (int) $request->kapasitas !== (int) $lab->kapasitas) {
            $lab->kapasitas = $request->kapasitas;
            $lab->save();
            $isAnyChanged = true;
        }

        // Update PC (Step 2)
        if ($request->has('pcs') && is_array($request->pcs)) {
            foreach ($request->pcs as $pcId => $pcData) {
                $pc = Pc::findOrFail($pcId);
                $pc->fill($pcData);
                if ($pc->isDirty()) {
                    $pc->save();
                    $isAnyChanged = true;
                }
            }
        }

        // Update / Tambah Aset (Step 3)
        if ($request->has('assets') && is_array($request->assets)) {
            foreach ($request->assets as $assetId => $assetData) {
                if (str_starts_with((string) $assetId, 'new_')) {
                    Aset::create([
                        'lab_id'            => $lab->lab_id,
                        'nama_aset'         => $assetData['nama_aset'],
                        'jumlah_aset'       => $assetData['jumlah_aset'],
                        'jumlah_aset_rusak' => 0,
                        'kategori'          => $assetData['kategori'],
                        'lokasi'            => $assetData['lokasi'] ?? 'Lab',
                    ]);
                    $isAnyChanged = true;
                } else {
                    $asset = Aset::find($assetId);
                    if ($asset) {
                        $asset->fill($assetData);
                        if ($asset->isDirty()) {
                            $asset->save();
                            $isAnyChanged = true;
                        }
                    }
                }
            }
        }

        if (! $isAnyChanged) {
            return redirect()->back()->with('error', 'Tidak ada data yang diubah');
        }

        return redirect()->route('laboratory.index')
            ->with('success', 'Data laboratorium berhasil diperbarui!');
    }

    public function destroy($lab_id)
    {
        $lab = Lab::findOrFail($lab_id);
        $lab->delete();

        return redirect()->route('laboratory.index')
            ->with('success', 'Laboratorium berhasil dihapus!');
    }

    public function exportPdf(Request $request)
    {
        $checkedLabs = $request->input('lab_ids', []);

        $labs = Lab::with(['pcs', 'asets', 'users'])
            ->whereIn('lab_id', $checkedLabs)
            ->get();

        if ($labs->isEmpty()) {
            return redirect()->back()
                ->with('error', 'Pilih minimal satu lab untuk diexport!');
        }

        $pdf = Pdf::loadView('dashboard.laboratory.pdf', compact('labs'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('rekap_data_laboratory.pdf');
    }
}
