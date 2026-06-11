<?php

session_start();

if(!isset($_SESSION["login"])){
    header("Location: login.php");
    exit;
}

require 'functions.php';

$buku = query("SELECT * FROM buku");

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Buku</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    min-height:100vh;
    background:linear-gradient(135deg,#003b8e,#0b63d1,#8cb6ff);
}

.header{
    background:rgba(255,255,255,.25);
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:white;
}

.header h1{
    font-size:28px;
}

.menu a{
    text-decoration:none;
    background:white;
    color:#003b8e;
    padding:10px 15px;
    border-radius:6px;
    margin-left:10px;
    font-weight:bold;
}

.container{
    width:95%;
    margin:30px auto;
}

.welcome{
    color:white;
    margin-bottom:25px;
    font-size:18px;
}

.buku-container{
    display:flex;
    flex-wrap:wrap;
    gap:25px;
    justify-content:center;
}

.card{
    width:250px;
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,.2);
}

.card img{
    width:100%;
    height:300px;
    object-fit:cover;
}

.card-body{
    padding:15px;
}

.card-body h3{
    color:#003b8e;
    margin-bottom:10px;
}

.card-body p{
    margin-bottom:8px;
    color:#444;
}

.btn{
    display:block;
    text-align:center;
    text-decoration:none;
    background:#003b8e;
    color:white;
    padding:10px;
    border-radius:6px;
    margin-top:15px;
    font-weight:bold;
}

.btn:hover{
    background:#002b6d;
}

</style>

</head>
<body>

<div class="header">

    <h1>📚 Pustaka AWF</h1>

    <div class="menu">
        <a href="riwayat.php">Riwayat</a>
        <a href="logout.php">Logout</a>
    </div>

</div>

<div class="container">

    <div class="welcome">
        Selamat Datang, <b><?= $_SESSION["nama"]; ?></b>
    </div>

    <div class="buku-container">

        <?php foreach($buku as $row) : ?>

        <div class="card">

            <img src="img/<?= $row["cover"]; ?>">

            <div class="card-body">

                <h3><?= $row["judul"]; ?></h3>

                <p><b>Penulis:</b> <?= $row["penulis"]; ?></p>

                <p><b>Tahun:</b> <?= $row["tahun"]; ?></p>

                <p><b>Stok:</b> <?= $row["stok"]; ?></p>

                <a class="btn" href="pinjam.php?id=<?= $row["id"]; ?>">
                    Pinjam Buku
                </a>

            </div>

        </div>

        <?php endforeach; ?>

    </div>

</div>

</body>
</html>