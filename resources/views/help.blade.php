<!DOCTYPE html>
<html>

<head>

    <title>Bantuan - Frozeria</title>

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

        .help-card{
            background-color: white;
            border: none;
            border-radius: 20px;
        }

        .section-title{
            color: #3e3630;
        }

        .info-box{
            background-color: #fff0b3;
            border-radius: 20px;
            padding: 20px;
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
                Bantuan Frozeria
            </h1>

            <p class="text-muted">
                Panduan penggunaan aplikasi stok barang
            </p>

        </div>

        <div class="menu-box">

            <a href="/">Dashboard</a>

            <a href="/categories">Kategori</a>

            <a href="/help">Bantuan</a>

        </div>

    </div>

    <!-- ISI -->
    <div class="card help-card shadow">

        <div class="card-body p-4">

            <h3 class="section-title">
                1. Cara Menambahkan Barang
            </h3>

            <ol>

                <li>Klik menu <b>Tambah Barang</b></li>

                <li>Isi data barang dengan lengkap</li>

                <li>Pilih kategori barang</li>

                <li>Masukkan jumlah stok</li>

                <li>Upload foto barang (opsional)</li>

                <li>Klik tombol <b>Simpan Barang</b></li>

            </ol>

            <hr>

            <h3 class="section-title">
                2. Cara Update Stok Barang
            </h3>

            <ol>

                <li>Buka halaman Dashboard</li>

                <li>Cari barang yang ingin diubah</li>

                <li>Klik tombol <b>Edit</b></li>

                <li>Ubah jumlah stok</li>

                <li>Klik tombol <b>Update Barang</b></li>

            </ol>

            <hr>

            <h3 class="section-title">
                3. Cara Mengelola Kategori
            </h3>

            <ol>

                <li>Buka menu <b>Kategori</b></li>

                <li>Tambah kategori baru</li>

                <li>Edit kategori jika diperlukan</li>

                <li>Hapus kategori yang tidak digunakan</li>

            </ol>

            <hr>

            <h3 class="section-title">
                4. Penjelasan Satuan Barang
            </h3>

            <ul>

                <li>pcs → satuan per buah</li>

                <li>pack → satuan per pack</li>

                <li>box → satuan per kotak</li>

                <li>kg → satuan kilogram</li>

            </ul>

            <hr>

            <div class="info-box">

                <h3 class="section-title">
                    5. Informasi Mahasiswa
                </h3>

                <p>

                    <b>Nama:</b> Zefania <br>

                    <b>NIM:</b> 2241760117 <br>

                    <b>Kelas:</b> 4C <br>

                    <b>Alamat: </b> Songgokerto <br>

                    <b> No. Telepon: </b> 081216103543 <br>

                    <b> Email: </b> zefaniairel@gmail.com <br>

                </p>

            </div>

            <br>

            <a href="/" class="btn btn-main">
                Kembali
            </a>

        </div>

    </div>

</div>

</body>
</html>