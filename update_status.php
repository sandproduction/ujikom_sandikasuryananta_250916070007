<?php
// Pastikan koneksi ke database sudah ada
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_sales = $_POST['id_sales'];
    $new_status = $_POST['status'];

    // Lakukan validasi dan sanitasi input di sini untuk keamanan
    // ...

    // Query UPDATE
    $query = "UPDATE sales SET status = '$new_status' WHERE id_sales = '$id_sales'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        // Redirect kembali ke halaman sebelumnya dengan pesan sukses
        header("Location: dashboard.php?menu=transaction");
        exit;
    } else {
        // Redirect dengan pesan error
        header("Location: dashboard.php?menu=transaction");
        exit;
    }
}
?>