<?php
include "koneksi.php";
session_start();

if(isset($_POST['register'])){
    $nama = $_POST['nama'];
    $password = $_POST['password'];
    $email = $_POST['email'];

    $sql = "INSERT INTO login (nama,password,email) VALUES ('$nama','$password','$email')";
    $query = mysqli_query($koneksi,$sql);
    
    if($query){
        echo "<script>alert('Registrasi berhasil');window.locattion='login.php';</script>";
    }else{
        echo "<script>alert('Registrasi gagal, silahkan coba lagi')</script>";
    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login-logout</title>
    <link rel="icon" href="atlas.jpg">
</head>
<body>
    <h1>Form register</h1>

    <form action="" method="POST">
        <label for="nama">Nama: </label><br><br>
        <input type="text" name="nama" required ><br><br>
        
        <label for="password">Password: </label><br><br>
        <input type="password" name="password" required ><br><br>

        <label for="email">Email: </label><br><br>
        <input type="text" name="email" required ><br><br>
        
        <button type="submit" name="register">Register</button><br><br>

        <a href="login.php">Sudah ada akun? silahkan login</a><br><br>
        <a href="dashboard.php">Beranda</a>
    </form>
</body>
</html>