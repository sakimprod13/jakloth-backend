<?php

namespace App\Controllers\Api;

use App\Models\VideoModel;
use CodeIgniter\RESTful\ResourceController;

class Video extends ResourceController
{
    protected $modelName = 'App\Models\VideoModel';
    protected $format    = 'json';

    public function index()
    {
        $data = $this->model->orderBy('id', 'DESC')->first();

        if (!$data) {
            return $this->respond([
                'status'  => 'error',
                'message' => 'No video data found.'
            ], 404);
        }

        return $this->respond($data);
    }

}
