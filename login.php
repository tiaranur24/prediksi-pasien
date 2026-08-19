<?php
session_start();
include "koneksi.php";

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = md5($_POST['password']);

    $cek = mysqli_query($conn,"SELECT * FROM users
    WHERE username='$username'
    AND password='$password'");

    if(mysqli_num_rows($cek)>0){

        $data=mysqli_fetch_assoc($cek);

        $_SESSION['login']=true;
        $_SESSION['nama']=$data['nama'];

        header("Location: dashboard.php");
        exit;

    }else{

        echo "<script>alert('Username atau Password Salah');</script>";

    }

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-primary">

<div class="container">

<div class="row justify-content-center mt-5">

<div class="col-md-4">

<div class="card shadow">

<div class="card-header bg-primary text-white text-center">

   <img src="assets/img/logo.png"
     style="width:170px;
            height:170px;
            object-fit:contain;
            margin-bottom:15px;">
    <h3>LOGIN</h3>

</div>

<div class="card-body">

<form method="POST">

<label>Username</label>

<input
type="text"
name="username"
class="form-control"
required>

<br>

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

<br>

<button
name="login"
class="btn btn-primary w-100">

LOGIN

</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>