<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To Do List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <h2 class="mb-4">📋 Daftar Tugas</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('tasks.create') }}" class="btn btn-primary mb-3">
        + Tambah Tugas
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th width="220">Aksi</th>
            </tr>
        </thead>

        <tbody>

        @forelse($tasks as $task)

        <tr>

            <td>{{ $task->id }}</td>

            <td>{{ $task->judul }}</td>

            <td>{{ $task->deskripsi }}</td>

            <td>
                @if($task->status=="Belum")
                    <span class="badge bg-warning text-dark">
                        Belum
                    </span>
                @else
                    <span class="badge bg-success">
                        Selesai
                    </span>
                @endif
            </td>

            <td>

                <a href="{{ route('tasks.edit',$task->id) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('tasks.destroy',$task->id) }}"
                      method="POST"
                      style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button
                        onclick="return confirm('Yakin ingin menghapus?')"
                        class="btn btn-danger btn-sm">

                        Hapus

                    </button>

                </form>

            </td>

        </tr>

        @empty

        <tr>

            <td colspan="5" class="text-center">

                Belum ada data

            </td>

        </tr>

        @endforelse

        </tbody>

    </table>

</div>

</body>
</html>