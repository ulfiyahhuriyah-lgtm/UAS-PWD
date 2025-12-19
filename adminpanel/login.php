<?php
session_start();
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>

    <!-- FONT Poppins -->
  <link rel="stylesheet" href="../css/login.css">

</head>
<body>
    <div class="login-box">
        <h2>LOGIN (●'◡'●) </h2>

        <?php
        if(isset($_POST['login'])){;
            $input = $_POST['username'];
            $password = $_POST['password'];

            //cek username atau email
            if(filter_var($input, FILTER_VALIDATE_EMAIL)){
                $query = "SELECT *FROM users WHERE email ='$input'";
            }
            else{
                $query = "SELECT *FROM users WHERE username ='$input'";
            }
            $result = mysqli_query($conn, $query);

            if(mysqli_num_rows($result) >0){
                $row = mysqli_fetch_assoc($result);
                if(password_verify($password, $row['password'])) {

                    //simpan session
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
                    $_SESSION['username'] = $row['username'];

                    // arahan ke dashboard admin
                    header("Location: dashboard.php");
                    exit();
                } else{
                    echo "<p style='color:red'>password salah</p>";
                }

                }
                else{
                    echo "<p style='color:red'>username tidak ditemukan</p>";
                }
            }
        ?>

        <form method="post" action="">
            <input type="text" name="username" placeholder="masukkan username/password" required>

            <label>password</label>
            <input type="password" name="password" required>

            <button type="submit" name="login">login</button>
        </form>
    </div>
</body>
</html>
