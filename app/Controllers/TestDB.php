<?php

namespace App\Controllers;

use CodeIgniter\Controller; // optional, BaseController sudah extend ini

class TestDB extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        echo "Koneksi berhasil ke DB: " . $db->database;
    }
}
