<!DOCTYPE html>
<html>

<head>

    <title>Edit Barang - Frozeria</title>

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

        .form-card{
            background-color: white;
            border: none;
            border-radius: 20px;
        }

        .section-box{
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

        .preview-image{
            width: 150px;
            border-radius: 15px;
            margin-bottom: 15px;
        }

    </style>

</head>

<body>

<div class="container py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h1 class="fw-bold title-color">
                Edit Barang
            </h1>

            <p class="text-muted">
                Ubah data barang Frozeria
            </p>

        </div>

        <div class="menu-box">

            <a href="/">Dashboard</a>

            <a href="/categories">Kategori</a>

            <a href="/help">Bantuan</a>

        </div>

    </div>

    <!-- FORM -->
    <div class="card form-card shadow">

        <div class="card-body p-4">

            <form
                action="/items/{{ $item->id }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf
                @method('PUT')

                <div class="section-box">

                    <!-- FOTO -->
                    <div class="mb-3">

                        <label class="form-label">
                            Foto Barang
                        </label>

                        <br>

                        @if($item->photo)

                            <img
                                src="{{ asset('images/'.$item->photo) }}"
                                class="preview-image"
                            >

                        @endif

                        <input
                            type="file"
                            name="photo"
                            class="form-control"
                        >

                    </div>

                    <!-- NAMA -->
                    <div class="mb-3">

                        <label class="form-label">
                            Nama Barang
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ $item->name }}"
                        >

                    </div>

                    <!-- KATEGORI -->
                    <div class="mb-3">

                        <label class="form-label">
                            Kategori
                        </label>

                        <select
                            name="category_id"
                            class="form-select"
                        >

                            @foreach($categories as $cat)

                                <option
                                    value="{{ $cat->id }}"
                                    {{ $item->category_id == $cat->id ? 'selected' : '' }}
                                >

                                    {{ $cat->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- STOK -->
                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Jumlah Stok
                            </label>

                            <input
                                type="number"
                                name="stock"
                                class="form-control"
                                value="{{ $item->stock }}"
                            >

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Stok Minimum
                            </label>

                            <input
                                type="number"
                                name="min_stock"
                                class="form-control"
                                value="{{ $item->min_stock }}"
                            >

                        </div>

                    </div>

                    <!-- HARGA -->
                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Harga Jual
                            </label>

                            <input
                                type="number"
                                name="price"
                                class="form-control"
                                value="{{ $item->price }}"
                            >

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Harga Beli
                            </label>

                            <input
                                type="number"
                                name="purchase_price"
                                class="form-control"
                                value="{{ $item->purchase_price }}"
                            >

                        </div>

                    </div>

                    <!-- SATUAN -->
                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Satuan
                            </label>

                            <input
                                type="text"
                                name="unit"
                                class="form-control"
                                value="{{ $item->unit }}"
                            >

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Ukuran / Berat
                            </label>

                            <input
                                type="text"
                                name="size"
                                class="form-control"
                                value="{{ $item->size }}"
                            >

                        </div>

                    </div>

                    <!-- LOKASI -->
                    <div class="mb-3">

                        <label class="form-label">
                            Lokasi Simpan
                        </label>

                        <input
                            type="text"
                            name="location"
                            class="form-control"
                            value="{{ $item->location }}"
                        >

                    </div>

                    <!-- DESKRIPSI -->
                    <div class="mb-3">

                        <label class="form-label">
                            Deskripsi
                        </label>

                        <textarea
                            name="description"
                            class="form-control"
                            rows="4"
                        >{{ $item->description }}</textarea>

                    </div>

                    <!-- BUTTON -->
                    <div class="mt-4">

                        <a
                            href="/"
                            class="btn btn-secondary"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="btn btn-main"
                        >
                            Update Barang
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>