@extends('layouts.spv-inventory')

@section('title', 'Laboratory Management')
@section('page-title', 'Admin Dashboard')

@section('content')

<div x-data="labManager()" class="space-y-5">

    {{-- ====================================================
         TOOLBAR: Search + Export + Add Lab
    ===================================================== --}}
    <div class="bg-white border rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-lg font-bold text-gray-800">Laboratory List</h2>
        <div class="flex flex-wrap items-center gap-2">

            {{-- Search --}}
            <form action="{{ route('laboratory.index') }}" method="GET" class="flex items-center gap-2">
                <div class="flex items-center border rounded-xl px-3 py-2 bg-white focus-within:ring-2 focus-within:ring-[#0b1f5f]">
                    <i class="fa-solid fa-magnifying-glass text-gray-400 mr-2 text-sm"></i>
                    <input type="text" name="search" value="{{ $search ?? '' }}"
                           placeholder="Search lab or admin..."
                           class="text-sm focus:outline-none w-44 bg-transparent">
                </div>
            </form>

            {{-- Export PDF (menggunakan checkedLabs dari Alpine) --}}
            <form action="{{ route('laboratory.export.pdf') }}" method="GET" @submit.prevent="submitExport($event)">
                <template x-for="id in checkedLabs" :key="id">
                    <input type="hidden" name="lab_ids[]" :value="id">
                </template>
                <button type="submit"
                        class="flex items-center gap-2 border border-gray-300 px-4 py-2 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                    <i class="fa-solid fa-file-export"></i> Export
                </button>
            </form>

            {{-- Add Lab Button --}}
            <button @click="openCreateModal()"
                    class="flex items-center gap-2 bg-[#0b1f5f] text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-blue-950 transition">
                <i class="fa-solid fa-plus"></i> Add Lab
            </button>
        </div>
    </div>

    {{-- ====================================================
         TABEL DAFTAR LAB
    ===================================================== --}}
    <div class="bg-white border rounded-2xl overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="border-b bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
                    <th class="py-3 px-4 w-10">
                        <input type="checkbox" @change="toggleAll($event)" x-ref="masterCheck"
                               class="rounded border-gray-300">
                    </th>
                    <th class="py-3 px-4">Name</th>
                    <th class="py-3 px-4">PC Capacity</th>
                    <th class="py-3 px-4">Admin</th>
                    <th class="py-3 px-4 text-center">Active</th>
                    <th class="py-3 px-4 text-center">Inactive</th>
                    <th class="py-3 px-4 text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($labs as $lab)
                    @php
                        $adminUser  = $lab->users->firstWhere('role', 'admin');
                        $pcAktif    = $lab->pcs->where('status_pc', 'Hidup')->count();
                        $pcTidakAktif = $lab->pcs->whereIn('status_pc', ['Mati', 'Rusak', 'Hilang'])->count();
                    @endphp
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="py-3 px-4">
                            <input type="checkbox"
                                   @change="toggleCheck({{ $lab->lab_id }}, $event)"
                                   class="rounded border-gray-300">
                        </td>
                        <td class="py-3 px-4 font-semibold text-gray-800">{{ $lab->nama_lab }}</td>
                        <td class="py-3 px-4 text-gray-600">{{ $lab->kapasitas }} PC</td>
                        <td class="py-3 px-4 text-gray-600">{{ $adminUser->nama ?? '-' }}</td>
                        <td class="py-3 px-4 text-center">
                            <span class="inline-block bg-green-100 text-green-700 font-bold text-xs px-2 py-0.5 rounded">
                                {{ $pcAktif }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <span class="inline-block bg-red-100 text-red-600 font-bold text-xs px-2 py-0.5 rounded">
                                {{ $pcTidakAktif }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <div class="flex items-center justify-center gap-1.5">
                                {{-- PC Info (3-dot) --}}
                                <button @click="openPcModal({{ $lab->lab_id }})"
                                        class="w-7 h-7 rounded-full border border-gray-200 flex items-center justify-center hover:bg-gray-100 transition"
                                        title="Lihat Info PC">
                                    <i class="fa-solid fa-ellipsis text-gray-500 text-xs"></i>
                                </button>
                                {{-- Pengurus Info (eye) --}}
                                <button @click="openPengurusModal({{ $lab->lab_id }})"
                                        class="w-7 h-7 rounded-full border border-gray-200 flex items-center justify-center hover:bg-gray-100 transition"
                                        title="Lihat Pengurus">
                                    <i class="fa-solid fa-eye text-gray-500 text-xs"></i>
                                </button>
                                {{-- Edit (pencil) --}}
                                <button @click="openEditModal({{ $lab->lab_id }})"
                                        class="w-7 h-7 rounded-full border border-gray-200 flex items-center justify-center hover:bg-blue-50 transition"
                                        title="Edit Lab">
                                    <i class="fa-solid fa-pen text-blue-500 text-xs"></i>
                                </button>
                                {{-- Delete (trash) --}}
                                <button @click="openDeleteModal({{ $lab->lab_id }}, '{{ addslashes($lab->nama_lab) }}')"
                                        class="w-7 h-7 rounded-full border border-gray-200 flex items-center justify-center hover:bg-red-50 transition"
                                        title="Hapus Lab">
                                    <i class="fa-solid fa-trash text-red-400 text-xs"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-14 text-center text-gray-400">
                            <i class="fa-solid fa-flask text-3xl mb-3 block"></i>
                            Tidak ada data laboratorium.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>


    {{-- ====================================================
         MODAL 1: PC INFO (View Only)
    ===================================================== --}}
    <div x-show="showPcModal" x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         style="display:none"
         class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div @click.away="showPcModal = false"
             class="bg-white rounded-2xl w-full max-w-2xl max-h-[85vh] flex flex-col shadow-2xl">
            <div class="p-5 border-b flex items-center justify-between shrink-0">
                <div>
                    <h3 class="font-bold text-gray-800">PC Information</h3>
                    <p class="text-xs text-gray-500 mt-0.5" x-text="pcLab.nama_lab"></p>
                </div>
                <button @click="showPcModal = false" class="text-gray-400 hover:text-gray-600 transition">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            <div class="overflow-y-auto p-4 space-y-2 flex-1">
                <template x-for="pc in (pcLab.pcs || [])" :key="pc.id">
                    <div class="border rounded-xl overflow-hidden">
                        <button type="button"
                                @click="expandedPcId = expandedPcId === pc.id ? null : pc.id"
                                class="w-full flex items-center justify-between px-4 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                            <div class="flex items-center gap-3">
                                <span x-text="pc.nomor_pc"></span>
                                <span class="text-xs px-2 py-0.5 rounded font-medium"
                                      :class="pc.status_pc === 'Hidup'
                                              ? 'bg-green-100 text-green-700'
                                              : 'bg-red-100 text-red-600'"
                                      x-text="pc.status_pc"></span>
                            </div>
                            <i class="fa-solid text-gray-400 text-xs transition-transform duration-200"
                               :class="expandedPcId === pc.id ? 'fa-chevron-down' : 'fa-chevron-right'"></i>
                        </button>
                        <div x-show="expandedPcId === pc.id"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="px-4 pb-4 border-t bg-gray-50">
                            <div class="grid grid-cols-2 gap-x-6 gap-y-3 pt-3 text-sm">
                                <div>
                                    <p class="text-[10px] font-bold uppercase text-gray-400 mb-0.5">PC Name</p>
                                    <p class="text-gray-700 font-medium" x-text="pc.nama_pc || '—'"></p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold uppercase text-gray-400 mb-0.5">Processor</p>
                                    <p class="text-gray-700" x-text="pc.processor || '—'"></p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold uppercase text-gray-400 mb-0.5">RAM</p>
                                    <p class="text-gray-700" x-text="pc.ram || '—'"></p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold uppercase text-gray-400 mb-0.5">SSD</p>
                                    <p class="text-gray-700" x-text="pc.ssd || '—'"></p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold uppercase text-gray-400 mb-0.5">VGA</p>
                                    <p class="text-gray-700" x-text="pc.vga || '—'"></p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold uppercase text-gray-400 mb-0.5">Motherboard</p>
                                    <p class="text-gray-700" x-text="pc.motherboard || '—'"></p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold uppercase text-gray-400 mb-0.5">CPU Fan</p>
                                    <p class="text-gray-700" x-text="pc.cpu_fan || '—'"></p>
                                </div>
                            </div>
                            <div x-show="pc.keterangan" class="mt-3">
                                <p class="text-[10px] font-bold uppercase text-gray-400 mb-0.5">Keterangan</p>
                                <p class="text-xs text-gray-500 italic" x-text="pc.keterangan"></p>
                            </div>
                        </div>
                    </div>
                </template>
                <p x-show="!pcLab.pcs || pcLab.pcs.length === 0"
                   class="text-center text-gray-400 py-10 text-sm">
                    Tidak ada data PC untuk lab ini.
                </p>
            </div>
        </div>
    </div>


    {{-- ====================================================
         MODAL 2: PENGURUS INFO (View Only)
    ===================================================== --}}
    <div x-show="showPengurusModal" x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         style="display:none"
         class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div @click.away="showPengurusModal = false"
             class="bg-white rounded-2xl w-full max-w-md shadow-2xl">
            <div class="p-5 border-b flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-gray-800">Pengurus Laboratorium</h3>
                    <p class="text-xs text-gray-500 mt-0.5" x-text="pengurusLab.nama_lab"></p>
                </div>
                <button @click="showPengurusModal = false" class="text-gray-400 hover:text-gray-600 transition">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            <div class="p-5 space-y-4">
                <template x-for="role in ['pic', 'admin', 'asisten lab', 'calon asisten']" :key="role">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-1.5"
                           x-text="role === 'pic' ? 'PIC' : role === 'admin' ? 'Admin' : role === 'asisten lab' ? 'Asisten Lab' : 'Calon Asisten'">
                        </p>
                        <div x-show="pengurusLab.users && pengurusLab.users.filter(u => u.role === role).length > 0">
                            <template x-for="u in (pengurusLab.users || []).filter(user => user.role === role)" :key="u.user_id">
                                <div class="flex items-center gap-3 px-3 py-2.5 bg-gray-50 rounded-xl mb-1.5">
                                    <div class="w-7 h-7 rounded-full bg-[#0b1f5f] flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-user text-white text-xs"></i>
                                    </div>
                                    <span class="text-sm text-gray-700 font-medium" x-text="u.nama"></span>
                                </div>
                            </template>
                        </div>
                        <p x-show="!pengurusLab.users || pengurusLab.users.filter(u => u.role === role).length === 0"
                           class="text-xs text-gray-400 italic px-3">Belum ada pengurus.</p>
                    </div>
                </template>
            </div>
        </div>
    </div>


    {{-- ====================================================
         MODAL 3: EDIT LAB (Multi-step: Kapasitas → PC → Aset)
    ===================================================== --}}
    <div x-show="showEditModal" x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         style="display:none"
         class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div @click.away="showEditModal = false"
             class="bg-white rounded-2xl w-full max-w-2xl shadow-2xl flex flex-col"
             style="max-height: 90vh;">

            {{-- Header + Progress --}}
            <div class="p-5 border-b shrink-0">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-bold text-gray-800">Edit Laboratory</h3>
                    <button @click="showEditModal = false" class="text-gray-400 hover:text-gray-600 transition">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>
                {{-- Progress Bar --}}
                <div class="w-full bg-gray-200 rounded-full h-1.5">
                    <div class="h-1.5 rounded-full transition-all duration-400 bg-gradient-to-r from-[#0b1f5f] to-[#8B1A40]"
                         :style="'width:' + (editStep / 3 * 100) + '%'"></div>
                </div>
                <div class="flex justify-between mt-1">
                    <span class="text-[10px] text-gray-400">General</span>
                    <span class="text-[10px] text-gray-400">PC Info</span>
                    <span class="text-[10px] text-gray-400">Assets</span>
                </div>
            </div>

            {{-- Form --}}
            <form :action="'/dashboard/laboratory/' + editForm.lab_id"
                  method="POST"
                  class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf
                <input type="hidden" name="_method" value="PUT">

                {{-- Scrollable Content --}}
                <div class="flex-1 overflow-y-auto p-5">

                    {{-- Error --}}
                    <div x-show="editErrors"
                         class="mb-4 bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-xl"
                         x-text="editErrors"></div>

                    {{-- ---- STEP 1: General Info ---- --}}
                    <div x-show="editStep === 1">
                        <h4 class="text-center font-bold text-gray-700 mb-6 text-base">General Information</h4>
                        <div class="space-y-4 max-w-md mx-auto">
                            <div class="flex items-center gap-4">
                                <label class="text-sm font-medium text-gray-600 w-40 shrink-0">Laboratory Name:</label>
                                <input type="text" x-model="editForm.nama_lab"
                                       class="flex-1 border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0b1f5f]"
                                       placeholder="Enter here...">
                            </div>
                            <div class="flex items-center gap-4">
                                <label class="text-sm font-medium text-gray-600 w-40 shrink-0">PC Capacity:</label>
                                <input type="number" name="kapasitas" x-model="editForm.kapasitas"
                                       class="flex-1 border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0b1f5f]"
                                       placeholder="Enter here...">
                            </div>
                        </div>
                    </div>

                    {{-- ---- STEP 2: PC Info ---- --}}
                    <div x-show="editStep === 2">
                        <h4 class="text-center font-bold text-gray-700 mb-4 text-base">PC Information</h4>
                        <div class="space-y-2">
                            <template x-for="pc in editForm.pcs" :key="pc.id">
                                <div class="border rounded-xl overflow-hidden">
                                    <button type="button"
                                            @click="expandedEditPcId = expandedEditPcId === pc.id ? null : pc.id"
                                            class="w-full flex items-center justify-between px-4 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                                        <span x-text="pc.nomor_pc"></span>
                                        <i class="fa-solid text-gray-400 text-xs"
                                           :class="expandedEditPcId === pc.id ? 'fa-chevron-down' : 'fa-chevron-right'"></i>
                                    </button>
                                    <div x-show="expandedEditPcId === pc.id"
                                         class="p-4 border-t bg-gray-50 space-y-3">
                                        <div class="grid grid-cols-2 gap-3">
                                            <div>
                                                <label class="text-[10px] font-bold uppercase text-gray-400 mb-1 block">PC Name</label>
                                                <input type="text"
                                                       :name="'pcs[' + pc.id + '][nama_pc]'"
                                                       x-model="pc.nama_pc"
                                                       class="w-full border rounded-lg px-3 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-[#0b1f5f]">
                                            </div>
                                            <div>
                                                <label class="text-[10px] font-bold uppercase text-gray-400 mb-1 block">Status</label>
                                                <select :name="'pcs[' + pc.id + '][status_pc]'" x-model="pc.status_pc"
                                                        class="w-full border rounded-lg px-3 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-[#0b1f5f]">
                                                    <option>Hidup</option>
                                                    <option>Mati</option>
                                                    <option>Rusak</option>
                                                    <option>Hilang</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="text-[10px] font-bold uppercase text-gray-400 mb-1 block">Processor</label>
                                                <input type="text" :name="'pcs[' + pc.id + '][processor]'" x-model="pc.processor"
                                                       class="w-full border rounded-lg px-3 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-[#0b1f5f]">
                                            </div>
                                            <div>
                                                <label class="text-[10px] font-bold uppercase text-gray-400 mb-1 block">RAM</label>
                                                <input type="text" :name="'pcs[' + pc.id + '][ram]'" x-model="pc.ram"
                                                       class="w-full border rounded-lg px-3 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-[#0b1f5f]">
                                            </div>
                                            <div>
                                                <label class="text-[10px] font-bold uppercase text-gray-400 mb-1 block">SSD</label>
                                                <input type="text" :name="'pcs[' + pc.id + '][ssd]'" x-model="pc.ssd"
                                                       class="w-full border rounded-lg px-3 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-[#0b1f5f]">
                                            </div>
                                            <div>
                                                <label class="text-[10px] font-bold uppercase text-gray-400 mb-1 block">VGA</label>
                                                <input type="text" :name="'pcs[' + pc.id + '][vga]'" x-model="pc.vga"
                                                       class="w-full border rounded-lg px-3 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-[#0b1f5f]">
                                            </div>
                                            <div>
                                                <label class="text-[10px] font-bold uppercase text-gray-400 mb-1 block">Motherboard</label>
                                                <input type="text" :name="'pcs[' + pc.id + '][motherboard]'" x-model="pc.motherboard"
                                                       class="w-full border rounded-lg px-3 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-[#0b1f5f]">
                                            </div>
                                            <div>
                                                <label class="text-[10px] font-bold uppercase text-gray-400 mb-1 block">CPU Fan</label>
                                                <input type="text" :name="'pcs[' + pc.id + '][cpu_fan]'" x-model="pc.cpu_fan"
                                                       class="w-full border rounded-lg px-3 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-[#0b1f5f]">
                                            </div>
                                        </div>
                                        <div>
                                            <label class="text-[10px] font-bold uppercase text-gray-400 mb-1 block">Keterangan</label>
                                            <textarea :name="'pcs[' + pc.id + '][keterangan]'" x-model="pc.keterangan"
                                                      rows="2"
                                                      class="w-full border rounded-lg px-3 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-[#0b1f5f] resize-none"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </template>
                            <p x-show="editForm.pcs && editForm.pcs.length === 0"
                               class="text-center text-gray-400 py-10 text-sm">
                                Belum ada data PC untuk lab ini.
                            </p>
                        </div>
                    </div>

                    {{-- ---- STEP 3: Asset Info ---- --}}
                    <div x-show="editStep === 3">
                        <h4 class="text-center font-bold text-gray-700 mb-4 text-base">Asset Information</h4>

                        {{-- Hidden inputs untuk deleted asset IDs --}}
                        <template x-for="id in editForm.deletedAssetIds" :key="'del_' + id">
                            <input type="hidden" name="delete_asset_ids[]" :value="id">
                        </template>

                        <div class="grid grid-cols-2 gap-4">

                            {{-- Kolom Electronic --}}
                            <div class="border rounded-xl p-3">
                                <p class="text-xs text-gray-500 text-center mb-2 font-medium">Electronic Category</p>
                                <button type="button" @click="addNewAsset('electronic')"
                                        class="w-full bg-[#0b1f5f] text-white rounded-lg py-2 text-sm font-semibold mb-3 hover:bg-blue-950 transition">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                                <div class="space-y-2 max-h-72 overflow-y-auto pr-1">
                                    {{-- Aset existing --}}
                                    <template x-for="asset in editForm.asets.filter(a => a.kategori === 'electronic')" :key="'ex_e_' + asset.id">
                                        <div class="border rounded-xl p-3 relative bg-white">
                                            <button type="button" @click="removeExistingAsset(asset.id)"
                                                    class="absolute top-2 right-2 text-gray-300 hover:text-red-500 transition">
                                                <i class="fa-solid fa-circle-xmark text-base"></i>
                                            </button>
                                            <div class="space-y-1.5">
                                                <div>
                                                    <p class="text-[10px] text-gray-400 mb-0.5">Asset Name:</p>
                                                    <input type="text" :name="'assets[' + asset.id + '][nama_aset]'"
                                                           x-model="asset.nama_aset"
                                                           class="w-full border rounded-lg px-2.5 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-[#0b1f5f]">
                                                    <input type="hidden" :name="'assets[' + asset.id + '][kategori]'" value="electronic">
                                                    <input type="hidden" :name="'assets[' + asset.id + '][lokasi]'" :value="asset.lokasi">
                                                </div>
                                                <div>
                                                    <p class="text-[10px] text-gray-400 mb-0.5">Asset Capacity:</p>
                                                    <input type="number" :name="'assets[' + asset.id + '][jumlah_aset]'"
                                                           x-model="asset.jumlah_aset"
                                                           class="w-full border rounded-lg px-2.5 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-[#0b1f5f]">
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                    {{-- Aset baru (electronic) --}}
                                    <template x-for="asset in editForm.newAssets.filter(a => a.kategori === 'electronic')" :key="asset._key">
                                        <div class="border border-dashed border-blue-300 rounded-xl p-3 relative bg-blue-50">
                                            <span class="absolute top-1.5 left-3 text-[9px] font-bold text-blue-500 uppercase">New</span>
                                            <button type="button" @click="removeNewAsset(asset._key)"
                                                    class="absolute top-2 right-2 text-gray-300 hover:text-red-500 transition">
                                                <i class="fa-solid fa-circle-xmark text-base"></i>
                                            </button>
                                            <div class="space-y-1.5 mt-3">
                                                <div>
                                                    <p class="text-[10px] text-gray-400 mb-0.5">Asset Name:</p>
                                                    <input type="text" :name="'assets[' + asset._key + '][nama_aset]'"
                                                           x-model="asset.nama_aset"
                                                           placeholder="Enter here..."
                                                           class="w-full border rounded-lg px-2.5 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-[#0b1f5f] bg-white">
                                                    <input type="hidden" :name="'assets[' + asset._key + '][kategori]'" value="electronic">
                                                    <input type="hidden" :name="'assets[' + asset._key + '][lokasi]'" value="Lab">
                                                </div>
                                                <div>
                                                    <p class="text-[10px] text-gray-400 mb-0.5">Asset Capacity:</p>
                                                    <input type="number" :name="'assets[' + asset._key + '][jumlah_aset]'"
                                                           x-model="asset.jumlah_aset"
                                                           placeholder="0"
                                                           class="w-full border rounded-lg px-2.5 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-[#0b1f5f] bg-white">
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            {{-- Kolom Non-Electronic --}}
                            <div class="border rounded-xl p-3">
                                <p class="text-xs text-gray-500 text-center mb-2 font-medium">Non-Electronic Category</p>
                                <button type="button" @click="addNewAsset('non electronic')"
                                        class="w-full bg-[#0b1f5f] text-white rounded-lg py-2 text-sm font-semibold mb-3 hover:bg-blue-950 transition">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                                <div class="space-y-2 max-h-72 overflow-y-auto pr-1">
                                    {{-- Aset existing non-electronic --}}
                                    <template x-for="asset in editForm.asets.filter(a => a.kategori === 'non electronic')" :key="'ex_ne_' + asset.id">
                                        <div class="border rounded-xl p-3 relative bg-white">
                                            <button type="button" @click="removeExistingAsset(asset.id)"
                                                    class="absolute top-2 right-2 text-gray-300 hover:text-red-500 transition">
                                                <i class="fa-solid fa-circle-xmark text-base"></i>
                                            </button>
                                            <div class="space-y-1.5">
                                                <div>
                                                    <p class="text-[10px] text-gray-400 mb-0.5">Asset Name:</p>
                                                    <input type="text" :name="'assets[' + asset.id + '][nama_aset]'"
                                                           x-model="asset.nama_aset"
                                                           class="w-full border rounded-lg px-2.5 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-[#0b1f5f]">
                                                    <input type="hidden" :name="'assets[' + asset.id + '][kategori]'" value="non electronic">
                                                    <input type="hidden" :name="'assets[' + asset.id + '][lokasi]'" :value="asset.lokasi">
                                                </div>
                                                <div>
                                                    <p class="text-[10px] text-gray-400 mb-0.5">Asset Capacity:</p>
                                                    <input type="number" :name="'assets[' + asset.id + '][jumlah_aset]'"
                                                           x-model="asset.jumlah_aset"
                                                           class="w-full border rounded-lg px-2.5 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-[#0b1f5f]">
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                    {{-- Aset baru non-electronic --}}
                                    <template x-for="asset in editForm.newAssets.filter(a => a.kategori === 'non electronic')" :key="asset._key">
                                        <div class="border border-dashed border-blue-300 rounded-xl p-3 relative bg-blue-50">
                                            <span class="absolute top-1.5 left-3 text-[9px] font-bold text-blue-500 uppercase">New</span>
                                            <button type="button" @click="removeNewAsset(asset._key)"
                                                    class="absolute top-2 right-2 text-gray-300 hover:text-red-500 transition">
                                                <i class="fa-solid fa-circle-xmark text-base"></i>
                                            </button>
                                            <div class="space-y-1.5 mt-3">
                                                <div>
                                                    <p class="text-[10px] text-gray-400 mb-0.5">Asset Name:</p>
                                                    <input type="text" :name="'assets[' + asset._key + '][nama_aset]'"
                                                           x-model="asset.nama_aset"
                                                           placeholder="Enter here..."
                                                           class="w-full border rounded-lg px-2.5 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-[#0b1f5f] bg-white">
                                                    <input type="hidden" :name="'assets[' + asset._key + '][kategori]'" value="non electronic">
                                                    <input type="hidden" :name="'assets[' + asset._key + '][lokasi]'" value="Lab">
                                                </div>
                                                <div>
                                                    <p class="text-[10px] text-gray-400 mb-0.5">Asset Capacity:</p>
                                                    <input type="number" :name="'assets[' + asset._key + '][jumlah_aset]'"
                                                           x-model="asset.jumlah_aset"
                                                           placeholder="0"
                                                           class="w-full border rounded-lg px-2.5 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-[#0b1f5f] bg-white">
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                {{-- Footer Buttons Edit --}}
                <div class="p-5 border-t flex items-center justify-between shrink-0">
                    <button type="button" x-show="editStep === 1" @click="showEditModal = false"
                            class="px-6 py-2.5 border border-gray-300 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="button" x-show="editStep > 1" @click="editStep--"
                            class="px-6 py-2.5 border border-gray-300 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                        Back
                    </button>
                    <button type="button" x-show="editStep < 3" @click="editStep++"
                            class="bg-[#0b1f5f] text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-950 transition">
                        Next
                    </button>
                    <button type="submit" x-show="editStep === 3"
                            class="bg-[#0b1f5f] text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-950 transition">
                        Update
                    </button>
                </div>

            </form>
        </div>
    </div>


    {{-- ====================================================
         MODAL 4: CREATE LAB (Multi-step: General → Asset → Pengurus)
    ===================================================== --}}
    <div x-show="showCreateModal" x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         style="display:none"
         class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div @click.away="showCreateModal = false"
             class="bg-white rounded-2xl w-full max-w-2xl shadow-2xl flex flex-col"
             style="max-height: 90vh;">

            {{-- Header + Progress --}}
            <div class="p-5 border-b shrink-0">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-bold text-gray-800">Create Laboratory</h3>
                    <button @click="showCreateModal = false" class="text-gray-400 hover:text-gray-600 transition">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-1.5">
                    <div class="h-1.5 rounded-full transition-all duration-400 bg-gradient-to-r from-[#0b1f5f] to-[#8B1A40]"
                         :style="'width:' + (createStep / 3 * 100) + '%'"></div>
                </div>
                <div class="flex justify-between mt-1">
                    <span class="text-[10px] text-gray-400">General</span>
                    <span class="text-[10px] text-gray-400">Assets</span>
                    <span class="text-[10px] text-gray-400">Pengurus</span>
                </div>
            </div>

            <form action="{{ route('laboratory.store') }}" method="POST" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf

                <div class="flex-1 overflow-y-auto p-5">

                    {{-- Error --}}
                    <div x-show="createErrors"
                         class="mb-4 bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-xl"
                         x-text="createErrors"></div>

                    {{-- ---- STEP 1: General Info ---- --}}
                    <div x-show="createStep === 1">
                        <h4 class="text-center font-bold text-gray-700 mb-6 text-base">General Information</h4>
                        <div class="space-y-4 max-w-md mx-auto">
                            <div class="flex items-center gap-4">
                                <label class="text-sm font-medium text-gray-600 w-40 shrink-0">Laboratory Name:</label>
                                <input type="text" name="nama_lab" x-model="createForm.nama_lab"
                                       class="flex-1 border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0b1f5f]"
                                       placeholder="Enter here...">
                            </div>
                            <div class="flex items-center gap-4">
                                <label class="text-sm font-medium text-gray-600 w-40 shrink-0">PC Capacity:</label>
                                <input type="number" name="kapasitas" x-model="createForm.kapasitas"
                                       class="flex-1 border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0b1f5f]"
                                       placeholder="Enter here...">
                            </div>
                        </div>
                    </div>

                    {{-- ---- STEP 2: Asset Info ---- --}}
                    <div x-show="createStep === 2">
                        <h4 class="text-center font-bold text-gray-700 mb-4 text-base">Asset Information</h4>
                        <div class="grid grid-cols-2 gap-4">

                            {{-- Electronic --}}
                            <div class="border rounded-xl p-3">
                                <p class="text-xs text-gray-500 text-center mb-2 font-medium">Electronic Category</p>
                                <button type="button"
                                        @click="createForm.electronicAssets.push({ nama_aset: '', jumlah_aset: '' })"
                                        class="w-full bg-[#0b1f5f] text-white rounded-lg py-2 text-sm font-semibold mb-3 hover:bg-blue-950 transition">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                                <div class="space-y-2 max-h-64 overflow-y-auto pr-1">
                                    <template x-for="(asset, i) in createForm.electronicAssets" :key="'create_e_' + i">
                                        <div class="border rounded-xl p-3 relative">
                                            <button type="button"
                                                    @click="createForm.electronicAssets.splice(i, 1)"
                                                    class="absolute top-2 right-2 text-gray-300 hover:text-red-500 transition">
                                                <i class="fa-solid fa-circle-xmark text-base"></i>
                                            </button>
                                            <div class="space-y-1.5">
                                                <div>
                                                    <p class="text-[10px] text-gray-400 mb-0.5">Asset Name:</p>
                                                    <input type="text"
                                                           :name="'assets[e' + i + '][nama_aset]'"
                                                           x-model="asset.nama_aset"
                                                           placeholder="Enter here..."
                                                           class="w-full border rounded-lg px-2.5 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-[#0b1f5f]">
                                                    <input type="hidden" :name="'assets[e' + i + '][kategori]'" value="electronic">
                                                    <input type="hidden" :name="'assets[e' + i + '][lokasi]'" value="Lab">
                                                </div>
                                                <div>
                                                    <p class="text-[10px] text-gray-400 mb-0.5">Asset Capacity:</p>
                                                    <input type="number"
                                                           :name="'assets[e' + i + '][jumlah_aset]'"
                                                           x-model="asset.jumlah_aset"
                                                           placeholder="0"
                                                           class="w-full border rounded-lg px-2.5 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-[#0b1f5f]">
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            {{-- Non-Electronic --}}
                            <div class="border rounded-xl p-3">
                                <p class="text-xs text-gray-500 text-center mb-2 font-medium">Non-Electronic Category</p>
                                <button type="button"
                                        @click="createForm.nonElectronicAssets.push({ nama_aset: '', jumlah_aset: '' })"
                                        class="w-full bg-[#0b1f5f] text-white rounded-lg py-2 text-sm font-semibold mb-3 hover:bg-blue-950 transition">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                                <div class="space-y-2 max-h-64 overflow-y-auto pr-1">
                                    <template x-for="(asset, i) in createForm.nonElectronicAssets" :key="'create_ne_' + i">
                                        <div class="border rounded-xl p-3 relative">
                                            <button type="button"
                                                    @click="createForm.nonElectronicAssets.splice(i, 1)"
                                                    class="absolute top-2 right-2 text-gray-300 hover:text-red-500 transition">
                                                <i class="fa-solid fa-circle-xmark text-base"></i>
                                            </button>
                                            <div class="space-y-1.5">
                                                <div>
                                                    <p class="text-[10px] text-gray-400 mb-0.5">Asset Name:</p>
                                                    <input type="text"
                                                           :name="'assets[ne' + i + '][nama_aset]'"
                                                           x-model="asset.nama_aset"
                                                           placeholder="Enter here..."
                                                           class="w-full border rounded-lg px-2.5 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-[#0b1f5f]">
                                                    <input type="hidden" :name="'assets[ne' + i + '][kategori]'" value="non electronic">
                                                    <input type="hidden" :name="'assets[ne' + i + '][lokasi]'" value="Lab">
                                                </div>
                                                <div>
                                                    <p class="text-[10px] text-gray-400 mb-0.5">Asset Capacity:</p>
                                                    <input type="number"
                                                           :name="'assets[ne' + i + '][jumlah_aset]'"
                                                           x-model="asset.jumlah_aset"
                                                           placeholder="0"
                                                           class="w-full border rounded-lg px-2.5 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-[#0b1f5f]">
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- ---- STEP 3: User / Pengurus ---- --}}
                    <div x-show="createStep === 3">
                        <h4 class="text-center font-bold text-gray-700 mb-2 text-base">User / Pengurus Lab</h4>
                        <p class="text-xs text-gray-400 text-center mb-4">Centang user yang akan menjadi pengurus lab ini.</p>
                        <div class="space-y-1.5 max-h-80 overflow-y-auto">
                            @foreach($allUsers as $u)
                                @php
                                    $isSpv = method_exists($u, 'isSpvInventory') ? $u->isSpvInventory() : ($u->role === 'SPV' || $u->role === 'SPV Inventory');
                                @endphp
                                @if(!$isSpv)
                                <label class="flex items-center gap-3 px-4 py-3 border rounded-xl hover:bg-blue-50 cursor-pointer transition has-[:checked]:bg-blue-50 has-[:checked]:border-[#0b1f5f]">
                                    <input type="checkbox" name="user_ids[]" value="{{ $u->user_id }}"
                                           class="rounded border-gray-300 text-[#0b1f5f] focus:ring-[#0b1f5f]">
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-gray-700">{{ $u->nama }}</p>
                                        <p class="text-xs text-gray-400">
                                            {{ $u->role }}
                                            @if($u->lab)
                                                · <span class="text-orange-500">{{ $u->lab->nama_lab }}</span>
                                            @else
                                                · <span class="text-green-500">Tersedia</span>
                                            @endif
                                        </p>
                                    </div>
                                </label>
                                @endif
                            @endforeach
                        </div>
                    </div>

                </div>

                {{-- Footer Buttons Create --}}
                <div class="p-5 border-t flex items-center justify-between shrink-0">
                    <button type="button" x-show="createStep === 1" @click="showCreateModal = false"
                            class="px-6 py-2.5 border border-gray-300 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="button" x-show="createStep > 1" @click="createStep--"
                            class="px-6 py-2.5 border border-gray-300 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                        Back
                    </button>
                    <button type="button" x-show="createStep < 3" @click="createNextStep()"
                            class="bg-[#0b1f5f] text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-950 transition">
                        Next
                    </button>
                    <button type="submit" x-show="createStep === 3"
                            class="bg-[#0b1f5f] text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-950 transition">
                        Create
                    </button>
                </div>

            </form>
        </div>
    </div>


    {{-- ====================================================
         MODAL 5: DELETE CONFIRM
    ===================================================== --}}
    <div x-show="showDeleteModal" x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         style="display:none"
         class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div @click.away="showDeleteModal = false"
             class="bg-white rounded-2xl w-full max-w-sm p-6 shadow-2xl text-center">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-trash text-red-500 text-2xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Hapus Laboratorium?</h3>
            <p class="text-sm text-gray-500 mb-6">
                Yakin ingin menghapus <strong x-text="deleteLabName" class="text-gray-700"></strong>?
                Semua data PC dan aset terkait akan ikut terhapus.
            </p>
            <form :action="'/dashboard/laboratory/' + deleteLabId" method="POST" class="flex gap-3">
                @csrf
                <input type="hidden" name="_method" value="DELETE">
                <button type="button" @click="showDeleteModal = false"
                        class="flex-1 border border-gray-300 py-2.5 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="submit"
                        class="flex-1 bg-red-600 text-white py-2.5 rounded-xl text-sm font-semibold hover:bg-red-700 transition">
                    Hapus
                </button>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function labManager() {
    const labsData  = @json($labsJson);
    const allUsersData = @json($allUsersJson);

    return {
        // ── Checkbox state ──────────────────────────────────────
        checkedLabs: [],

        toggleAll(e) {
            if (e.target.checked) {
                this.checkedLabs = labsData.map(l => l.lab_id);
                document.querySelectorAll('tbody input[type=checkbox]').forEach(cb => cb.checked = true);
            } else {
                this.checkedLabs = [];
                document.querySelectorAll('tbody input[type=checkbox]').forEach(cb => cb.checked = false);
            }
        },

        toggleCheck(labId, e) {
            if (e.target.checked) {
                if (!this.checkedLabs.includes(labId)) this.checkedLabs.push(labId);
            } else {
                this.checkedLabs = this.checkedLabs.filter(id => id !== labId);
            }
        },

        submitExport(e) {
            if (this.checkedLabs.length === 0) {
                alert('Centang minimal satu lab untuk diexport!');
                return;
            }
            e.target.submit();
        },

        // ── PC Info Modal ────────────────────────────────────────
        showPcModal: false,
        pcLab: { pcs: [] },
        expandedPcId: null,

        openPcModal(labId) {
            this.pcLab       = labsData.find(l => l.lab_id === labId) || { pcs: [] };
            this.expandedPcId = null;
            this.showPcModal  = true;
        },

        // ── Pengurus Modal ───────────────────────────────────────
        showPengurusModal: false,
        pengurusLab: { users: [] },

        openPengurusModal(labId) {
            this.pengurusLab     = labsData.find(l => l.lab_id === labId) || { users: [] };
            this.showPengurusModal = true;
        },

        // ── Edit Modal ───────────────────────────────────────────
        showEditModal: false,
        editStep: 1,
        editErrors: '',
        editForm: {
            lab_id: null, nama_lab: '', kapasitas: '',
            pcs: [], asets: [], newAssets: [], deletedAssetIds: [],
        },
        expandedEditPcId: null,

        openEditModal(labId) {
            const lab = labsData.find(l => l.lab_id === labId);
            if (!lab) return;
            this.editForm = {
                lab_id:           lab.lab_id,
                nama_lab:         lab.nama_lab,
                kapasitas:        lab.kapasitas,
                pcs:              JSON.parse(JSON.stringify(lab.pcs)),
                asets:            JSON.parse(JSON.stringify(lab.asets)),
                newAssets:        [],
                deletedAssetIds:  [],
            };
            this.editStep         = 1;
            this.editErrors       = '';
            this.expandedEditPcId = null;
            this.showEditModal    = true;
        },

        addNewAsset(kategori) {
            const key = 'new_' + Date.now();
            this.editForm.newAssets.push({ _key: key, nama_aset: '', jumlah_aset: 0, kategori });
        },

        removeNewAsset(key) {
            this.editForm.newAssets = this.editForm.newAssets.filter(a => a._key !== key);
        },

        removeExistingAsset(assetId) {
            this.editForm.deletedAssetIds.push(assetId);
            this.editForm.asets = this.editForm.asets.filter(a => a.id !== assetId);
        },

        // ── Create Modal ─────────────────────────────────────────
        showCreateModal: false,
        createStep: 1,
        createErrors: '',
        createForm: {
            nama_lab: '',
            kapasitas: '',
            electronicAssets:    [{ nama_aset: '', jumlah_aset: '' }],
            nonElectronicAssets: [{ nama_aset: '', jumlah_aset: '' }],
        },

        openCreateModal() {
            this.createStep   = 1;
            this.createErrors = '';
            this.createForm   = {
                nama_lab:            '',
                kapasitas:           '',
                electronicAssets:    [{ nama_aset: '', jumlah_aset: '' }],
                nonElectronicAssets: [{ nama_aset: '', jumlah_aset: '' }],
            };
            this.showCreateModal = true;
        },

        createNextStep() {
            this.createErrors = '';

            if (this.createStep === 1) {
                if (!this.createForm.nama_lab.trim()) {
                    this.createErrors = 'Laboratory Name wajib diisi.';
                    return;
                }
                if (!this.createForm.kapasitas || parseInt(this.createForm.kapasitas) < 1) {
                    this.createErrors = 'PC Capacity wajib diisi dan minimal 1.';
                    return;
                }
            }

            if (this.createStep === 2) {
                const all = [...this.createForm.electronicAssets, ...this.createForm.nonElectronicAssets];
                if (all.length === 0) {
                    this.createErrors = 'Tambahkan minimal satu aset.';
                    return;
                }
                const hasEmpty = all.some(a => !a.nama_aset.trim() || a.jumlah_aset === '' || a.jumlah_aset === null);
                if (hasEmpty) {
                    this.createErrors = 'Semua field aset harus diisi.';
                    return;
                }
            }

            this.createStep++;
        },

        // ── Delete Modal ─────────────────────────────────────────
        showDeleteModal: false,
        deleteLabId: null,
        deleteLabName: '',

        openDeleteModal(labId, labName) {
            this.deleteLabId   = labId;
            this.deleteLabName = labName;
            this.showDeleteModal = true;
        },
    };
}
</script>
@endpush
