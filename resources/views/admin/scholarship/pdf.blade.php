<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Beasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h2 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Daftar Beasiswa</h2>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Beasiswa</th>
                <th>Kategori</th>
                <th>Timeline</th>
                <th>Deskripsi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($scholarships as $index => $scholarship)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $scholarship->name }}</td>
                <td>{{ $scholarship->category }}</td>
                <td>{{ $scholarship->timeline }}</td>
                <td>{{ $scholarship->description }}</td>
                <td>{{ $scholarship->actived ? 'Aktif' : 'Tidak Aktif' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
