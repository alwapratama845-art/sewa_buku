<?php

session_start();

if(!isset($_SESSION["login"])){
    header("Location: login.php");
    exit;
}

require 'functions.php';

$id = $_GET["id"];

$buku = query("SELECT * FROM buku WHERE id = $id")[0];

if(isset($_POST["submit"])){

    if(ubahBuku($_POST) > 0){

        echo "
        <script>
        alert('Data berhasil diubah');
        document.location.href='buku.php';
        </script>
        ";

    }else{

        echo "
        <script>
        alert('Data gagal diubah');
        document.location.href='buku.php';
        </script>
        ";
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Buku</title>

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
    width:650px;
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
    width:120px;
    border-radius:10px;
    box-shadow:0 3px 10px rgba(0,0,0,.2);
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

<h1>📚 Edit Buku</h1>

<form action="" method="post" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $buku["id"]; ?>">

<input type="hidden" name="coverLama" value="<?= $buku["cover"]; ?>">

<div class="cover">
    <img src="img/<?= $buku["cover"]; ?>">
</div>

<input
type="text"
name="judul"
value="<?= $buku["judul"]; ?>"
required>

<input
type="text"
name="penulis"
value="<?= $buku["penulis"]; ?>"
required>

<input
type="number"
name="tahun"
value="<?= $buku["tahun"]; ?>"
required>

<input
type="number"
name="stok"
value="<?= $buku["stok"]; ?>"
required>

<input
type="file"
name="cover">

<button type="submit" name="submit">
    Simpan Perubahan
</button>

</form>

<a href="buku.php" class="back">
    ← Kembali ke Data Buku
</a>

</div>

</body>
</html>