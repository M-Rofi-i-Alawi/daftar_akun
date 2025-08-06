<?php
session_start();

if(!isset($_SESSION['nama'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atlas class</title>
    <link rel="icon" href="atlas.jpg">
</head>
<body>
    <h2>Selamat datang, <?php echo$_SESSION['nama'];?></h2>
    <a href="logout.php">Keluar</a>
</body>
</html>