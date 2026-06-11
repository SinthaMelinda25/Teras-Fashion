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

// ambil data biar bisa ditampilkan
$query = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if(!$data){
    echo "Data tidak ditemukan!";
    exit;
}

// kalau tombol hapus ditekan
if(isset($_POST['hapus'])){

    // hapus gambar juga (opsional tapi bagus)
    unlink("../upload/" . $data['gambar']);

    mysqli_query($conn, "DELETE FROM produk WHERE id='$id'");

    echo "
    <script>
        alert('Apakah admin yakin ingin menghapusnya?');
        window.location='dashboard.php';
    </script>
    ";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Hapus Produk</title>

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
            margin:60px auto;
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0 0 15px rgba(0,0,0,0.1);
            text-align:center;
        }

        h2{
            color:#6b3f2a;
            margin-bottom:20px;
        }

        img{
            width:100%;
            height:200px;
            object-fit:cover;
            border-radius:10px;
            margin-bottom:15px;
        }

        p{
            margin-bottom:10px;
        }

        .btn-hapus{
            width:100%;
            padding:12px;
            border:none;
            background:red;
            color:white;
            border-radius:5px;
            cursor:pointer;
            margin-top:10px;
        }

        .btn-hapus:hover{
            background:darkred;
        }

        .btn-batal{
            display:block;
            margin-top:10px;
            text-decoration:none;
            color:#333;
        }

    </style>

</head>
<body>

<div class="container">

    <h2>Hapus Koleksi</h2>

    <img src="../upload/<?= $data['gambar']; ?>">

    <p><b><?= $data['nama_produk']; ?></b></p>
    <p>Rp<?= number_format($data['harga']); ?></p>
    <p><?= $data['deskripsi']; ?></p>

    <form method="POST">

        <button class="btn-hapus" type="submit" name="hapus">
            Hapus Koleksi
        </button>

    </form>

    <a class="btn-batal" href="dashboard.php">Batal</a>
    

</div>

</body>
</html>