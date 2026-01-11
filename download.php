<?php
include 'koneksi.php';
if(isset($_GET['id']) && isset($_GET['url'])){
    $id = $_GET['id'];
    $url = $_GET['url'];
    // Tambah angka download di database
    mysqli_query($conn, "UPDATE games SET total_download = total_download + 1 WHERE id = '$id'");
    // Lempar user ke link asli (Mediafire/Drive)
    header("Location: " . $url);
}
?>