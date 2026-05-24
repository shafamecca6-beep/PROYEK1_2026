<!DOCTYPE html>
<html>
<head>
    <title>Daftar Katalog Glamora</title>
</head>
<body>
    <h1>Daftar Katalog Skincare</h1>
    <table border="1">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Katalog</th>
            </tr>
        </thead>
        <tbody>
            @foreach($katalog as $k)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $k->nama_katalog }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>