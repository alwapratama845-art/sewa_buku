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

if(isset($_POST["submit"])){

   if(tambahBuku($_POST) > 0)

        echo "
        <script>
            alert('Data berhasil ditambahkan!');
            document.location.href='buku.php';
        </script>
        ";

    }else{

        echo "
        <script>
            alert('Data gagal ditambahkan!');
        </script>
        ";

    }



?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Buku</title>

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
}

.container{
    width:600px;
    background:rgba(255,255,255,.15);
    backdrop-filter:blur(5px);
    padding:30px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,.2);
}

h1{
    text-align:center;
    color:white;
    margin-bottom:25px;
}

input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:none;
    border-radius:6px;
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
}

</style>

</head>
<body>

<div class="container">

<h1>📚 Tambah Buku</h1>

<form action="" method="post" enctype="multipart/form-data">

    <input
        type="text"
        name="judul"
        placeholder="Judul Buku"
        required
    >

    <input
        type="text"
        name="penulis"
        placeholder="Penulis"
        required
    >

    <input
        type="number"
        name="tahun"
        placeholder="Tahun Terbit"
        required
    >

    <input
        type="number"
        name="stok"
        placeholder="Stok Buku"
        required
    >

    <input
        type="file"
        name="cover"
        required
    >

    <button type="submit" name="submit">
        Simpan Buku
    </button>

</form>

<a class="back" href="buku.php">
    ← Kembali ke Data Buku
</a>

</div>

</body>
</html>