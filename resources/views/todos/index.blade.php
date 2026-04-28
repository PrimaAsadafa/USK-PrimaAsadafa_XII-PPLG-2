<!DOCTYPE html>
<html>
<head>
    <title>To Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">To Do List</h4>
            <a href="{{ route('todos.create') }}" class="btn btn-primary">+ Tambah</a>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th width="60">No</th>
                        <th>To Do</th>
                        <th width="120">Status</th>
                        <th width="170">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                    @forelse($todos as $todo)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>
                            @if($todo->status == 'sudah')
                                    {{ $todo->todo }}
                            @else
                                {{ $todo->todo }}
                            @endif
                        </td>

                        
                        <td class="text-center">
                            @if($todo->status == 'sudah')
                                <span class="badge bg-success">Sudah</span>
                            @else
                                <span class="badge bg-warning text-dark">Belum</span>
                            @endif
                        </td>

                        {{-- aksi --}}
                        <td class="text-center">
                            <a href="{{ route('todos.edit', $todo->id) }}" class="btn btn-sm btn-warning">Edit</a>

                            <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin hapus?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            Belum ada data
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>