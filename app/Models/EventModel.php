<?php
namespace App\Models;
use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table = 'jakloth_event';
    protected $allowedFields = ['event_name', 'event_date'];
}
