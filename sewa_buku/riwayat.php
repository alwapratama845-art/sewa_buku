<?php

session_start();

if(!isset($_SESSION["login"])){
    header("Location: login.php");
    exit;
}

require 'functions.php';

$user = $_SESSION["id"];

$data = query("
SELECT
peminjaman.*,
buku.judul
FROM peminjaman
JOIN buku
ON peminjaman.buku_id = buku.id
WHERE user_id='$user'
ORDER BY peminjaman.id DESC
");

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Peminjaman</title>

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
    border-radius:6px;
    font-weight:bold;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,.2);
}

th{
    background:#002b6d;
    color:white;
    padding:15px;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f5f5f5;
}

.status-pinjam{
    background:#ffc107;
    color:black;
    padding:6px 12px;
    border-radius:20px;
    font-weight:bold;
}

.status-kembali{
    background:#28a745;
    color:white;
    padding:6px 12px;
    border-radius:20px;
    font-weight:bold;
}

.denda{
    font-weight:bold;
    color:#dc3545;
}

</style>

</head>
<body>

<div class="container">

<h1>📖 Riwayat Peminjaman</h1>

<div class="menu">
    <a href="index.php">← Kembali</a>
</div>

<table>

<tr>
    <th>Judul Buku</th>
    <th>Tanggal Pinjam</th>
    <th>Tanggal Kembali</th>
    <th>Status</th>
    <th>Denda</th>
</tr>

<?php foreach($data as $d) : ?>

<tr>

<td><?= $d["judul"]; ?></td>

<td><?= $d["tanggal_pinjam"]; ?></td>

<td><?= $d["tanggal_kembali"]; ?></td>

<td>

<?php if($d["status"] == "dipinjam") : ?>

<span class="status-pinjam">
    Dipinjam
</span>

<?php else : ?>

<span class="status-kembali">
    Dikembalikan
</span>

<?php endif; ?>

</td>

<td class="denda">
    Rp <?= number_format($d["denda"]); ?>
</td>

</tr>

<?php endforeach; ?>

</table>

</div>

</body>
</html>