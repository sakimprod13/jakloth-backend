<?php
namespace App\Models;

use CodeIgniter\Model;

class TeamModel extends Model
{
    protected $table = 'jakloth_team';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'team_text', 'team_shape_image', 'team_sub_text', 'created_at'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $returnType = 'array';
}
