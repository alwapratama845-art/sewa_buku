<?php

session_start();

if(!isset($_SESSION["login"])){
    header("Location: login.php");
    exit;
}

require 'functions.php';

$id = $_GET["id"];

$buku = query("SELECT * FROM buku WHERE id='$id'")[0];

if(isset($_POST["pinjam"])){

    $user_id = $_SESSION["id"];

    $tanggal_pinjam = date("Y-m-d");

    $lama = $_POST["lama"];

    $tanggal_kembali =
    date(
    "Y-m-d",
    strtotime("+$lama days")
    );

    mysqli_query($conn,"
    INSERT INTO peminjaman
    VALUES
    (
    '',
    '$user_id',
    '$id',
    '$tanggal_pinjam',
    '$tanggal_kembali',
    NULL,
    0,
    'dipinjam'
    )
    ");

    mysqli_query($conn,"
    UPDATE buku
    SET stok = stok - 1
    WHERE id='$id'
    ");

    echo "
    <script>
    alert('Buku berhasil dipinjam');
    document.location.href='riwayat.php';
    </script>
    ";
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pinjam Buku</title>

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
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

.container{
    width:500px;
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

.cover{
    text-align:center;
    margin-bottom:20px;
}

.cover img{
    width:150px;
    border-radius:10px;
    box-shadow:0 3px 10px rgba(0,0,0,.2);
}

.info{
    color:white;
    margin-bottom:20px;
    line-height:30px;
    font-size:16px;
}

label{
    color:white;
    display:block;
    margin-bottom:10px;
}

input{
    width:100%;
    padding:12px;
    border:none;
    border-radius:6px;
    margin-bottom:20px;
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

<h1>📚 Pinjam Buku</h1>

<div class="cover">
    <img src="img/<?= $buku["cover"]; ?>">
</div>

<div class="info">
    <p><b>Judul :</b> <?= $buku["judul"]; ?></p>
    <p><b>Penulis :</b> <?= $buku["penulis"]; ?></p>
    <p><b>Stok :</b> <?= $buku["stok"]; ?></p>
</div>

<form method="post">

<label>Lama Pinjam (Hari)</label>

<input
type="number"
name="lama"
required
min="1"
placeholder="Masukkan jumlah hari">

<button
type="submit"
name="pinjam">
Pinjam Buku
</button>

</form>

<a href="index.php" class="back">
← Kembali ke Daftar Buku
</a>

</div>

</body>
</html>