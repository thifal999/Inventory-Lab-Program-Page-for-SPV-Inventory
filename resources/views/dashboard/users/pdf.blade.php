<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User List PDF</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    <h2>User List</h2>
    <p>Exported at: {{ $exportedAt->format('d-m-Y H:i:s') }}</p>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>NIM</th>
                <th>Role</th>
                <th>Lab</th>
                <th>Username</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $user->nama }}</td>
                    <td>{{ $user->nim }}</td>
                    <td>{{ $user->role }}</td>
                    <td>{{ $user->lab->nama_lab ?? '-' }}</td>
                    <td>{{ $user->username }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
