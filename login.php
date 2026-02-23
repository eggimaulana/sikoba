<?php
session_start();
include "koneksi.php";

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query($conn,"SELECT * FROM users 
WHERE email='$email' AND password='$password'");

$cek = mysqli_num_rows($query);

if($cek > 0){

    $_SESSION['status'] = "login";

    header("Location: dashboard.php");
    exit();

}else{

    echo "<script>
    alert('Login Gagal');
    window.location='index.php';
    </script>";

}
?>