<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Lab;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = (string) $request->string('search');
        $role = (string) $request->string('role');
        $labId = $request->integer('lab_id');

        $users = User::query()
            ->with('lab')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('nama', 'like', '%' . $search . '%')
                        ->orWhere('nim', 'like', '%' . $search . '%')
                        ->orWhere('role', 'like', '%' . $search . '%')
                        ->orWhereHas('lab', function ($labQuery) use ($search) {
                            $labQuery->where('nama_lab', 'like', '%' . $search . '%');
                        });
                });
            })
            ->when($role !== '', fn ($query) => $query->where('role', $role))
            ->when($labId > 0, fn ($query) => $query->where('lab_id', $labId))
            ->orderBy('user_id')
            ->paginate(11)
            ->withQueryString();

        $labs = Lab::query()->orderBy('nama_lab')->get();
        $currentUser = auth()->user();
        $usersMap = $users->getCollection()
            ->reject(fn (User $user) => $user->isSpvInventory())
            ->mapWithKeys(fn (User $user) => [
                $user->user_id => [
                    'user_id' => $user->user_id,
                    'nama' => $user->nama,
                    'nim' => $user->nim,
                    'role' => $user->role,
                    'lab_id' => $user->lab_id,
                ],
            ]);

        $selectableUserIds = $users->getCollection()
            ->reject(fn (User $user) => $user->isSpvInventory())
            ->pluck('user_id')
            ->values();

        $activeMenu = 'users';

        return view('dashboard.users.index', compact('users', 'labs', 'search', 'role', 'labId', 'currentUser', 'usersMap', 'selectableUserIds', 'activeMenu'));
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        User::create([
            'nama' => $validated['nama'],
            'nim' => $validated['nim'],
            'role' => $validated['role'],
            'lab_id' => (int) $validated['lab_id'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'status_aktif' => true,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil dibuat.');
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        if ($user->isSpvInventory()) {
            return back()->withErrors([
                'update_user' => 'Akun SPV Inventory hanya dapat diubah melalui pengaturan profil.',
            ]);
        }

        $validated = $request->validated();

        if (
            $user->role === $validated['role']
            && (int) $user->lab_id === (int) $validated['lab_id']
            && Hash::check($validated['password'], $user->password)
        ) {
            return back()->withErrors([
                'update_user' => 'Tidak ada data yang berubah. Ubah role, lab, atau password terlebih dahulu.',
            ]);
        }

        $user->update([
            'role' => $validated['role'],
            'lab_id' => (int) $validated['lab_id'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->isSpvInventory()) {
            return back()->withErrors([
                'delete_user' => 'Akun SPV Inventory tidak dapat dihapus.',
            ]);
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'selected_ids' => ['required', 'array', 'min:1'],
            'selected_ids.*' => ['integer', 'exists:users,user_id'],
        ]);

        $deletableIds = User::query()
            ->whereIn('user_id', $validated['selected_ids'])
            ->where('role', '!=', User::ROLE_SPV_INVENTORY)
            ->pluck('user_id');

        if ($deletableIds->isEmpty()) {
            return back()->withErrors([
                'delete_user' => 'Akun SPV Inventory tidak dapat dihapus.',
            ]);
        }

        User::query()->whereIn('user_id', $deletableIds)->delete();

        return redirect()->route('users.index')->with('success', 'User terpilih berhasil dihapus.');
    }

    public function exportPdf(Request $request)
    {
        $search = (string) $request->string('search');
        $role = (string) $request->string('role');
        $labId = $request->integer('lab_id');

        $users = User::query()
            ->with('lab')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('nama', 'like', '%' . $search . '%')
                        ->orWhere('nim', 'like', '%' . $search . '%')
                        ->orWhere('role', 'like', '%' . $search . '%')
                        ->orWhereHas('lab', function ($labQuery) use ($search) {
                            $labQuery->where('nama_lab', 'like', '%' . $search . '%');
                        });
                });
            })
            ->when($role !== '', fn ($query) => $query->where('role', $role))
            ->when($labId > 0, fn ($query) => $query->where('lab_id', $labId))
            ->orderBy('user_id')
            ->get();

        $pdf = Pdf::loadView('dashboard.users.pdf', [
            'users' => $users,
            'exportedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('user-list.pdf');
    }
}
