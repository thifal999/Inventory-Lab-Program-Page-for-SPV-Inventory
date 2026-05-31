@extends('layouts.spv-inventory')

@section('title', 'Lab Request')
@section('page-title', 'Admin Dashboard')

@section('content')
<div x-data="labRequest()" class="space-y-5">

    {{-- =====================================================
         TOOLBAR
    ====================================================== --}}
    <div class="bg-white border rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-lg font-bold text-gray-800">Request List</h2>
        <div class="flex flex-wrap items-center gap-2">

            {{-- Search --}}
            <form action="{{ route('lab-request.index') }}" method="GET"
                  class="flex flex-wrap items-center gap-2" id="filterForm">
                <div class="flex items-center border rounded-xl px-3 py-2 bg-white focus-within:ring-2 focus-within:ring-[#0b1f5f]">
                    <i class="fa-solid fa-magnifying-glass text-gray-400 mr-2 text-sm"></i>
                    <input type="text" name="search" value="{{ $search ?? '' }}"
                           placeholder="Search by name..."
                           class="text-sm focus:outline-none w-36 bg-transparent">
                </div>

                {{-- Filter Tanggal --}}
                <div class="flex items-center border rounded-xl px-3 py-2 bg-white focus-within:ring-2 focus-within:ring-[#0b1f5f]">
                    <i class="fa-solid fa-calendar text-gray-400 mr-2 text-sm"></i>
                    <input type="date" name="filter_date" value="{{ $filterDate ?? '' }}"
                           onchange="document.getElementById('filterForm').submit()"
                           class="text-sm focus:outline-none bg-transparent text-gray-600">
                </div>

                {{-- Filter Status --}}
                <select name="filter_status" onchange="document.getElementById('filterForm').submit()"
                        class="border rounded-xl px-3 py-2 text-sm text-gray-600 focus:outline-none focus:ring-2 focus:ring-[#0b1f5f]">
                    <option value="">Semua Status</option>
                    <option value="Pending"            @selected($filterStatus === 'Pending')>Pending</option>
                    <option value="Approved"           @selected($filterStatus === 'Approved')>Approved</option>
                    <option value="Partially Approved" @selected($filterStatus === 'Partially Approved')>Partially Approved</option>
                    <option value="Rejected"           @selected($filterStatus === 'Rejected')>Rejected</option>
                </select>

                @if($filterDate || $filterStatus || $search)
                    <a href="{{ route('lab-request.index') }}"
                       class="text-xs text-red-500 hover:underline">Clear</a>
                @endif
            </form>

            {{-- Export PDF --}}
            <form action="{{ route('lab-request.export.pdf') }}" method="GET"
                  @submit.prevent="submitExport($event)">
                <template x-for="id in checkedGroups" :key="id">
                    <input type="hidden" name="group_ids[]" :value="id">
                </template>
                <button type="submit"
                        class="flex items-center gap-2 border border-gray-300 px-4 py-2 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                    <i class="fa-solid fa-file-export"></i> Export
                </button>
            </form>
        </div>
    </div>

    {{-- =====================================================
         TABEL LIST
    ====================================================== --}}
    <div class="bg-white border rounded-2xl overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="border-b bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
                    <th class="py-3 px-4 w-10">
                        <input type="checkbox" @change="toggleAll($event)"
                               class="rounded border-gray-300">
                    </th>
                    <th class="py-3 px-4">ID Request</th>
                    <th class="py-3 px-4">Name</th>
                    <th class="py-3 px-4 text-center">Total Request</th>
                    <th class="py-3 px-4 text-center">Date</th>
                    <th class="py-3 px-4 text-center">Status</th>
                    <th class="py-3 px-4 text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($groupSummaries as $group)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="py-3 px-4">
                            <input type="checkbox"
                                   @change="toggleCheck('{{ $group['request_id'] }}', $event)"
                                   class="rounded border-gray-300">
                        </td>
                        <td class="py-3 px-4 font-mono font-semibold text-gray-700 text-xs">
                            {{ $group['request_id'] }}
                        </td>
                        <td class="py-3 px-4 font-medium text-gray-800">
                            {{ $group['user']->nama ?? 'Unknown' }}
                        </td>
                        <td class="py-3 px-4 text-center text-gray-700">
                            {{ $group['total_request'] }}
                        </td>
                        <td class="py-3 px-4 text-center text-gray-500">
                            {{ \Carbon\Carbon::parse($group['tanggal_req'])->format('d-m-y') }}
                        </td>
                        <td class="py-3 px-4 text-center">
                            @php $st = $group['status']; @endphp
                            @if($st === 'Pending')
                                <span class="bg-yellow-400 text-white text-xs px-3 py-1 rounded-full font-semibold">Pending</span>
                            @elseif($st === 'Approved')
                                <span class="bg-green-600 text-white text-xs px-3 py-1 rounded-full font-semibold">Approved</span>
                            @elseif($st === 'Partially Approved')
                                <span class="bg-blue-500 text-white text-xs px-3 py-1 rounded-full font-semibold">Partially Approved</span>
                            @else
                                <span class="bg-red-600 text-white text-xs px-3 py-1 rounded-full font-semibold">Rejected</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center">
                            <button @click="openDetail({{ $group['request_id'] }})"
                                    class="w-7 h-7 rounded-full border border-gray-200 inline-flex items-center justify-center hover:bg-blue-50 transition"
                                    title="Review">
                                <i class="fa-solid fa-pen text-blue-500 text-xs"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-14 text-center text-gray-400">
                            <i class="fa-solid fa-clipboard-list text-3xl mb-3 block"></i>
                            Tidak ada data request.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>


{{-- =====================================================
     DATA JSON untuk Alpine — dihasilkan server-side
====================================================== --}}
<script>
const __requestGroups = @json($requestGroupsJson);
</script>


    {{-- =====================================================
         MODAL DETAIL / REVIEW REQUEST
    ====================================================== --}}
    <div x-show="showDetailModal"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         style="display:none"
         class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">

        <div @click.away="showDetailModal = false"
             class="bg-white rounded-2xl w-full max-w-3xl shadow-2xl flex flex-col"
             style="max-height:90vh;">

            {{-- Header --}}
            <div class="p-5 border-b flex items-center justify-between shrink-0">
                <div>
                    <h3 class="font-bold text-gray-800">Request Information</h3>
                    <p class="text-xs text-gray-400 mt-0.5" x-text="detail.group_id"></p>
                </div>
                {{-- Progress bar --}}
                <div class="flex-1 mx-6">
                    <div class="w-full bg-gray-200 rounded-full h-1.5">
                        <div class="h-1.5 rounded-full bg-gradient-to-r from-[#0b1f5f] to-[#8B1A40]"
                             style="width: 100%"></div>
                    </div>
                </div>
                <button @click="showDetailModal = false"
                        class="text-gray-400 hover:text-gray-700 transition text-lg">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            {{-- Body --}}
            <div class="flex-1 overflow-y-auto p-5 space-y-5">

                {{-- Info Baris Atas --}}
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="text-[10px] font-bold uppercase text-gray-400 mb-1 block">ID Request</label>
                        <div class="border rounded-xl px-4 py-2.5 text-sm font-mono text-gray-700 bg-gray-50"
                             x-text="detail.group_id"></div>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold uppercase text-gray-400 mb-1 block">Admin's Name</label>
                        <div class="border rounded-xl px-4 py-2.5 text-sm text-gray-700 bg-gray-50"
                             x-text="detail.user_nama"></div>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold uppercase text-gray-400 mb-1 block">Total</label>
                        <div class="border rounded-xl px-4 py-2.5 text-sm text-gray-700 bg-gray-50"
                             x-text="detail.total"></div>
                    </div>
                </div>

                {{-- Tabel Item — Split Electronic & Non-Electronic --}}
                <div class="grid grid-cols-2 gap-4">

                    {{-- Electronic --}}
                    <div>
                        <p class="text-xs font-semibold text-gray-500 mb-2">Electronic Category</p>
                        <div class="border rounded-xl overflow-hidden">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-gray-50 border-b text-xs text-gray-500">
                                        <th class="py-2 px-3 text-left font-semibold">Asset Name</th>
                                        <th class="py-2 px-3 text-center font-semibold">Qty</th>
                                        <th class="py-2 px-3 text-center font-semibold">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="item in detail.items?.filter(i => i.kategori === 'electronic') ?? []"
                                              :key="'el_' + item.id">
                                        <tr class="border-b last:border-0 hover:bg-gray-50">
                                            <td class="py-2.5 px-3">
                                                <p class="font-medium text-gray-700 text-xs" x-text="item.nama_aset"></p>
                                            </td>
                                            <td class="py-2.5 px-3 text-center text-gray-600 text-xs"
                                                x-text="item.jumlah"></td>
                                            <td class="py-2.5 px-3">
                                                <div class="flex items-center justify-center gap-1">
                                                    {{-- Approve per item --}}
                                                    <form :action="item.update_url" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status" value="Approved">
                                                        <button type="submit"
                                                                class="w-6 h-6 rounded-full flex items-center justify-center transition"
                                                                :class="['Approved','Proses','Selesai'].includes(item.status_req)
                                                                    ? 'bg-green-600 text-white'
                                                                    : 'border border-gray-200 text-gray-400 hover:bg-green-50 hover:text-green-600'"
                                                                title="Approve">
                                                            <i class="fa-solid fa-check text-[10px]"></i>
                                                        </button>
                                                    </form>
                                                    {{-- Reject per item --}}
                                                    <form :action="item.update_url" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status" value="Rejected">
                                                        <button type="submit"
                                                                class="w-6 h-6 rounded-full flex items-center justify-center transition"
                                                                :class="['Rejected','Reject'].includes(item.status_req)
                                                                    ? 'bg-red-600 text-white'
                                                                    : 'border border-gray-200 text-gray-400 hover:bg-red-50 hover:text-red-500'"
                                                                title="Reject">
                                                            <i class="fa-solid fa-xmark text-[10px]"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr x-show="!detail.items?.filter(i => i.kategori === 'electronic').length">
                                        <td colspan="3" class="py-4 text-center text-xs text-gray-400 italic">Tidak ada item.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Non-Electronic --}}
                    <div>
                        <p class="text-xs font-semibold text-gray-500 mb-2">Non-Electronic Category</p>
                        <div class="border rounded-xl overflow-hidden">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-gray-50 border-b text-xs text-gray-500">
                                        <th class="py-2 px-3 text-left font-semibold">Asset Name</th>
                                        <th class="py-2 px-3 text-center font-semibold">Qty</th>
                                        <th class="py-2 px-3 text-center font-semibold">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="item in detail.items?.filter(i => i.kategori !== 'electronic') ?? []"
                                              :key="'ne_' + item.id">
                                        <tr class="border-b last:border-0 hover:bg-gray-50">
                                            <td class="py-2.5 px-3">
                                                <p class="font-medium text-gray-700 text-xs" x-text="item.nama_aset"></p>
                                            </td>
                                            <td class="py-2.5 px-3 text-center text-gray-600 text-xs"
                                                x-text="item.jumlah"></td>
                                            <td class="py-2.5 px-3">
                                                <div class="flex items-center justify-center gap-1">
                                                    <form :action="item.update_url" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status" value="Approved">
                                                        <button type="submit"
                                                                class="w-6 h-6 rounded-full flex items-center justify-center transition"
                                                                :class="['Proses','Selesai'].includes(item.status_req)
                                                                    ? 'bg-green-600 text-white'
                                                                    : 'border border-gray-200 text-gray-400 hover:bg-green-50 hover:text-green-600'"
                                                                title="Approve">
                                                            <i class="fa-solid fa-check text-[10px]"></i>
                                                        </button>
                                                    </form>
                                                    <form :action="item.update_url" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status" value="Rejected">
                                                        <button type="submit"
                                                                class="w-6 h-6 rounded-full flex items-center justify-center transition"
                                                                :class="item.status_req === 'Reject'
                                                                    ? 'bg-red-600 text-white'
                                                                    : 'border border-gray-200 text-gray-400 hover:bg-red-50 hover:text-red-500'"
                                                                title="Reject">
                                                            <i class="fa-solid fa-xmark text-[10px]"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr x-show="!detail.items?.filter(i => i.kategori !== 'electronic').length">
                                        <td colspan="3" class="py-4 text-center text-xs text-gray-400 italic">Tidak ada item.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Footer — Bulk Actions --}}
            <div class="p-5 border-t flex items-center justify-end gap-3 shrink-0">
                <button @click="openBulkConfirm('Rejected')"
                        class="px-5 py-2.5 border border-gray-300 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                    Reject All
                </button>
                <button @click="openBulkConfirm('Approved')"
                        class="px-5 py-2.5 bg-[#0b1f5f] text-white rounded-xl text-sm font-semibold hover:bg-blue-950 transition">
                    Approve All
                </button>
            </div>
        </div>
    </div>


    {{-- =====================================================
         MODAL KONFIRMASI BULK ACTION
    ====================================================== --}}
    <div x-show="showBulkConfirm"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         style="display:none"
         class="fixed inset-0 bg-black/60 flex items-center justify-center z-[60] p-4">

        <div @click.away="showBulkConfirm = false"
             class="bg-white rounded-2xl w-full max-w-sm p-6 shadow-2xl text-center">

            <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4"
                 :class="bulkAction === 'Approved' ? 'bg-green-100' : 'bg-red-100'">
                <i class="text-2xl fa-solid"
                   :class="bulkAction === 'Approved'
                       ? 'fa-check text-green-600'
                       : 'fa-xmark text-red-600'"></i>
            </div>

            <h3 class="font-bold text-gray-800 mb-2">Konfirmasi Aksi</h3>
            <p class="text-sm text-gray-500 mb-6"
               x-text="bulkAction === 'Approved'
                   ? 'Apakah anda yakin ingin meng-approve semua request dalam ID ini?'
                   : 'Apakah anda yakin ingin mereject semua request dalam ID ini?'">
            </p>

            <form :action="detail.bulk_url" method="POST" class="flex gap-3">
                @csrf
                <input type="hidden" name="status" :value="bulkAction">
                <button type="button" @click="showBulkConfirm = false"
                        class="flex-1 border border-gray-300 py-2.5 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                    Tidak
                </button>
                <button type="submit"
                        class="flex-1 text-white py-2.5 rounded-xl text-sm font-semibold transition"
                        :class="bulkAction === 'Approved'
                            ? 'bg-green-600 hover:bg-green-700'
                            : 'bg-red-600 hover:bg-red-700'">
                    Ya
                </button>
            </form>
        </div>
    </div>

</div>
@endpush
