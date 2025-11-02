<?php

namespace App\Controllers;

class Marquee extends BaseAdminController
{
    public function index()
    {
        $data['title'] = 'Marquee (Running Text)';
        return $this->render('marquee', $data);
    }
}
