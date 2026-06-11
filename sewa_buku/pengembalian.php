<?php

session_start();

if(!isset($_SESSION["login"])){
    header("Location: login.php");
    exit;
}

require 'functions.php';

$id = $_GET["id"];

$data = query("
SELECT *
FROM peminjaman
WHERE id='$id'
")[0];

$tanggalKembali = $data["tanggal_kembali"];
$tanggalHariIni = date("Y-m-d");

$denda = 0;

if(strtotime($tanggalHariIni) > strtotime($tanggalKembali)){

    $hariTerlambat =
    (strtotime($tanggalHariIni)
    -
    strtotime($tanggalKembali))
    / 86400;

    $denda = $hariTerlambat * 5000;
}

if(isset($_POST["kembalikan"])){

    mysqli_query($conn,"
    UPDATE peminjaman
    SET
    tanggal_pengembalian='$tanggalHariIni',
    denda='$denda',
    status='dikembalikan'
    WHERE id='$id'
    ");

    mysqli_query($conn,"
    UPDATE buku
    SET stok = stok + 1
    WHERE id='".$data["buku_id"]."'
    ");

    echo "
    <script>
    alert('Buku berhasil dikembalikan');
    document.location.href='data_peminjaman.php';
    </script>
    ";
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pengembalian Buku</title>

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
    width:600px;
    background:rgba(255,255,255,.15);
    backdrop-filter:blur(5px);
    border-radius:12px;
    padding:30px;
    box-shadow:0 5px 15px rgba(0,0,0,.2);
}

h1{
    text-align:center;
    color:white;
    margin-bottom:25px;
}

.info{
    background:white;
    border-radius:10px;
    padding:20px;
    margin-bottom:20px;
}

.info p{
    margin-bottom:15px;
    font-size:16px;
}

.denda{
    color:#dc3545;
    font-weight:bold;
    font-size:20px;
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
    font-size:16px;
}

button:hover{
    background:#e9ecef;
}

.back{
    display:block;
    text-align:center;
    margin-top:15px;
    color:white;
    text-decoration:none;
    font-weight:bold;
}

</style>

</head>
<body>

<div class="container">

<h1>📚 Konfirmasi Pengembalian</h1>

<div class="info">

    <p>
        <b>Tanggal Kembali :</b>
        <?= $tanggalKembali; ?>
    </p>

    <p>
        <b>Tanggal Pengembalian :</b>
        <?= $tanggalHariIni; ?>
    </p>

    <p class="denda">
        Denda : Rp <?= number_format($denda); ?>
    </p>

</div>

<form method="post">

    <button
    type="submit"
    name="kembalikan">
        Konfirmasi Pengembalian
    </button>

</form>

<a href="data_peminjaman.php" class="back">
    ← Kembali ke Data Peminjaman
</a>

</div>

</body>
</html>