<!DOCTYPE html>
<html>
<head>
    <title>Tambah To Do</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header">
            <h4>Tambah To Do</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('todos.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">To Do</label>
                    <input type="text" name="todo" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="belum">Belum</option>
                        <option value="sudah">Sudah</option>
                    </select>
                </div>

                <button class="btn btn-success">Simpan</button>
                <a href="{{ route('todos.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>