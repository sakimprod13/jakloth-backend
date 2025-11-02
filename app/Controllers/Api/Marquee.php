<?php

namespace App\Controllers\Api;

use App\Models\MarqueeModel;
use CodeIgniter\RESTful\ResourceController;

class Marquee extends ResourceController
{
    protected $modelName = 'App\Models\MarqueeModel';
    protected $format    = 'json';

    public function index()
    {
        $data = $this->model->orderBy('id', 'ASC')->findAll();

        if (!$data) {
            return $this->respond([
                'status'  => 'error',
                'message' => 'No marquee text found.'
            ], 404);
        }

        return $this->respond($data);
    }
}
