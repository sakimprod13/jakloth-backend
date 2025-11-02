<?php
namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\MarqueeFooterModel;

class MarqueeFooter extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $model = new MarqueeFooterModel();
        $data = $model->orderBy('id', 'ASC')->findAll();

        if (!$data) {
            return $this->respond([
                'status' => 'error',
                'message' => 'No marquee footer data found.'
            ], 404);
        }

        return $this->respond(['data' => $data]);
    }
}
