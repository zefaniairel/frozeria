<!DOCTYPE html>
<html>

<head>

    <title>Detail Barang - Frozeria</title>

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

        .detail-card{
            background-color: white;
            border: none;
            border-radius: 25px;
        }

        .info-box{
            background-color: #c1dbe8;
            border-radius: 20px;
            padding: 25px;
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

        .product-image{
            width: 100%;
            border-radius: 20px;
            object-fit: cover;
        }

        .label-title{
            font-weight: bold;
            color: #3e3630;
        }

    </style>

</head>

<body>

<div class="container py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h1 class="fw-bold title-color">
                Detail Barang
            </h1>

            <p class="text-muted">
                Informasi lengkap barang Frozeria
            </p>

        </div>

        <div class="menu-box">

            <a href="/">Dashboard</a>

            <a href="/categories">Kategori</a>

            <a href="/help">Bantuan</a>

        </div>

    </div>

    <!-- CARD -->
    <div class="card detail-card shadow">

        <div class="card-body p-4">

            <div class="row">

                <!-- FOTO -->
                <div class="col-md-4">

                    @if($item->photo)

                        <img
                            src="{{ asset('images/' . $item->photo) }}"
                            class="product-image"
                        >

                    @else

                        <div class="alert alert-secondary">
                            Foto tidak tersedia
                        </div>

                    @endif

                </div>

                <!-- DETAIL -->
                <div class="col-md-8">

                    <div class="info-box">

                        <h2 class="mb-4">
                            {{ $item->name }}
                        </h2>

                        <p>
                            <span class="label-title">Kategori:</span>
                            {{ $item->category->name ?? '-' }}
                        </p>

                        <p>
                            <span class="label-title">Jumlah Stok:</span>
                            {{ $item->stock }}
                        </p>

                        <p>
                            <span class="label-title">Harga Jual:</span>
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </p>

                        <p>
                            <span class="label-title">Harga Beli:</span>
                            Rp {{ number_format($item->purchase_price, 0, ',', '.') }}
                        </p>

                        <p>
                            <span class="label-title">Satuan:</span>
                            {{ $item->unit }}
                        </p>

                        <p>
                            <span class="label-title">Ukuran / Berat:</span>
                            {{ $item->size }}
                        </p>

                        <p>
                            <span class="label-title">Stok Minimum:</span>
                            {{ $item->min_stock }}
                        </p>

                        <p>
                            <span class="label-title">Lokasi Simpan:</span>
                            {{ $item->location }}
                        </p>

                        <p>
                            <span class="label-title">Deskripsi:</span><br>
                            {{ $item->description }}
                        </p>

                        <div class="mt-4">

                            <a
                                href="/items/{{ $item->id }}/edit"
                                class="btn btn-warning"
                            >
                                Edit Barang
                            </a>

                            <form
                                action="/items/{{ $item->id }}"
                                method="POST"
                                style="display:inline;"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    class="btn btn-danger"
                                    onclick="return confirm('Yakin hapus barang ini?')"
                                >
                                    Hapus
                                </button>

                            </form>

                            <a href="/" class="btn btn-main">
                                Kembali
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>