<?php

require 'functions.php';

if(isset($_POST["register"])){

    if(registrasi($_POST) > 0){

        echo "
        <script>
            alert('Registrasi Berhasil!');
            document.location.href='login.php';
        </script>
        ";

    }else{
        echo mysqli_error($conn);
    }

}

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>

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
    width:850px;
    height:500px;
    background:rgba(255,255,255,.15);
    backdrop-filter:blur(5px);
    border-radius:10px;
    overflow:hidden;
    display:flex;
    box-shadow:0 5px 20px rgba(0,0,0,.2);
}

.left{
    width:40%;
    padding:30px;
    color:white;
}

.left h2{
    margin-bottom:20px;
    font-size:30px;
}

.left p{
    line-height:24px;
}

.right{
    width:60%;
    padding:35px;
}

.right h1{
    text-align:center;
    color:white;
    margin-bottom:30px;
}

input{
    width:100%;
    padding:12px;
    border:none;
    border-radius:6px;
    margin-bottom:15px;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:6px;
    background:white;
    color:#003b8e;
    font-weight:bold;
    cursor:pointer;
}

button:hover{
    background:#e9ecef;
}

.login{
    text-align:center;
    margin-top:20px;
    color:white;
}

.login a{
    color:white;
    text-decoration:none;
    font-weight:bold;
}

</style>

</head>
<body>

<div class="container">

    <div class="left">

        <h2>📚 Pustaka AWF</h2>

        <p>
            Buat akun baru untuk mengakses layanan perpustakaan
            digital, melihat koleksi buku, dan melakukan
            peminjaman secara online dengan mudah.
        </p>

    </div>

    <div class="right">

        <h1>REGISTER</h1>

        <form action="" method="post">

            <input
                type="text"
                name="nama"
                placeholder="Nama Lengkap"
                required
            >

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

            <input
                type="password"
                name="password2"
                placeholder="Konfirmasi Password"
                required
            >

            <button type="submit" name="register">
                Register
            </button>

        </form>

        <div class="login">
            Sudah punya akun?
            <a href="login.php">Login</a>
        </div>

    </div>

</div>

</body>
</html>