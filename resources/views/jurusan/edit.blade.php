<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jurusan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h4>Edit Data Jurusan</h4>
        <hr>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Kode Jurusan</label>
                <input type="text" name="code" class="form-control" value="{{ old('code', $jurusan->code) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Jurusan</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $jurusan->nama) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jenjang</label>
                <select name="jenjang" class="form-select" required>
                    <option value="">-- Pilih Jenjang --</option>
                    <option value="S1" {{ old('jenjang', $jurusan->jenjang) == 'S1' ? 'selected' : '' }}>S1</option>
                    <option value="S2" {{ old('jenjang', $jurusan->jenjang) == 'S2' ? 'selected' : '' }}>S2</option>
                    <option value="S3" {{ old('jenjang', $jurusan->jenjang) == 'S3' ? 'selected' : '' }}>S3</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Akreditasi</label>
                <select name="akreditasi" class="form-select" required>
                    <option value="">-- Pilih Akreditasi --</option>
                    <option value="Unggul" {{ old('akreditasi', $jurusan->akreditasi) == 'Unggul' ? 'selected' : '' }}>Unggul</option>
                    <option value="Terakreditasi" {{ old('akreditasi', $jurusan->akreditasi) == 'Terakreditasi' ? 'selected' : '' }}>Terakreditasi</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $jurusan->keterangan) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('jurusan.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>