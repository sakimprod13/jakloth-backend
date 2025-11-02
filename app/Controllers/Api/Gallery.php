<?php
namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\GalleryModel;

class Gallery extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $model = new GalleryModel();
        $data = $model->orderBy('id', 'ASC')->findAll();

        if (!$data) {
            return $this->respond([
                'status' => 'error',
                'message' => 'No gallery data found.'
            ], 404);
        }

        return $this->respond(['data' => $data]);
    }
}
