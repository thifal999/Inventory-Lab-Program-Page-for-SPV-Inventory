<?php

namespace App\Http\Controllers;

use App\Models\RequestKebutuhan;
use App\Models\Aset;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LabRequestController extends Controller
{
    // =========================================================
    // INDEX — Halaman daftar request
    // =========================================================
    public function index(Request $request)
    {
        $filterDate   = $request->input('filter_date');
        $filterStatus = $request->input('filter_status');
        $search       = $request->input('search');

        // Ambil semua header request beserta relasinya
        $requests = RequestKebutuhan::with(['user', 'lab', 'asets'])
            ->when($filterDate, fn ($q) => $q->whereDate('tanggal_req', $filterDate))
            ->when($filterStatus, fn ($q) => $q->where('status_req', $filterStatus))
            ->when($search, fn ($q) => $q->whereHas(
                'user', fn ($uq) => $uq->where('nama', 'like', "%{$search}%")
            ))
            ->orderByDesc('tanggal_req')
            ->orderByDesc('id')
            ->get();

        $groupSummaries = $requests->map(function ($req) {
            return [
                'request_id'    => $req->id,
                'user'          => $req->user,
                'lab'           => $req->lab,
                'tanggal_req'   => $req->tanggal_req,
                'total_request' => $req->asets->sum(fn ($a) => $a->pivot->jumlah_request ?? 0),
                'status'        => $req->status_req,
                'items'         => $req->asets,
            ];
        })->values();

        $activeMenu = 'lab-request';
        $requestGroupsJson = $groupSummaries->map(function ($g) {
            return [
                'group_id'    => $g['request_id'],
                'user_nama'   => $g['user']->nama ?? 'Unknown',
                'tanggal_req' => $g['tanggal_req'],
                'status'      => $g['status'],
                'total'       => $g['total_request'],
                'items'       => $g['items']->map(fn ($aset) => [
                'id'         => $aset->id,
                'nama_aset'  => $aset->nama_aset,
                'kategori'   => $aset->kategori,
                'jumlah'     => $aset->pivot->jumlah_request ?? 0,
                'keterangan' => $aset->pivot->keterangan_request ?? '',
                'status_req' => $aset->pivot->status_item ?? 'Pending',
                'update_url' => route('lab-request.item.status', [
                'requestId' => $g['request_id'],
                'asetId'    => $aset->id,
                ]),
            ])->values()->all(),
            'bulk_url' => route('lab-request.bulk.status', $g['request_id']),
            ];
        })->values()->all();

            return view('dashboard.lab-request.index', compact(
            'groupSummaries', 'filterDate', 'filterStatus', 'search', 'activeMenu',
            'requestGroupsJson'
        ));
    }

    // =========================================================
    // UPDATE STATUS SATU ITEM (per baris aset)
    // =========================================================
    public function updateItemStatus(Request $request, $requestId, $asetId)
    {
        $validated = $request->validate([
            'status' => 'required|in:Approved,Rejected',
        ]);

        $req = RequestKebutuhan::with('asets')->findOrFail($requestId);

        // Update status_item di pivot table aset_request
        $req->asets()->updateExistingPivot($asetId, [
            'status_item' => $validated['status'],
        ]);

        // Reload dan hitung ulang status header
        $req->refresh();
        $req->status_req = $req->computeStatus();
        $req->save();

        return back()->with('success', 'Status item berhasil diubah.');
    }

    // =========================================================
    // BULK UPDATE STATUS (Approve All / Reject All)
    // =========================================================
    public function bulkUpdateStatus(Request $request, $requestId)
    {
        $validated = $request->validate([
            'status' => 'required|in:Approved,Rejected',
        ]);

        $req = RequestKebutuhan::with('asets')->findOrFail($requestId);

        // Update semua item di pivot sekaligus
        foreach ($req->asets as $aset) {
            $req->asets()->updateExistingPivot($aset->id, [
                'status_item' => $validated['status'],
            ]);
        }

        // Update status header langsung (karena semua item sudah sama)
        $req->status_req = $validated['status'];
        $req->save();

        return back()->with('success',
            $validated['status'] === 'Approved'
                ? 'Semua item berhasil di-approve.'
                : 'Semua item berhasil di-reject.'
        );
    }

    // =========================================================
    // EXPORT PDF
    // =========================================================
    public function exportPdf(Request $request)
    {
        $requestIds = $request->input('group_ids', []);

        if (empty($requestIds)) {
            return back()->with('error', 'Pilih minimal satu request untuk diexport!');
        }

        $requests = RequestKebutuhan::with(['user', 'lab', 'asets'])
            ->whereIn('id', $requestIds)
            ->orderBy('tanggal_req')
            ->get();

        // Bangun data untuk view PDF
        $grouped = $requests->map(function ($req) {
            return [
                'group_id'    => (string) $req->id,
                'user'        => $req->user,
                'lab'         => $req->lab,
                'tanggal_req' => $req->tanggal_req,
                'status'      => $req->status_req,
                'items'       => $req->asets,
            ];
        })->values();

        $pdf = Pdf::loadView('dashboard.lab-request.pdf', compact('grouped'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('rekap-lab-request.pdf');
    }
}
