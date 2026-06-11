<?php

session_start();
require 'functions.php';

if(isset($_POST["login"])){

    $email = $_POST["email"];
    $password = $_POST["password"];

    $result = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($result) === 1){

        $row = mysqli_fetch_assoc($result);

        if(password_verify($password,$row["password"])){

            $_SESSION["login"] = true;
            $_SESSION["id"] = $row["id"];
            $_SESSION["nama"] = $row["nama"];
            $_SESSION["role"] = $row["role"];

            if($row["role"] == "admin"){
                header("Location: dashboard.php");
            }else{
                header("Location: index.php");
            }

            exit;
        }
    }

    $error = true;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#003b8e,#0b63d1,#8cb6ff);
}

.container{
    width:800px;
    height:420px;
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(5px);
    display:flex;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,.2);
}

.left{
    width:40%;
    padding:30px;
    color:white;
}

.left img{
    width:100px;
    margin-bottom:20px;
}

.left h2{
    margin-bottom:15px;
}

.left p{
    font-size:14px;
    line-height:22px;
}

.right{
    width:60%;
    padding:40px;
}

.right h1{
    text-align:center;
    margin-bottom:40px;
    color:white;
}

input{
    width:100%;
    padding:12px;
    border:none;
    margin-bottom:20px;
    border-radius:5px;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:5px;
    background:white;
    color:#003b8e;
    font-weight:bold;
    cursor:pointer;
}

button:hover{
    background:#e9ecef;
}

.error{
    text-align:center;
    color:#ffdddd;
    margin-bottom:15px;
}

.register{
    text-align:center;
    margin-top:20px;
    color:white;
}

.register a{
    color:white;
    font-weight:bold;
    text-decoration:none;
}

</style>

</head>
<body>

<div class="container">

    <div class="left">


        <h2>Pustaka AWF</h2>

        <p>
            Pustaka AWF merupakan sistem perpustakaan digital
            yang memudahkan pengguna dalam mengelola dan
            meminjam buku secara online.
        </p>

    </div>

    <div class="right">

        <h1>LOGIN</h1>

        <?php if(isset($error)) : ?>
            <p class="error">Email atau Password Salah!</p>
        <?php endif; ?>

        <form action="" method="post">

            <input
                type="email"
                name="email"
                placeholder="Email"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Password"
                required
            >

            <button type="submit" name="login">
                Login
            </button>

        </form>

        <div class="register">
            Belum punya akun?
            <a href="register.php">Register</a>
        </div>

    </div>

</div>

</body>
</html>