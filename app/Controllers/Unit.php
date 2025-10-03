<?php

namespace App\Controllers;

class Unit extends BaseController
{
    /**
     * GET /pages
     */
    public function index()
    {
        echo view('layout/header');
        echo view('pages/home');
        echo view('layout/footer');
    }

    // controller kindergarten
    public function kindergarten()
    {
        echo view('layout/header');
        echo view('pages/unit/kinderGarten');
        echo view('layout/footer');
    }

    // controller IPS 
    public function ips()
    {
        echo view('layout/header');
        echo view('pages/unit/ips');
        echo view('layout/footer');
    }

    // controller IIBS 
    public function iibs()
    {
        echo view('layout/header');
        echo view('pages/unit/iibs');
        echo view('layout/footer');
    }

    // controller EXIS
    public function exis()
    {
        echo view('layout/header');
        echo view('pages/unit/exis');
        echo view('layout/footer');
    }

    // controller EduCare
    public function educare()
    {
        echo view('layout/header');
        echo view('pages/unit/eduCare');
        echo view('layout/footer');
    }
}
