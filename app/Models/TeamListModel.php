<?php
namespace App\Models;

use CodeIgniter\Model;

class TeamListModel extends Model
{
    protected $table = 'jakloth_team_list';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'team_id', 'list_name', 'list_image', 'list_facebook_url',
        'list_twitter_url', 'list_instagram_url', 'created_at'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $returnType = 'array';
}
