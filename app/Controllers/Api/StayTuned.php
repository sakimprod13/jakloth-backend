<?php
namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\StayTunedModel;

class StayTuned extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $model = new StayTunedModel();
        $data = $model->orderBy('id', 'DESC')->first(); // Ambil satu terbaru

        if (!$data) {
            return $this->respond([
                'status' => 'error',
                'message' => 'No stay tuned video found.'
            ], 404);
        }

        return $this->respond($data);
    }
}
