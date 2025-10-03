<?php

namespace App\Controllers;

class Pages extends BaseController
{
    /**
     * GET /pages
     */
    public function index()
    {
        $newsModel = new \App\Models\NewsModel();
        $data['latestNews'] = $newsModel->orderBy('created_at', 'DESC')->findAll(3);

        echo view('layout/header');
        echo view('pages/home', $data);
        echo view('layout/footer');
    }

    /**
     * GET /pages/hoa
     */
    public function hoa()
    {
        return view('layout/header')
            . view('pages/about/HOA')
            . view('layout/footer');
    }

    public function struktural()
    {
        return view('layout/header')
            . view('pages/about/susunan')
            . view('layout/footer');
    }

    public function pancajiwa()
    {
        return view('layout/header')
            . view('pages/about/pancajiwa')
            . view('layout/footer');
    }
}
