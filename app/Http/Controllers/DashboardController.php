<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Lab;
use App\Models\RequestKebutuhan;
use App\Models\Aset;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // 1. Hitung jumlah User Aktif
        $userCount = User::where('status_aktif', true)->count();

        // 2. Hitung total Laboratorium
        $labCount = Lab::count();

        // 3. Hitung Request dengan status 'Pending'
        $pendingRequestCount = RequestKebutuhan::where('status_req', 'Pending')->count();


        // 4. Low stock: aset dengan jumlah total < 6, tampilkan nama aset aslinya
        $lowStocks = Aset::where('jumlah_aset', '<', 6)->get();

        // 5. Kondisi PC Aktif / Inaktif per Laboratorium untuk Chart.js
        $labConditions = Lab::withCount([
            'pcs as pc_aktif' => function ($query) {
                $query->where('status_pc', 'Hidup');
            },
            'pcs as pc_inaktif' => function ($query) {
                $query->where('status_pc', 'Mati');
            }
        ])->get();

        // Ambil request dengan prioritas: Pending & Partially Approved dulu
        $requests = RequestKebutuhan::with(['user', 'lab', 'asets'])
            ->orderByRaw("FIELD(status_req, 'Pending', 'Partially Approved', 'Approved', 'Rejected')")
            ->orderByDesc('tanggal_req')
            ->get();

        // Bangun ringkasan seperti di LabRequestController
        $requestSummaries = $requests->map(function ($req) {
            return [
                'request_id'    => $req->id,
                'user'          => $req->user,
                'lab'           => $req->lab,
                'tanggal_req'   => $req->tanggal_req,
                'total_request' => $req->asets->sum(fn ($a) => $a->pivot->jumlah_request ?? 0),
                'status'        => $req->status_req,
                'aset_names'    => $req->asets->pluck('nama_aset')->join(', '),
            ];
        })->values();
        $activeMenu = 'dashboard';

        return view('dashboard.spv', compact(
            'user', 'userCount', 'labCount', 'pendingRequestCount',
            'lowStocks', 'labConditions', 'requestSummaries', 'activeMenu'
        ));
    }

    // Fungsi mengubah status Approve/Reject via Pop Up
    public function updateStatus(Request $request, $id)
{
    $req = RequestKebutuhan::with('asets')->findOrFail($id);

    if (!in_array($request->status, ['Approved', 'Rejected'], true)) {
        return back()->with('error', 'Status tidak valid.');
    }

    // Update semua item di pivot sekaligus
    foreach ($req->asets as $aset) {
        $req->asets()->updateExistingPivot($aset->id, [
            'status_item' => $request->status,
        ]);
    }

    // Update status header langsung
    $req->status_req = $request->status;
    $req->save();

    return back()->with('success', 'Status request berhasil diubah!');
}

    // Fungsi upload foto profil komponen SPV
    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'foto_profil' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();

        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }

            $path = $request->file('foto_profil')->store('avatars', 'public');
            $user->foto_profil = $path;
            $user->save();
        }

        return back()->with('success', 'Foto profil berhasil diperbarui!');
    }
}
