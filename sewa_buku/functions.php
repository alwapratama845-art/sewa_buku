<?php

$conn = mysqli_connect("localhost","root","","sewa_buku");

function query($query){

    global $conn;

    $result = mysqli_query($conn,$query);

    $rows = [];

    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }

    return $rows;
}

function registrasi($data){

    global $conn;

    $nama = htmlspecialchars($data["nama"]);
    $email = strtolower(stripslashes($data["email"]));
    $password = mysqli_real_escape_string($conn,$data["password"]);
    $password2 = mysqli_real_escape_string($conn,$data["password2"]);

    if($password != $password2){

        echo "
        <script>
        alert('Konfirmasi password tidak sesuai!');
        </script>
        ";

        return false;
    }

    $cek = mysqli_query($conn,"SELECT email FROM users WHERE email='$email'");

    if(mysqli_fetch_assoc($cek)){

        echo "
        <script>
        alert('Email sudah terdaftar!');
        </script>
        ";

        return false;
    }

    $password = password_hash($password,PASSWORD_DEFAULT);

    mysqli_query($conn,"
    INSERT INTO users
    VALUES
    (
    '',
    '$nama',
    '$email',
    '$password',
    'user'
    )
    ");

    return mysqli_affected_rows($conn);
}

function tambahBuku($data){

    global $conn;

    $judul = htmlspecialchars($data["judul"]);
    $penulis = htmlspecialchars($data["penulis"]);
    $tahun = htmlspecialchars($data["tahun"]);
    $stok = htmlspecialchars($data["stok"]);

    $cover = upload();

    if(!$cover){
        return false;
    }

    $query = "
    INSERT INTO buku
    VALUES
    (
    '',
    '$judul',
    '$penulis',
    '$tahun',
    '$stok',
    '$cover'
    )
    ";

    mysqli_query($conn,$query);

    return mysqli_affected_rows($conn);
}

function upload(){

    $namaFile = $_FILES['cover']['name'];
    $tmpName = $_FILES['cover']['tmp_name'];

    if(empty($namaFile)){
        return 'default.jpg';
    }

    move_uploaded_file($tmpName,'img/'.$namaFile);

    return $namaFile;
}

function ubahBuku($data){

    global $conn;

    $id = $data["id"];
    $judul = htmlspecialchars($data["judul"]);
    $penulis = htmlspecialchars($data["penulis"]);
    $tahun = htmlspecialchars($data["tahun"]);
    $stok = htmlspecialchars($data["stok"]);

    $coverLama = $data["coverLama"];

    if($_FILES['cover']['error'] === 4){
        $cover = $coverLama;
    }else{
        $cover = upload();
    }

    $query = "
    UPDATE buku SET
    judul = '$judul',
    penulis = '$penulis',
    tahun = '$tahun',
    stok = '$stok',
    cover = '$cover'
    WHERE id = '$id'
    ";

    mysqli_query($conn,$query);

    return mysqli_affected_rows($conn);
}

function hapusBuku($id){

    global $conn;

    mysqli_query($conn,"DELETE FROM buku WHERE id='$id'");

    return mysqli_affected_rows($conn);
}