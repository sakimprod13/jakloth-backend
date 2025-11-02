<?php

namespace App\Controllers\Api;

use App\Models\HeroModel;
use CodeIgniter\RESTful\ResourceController;

class Hero extends ResourceController
{
    protected $modelName = 'App\Models\HeroModel';
    protected $format    = 'json';

    public function index()
    {
        $hero = $this->model->orderBy('id', 'DESC')->first();

        if (!$hero) {
            return $this->respond([
                'status'  => 'error',
                'message' => 'Hero data not found'
            ], 404);
        }

        return $this->respond($hero);
    }
}
