<!DOCTYPE html>
<html>

<head>

    <title>Kategori Frozeria</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background-color: #f8f5f1;
        }

        .menu-box{
            background-color: #3e3630;
            padding: 15px;
            border-radius: 15px;
        }

        .menu-box a{
            color: white;
            text-decoration: none;
            margin-right: 15px;
        }

        .title-color{
            color: #a79a8a;
        }

        .summary-card{
            background-color: #fff0b3;
            border: none;
            border-radius: 20px;
        }

        .filter-box{
            background-color: #c1dbe8;
            padding: 20px;
            border-radius: 20px;
        }

        .table-box{
            background-color: white;
            border-radius: 20px;
            overflow: hidden;
        }

        .btn-main{
            background-color: #3e3630;
            color: white;
            border: none;
        }

        .btn-main:hover{
            background-color: #5a5048;
            color: white;
        }

    </style>

</head>

<body>

<div class="container py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h1 class="fw-bold title-color">
                Daftar Kategori
            </h1>

            <p class="text-muted">
                Manajemen kategori barang Frozeria
            </p>

        </div>

        <div class="menu-box">

            <a href="/">Dashboard</a>

            <a href="/categories">Kategori</a>

            <a href="/help">Bantuan</a>

        </div>

    </div>

    <!-- CARD -->
    <div class="card summary-card shadow mb-4">

        <div class="card-body">

            <h5>Total Kategori</h5>

            <h2>{{ $categories->count() }}</h2>

        </div>

    </div>

    <!-- FILTER -->
    <div class="filter-box shadow mb-4">

        <form method="GET" action="/categories">

            <div class="row">

                <div class="col-md-6">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari kategori..."
                        value="{{ request('search') }}"
                    >

                </div>

                <div class="col-md-6">

                    <button type="submit" class="btn btn-main">
                        Cari
                    </button>

                    <a href="/categories" class="btn btn-secondary">
                        Reset
                    </a>

                    <a href="/categories/create" class="btn btn-success">
                        Tambah Kategori
                    </a>

                </div>

            </div>

        </form>

    </div>

    <!-- TABEL -->
    <div class="card shadow table-box">

        <div class="card-body">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>

                        <th>Nama Kategori</th>
                        <th>Jumlah Barang</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($categories as $category)

                    <tr>

                        <td>
                            {{ $category->name }}
                        </td>

                        <td>
                            {{ $category->items->count() }} barang
                        </td>

                        <td>
                            {{ $category->created_at ? $category->created_at->format('d M Y') : '-' }}
                        </td>

                        <td>

                            <a
                                href="/categories/{{ $category->id }}/edit"
                                class="btn btn-warning btn-sm"
                            >
                                Edit
                            </a>

                            <form
                                action="/categories/{{ $category->id }}"
                                method="POST"
                                style="display:inline;"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin hapus kategori?')"
                                >
                                    Hapus
                                </button>

                            </form>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

    <br>

    <a href="/" class="btn btn-main">
        Kembali ke Dashboard
    </a>

</div>

</body>
</html>