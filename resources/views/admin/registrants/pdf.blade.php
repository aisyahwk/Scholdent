<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pendaftar Beasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h2 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Daftar Pendaftar Beasiswa</h2>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Beasiswa</th>
                <th>Status Pendaftaran</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registrants as $index => $registrant)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $registrant->name }}</td>
                <td>{{ $registrant->email }}</td>
                <td>{{ $registrant->scholarship->name ?? '-' }}</td>
                <td>{{ $registrant->status ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
