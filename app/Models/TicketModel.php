<?php
namespace App\Models;
use CodeIgniter\Model;

class TicketModel extends Model
{
    protected $table = 'jakloth_ticket';
    protected $allowedFields = ['ticket_text', 'ticket_subtext'];
}
