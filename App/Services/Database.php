<?php

namespace App\Services;

use PDO;

class Database {

    public function connect() {
        return new PDO(
            "mysql:host=localhost;dbname=user_management",
            "root",
            ""
        );
    }
}