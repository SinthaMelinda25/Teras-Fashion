<?php

session_save_path(sys_get_temp_dir());
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include '../koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM produk");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            background:#f5f5f5;
            padding:40px;
        }

        .container{
            max-width:1000px;
            margin:auto;
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0 0 15px rgba(0,0,0,0.1);
        }

        h1{
            text-align:center;
            color:#6b3f2a;
            margin-bottom:20px;
        }

        .menu{
            display:flex;
            justify-content:space-between;
            margin-bottom:20px;
        }

        .btn{
            background:#6b3f2a;
            color:white;
            padding:10px 15px;
            text-decoration:none;
            border-radius:5px;
        }

        .btn:hover{
            background:#8b5a3c;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#6b3f2a;
            color:white;
            padding:12px;
        }

        td{
            padding:12px;
            text-align:center;
            border-bottom:1px solid #ddd;
        }

        tr:hover{
            background:#f9f9f9;
        }

        .aksi a{
            text-decoration:none;
            margin:0 5px;
            color:#6b3f2a;
            font-weight:bold;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Teras Fashion</h1>

    <div class="menu">
        <a href="tambah.php" class="btn">+ Tambah Produk</a>
        <a href="logout.php" class="btn">Logout</a>
    </div>

    <table>

        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Nama Produk</th>
            <th>Deskripsi</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        while($row = mysqli_fetch_assoc($data)){
        ?>

        <tr>

            <td><?= $no++; ?></td>

            <td><?= $row['gambar']; ?></td>

            <td><?= $row['nama_produk']; ?></td>

            <td><?= $row['deskripsi']; ?></td>

            <td>Rp<?= number_format($row['harga']); ?></td>

            <td class="aksi">
                <a href="edit.php?id=<?= $row['id']; ?>">Edit</a>
                <a href="hapus.php?id=<?= $row['id']; ?>">Hapus</a>
            </td>

        </tr>

        <?php } ?>

    </table>
    
    
    

</div>

</body>
</html>