<?php
namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\FaqModel;

class Faq extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $model = new FaqModel();
        $data = $model->getFaqsWithAnswers();

        if (!$data) {
            return $this->respond([
                'status' => 'error',
                'message' => 'No FAQ data found.'
            ], 404);
        }

        return $this->respond(['data' => $data]);
    }
}
