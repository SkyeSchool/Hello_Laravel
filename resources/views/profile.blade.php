<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<h1>Profil Siswa</h1>
<p>Nama  : {{ $nama }}</p>
<p>Kelas : {{ $kelas }}</p>
<p>Hobi  :</p>
<ul>
  @foreach($hobi as $item)
    <li>{{ $item }}</li>
  @endforeach
</ul>

</body>
</html>
