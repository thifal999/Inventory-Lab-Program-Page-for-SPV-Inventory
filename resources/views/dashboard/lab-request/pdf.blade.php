<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Lab Request</title>
    <style>
        body        { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1a1a2e; }
        h1          { font-size: 16px; margin-bottom: 4px; }
        p.sub       { font-size: 10px; color: #888; margin-top: 0 0 20px; }
        .section    { margin-bottom: 20px; page-break-inside: avoid; }
        .req-header { background: #0b1f5f; color: #fff; padding: 6px 10px;
                      font-weight: bold; font-size: 11px; border-radius: 4px 4px 0 0; }
        .meta       { background: #f5f7ff; padding: 6px 10px; font-size: 10px;
                      border: 1px solid #dce4f5; border-top: none; margin-bottom: 4px; }
        table       { width: 100%; border-collapse: collapse; }
        th, td      { border: 1px solid #ddd; padding: 5px 8px; font-size: 10px; }
        th          { background: #f0f3fa; font-weight: bold; }
        .badge      { display:inline-block; padding:1px 7px; border-radius:10px; font-size:9px; font-weight:bold; }
        .b-pending  { background:#fef3c7; color:#b45309; }
        .b-approved { background:#dcfce7; color:#15803d; }
        .b-partial  { background:#dbeafe; color:#1d4ed8; }
        .b-rejected { background:#fee2e2; color:#dc2626; }
    </style>
</head>
<body>
    <h1>Rekap Lab Request</h1>
    <p class="sub">Dicetak pada: {{ now()->format('d M Y, H:i') }} WIB</p>

    @foreach($grouped as $g)
    <div class="section">
        <div class="req-header">
            ID Request: {{ $g['group_id'] }}
            &nbsp;|&nbsp;
            @php $st = $g['status']; @endphp
            <span class="badge {{ $st === 'Approved' ? 'b-approved' : ($st === 'Rejected' ? 'b-rejected' : ($st === 'Partially Approved' ? 'b-partial' : 'b-pending')) }}">
                {{ $st }}
            </span>
        </div>
        <div class="meta">
            <strong>Nama Admin:</strong> {{ $g['user']->nama ?? '—' }}
            &nbsp;&nbsp;
            <strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($g['tanggal_req'])->format('d M Y') }}
        </div>
        <table>
            <thead>
                <tr>
                    <th>Asset Name</th>
                    <th>Kategori</th>
                    <th>Qty</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($g['items'] as $aset)
                <tr>
                    <td>{{ $aset->nama_aset }}</td>
                    <td>{{ ucfirst($aset->kategori) }}</td>
                    {{-- jumlah_request sekarang dari pivot --}}
                    <td>{{ $aset->pivot->jumlah_request ?? 0 }}</td>
                    <td>
                        @php $s = $aset->pivot->status_item ?? 'Pending'; @endphp
                        <span class="badge {{ $s === 'Approved' ? 'b-approved' : ($s === 'Rejected' ? 'b-rejected' : 'b-pending') }}">
                            {{ $s }}
                        </span>
                    </td>
                    <td>{{ $aset->pivot->keterangan_request ?? '-' }}</td>
                </tr>
    @endforeach
            </tbody>
        </table>
    </div>
    @endforeach
</body>
</html>
