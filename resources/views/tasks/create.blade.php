<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <title>Tambah Tugas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card">

<div class="card-header">

<h3>Tambah Tugas</h3>

</div>

<div class="card-body">

@if($errors->any())

<div class="alert alert-danger">

<ul>

@foreach($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

</div>

@endif

<form action="{{ route('tasks.store') }}" method="POST">

@csrf

<div class="mb-3">

<label class="form-label">

Judul

</label>

<input
type="text"
name="judul"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">

Deskripsi

</label>

<textarea
name="deskripsi"
class="form-control"
rows="4"></textarea>

</div>

<button class="btn btn-success">

Simpan

</button>

<a href="{{ route('tasks.index') }}"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</body>
</html>