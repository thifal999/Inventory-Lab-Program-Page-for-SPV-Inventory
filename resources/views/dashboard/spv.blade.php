@extends('layouts.spv-inventory')

@section('title', 'Overview Dashboard')
@section('page-title', 'Overview Dashboard')

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
    <div x-data="{
        showModal: false,
        selectedId: null,
        selectedUser: '',
        selectedAset: '',
        selectedJumlah: 0,
        selectedKeterangan: '',
        openModal(id, user, aset, jumlah, keterangan) {
            this.selectedId = id;
            this.selectedUser = user;
            this.selectedAset = aset;
            this.selectedJumlah = jumlah;
            this.selectedKeterangan = keterangan;
            this.showModal = true;
        }
    }" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="bg-white border rounded-2xl p-5 flex items-center gap-4">
                <div class="p-3 bg-blue-50 text-blue-900 rounded-xl"><i class="fa-solid fa-users text-xl"></i></div>
                <div>
                    <p class="text-xs text-gray-400 font-semibold uppercase">User Aktif</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $userCount }}</h3>
                </div>
            </div>
            <div class="bg-white border rounded-2xl p-5 flex items-center gap-4">
                <div class="p-3 bg-purple-50 text-purple-900 rounded-xl"><i class="fa-solid fa-door-open text-xl"></i></div>
                <div>
                    <p class="text-xs text-gray-400 font-semibold uppercase">Total Lab</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $labCount }}</h3>
                </div>
            </div>
            <div class="bg-white border rounded-2xl p-5 flex items-center gap-4">
                <div class="p-3 bg-yellow-50 text-yellow-600 rounded-xl"><i class="fa-solid fa-clock text-xl"></i></div>
                <div>
                    <p class="text-xs text-gray-400 font-semibold uppercase">Pending Request</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $pendingRequestCount }}</h3>
                </div>
            </div>
            <div class="bg-white border rounded-2xl p-5 flex items-center gap-4">
                <div class="p-3 bg-red-50 text-red-600 rounded-xl"><i class="fa-solid fa-boxes-stacked text-xl"></i></div>
                <div>
                    <p class="text-xs text-gray-400 font-semibold uppercase">Stok Menipis</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $lowStocks->count() }}</h3>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
            <div class="xl:col-span-2 bg-white border rounded-2xl p-5">
                <h3 class="text-sm font-bold text-gray-800 mb-4">Kondisi PC per Laboratorium</h3>
                <div class="h-56 relative">
                    <canvas id="pcConditionChart"></canvas>
                </div>
            </div>

            <div class="bg-white border rounded-2xl p-5">
                <h3 class="text-sm font-bold text-gray-800 mb-3">Daftar Low Stock (Gudang)</h3>
                <div class="max-h-56 overflow-y-auto space-y-3">
                    @forelse($lowStocks as $stock)
                        <div class="flex justify-between items-center border-b pb-2">
                            <div>
                                <p class="text-xs font-bold text-gray-800">{{ $stock->nama_aset }}</p>
                                <p class="text-[10px] text-gray-400">{{ $stock->kategori }}</p>
                            </div>
                            <span class="bg-red-100 text-red-600 px-2 py-0.5 rounded text-xs font-bold">{{ $stock->jumlah_aset }} unit</span>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400 text-center pt-8">Semua stok di gudang aman.</p>
                    @endforelse
                </div>
            </div>
        </div>

<section class="bg-white border rounded-2xl overflow-hidden">
    <div class="p-4 border-b flex flex-wrap justify-between items-center gap-3">
        <h3 class="text-lg font-bold text-gray-800">Tabel Request Kebutuhan</h3>
        <form action="{{ route('dashboard') }}" method="GET" class="flex flex-wrap items-center gap-2">
            <input type="date" name="filter_date" value="{{ request('filter_date') }}"
                   class="border rounded-lg px-3 py-1.5 text-xs text-gray-600">
            <select name="sort_status" class="border rounded-lg px-3 py-1.5 text-xs text-gray-600">
                <option value="">Urutkan Status</option>
                <option value="asc"  @selected(request('sort_status') === 'asc')>Ascending</option>
                <option value="desc" @selected(request('sort_status') === 'desc')>Descending</option>
            </select>
            <button type="submit" class="bg-[#0b1f5f] text-white px-3 py-1.5 rounded-lg text-xs font-semibold">
                Apply
            </button>
            @if(request('filter_date') || request('sort_status'))
                <a href="{{ route('dashboard') }}" class="text-xs text-red-500 hover:underline">Clear</a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto p-4">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="border-b text-gray-500 text-xs uppercase tracking-wide">
                    <th class="py-3 px-2">ID Req</th>
                    <th class="py-3 px-2">Nama Pengaju</th>
                    <th class="py-3 px-2">Lab</th>
                    <th class="py-3 px-2">Aset</th>
                    <th class="py-3 px-2 text-center">Jumlah</th>
                    <th class="py-3 px-2 text-center">Tanggal</th>
                    <th class="py-3 px-2 text-center">Status</th>
                    <th class="py-3 px-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requestSummaries as $req)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="py-3 px-2 font-mono font-semibold text-gray-700 text-xs">
                            {{ $req['request_id'] }}
                        </td>
                        <td class="py-3 px-2 font-medium text-gray-800">
                            {{ $req['user']->nama ?? 'Unknown' }}
                        </td>
                        <td class="py-3 px-2 text-gray-600 text-xs">
                            {{ $req['lab']->nama_lab ?? '-' }}
                        </td>
                        <td class="py-3 px-2 text-gray-600 text-xs">
                            {{ $req['aset_names'] ?: '-' }}
                        </td>
                        <td class="py-3 px-2 text-center text-gray-700">
                            {{ $req['total_request'] }}
                        </td>
                        <td class="py-3 px-2 text-center text-gray-500 text-xs">
                            {{ \Carbon\Carbon::parse($req['tanggal_req'])->format('d-m-y') }}
                        </td>
                        <td class="py-3 px-2 text-center">
                            @php $st = $req['status']; @endphp
                            @if($st === 'Pending')
                                <span class="bg-yellow-400 text-white px-2 py-1 rounded-full text-xs font-semibold">Pending</span>
                            @elseif($st === 'Approved')
                                <span class="bg-green-600 text-white px-2 py-1 rounded-full text-xs font-semibold">Approved</span>
                            @elseif($st === 'Partially Approved')
                                <span class="bg-blue-500 text-white px-2 py-1 rounded-full text-xs font-semibold">Partially</span>
                            @else
                                <span class="bg-red-600 text-white px-2 py-1 rounded-full text-xs font-semibold">Rejected</span>
                            @endif
                        </td>
                        <td class="py-3 px-2 text-center">
                            <a href="{{ route('lab-request.index') }}"
                            class="w-7 h-7 rounded-full border border-gray-200 inline-flex items-center justify-center hover:bg-blue-50 transition"
                            title="Lihat di Lab Request">
                                <i class="fa-solid fa-pen text-blue-500 text-xs"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-6 text-center text-gray-400 text-sm">
                            Tidak ada data request kebutuhan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

        <div x-show="showModal" style="display: none;" class="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
            <div @click.away="showModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
                <div class="flex justify-between items-center border-b pb-3">
                    <h3 class="text-sm font-bold text-gray-800">Detail Request Kebutuhan</h3>
                    <button type="button" @click="showModal = false" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-lg"></i></button>
                </div>
                <div class="space-y-2 text-xs text-gray-700">
                    <p><strong>Nama Pengaju:</strong> <span x-text="selectedUser"></span></p>
                    <p><strong>Nama Aset:</strong> <span x-text="selectedAset"></span></p>
                    <p><strong>Jumlah Request:</strong> <span x-text="selectedJumlah"></span> unit</p>
                    <p><strong>Keterangan:</strong></p>
                    <div class="bg-gray-50 p-3 rounded-xl border italic text-gray-500" x-text="selectedKeterangan"></div>
                </div>
                <form :action="'/request/' + selectedId + '/update-status'" method="POST" class="grid grid-cols-2 gap-4 pt-3 border-t">
                    @csrf
                    <button type="submit" name="status" value="Approved" class="bg-green-600 text-white py-2 rounded-xl text-xs font-semibold">Approve</button>
                    <button type="submit" name="status" value="Rejected" class="bg-red-600 text-white py-2 rounded-xl text-xs font-semibold">Reject</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const ctx = document.getElementById('pcConditionChart').getContext('2d');
        const labData = @json($labConditions);
        const labels = labData.map(lab => lab.nama_lab);
        const dataActive = labData.map(lab => lab.pc_aktif);
        const dataInactive = labData.map(lab => lab.pc_inaktif);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    { label: 'Active (Hidup)', data: dataActive, backgroundColor: '#0b1f5f', barPercentage: 0.5 },
                    { label: 'Inactive (Mati)', data: dataInactive, backgroundColor: '#8B1A40', barPercentage: 0.5 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { font: { size: 10 } }, grid: { borderDash: [4, 4] } },
                    x: { grid: { display: false }, ticks: { font: { size: 10 } } }
                },
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } } }
            }
        });
    </script>
@endpush
