<?php
session_save_path(sys_get_temp_dir());
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include '../koneksi.php';

if(isset($_POST['update'])){

    $id = $_POST['id'];
    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    // ambil gambar lama
    $ambil = mysqli_query($conn, "SELECT gambar FROM produk WHERE id='$id'");
    $data = mysqli_fetch_assoc($ambil);
    $gambar_lama = $data['gambar'];

    // cek upload gambar baru
    if($_FILES['gambar']['name'] != ""){

        $gambar_baru = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];

        move_uploaded_file($tmp, "../upload/" . $gambar_baru);

    } else {
        $gambar_baru = $gambar_lama;
    }

    mysqli_query($conn, "
        UPDATE produk SET
        nama_produk='$nama_produk',
        harga='$harga',
        deskripsi='$deskripsi',
        gambar='$gambar_baru'
        WHERE id='$id'
    ");

    echo "
    <script>
        alert('Produk berhasil diupdate');
        window.location='dashboard.php';
    </script>
    ";
}
?>