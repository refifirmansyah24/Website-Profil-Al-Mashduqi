<?php

namespace App\Controllers;

use App\Models\NewsModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $this->checkAuth(); // Panggil method pengecekan

        $newsModel = new NewsModel();
        $data['news'] = $newsModel->orderBy('created_at', 'DESC')->findAll();

        echo view('layout/header');
        echo view('pages/dashboard', $data);
        echo view('layout/footer');
    }
}
