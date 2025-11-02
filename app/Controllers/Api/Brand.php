<?php
namespace App\Controllers\Api;

use App\Models\BrandLeftModel;
use App\Models\BrandRightModel;
use CodeIgniter\RESTful\ResourceController;

class Brand extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $leftModel  = new BrandLeftModel();
        $rightModel = new BrandRightModel();

        $left  = $leftModel->orderBy('id', 'ASC')->findAll();
        $right = $rightModel->orderBy('id', 'ASC')->findAll();

        return $this->respond([
            'left'  => $left,
            'right' => $right
        ]);
    }
}
