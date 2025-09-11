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
                        <input type="text" name="task" class="form-control" placeholder="Masukkan tugas baru..." required>
                    </div>
                    <div class="col-md-4">
                        <input type="date" name="due_date" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100">Tambah</button>
                    </div>
                </form>

                <!-- Tabel Todo List -->
                <table class="table table-bordered table-hover align-middle text-center">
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
                                <!-- Kolom No -->
                                <td>{{ $index + 1 }}</td>

                                <!-- Kolom Tugas -->
                                <td class="{{ $todo->is_done ? 'text-decoration-line-through text-muted' : '' }}">
                                    {{ $todo->task }}
                                </td>

                                <!-- Kolom Tanggal Dibuat -->
                                <td>{{ $todo->created_at->format('Y-m-d') }}</td>

                                <!-- Kolom Tanggal Selesai -->
                                <td>{{ $todo->is_done ? $todo->updated_at->format('Y-m-d') : '-' }}</td>

                                <!-- Kolom Aksi -->
                                <td>
                                    <div class="btn-group" role="group" aria-label="Aksi">
                                        {{-- Tombol selesai --}}
                                        <form action="{{ route('todos.done', $todo->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button class="btn btn-success btn-sm" title="Selesaikan">
                                                ✔
                                            </button>
                                        </form>

                                        {{-- Tombol hapus --}}
                                        <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" title="Hapus">
                                                ✘
                                            </button>
                                        </form>
                                    </div>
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
