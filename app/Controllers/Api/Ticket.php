<?php
namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\TicketModel;
use App\Models\TicketListModel;

class Ticket extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $ticketModel = new TicketModel();
        $listModel   = new TicketListModel();

        $ticket = $ticketModel->orderBy('id', 'DESC')->first();
        if (!$ticket) {
            return $this->respond(['status' => 'error', 'message' => 'No ticket data found.'], 404);
        }

        $lists = $listModel->where('ticket_id', $ticket['id'])->findAll();

        // Decode JSON includes
        foreach ($lists as &$l) {
            $l['list_include'] = json_decode($l['list_include'], true);
        }

        return $this->respond([
            'ticket' => $ticket,
            'list' => $lists
        ]);
    }
}
