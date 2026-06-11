<?php

session_save_path(sys_get_temp_dir());
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include '../koneksi.php';

if(isset($_POST['simpan'])){

    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "../upload/" . $gambar
    );

    mysqli_query(
        $conn,
        "INSERT INTO produk
        (nama_produk, harga, deskripsi, gambar)
        VALUES
        ('$nama_produk', '$harga', '$deskripsi', '$gambar')"
    );

    echo "
    <script>
        alert('Produk berhasil ditambahkan');
        window.location='dashboard.php';
    </script>
    ";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            background:#f5f5f5;
        }

        .container{
            width:500px;
            margin:50px auto;
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0 0 15px rgba(0,0,0,0.1);
        }

        h2{
            text-align:center;
            margin-bottom:20px;
            color:#6b3f2a;
        }

        label{
            font-weight:bold;
        }

        input,
        textarea{
            width:100%;
            padding:10px;
            margin-top:5px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:5px;
        }

        button{
            width:100%;
            padding:12px;
            border:none;
            background:#6b3f2a;
            color:white;
            border-radius:5px;
            cursor:pointer;
        }

        button:hover{
            background:#8b5a3c;
        }

    </style>

</head>
<body>

<div class="container">

    <h2>Tambah Koleksi</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>Nama Produk</label>
        <input type="text" name="nama_produk" required>

        <label>Harga</label>
        <input type="number" name="harga" required>

        <label>Deskripsi</label>
        <textarea type="text" name="deskripsi" rows="5" required></textarea>

        <label>Foto Produk</label>
        <input type="file" name="gambar" required>

        <button type="submit" name="simpan">
            Simpan Produk
        </button>

    </form>

</div>

</body>
</html>