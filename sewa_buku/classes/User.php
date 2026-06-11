<?php

require_once 'Database.php';

class User extends Database {

    public function login($email){

        $result = mysqli_query(
            $this->conn,
            "SELECT * FROM users WHERE email='$email'"
        );

        return mysqli_fetch_assoc($result);
    }

}