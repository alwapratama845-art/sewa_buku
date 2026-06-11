<?php

require_once 'Database.php';

class Peminjaman extends Database {

    public function tampil(){

        $data = [];

        $result = mysqli_query(
            $this->conn,
            "SELECT * FROM peminjaman"
        );

        while($row = mysqli_fetch_assoc($result)){
            $data[] = $row;
        }

        return $data;
    }

}