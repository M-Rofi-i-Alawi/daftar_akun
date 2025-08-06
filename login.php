    <?php
    include "koneksi.php";
    session_start();

    if(isset($_POST['login'])){
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        $sql = mysqli_query($koneksi, "SELECT * FROM login WHERE nama='$nama'  AND password='$password' AND email='$email'");
        $cek = mysqli_num_rows($sql);

        if($cek> 0){
            $_SESSION['nama']=$nama;
            header("Location: dashboard.php");
        }else{
            echo "<script>alert('nama atau password salah');</script>";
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
        <h1>Selamat datang di website atlas class</h1>

        <form action="" method="POST">
            <label for="nama">Nama: </label><br><br>
            <input type="text" name="nama" required ><br><br>
            
            <label for="password">Password: </label><br><br>
            <input type="password" name="password" required ><br><br>

            <label for="email">Email: </label><br><br>
            <input type="text" name="email" required ><br><br>

            <button type="submit" name="login">login</button><br><br>

            <a href="register.php">Register</a><br><br>
            <a href="dashboard.php">Beranda</a>
        </form>
    </body>
    </html>