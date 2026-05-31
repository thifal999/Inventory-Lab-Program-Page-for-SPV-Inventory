<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Data Laboratorium</title>
    <style>
        body         { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1a1a2e; }
        h1           { font-size: 16px; margin-bottom: 4px; }
        p.sub        { font-size: 10px; color: #666; margin-top: 0; margin-bottom: 20px; }
        .lab-section { margin-bottom: 24px; page-break-inside: avoid; }
        .lab-title   { background: #0b1f5f; color: white; padding: 6px 10px; font-size: 12px; font-weight: bold; border-radius: 4px 4px 0 0; }
        table        { width: 100%; border-collapse: collapse; margin-top: 0; }
        th, td       { border: 1px solid #ddd; padding: 5px 8px; text-align: left; vertical-align: top; }
        th           { background: #f0f3fa; font-weight: bold; font-size: 10px; }
        .section-label { font-weight: bold; font-size: 10px; margin: 8px 0 3px; color: #0b1f5f; }
        .badge       { display: inline-block; padding: 1px 6px; border-radius: 3px; font-size: 9px; font-weight: bold; }
        .badge-green { background: #dcfce7; color: #15803d; }
        .badge-red   { background: #fee2e2; color: #dc2626; }
    </style>
</head>
<body>
    <h1>Rekap Data Laboratorium</h1>
    <p class="sub">Dicetak pada: {{ now()->format('d M Y, H:i') }} WIB</p>

    @foreach($labs as $lab)
    <div class="lab-section">
        <div class="lab-title">
            {{ $lab->nama_lab }}
            &nbsp;&nbsp;|&nbsp;&nbsp; Kapasitas: {{ $lab->kapasitas }} PC
        </div>

        {{-- Pengurus --}}
        <p class="section-label">Pengurus Lab</p>
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Role</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lab->users as $user)
                <tr>
                    <td>{{ $user->nama }}</td>
                    <td>{{ strtoupper($user->role) }}</td>
                </tr>
                @empty
                <tr><td colspan="2" style="color:#999;font-style:italic">Belum ada pengurus.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{-- PC --}}
        <p class="section-label">Data PC</p>
        <table>
            <thead>
                <tr>
                    <th>No PC</th>
                    <th>Nama PC</th>
                    <th>Status</th>
                    <th>Processor</th>
                    <th>RAM</th>
                    <th>SSD</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lab->pcs as $pc)
                <tr>
                    <td>{{ $pc->nomor_pc }}</td>
                    <td>{{ $pc->nama_pc ?? '-' }}</td>
                    <td>
                        <span class="badge {{ $pc->status_pc === 'Hidup' ? 'badge-green' : 'badge-red' }}">
                            {{ $pc->status_pc }}
                        </span>
                    </td>
                    <td>{{ $pc->processor ?? '-' }}</td>
                    <td>{{ $pc->ram ?? '-' }}</td>
                    <td>{{ $pc->ssd ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" style="color:#999;font-style:italic">Belum ada data PC.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{-- Aset --}}
        <p class="section-label">Data Aset</p>
        <table>
            <thead>
                <tr>
                    <th>Nama Aset</th>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                    <th>Rusak</th>
                    <th>Lokasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lab->asets as $aset)
                <tr>
                    <td>{{ $aset->nama_aset }}</td>
                    <td>{{ ucfirst($aset->kategori) }}</td>
                    <td>{{ $aset->pivot->stok_di_lab ?? $aset->jumlah_aset }}</td>
                    <td>{{ $aset->jumlah_aset_rusak ?? 0 }}</td>
                    <td>{{ $aset->lokasi }}</td>
                </tr>
                @empty
                <tr><td colspan="5" style="color:#999;font-style:italic">Belum ada data aset.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endforeach
</body>
</html>
