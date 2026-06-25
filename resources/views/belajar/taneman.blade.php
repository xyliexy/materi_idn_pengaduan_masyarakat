<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h4>input data tanaman</h4>
    <form action="{{ route('createTable') }}" method="post">
        @csrf
        <label for="">nama tanaman</label>
        <input type="text" name="nama_tanaman"><br>

        <label for="">warna</label>
        <input type="text" name="warna"><br>

        <label for="">harga</label>
        <input type="text" name="harga"><br>

        <button type="submit">Submit</button>
    </form>

    <h4>data bunga bunga</h4>
    <table>
        <tr>
            <th>nama tanaman</th>
            <th>warna</th>
            <th>harga</th>
        </tr>
        @foreach ( $tanaman as $bunga)
        <tr>
            <td>{{ $bunga->nama_tanaman }}</td>
            <td>{{ $bunga->warna }}</td>
            <td>{{ $bunga->harga }}</td>
        </tr>
        @endforeach
    </table>
</body>

</html>