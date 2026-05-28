@extends('layouts.spv-inventory')

@section('title', 'User List')
@section('page-title', 'Admin Dashboard')

@section('content')
    <div x-data="userPage()">
        <section class="bg-white border rounded-2xl p-4">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <h2 class="text-3xl font-bold text-gray-900">User List</h2>
                <div class="flex flex-wrap gap-2">
                    <form action="{{ route('users.index') }}" method="GET" class="flex gap-2">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search..." class="border rounded-lg px-3 py-2 text-sm w-44">
                        <input type="hidden" name="role" value="{{ $role }}">
                        <input type="hidden" name="lab_id" value="{{ $labId > 0 ? $labId : '' }}">
                        <button class="border rounded-lg px-4 py-2 text-sm"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </form>
                    <button type="button" @click="showFilterModal = true" class="border rounded-lg px-4 py-2 text-sm">
                        <i class="fa-solid fa-filter mr-2"></i>Filter
                    </button>
                    <a href="{{ route('users.export.pdf', request()->query()) }}" class="border rounded-lg px-4 py-2 text-sm">Export</a>
                    <button type="button" @click="showCreateModal = true" class="bg-[#0b1f5f] text-white rounded-lg px-4 py-2 text-sm">
                        <i class="fa-solid fa-plus mr-2"></i>Add User
                    </button>
                </div>
            </div>

            <div class="mb-3 flex items-center gap-2">
                <button type="button" @click="openBulkEdit()" class="border rounded-lg px-3 py-1.5 text-xs">
                    <i class="fa-regular fa-pen-to-square"></i>
                </button>
                <form action="{{ route('users.bulk-destroy') }}" method="POST">
                    @csrf
                    <template x-for="id in selectedIds" :key="id">
                        <input type="hidden" name="selected_ids[]" :value="id">
                    </template>
                    <button type="submit" class="border rounded-lg px-3 py-1.5 text-xs" :disabled="selectedIds.length === 0">
                        <i class="fa-regular fa-trash-can"></i>
                    </button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b text-left text-gray-500">
                            <th class="py-3 w-10"><input type="checkbox" @change="toggleAll($event)"></th>
                            <th class="py-3">Name</th>
                            <th class="py-3">NIM</th>
                            <th class="py-3">Role</th>
                            <th class="py-3">Lab</th>
                            <th class="py-3">Username</th>
                            <th class="py-3">Password</th>
                            <th class="py-3 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr class="border-b">
                                <td class="py-3">
                                    @if($user->isSpvInventory())
                                        <input type="checkbox" disabled title="SPV Inventory tidak dapat dipilih">
                                    @else
                                        <input type="checkbox" value="{{ $user->user_id }}" @change="toggleSelect({{ $user->user_id }}, $event)">
                                    @endif
                                </td>
                                <td class="py-3">{{ $user->nama }}</td>
                                <td class="py-3">{{ $user->nim ?? '-' }}</td>
                                <td class="py-3">{{ $user->role }}</td>
                                <td class="py-3">{{ $user->lab->nama_lab ?? '-' }}</td>
                                <td class="py-3">{{ $user->username }}</td>
                                <td class="py-3">********</td>
                                <td class="py-3 text-center space-x-2">
                                    @if($user->isSpvInventory())
                                        <span class="text-xs text-gray-400" title="Akun permanen SPV Inventory">
                                            <i class="fa-solid fa-shield-halved"></i>
                                        </span>
                                    @else
                                        @php
                                            $editPayload = [
                                                'user_id' => $user->user_id,
                                                'nama' => $user->nama,
                                                'nim' => $user->nim,
                                                'role' => $user->role,
                                                'lab_id' => $user->lab_id,
                                            ];
                                        @endphp
                                        <button
                                            type="button"
                                            class="text-gray-500 hover:text-[#0b1f5f]"
                                            data-user="{{ e(json_encode($editPayload)) }}"
                                            @click="openEditModal(JSON.parse($event.currentTarget.dataset.user))"
                                        >
                                            <i class="fa-regular fa-pen-to-square"></i>
                                        </button>
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Hapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-gray-500 hover:text-red-600">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-gray-500">Data user tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex items-center justify-end gap-3 text-sm">
                @if($users->onFirstPage())
                    <span class="text-gray-400">Previous</span>
                @else
                    <a href="{{ $users->previousPageUrl() }}" class="text-gray-700">Previous</a>
                @endif

                @foreach($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                    <a href="{{ $url }}" class="w-7 h-7 flex items-center justify-center rounded-full {{ $users->currentPage() === $page ? 'bg-black text-white' : 'text-gray-700' }}">
                        {{ $page }}
                    </a>
                @endforeach

                @if($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}" class="text-gray-700">Next</a>
                @else
                    <span class="text-gray-400">Next</span>
                @endif
            </div>
        </section>

        <div x-show="showFilterModal" style="display:none;" class="fixed inset-0 bg-black/30 flex items-center justify-center z-50">
            <div @click.away="showFilterModal = false" class="w-full max-w-md bg-white rounded-xl p-6 mx-4">
                <h3 class="text-xl font-semibold mb-4">Filter User</h3>
                <form action="{{ route('users.index') }}" method="GET" class="space-y-4">
                    <div>
                        <label class="block text-sm mb-1">Role</label>
                        <select name="role" class="w-full border rounded-lg px-3 py-2">
                            <option value="">Semua Role</option>
                            @foreach(['admin', 'pic', 'asisten lab', 'calon asisten'] as $roleOption)
                                <option value="{{ $roleOption }}" @selected($role === $roleOption)>{{ $roleOption }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm mb-1">Lab</label>
                        <select name="lab_id" class="w-full border rounded-lg px-3 py-2">
                            <option value="">Semua Lab</option>
                            @foreach($labs as $lab)
                                <option value="{{ $lab->lab_id }}" @selected($labId === (int) $lab->lab_id)>{{ $lab->nama_lab }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('users.index') }}" class="border rounded-lg px-4 py-2">Reset</a>
                        <button type="submit" class="bg-[#0b1f5f] text-white rounded-lg px-4 py-2">Apply</button>
                    </div>
                </form>
            </div>
        </div>

        <div x-show="showCreateModal" style="display:none;" class="fixed inset-0 bg-black/30 flex items-center justify-center z-50">
            <div @click.away="showCreateModal = false" class="w-full max-w-2xl bg-white rounded-xl p-8 mx-4 max-h-[90vh] overflow-y-auto">
                <h3 class="text-3xl font-bold mb-8">Create User</h3>
                <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-3 items-center gap-4">
                        <label>Name:</label>
                        <input name="nama" class="col-span-2 border rounded-lg px-3 py-2" required>
                    </div>
                    <div class="grid grid-cols-3 items-center gap-4">
                        <label>NIM:</label>
                        <input name="nim" class="col-span-2 border rounded-lg px-3 py-2" minlength="9" maxlength="10" required>
                    </div>
                    <div class="grid grid-cols-3 items-center gap-4">
                        <label>Role:</label>
                        <select name="role" class="col-span-2 border rounded-lg px-3 py-2" required>
                            <option value="">Choose Role...</option>
                            @foreach(['admin', 'pic', 'asisten lab', 'calon asisten'] as $roleOption)
                                <option value="{{ $roleOption }}">{{ $roleOption }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-3 items-center gap-4">
                        <label>Laboratory:</label>
                        <select name="lab_id" class="col-span-2 border rounded-lg px-3 py-2" required>
                            <option value="">Choose Lab...</option>
                            @foreach($labs as $lab)
                                <option value="{{ $lab->lab_id }}">{{ $lab->nama_lab }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-3 items-center gap-4">
                        <label>Username</label>
                        <input name="username" class="col-span-2 border rounded-lg px-3 py-2" required>
                    </div>
                    <div class="grid grid-cols-3 items-center gap-4">
                        <label>Password:</label>
                        <input type="password" name="password" class="col-span-2 border rounded-lg px-3 py-2" required>
                    </div>
                    <div class="flex justify-end gap-3 pt-4">
                        <button type="button" @click="showCreateModal = false" class="border rounded-lg px-6 py-2">Cancel</button>
                        <button type="submit" class="bg-[#0b1f5f] text-white rounded-lg px-6 py-2">Create</button>
                    </div>
                </form>
            </div>
        </div>

        <div x-show="showEditModal" style="display:none;" class="fixed inset-0 bg-black/30 flex items-center justify-center z-50">
            <div @click.away="showEditModal = false" class="w-full max-w-2xl bg-white rounded-xl p-8 mx-4 max-h-[90vh] overflow-y-auto">
                <h3 class="text-3xl font-bold mb-8">Edit User</h3>
                <form :action="`/dashboard/users/${editForm.user_id}`" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-3 items-center gap-4">
                        <label>Name:</label>
                        <input x-model="editForm.nama" class="col-span-2 border rounded-lg px-3 py-2 bg-gray-100" readonly>
                    </div>
                    <div class="grid grid-cols-3 items-center gap-4">
                        <label>NIM:</label>
                        <input x-model="editForm.nim" class="col-span-2 border rounded-lg px-3 py-2 bg-gray-100" readonly>
                    </div>
                    <div class="grid grid-cols-3 items-center gap-4">
                        <label>Role:</label>
                        <select name="role" x-model="editForm.role" class="col-span-2 border rounded-lg px-3 py-2" required>
                            @foreach(['admin', 'pic', 'asisten lab', 'calon asisten'] as $roleOption)
                                <option value="{{ $roleOption }}">{{ $roleOption }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-3 items-center gap-4">
                        <label>Laboratory:</label>
                        <select name="lab_id" x-model="editForm.lab_id" class="col-span-2 border rounded-lg px-3 py-2" required>
                            @foreach($labs as $lab)
                                <option value="{{ $lab->lab_id }}">{{ $lab->nama_lab }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-3 items-center gap-4">
                        <label>Password:</label>
                        <input type="password" name="password" class="col-span-2 border rounded-lg px-3 py-2" required>
                    </div>
                    <div class="flex justify-end gap-3 pt-4">
                        <button type="button" @click="showEditModal = false" class="border rounded-lg px-6 py-2">Cancel</button>
                        <button type="submit" class="bg-[#0b1f5f] text-white rounded-lg px-6 py-2">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function userPage() {
            const usersMap = @json($usersMap);
            const selectableIds = @json($selectableUserIds);

            return {
                showFilterModal: false,
                showCreateModal: false,
                showEditModal: false,
                selectedIds: [],
                editForm: { user_id: null, nama: '', nim: '', role: '', lab_id: '' },
                toggleAll(event) {
                    const checked = event.target.checked;
                    this.selectedIds = checked ? [...selectableIds] : [];
                    document.querySelectorAll('tbody input[type="checkbox"]:not(:disabled)').forEach((cb) => {
                        cb.checked = checked;
                    });
                },
                toggleSelect(id, event) {
                    if (event.target.checked) {
                        if (!this.selectedIds.includes(id)) {
                            this.selectedIds.push(id);
                        }
                        return;
                    }
                    this.selectedIds = this.selectedIds.filter((item) => item !== id);
                },
                openEditModal(user) {
                    this.editForm = { ...user };
                    this.showEditModal = true;
                },
                openBulkEdit() {
                    if (this.selectedIds.length !== 1) {
                        alert('Pilih tepat 1 user untuk edit.');
                        return;
                    }
                    const selectedId = this.selectedIds[0];
                    if (!usersMap[selectedId]) {
                        alert('User tidak ditemukan pada halaman ini.');
                        return;
                    }
                    this.openEditModal(usersMap[selectedId]);
                }
            };
        }
    </script>
@endpush
