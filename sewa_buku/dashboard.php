<?php

session_start();

if(!isset($_SESSION["login"])){
    header("Location: login.php");
    exit;
}

if($_SESSION["role"] != "admin"){
    header("Location: index.php");
    exit;
}

require 'functions.php';

$totalBuku = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM buku"));
$totalUser = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users WHERE role='user'"));
$totalPinjam = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM peminjaman"));

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin</title>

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

.sidebar{
    position:fixed;
    top:0;
    left:0;
    width:220px;
    height:100%;
    background:#002b6d;
    padding:20px;
}

.logo{
    color:white;
    font-size:20px;
    font-weight:bold;
    margin-bottom:40px;
}

.sidebar a{
    display:block;
    text-decoration:none;
    color:white;
    padding:12px;
    margin-bottom:10px;
    border-radius:8px;
    transition:.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,.2);
}

.main{
    margin-left:220px;
    padding:20px;
}

.header{
    background:rgba(255,255,255,.35);
    padding:12px;
    text-align:center;
    border-radius:10px;
    color:white;
    font-size:24px;
    font-weight:bold;
    margin-bottom:60px;
}

.cards{
    display:flex;
    justify-content:center;
    gap:30px;
}

.card{
    width:140px;
    height:120px;
    background:white;
    border-radius:12px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    box-shadow:0 5px 15px rgba(0,0,0,.2);
}

.card h3{
    color:#003b8e;
    margin-bottom:10px;
}

.card p{
    font-size:28px;
    font-weight:bold;
}

.statistik{
    width:500px;
    height:60px;
    background:white;
    border-radius:12px;
    margin:60px auto;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:18px;
    font-weight:bold;
    box-shadow:0 5px 15px rgba(0,0,0,.2);
}

.welcome{
    text-align:center;
    color:white;
    margin-top:-35px;
    margin-bottom:35px;
    font-size:16px;
}

</style>

</head>
<body>

<div class="sidebar">

    <div class="logo">
        📚 Pustaka AWF
    </div>

    <a href="dashboard.php">Dashboard</a>

    <a href="buku.php">Data Buku</a>

    <a href="data_peminjaman.php">Peminjaman</a>

    <a href="logout.php">Logout</a>

</div>

<div class="main">

    <div class="header">
        Dashboard Admin
    </div>

    <div class="welcome">
        Selamat Datang, <b><?= $_SESSION["nama"]; ?></b>
    </div>

    <div class="cards">

        <div class="card">
            <h3>Buku</h3>
            <p><?= $totalBuku; ?></p>
        </div>

        <div class="card">
            <h3>User</h3>
            <p><?= $totalUser; ?></p>
        </div>

        <div class="card">
            <h3>Pinjam</h3>
            <p><?= $totalPinjam; ?></p>
        </div>

    </div>

    <div class="statistik">
        Statistik Peminjaman
    </div>

</div>

</body>
</html>