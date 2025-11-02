<?php
namespace App\Models;

use CodeIgniter\Model;

class BrandRightModel extends Model
{
    protected $table = 'jakloth_brand_right';
    protected $primaryKey = 'id';
    protected $allowedFields = ['brand_text', 'brand_image', 'created_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $returnType = 'array';
}
