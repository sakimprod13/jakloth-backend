<?php

namespace App\Models;

use CodeIgniter\Model;

class MarqueeModel extends Model
{
    protected $table            = 'jakloth_marquee';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['marquee_text', 'created_at'];

    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = '';
    protected $returnType       = 'array';
}
