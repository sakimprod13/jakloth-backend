<?php

namespace App\Controllers;

class MarqueeFooter extends BaseAdminController
{
    public function index()
    {
        $data['title'] = 'Marquee Footer';
        return $this->render('marquee_footer', $data);
    }
}
