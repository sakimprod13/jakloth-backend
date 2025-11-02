<?php

namespace App\Models;

use CodeIgniter\Model;

class HeroModel extends Model
{
    protected $table            = 'jakloth_hero';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'hero_code',
        'hero_name',
        'hero_city',
        'hero_address',
        'hero_start_date',
        'hero_end_date',
        'hero_file',
    ];

    // 🕒 Otomatis isi created_at
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = ''; // tidak perlu updated_at

    // 🧠 Tambahan opsional
    protected $returnType       = 'array';
}
