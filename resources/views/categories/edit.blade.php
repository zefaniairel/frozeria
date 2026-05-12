<!DOCTYPE html>
<html>

<head>

    <title>Edit Kategori - Frozeria</title>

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

    </style>

</head>

<body>

<div class="container py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h1 class="fw-bold title-color">
                Edit Kategori
            </h1>

            <p class="text-muted">
                Ubah data kategori barang Frozeria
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

            <form action="/categories/{{ $category->id }}" method="POST">

                @csrf
                @method('PUT')

                <div class="section-box">

                    <!-- NAMA -->
                    <div class="mb-3">

                        <label class="form-label">
                            Nama Kategori
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ $category->name }}"
                            required
                        >

                    </div>

                    <!-- DESKRIPSI -->
                    <div class="mb-3">

                        <label class="form-label">
                            Deskripsi (Opsional)
                        </label>

                        <textarea
                            name="description"
                            class="form-control"
                            rows="4"
                        >{{ $category->description }}</textarea>

                    </div>

                    <!-- BUTTON -->
                    <div class="mt-4">

                        <a
                            href="/categories"
                            class="btn btn-secondary"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="btn btn-main"
                        >
                            Update Kategori
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>