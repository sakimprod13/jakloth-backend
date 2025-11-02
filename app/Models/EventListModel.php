<?php
namespace App\Models;
use CodeIgniter\Model;

class EventListModel extends Model
{
    protected $table = 'jakloth_event_list';
    protected $allowedFields = [
        'event_id', 'list_image', 'list_artist', 'list_url',
        'list_time_start', 'list_time_end', 'list_place',
        'list_text', 'list_subtext'
    ];
}
