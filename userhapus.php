<?php
include_once("koneksi.php");

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);

    $query = "DELETE FROM account WHERE id = '$id'";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>alert('User berhasil dihapus'); window.location.href='manajemenuser.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus user'); window.location.href='manajemenuser.php';</script>";
    }
} else {
    header("Location: manajemenuser.php");
    exit();
}
