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
<title>Data Buku</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    min-height:100vh;
    background:linear-gradient(135deg,#003b8e,#0b63d1,#8cb6ff);
    padding:30px;
}

.container{
    width:95%;
    margin:auto;
}

h1{
    text-align:center;
    color:white;
    margin-bottom:25px;
}

.menu{
    margin-bottom:20px;
}

.menu a{
    text-decoration:none;
    background:white;
    color:#003b8e;
    padding:10px 15px;
    border-radius:5px;
    margin-right:10px;
    font-weight:bold;
}

.menu a:hover{
    background:#e9ecef;
}

table{
    width:100%;
    border-collapse:collapse;
    background:rgba(255,255,255,0.95);
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

th{
    background:#003b8e;
    color:white;
    padding:15px;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f8f9fa;
}

img{
    border-radius:8px;
}

.edit{
    background:#28a745;
    color:white;
    text-decoration:none;
    padding:8px 12px;
    border-radius:5px;
    font-weight:bold;
    display:inline-block;
}

.edit:hover{
    background:#218838;
}

.hapus{
    background:#dc3545;
    color:white;
    text-decoration:none;
    padding:8px 12px;
    border-radius:5px;
    font-weight:bold;
    display:inline-block;
}

.hapus:hover{
    background:#c82333;
}

</style>

</head>
<body>

<div class="container">

<h1>📚 Data Buku</h1>

<div class="menu">
    <a href="dashboard.php">Dashboard</a>
    <a href="tambah.php">Tambah Buku</a>
    <a href="logout.php">Logout</a>
</div>

<table>

<tr>
    <th>No</th>
    <th>Cover</th>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Tahun</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php $i = 1; ?>

<?php foreach($buku as $row) : ?>

<tr>

<td><?= $i++; ?></td>

<td>
    <img src="img/<?= $row['cover']; ?>" width="80">
</td>

<td><?= $row['judul']; ?></td>

<td><?= $row['penulis']; ?></td>

<td><?= $row['tahun']; ?></td>

<td><?= $row['stok']; ?></td>

<td>

    <a class="edit"
       href="edit.php?id=<?= $row['id']; ?>">
       Edit
    </a>

    <a class="hapus"
       href="hapus.php?id=<?= $row['id']; ?>"
       onclick="return confirm('Yakin ingin menghapus buku ini?')">
       Hapus
    </a>

</td>

</tr>

<?php endforeach; ?>

</table>

</div>

</body>
</html>