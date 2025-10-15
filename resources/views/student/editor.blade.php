@php
    $url = Route::current()->getName();
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Students Editor</title>
</head>
<body>
    <h1>Add New/Edit Student</h1>
    <form action="{{ $route }}" method="POST">
         @csrf
         @method($method)
        <label for="nis">NIS:</label>
        <input type="text" id="nis" name="nis2" value="{{ old('nis',$s->nis??'') }}" required><br><br>
        <label for="nama">NAMA:</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama',$s->nama??'') }}" required><br><br>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>
