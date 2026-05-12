<!DOCTYPE html>
<html>

<head>
    <title>Frozeria Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>

body{
    background-color: #fdf6f0;
}

/* Card pastel */
.pastel-blue{
    background-color: #cfe8ff;
}

.pastel-yellow{
    background-color: #fff0b3;
}

.pastel-pink{
    background-color: #ffd6e0;
}

.pastel-brown{
    background-color: #b18127;
}

/* Navbar */
.nav-custom{
    background-color: #ffe5ec;
    padding: 15px;
    border-radius: 15px;
}

/* Table */
.table thead{
    background-color: #ffd6e0;
}

/* Card */
.card{
    border: none;
    border-radius: 20px;
}

/* Tombol */
.btn-primary{
    background-color: #c1dbe8;
    border: none;
    color: black;
}

.btn-primary:hover{
    background-color: #8ecae6;
}

.btn-success{
    background-color: #caffbf;
    border: none;
    color: black;
}

.btn-warning{
    background-color: #3e3630;
    border: none;
    color: rgb(255, 255, 255);
}

.btn-danger{
    background-color: #44320e;
    border: none;
    color: rgb(255, 255, 255);
}

.btn-info{
    background-color: #bde0fe;
    border: none;
    color: black;
}

.btn-secondary{
    background-color: #dddddd;
    border: none;
    color: black;
}

</style>

</head>

<body class="bg-light">

<div class="container py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h1 style="color:#a79a8a;" class="fw-bold"> Frozeria </h1>
            <p class="text-muted">Stok Barang</p>
        </div>

        <div>
            <a href="/" class="btn btn-warning">Dashboard</a>

            <a href="/categories" class="btn btn-warning">
                Kategori
            </a>

            <a href="/help" class="btn btn-warning">
                Bantuan
            </a>

            <a href="/items/create" class="btn btn-warning">
                Tambah Barang
            </a>
        </div>

    </div>

    <!-- CARD RINGKASAN -->
    <div class="row mb-4">

        <div class="col-md-3">

            <div class="card pastel-yellow shadow">

                <div class="card-body">

                    <h5>Total Barang</h5>

                    <h2>{{ $totalBarang }}</h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card pastel-yellow shadow">

                <div class="card-body">

                    <h5>Total Kategori</h5>

                    <h2>{{ $totalKategori }}</h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card pastel-yellow shadow">

                <div class="card-body">

                    <h5>Stok Menipis</h5>

                    <h2>{{ $stokMenipis }}</h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card pastel-yellow shadow">

                <div class="card-body">

                    <h5>Stok Habis</h5>

                    <h2>{{ $stokHabis }}</h2>

                </div>

            </div>

        </div>

    </div>

    <!-- FILTER -->
    <div class="card shadow mb-4">

        <div class="card-body">

            <form method="GET" action="/">

                <div class="row">

                    <div class="col-md-5">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari barang..."
                            value="{{ request('search') }}"
                        >

                    </div>

                    <div class="col-md-4">

                        <select name="category" class="form-select">

                            <option value="">Semua Kategori</option>

                            @foreach($categories as $cat)

                                <option value="{{ $cat->id }}"
                                    {{ request('category') == $cat->id ? 'selected' : '' }}>

                                    {{ $cat->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-3">

                        <button type="submit" class="btn btn-primary">
                            Filter
                        </button>

                        <a href="/" class="btn btn-primary">
                            Reset
                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <!-- TABEL -->
    <div class="card shadow">

        <div class="card-body">

            <table class="table table-bordered table-hover align-middle">

                <thead style="background-color:#ffd6e0;">

                    <tr>

                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Satuan</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($items as $item)

                    <tr>

                        <td width="100">

                            @if($item->photo)

                                <img
                                    src="{{ asset('images/'.$item->photo) }}"
                                    width="80"
                                    class="rounded"
                                >

                            @else

                                Tidak ada foto

                            @endif

                        </td>

                        <td>{{ $item->name }}</td>

                        <td>{{ $item->category->name ?? '-' }}</td>

                        <td>{{ $item->stock }}</td>

                        <td>
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </td>

                        <td>{{ $item->unit }}</td>

                        <td>

                            <a href="/items/{{ $item->id }}"
                               class="btn btn-danger btn-sm">
                                Detail
                            </a>

                            <a href="/items/{{ $item->id }}/edit"
                               class="btn btn-danger btn-sm">
                                Edit
                            </a>

                            <button
                                class="btn btn-danger btn-sm"
                                onclick="confirmDelete({{ $item->id }})">
                                Hapus
                            </button>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- POPUP HAPUS -->
<div
    id="confirmBox"
    class="position-fixed top-50 start-50 translate-middle bg-white p-4 shadow rounded"
    style="display:none; z-index:999; width:300px;"
>

    <h5 class="mb-3">Konfirmasi Hapus</h5>

    <p>Yakin ingin menghapus barang ini?</p>

    <form id="deleteForm" method="POST">

        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-danger">
            Ya, Hapus
        </button>

        <button
            type="button"
            class="btn btn-secondary"
            onclick="closeConfirm()">

            Batal

        </button>

    </form>

</div>

<script>

function confirmDelete(id)
{
    document.getElementById('confirmBox').style.display = 'block';

    document.getElementById('deleteForm').action = '/items/' + id;
}

function closeConfirm()
{
    document.getElementById('confirmBox').style.display = 'none';
}

</script>

</body>
</html>