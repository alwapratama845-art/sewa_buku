<?php

require_once 'Database.php';

class Buku extends Database {

    public function tampilBuku(){

        $data = [];

        $result = mysqli_query(
            $this->conn,
            "SELECT * FROM buku"
        );

        while($row = mysqli_fetch_assoc($result)){
            $data[] = $row;
        }

        return $data;
    }

    public function hapus($id){

        mysqli_query(
            $this->conn,
            "DELETE FROM buku WHERE id='$id'"
        );

        return mysqli_affected_rows($this->conn);
    }

}