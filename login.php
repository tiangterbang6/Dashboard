<?php
include "koneksi.php";
session_start();

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // Menggunakan MD5 sesuai standar tugas sekolah biasanya

    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $_SESSION['user'] = mysqli_fetch_array($query);
        echo "<script>alert('Selamat Datang!'); location.href='index.php';</script>";
    } else {
        echo "<script>alert('Username/Password Salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login E-Perpus</title>
    <link href="css/styles.css" rel="stylesheet" /> </head>
<body class="bg-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Login E-Perpus</h3></div>
                    <div class="card-body">
                        <form method="post">
                            <div class="form-floating mb-3">
                                <input class="form-control" name="username" type="text" placeholder="Username" required />
                                <label>Username</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" name="password" type="password" placeholder="Password" required />
                                <label>Password</label>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>