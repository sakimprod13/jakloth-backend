<?php
namespace App\Models;

use CodeIgniter\Model;

class BrandLeftModel extends Model
{
    protected $table = 'jakloth_brand_left';
    protected $primaryKey = 'id';
    protected $allowedFields = ['brand_text', 'brand_image', 'created_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $returnType = 'array';
}
