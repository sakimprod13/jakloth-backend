<?php
namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\TestimonialModel;

class Testimonial extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $model = new TestimonialModel();
        $data = $model->orderBy('id', 'ASC')->findAll();

        if (!$data) {
            return $this->respond([
                'status' => 'error',
                'message' => 'No testimonials found.'
            ], 404);
        }

        return $this->respond(['data' => $data]);
    }
}
