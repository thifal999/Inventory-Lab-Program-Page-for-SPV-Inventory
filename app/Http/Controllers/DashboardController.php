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

        // 4. Low Stock Items
        $lowStocks = Aset::where('jumlah_aset', '<', 6)
                         ->where('lokasi', 'Gudang')
                         ->get();

        // 5. Kondisi PC Aktif / Inaktif per Laboratorium untuk Chart.js
        $labConditions = Lab::withCount([
            'pcs as pc_aktif' => function ($query) {
                $query->where('status_pc', 'Hidup');
            },
            'pcs as pc_inaktif' => function ($query) {
                $query->where('status_pc', 'Mati');
            }
        ])->get();

        // 6. Ambil data untuk Tabel Request Kebutuhan
        $queryRequests = RequestKebutuhan::with(['user', 'aset', 'aset.lab']);

        if ($request->has('filter_date') && $request->filter_date != '') {
            $queryRequests->whereDate('tanggal_req', $request->filter_date);
        }

        if ($request->has('sort_status')) {
            $queryRequests->orderBy('status_req', $request->sort_status == 'asc' ? 'asc' : 'desc');
        } else {
            $queryRequests->latest();
        }

        $requests = $queryRequests->get();

        $activeMenu = 'dashboard';

        return view('dashboard.spv', compact(
            'user', 'userCount', 'labCount', 'pendingRequestCount', 'lowStocks', 'labConditions', 'requests', 'activeMenu'
        ));
    }

    // Fungsi mengubah status Approve/Reject via Pop Up
    public function updateStatus(Request $request, $id)
    {
        $req = RequestKebutuhan::findOrFail($id);

        if (in_array($request->status, ['Approved', 'Rejected'], true)) {
            $req->status_req = $request->status === 'Approved' ? 'Proses' : 'Reject';
            $req->save();
        }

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
