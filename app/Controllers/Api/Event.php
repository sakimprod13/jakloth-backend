<?php
namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\EventModel;
use App\Models\EventListModel;

class Event extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $eventModel = new EventModel();
        $listModel  = new EventListModel();

        $events = $eventModel->orderBy('event_date', 'ASC')->findAll();
        $response = [];

        foreach ($events as $event) {
            $lists = $listModel
                ->where('event_id', $event['id'])
                ->orderBy('id', 'ASC')
                ->findAll();

            $response[] = [
                'event' => $event,
                'lists' => $lists
            ];
        }

        return $this->respond(['data' => $response]);
    }
}
