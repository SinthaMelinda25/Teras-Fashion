<?php

session_save_path(sys_get_temp_dir());
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include '../koneksi.php';

if(!isset($_GET['id'])){
    header("Location: dashboard.php");
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if(isset($_POST['update'])){

    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    // gambar lama
    $gambar_lama = $data['gambar'];

    // cek gambar baru
    if($_FILES['gambar']['name'] != ""){

        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];

        move_uploaded_file($tmp, "../upload/" . $gambar);

    } else {
        $gambar = $gambar_lama;
    }

    mysqli_query($conn,
        "UPDATE produk SET
        nama_produk='$nama_produk',
        harga='$harga',
        deskripsi='$deskripsi',
        gambar='$gambar'
        WHERE id='$id'"
    );

    echo "
    <script>
        alert('Produk berhasil diupdate');
        window.location='dashboard.php';
    </script>
    ";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Koleksi</title>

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

        img{
            width:100%;
            height:200px;
            object-fit:cover;
            border-radius:10px;
            margin-bottom:10px;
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

    <h2>Edit Koleksi</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>Nama Koleksi</label>
        <input type="text" name="nama_produk"
        value="<?= $data['nama_produk']; ?>" required>

        <label>Harga</label>
        <input type="number" name="harga"
        value="<?= $data['harga']; ?>" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="5" required><?= $data['deskripsi']; ?></textarea>

        <label>Gambar Saat Ini</label>
        <img src="../upload/<?= $data['gambar']; ?>">

        <label>Ganti Foto </label>
        <input type="file" name="gambar">

        <button type="submit" name="update">
            Update Koleksi
        </button>

    </form>

</div>

</body>
</html>