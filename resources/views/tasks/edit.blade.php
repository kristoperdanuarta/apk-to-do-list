<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<title>Edit Tugas</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card">

<div class="card-header">

<h3>Edit Tugas</h3>

</div>

<div class="card-body">

<form action="{{ route('tasks.update',$task->id) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label>Judul</label>

<input
type="text"
name="judul"
class="form-control"
value="{{ $task->judul }}">

</div>

<div class="mb-3">

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control">{{ $task->deskripsi }}</textarea>

</div>

<div class="mb-3">

<label>Status</label>

<select
name="status"
class="form-control">

<option value="Belum"
{{ $task->status=='Belum' ? 'selected' : '' }}>

Belum

</option>

<option value="Selesai"
{{ $task->status=='Selesai' ? 'selected' : '' }}>

Selesai

</option>

</select>

</div>

<button class="btn btn-primary">

Update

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