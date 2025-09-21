<?php
session_start();
include('connection.php');

if(isset($_POST['submit'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 1. Cek di tabel 'petugas'
    $query_petugas = "SELECT * FROM petugas WHERE username='$username' AND password='$password'";
    $login_petugas = mysqli_query($conn, $query_petugas);

    if(mysqli_num_rows($login_petugas) > 0){
        // Login sebagai Petugas berhasil
        $_SESSION['username'] = $username;
        $_SESSION['level'] = 'petugas';
        $_SESSION['id_level'] = 'LVL0002';
        header('location: dashboard.php');
        exit;
      } else {
        // 2. Jika tidak ada di 'petugas', cek di tabel 'manager'
        $query_manager = "SELECT * FROM manager WHERE username='$username' AND password='$password'";
        $login_manager = mysqli_query($conn, $query_manager);
        
        if(mysqli_num_rows($login_manager) > 0){
            // Login sebagai Manager berhasil
            $_SESSION['username'] = $username;
            $_SESSION['level'] = 'manager';
            $_SESSION['id_level'] = 'LVL0001';
            header('location: dashboard.php');
            exit;
        } else {
            // 3. Login gagal
            echo "Username atau password salah.";
        }
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body class="d-flex justify-content-center align-items-center flex-column" style="height: 100vh;">
    <h1>Login</h1>
    <form action="index.php" method="POST" class="shadow p-4 rounded">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" name="username" id="username">
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="exampleInputPassword1">
        </div>
        <button type="submit" name="submit" class="btn btn-success w-100">Login</button>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>