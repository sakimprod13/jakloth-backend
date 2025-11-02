<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class BaseAdminController extends Controller
{
    protected $helpers = ['url'];

    protected function render($view, $data = [])
    {
        echo view('layouts/header', $data);
        echo view('admin/' . $view, $data);
        echo view('layouts/footer', $data);
    }
}
