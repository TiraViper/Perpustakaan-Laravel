<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Siswa</title>
</head>

<body>
  <h1>Ini halaman Biodata Siswa</h1>
  <br>
  <p>Nama Siswa: {{ $var_nama }}</p>
  <p>Kelas: {{ $var_kelas }}</p>
  <h4>Mata Pelajaran:</h4>
  <ul>
    @foreach ($var_mapel as $mapel)
      <li>{{ $mapel }}</li>
    @endforeach
  </ul>
</body>

</html>
