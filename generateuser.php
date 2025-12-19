<?php
require_once 'koneksi.php';

$username ="comel";
$password = password_hash("saya", PASSWORD_DEFAULT);

$query = "
            INSERT INTO users (username, email, password)
            VALUES ('$username', '$password')
        ";

if(mysqli_query($conn, $query)){
    echo "akun berhasilterbuat!";
} else{
    echo "gagal membuat akun: ". mysqli_error($conn);
}

?>