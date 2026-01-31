<?php
namespace App\Models;

class BaseModel {
    protected $pdo;

    public function __construct() {
        echo "ĐANG VÀO BaseModel<br>"; // DEBUG
        $this->pdo = new \PDO(
            "mysql:host=localhost;port=3306;dbname=lab2_db;charset=utf8",
            "root",
            ""
        );
    }
}
