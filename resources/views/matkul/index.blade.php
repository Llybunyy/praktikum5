<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Matkul</title>

    <style>
body{
    font-family: Arial, sans-serif;
    background-color:#f4f6f9;
    text-align:center;
}

h1{
    color:#2c3e50;
}

table{
    margin:auto;
    border-collapse:collapse;
    width:60%;
    background:white;
}

th{
    background:#2ecc71;
    color:white;
}

th,td{
    padding:10px;
    border:1px solid #ddd;
}

tr:hover{
    background:#f1f1f1;
}
</style>
</head>
<body>
    <h1>Daftar Matkul</h1>
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Jurusan</th>
            </tr>
        </thead>
        <tbody>
        @forelse($matkul as $mk)
        <tr>
            <td>{{ $mk->kode }}</td>
            <td>{{ $mk->nama }}</td>
            <td>{{ $mk->jurusan }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="3">Belum ada data matkul.</td>
        </tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>