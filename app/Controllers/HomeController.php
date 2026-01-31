<?php
namespace App\Controllers;

use App\Models\Student;

class HomeController {
    public function index() {
        $message = "Chào mừng đến với MVC!";
        $studentInfo = (new Student())->getInfo();

        // Gọi View
        include __DIR__ . '/../../views/home.php';
    }
}
