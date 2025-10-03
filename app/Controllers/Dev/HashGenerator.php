<?php

namespace App\Controllers\Dev;

use App\Controllers\BaseController;

class HashGenerator extends BaseController
{
    public function index()
    {
        // password default admin
        $password = "admin123";

        // generate hash
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // tampilkan
        echo "Plain Password: " . $password . "<br>";
        echo "Hashed Password: " . $hash . "<br>";
    }
}
