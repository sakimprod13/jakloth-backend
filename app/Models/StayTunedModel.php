<?php
namespace App\Models;
use CodeIgniter\Model;

class StayTunedModel extends Model
{
    protected $table = 'jakloth_staytuned';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'staytuned_image',
        'staytuned_url'
    ];
}
