<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('products.store') }}" method="POST">
     @csrf
        <pre>
            <label>Nama</label>     : <input type="text" name="txtnama">
            <label>Deskripsi</label>: <textarea name="txtdeskripsi"></textarea>
            <label>Harga</label>    : <input type="text" name="txtharga">
            <label>Stok</label>     : <input type="text" name="txtstok">
            <button type="submit">Simpan</button>
            <button type="reset">cancel</button>
        </pre>
    </form>
</body>
</html>