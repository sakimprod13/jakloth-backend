<?php
namespace App\Models;
use CodeIgniter\Model;

class TicketListModel extends Model
{
    protected $table = 'jakloth_ticket_list';
    protected $allowedFields = [
        'ticket_id', 'list_name', 'list_text', 'list_price',
        'list_include', 'list_url'
    ];
}
