<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Daftar Mahasiswa</h1>

    <form action="{{ route('daftar.create') }}" method="post">
        @csrf
        <label for="">Nama Lengkap</label>
        <input type="text" name="nama"><br>

        <label for="">Email</label>
        <input type="email" name="email"><br>

        <label for="">Alamat Mahasiswa</label>
        <input type="text" name="alamat"><br>

        <button type="submit">Sumbit</button>
    </form>

    <h2>data pendaftaran</h2>
    <table>
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Alamat</th>
        </tr>
        @foreach( $daftar as $buah )
        <tr>
            <td>{{ $buah->nama }}</td>
            <td>{{ $buah->email }}</td>
            <td>{{ $buah->alamat }}</td>
        </tr>
        @endforeach
    </table>
</body>

</html>