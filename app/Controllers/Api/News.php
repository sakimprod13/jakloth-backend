<?php
namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\NewsModel;

class News extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $model = new NewsModel();
        $data = $model->orderBy('news_date', 'DESC')->findAll();

        if (!$data) {
            return $this->respond([
                'status' => 'error',
                'message' => 'No news data found.'
            ], 404);
        }

        return $this->respond(['data' => $data]);
    }
}
