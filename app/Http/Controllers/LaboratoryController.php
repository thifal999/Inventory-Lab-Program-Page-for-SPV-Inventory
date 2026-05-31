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
    // =========================================================
    // INDEX — Tampilkan halaman daftar lab
    // =========================================================
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Eager load relasi M:N; asets sudah melalui pivot table
        $labs = Lab::with(['users', 'pcs', 'asets'])
            ->when($search, function ($query) use ($search) {
                $query->where('nama_lab', 'like', "%{$search}%")
                    ->orWhereHas('users', function ($q) use ($search) {
                        $q->where('nama', 'like', "%{$search}%");
                    });
            })->get();

        $allUsers = User::with('lab')->where('status_aktif', true)->get();

        // Siapkan data JSON untuk Alpine.js
        // PERUBAHAN UTAMA: jumlah_aset sekarang diambil dari pivot->stok_di_lab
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
                // PENTING: jumlah_aset diisi dari stok_di_lab (pivot), bukan dari aset global
                'asets' => $lab->asets->map(fn ($a) => [
                    'id'          => $a->id,
                    'nama_aset'   => $a->nama_aset,
                    'jumlah_aset' => $a->pivot->stok_di_lab, // <-- DARI PIVOT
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

        $allUsersJson = $allUsers->map(fn ($u) => [
            'user_id' => $u->user_id,
            'nama'    => $u->nama,
            'role'    => $u->role,
        ])->values()->all();

        $activeMenu = 'laboratory';

        return view('dashboard.laboratory.index', compact(
            'labs', 'allUsers', 'search', 'labsJson', 'allUsersJson', 'activeMenu'
        ));
    }

    // =========================================================
    // STORE — Simpan lab baru (beserta aset dan pengurus)
    // =========================================================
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

        // 1. Buat Lab baru
        $lab = Lab::create([
            'nama_lab'  => $request->nama_lab,
            'kapasitas' => $request->kapasitas,
        ]);

        // 2. Buat Aset dan hubungkan ke Lab via pivot (M:N)
        foreach ($request->assets as $assetData) {
            // Cari aset yang sudah ada dengan nama & kategori sama,
            // atau buat baru jika belum ada
            $aset = Aset::firstOrCreate(
                [
                    'nama_aset' => $assetData['nama_aset'],
                    'kategori'  => $assetData['kategori'],
                ],
                [
                    'jumlah_aset'       => $assetData['jumlah_aset'],
                    'jumlah_aset_rusak' => 0,
                    'lokasi'            => 'Lab',
                ]
            );

            // attach() = menambahkan baris baru di pivot table lab_aset
            // stok_di_lab = jumlah aset yang dimiliki lab ini secara spesifik
            $lab->asets()->attach($aset->id, [
                'stok_di_lab' => $assetData['jumlah_aset'],
            ]);
        }

        // 3. Assign Pengurus Lab
        User::whereIn('user_id', $request->user_ids)
            ->update(['lab_id' => $lab->lab_id]);

        return redirect()->route('laboratory.index')
            ->with('success', 'Laboratorium baru berhasil dibuat!');
    }

    // =========================================================
    // UPDATE — Edit data lab (kapasitas, PC, aset)
    // =========================================================
    public function update(Request $request, $lab_id)
    {
        $lab = Lab::findOrFail($lab_id);
        $isAnyChanged = false;

        // ---------------------------------------------------
        // HAPUS ASET dari pivot (detach, bukan delete aset-nya)
        // ---------------------------------------------------
        if ($request->has('delete_asset_ids') && is_array($request->delete_asset_ids)) {
            // detach() = HANYA menghapus baris di pivot table lab_aset
            // Aset-nya sendiri TIDAK dihapus, karena mungkin dimiliki lab lain juga
            $toDetach = array_filter($request->delete_asset_ids);
            if (!empty($toDetach)) {
                $lab->asets()->detach($toDetach);
                $isAnyChanged = true;
            }
        }

        // ---------------------------------------------------
        // UPDATE KAPASITAS LAB (Step 1)
        // ---------------------------------------------------
        if ($request->filled('kapasitas') && (int) $request->kapasitas !== (int) $lab->kapasitas) {
            $lab->kapasitas = $request->kapasitas;
            $lab->save();
            $isAnyChanged = true;
        }

        // ---------------------------------------------------
        // UPDATE DATA PC (Step 2)
        // ---------------------------------------------------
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

        // ---------------------------------------------------
        // UPDATE / TAMBAH ASET (Step 3)
        // ---------------------------------------------------
        if ($request->has('assets') && is_array($request->assets)) {
            foreach ($request->assets as $assetId => $assetData) {

                if (str_starts_with((string) $assetId, 'new_')) {
                    // ── ASET BARU: Buat aset lalu attach ke lab ──────────
                    $aset = Aset::firstOrCreate(
                        [
                            'nama_aset' => $assetData['nama_aset'],
                            'kategori'  => $assetData['kategori'],
                        ],
                        [
                            'jumlah_aset'       => $assetData['jumlah_aset'],
                            'jumlah_aset_rusak' => 0,
                            'lokasi'            => $assetData['lokasi'] ?? 'Lab',
                        ]
                    );

                    // Cek jika aset ini sudah terhubung ke lab (hindari duplikat unique constraint)
                    if (!$lab->asets()->where('asets.id', $aset->id)->exists()) {
                        $lab->asets()->attach($aset->id, [
                            'stok_di_lab' => $assetData['jumlah_aset'],
                        ]);
                        $isAnyChanged = true;
                    }

                } else {
                    // ── ASET EXISTING: Update nama aset + update stok di pivot ──
                    $aset = Aset::find($assetId);
                    if (!$aset) continue;

                    // Update kolom nama_aset di tabel asets
                    $oldNama = $aset->nama_aset;
                    $aset->fill(['nama_aset' => $assetData['nama_aset']]);
                    if ($aset->isDirty()) {
                        $aset->save();
                        $isAnyChanged = true;
                    }

                    // Update stok_di_lab di pivot table lab_aset
                    // sync() tanpa detachOthers = hanya update pivot yang ada
                    $pivotRow = $lab->asets()->where('asets.id', $assetId)->first();
                    if ($pivotRow) {
                        $currentStok = $pivotRow->pivot->stok_di_lab;
                        $newStok     = (int) $assetData['jumlah_aset'];
                        if ($currentStok !== $newStok) {
                            // updateExistingPivot() = update kolom di pivot tanpa sync/detach
                            $lab->asets()->updateExistingPivot($assetId, [
                                'stok_di_lab' => $newStok,
                            ]);
                            $isAnyChanged = true;
                        }
                    }
                }
            }
        }

        if (!$isAnyChanged) {
            return redirect()->back()->with('error', 'Tidak ada data yang diubah');
        }

        return redirect()->route('laboratory.index')
            ->with('success', 'Data laboratorium berhasil diperbarui!');
    }

    // =========================================================
    // DESTROY — Hapus lab
    // =========================================================
    public function destroy($lab_id)
    {
        $lab = Lab::findOrFail($lab_id);
        // Catatan: pivot lab_aset otomatis terhapus karena onDelete('cascade')
        $lab->delete();

        return redirect()->route('laboratory.index')
            ->with('success', 'Laboratorium berhasil dihapus!');
    }

    // =========================================================
    // EXPORT PDF
    // =========================================================
    public function exportPdf(Request $request)
    {
        $checkedLabs = $request->input('lab_ids', []);

        // Eager load termasuk pivot stok_di_lab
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
