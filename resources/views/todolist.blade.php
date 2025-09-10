<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List Tabel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white text-center">
                <h2>📋 Todo List</h2>
            </div>
            <div class="card-body">

                <!-- Form Tambah Tugas -->
                <form class="row g-3 mb-4" method="POST" action="{{ route('todos.store') }}">
                    @csrf
                    <div class="col-md-6">
                        <input type="text" name="task" class="form-control" placeholder="Masukkan tugas baru..."
                            required>
                    </div>
                    <div class="col-md-4">
                        <input type="date" name="due_date" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100">Tambah</button>
                    </div>
                </form>

                <!-- Tabel Todo List -->
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Tugas</th>
                            <th>Tanggal Dibuat</th>
                            <th>Tanggal Selesai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($todos as $index => $todo)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="{{ $todo->completed ? 'text-decoration-line-through text-muted' : '' }}">
                                    {{ $todo->task }}
                                </td>
                                <td>{{ $todo->created_at->format('Y-m-d') }}</td>
                                <td>{{ $todo->completed ? $todo->updated_at->format('Y-m-d') : '-' }}</td>
                                <td>
                                    {{-- Tombol selesai --}}
                                    <form action="{{ route('todos.done', $todo->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button class="btn btn-sm btn-success">✔</button>
                                    </form>

                                    {{-- Tombol hapus --}}
                                    <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">✘</button>
                                    </form>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Tidak ada tugas 😴</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>