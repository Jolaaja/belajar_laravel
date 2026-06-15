<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Edit Mahasiswa</h2>

    <form action="{{ route('mahasiswa.update',$mahasiswa->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>NIM</label>
            <input type="text"
                   name="nim"
                   class="form-control"
                   value="{{ $mahasiswa->nim }}">
        </div>

        <div class="mb-3">
            <label>Nama</label>
            <input type="text"
                   name="nama"
                   class="form-control"
                   value="{{ $mahasiswa->nama }}">
        </div>

        <div class="mb-3">
            <label>Prodi</label>
            <input type="text"
                   name="prodi"
                   class="form-control"
                   value="{{ $mahasiswa->prodi }}">
        </div>

        <div class="mb-3">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control">
                <option value="Laki-laki"
                    {{ $mahasiswa->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                    Laki-laki
                </option>

                <option value="Perempuan"
                    {{ $mahasiswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                    Perempuan
                </option>
            </select>
        </div>

        <button class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('mahasiswa.index') }}"
           class="btn btn-secondary">
           Kembali
        </a>

    </form>

</div>

</body>
</html>