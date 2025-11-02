<?php
namespace App\Controllers\Api;

use App\Models\TeamModel;
use App\Models\TeamListModel;
use CodeIgniter\RESTful\ResourceController;

class Team extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $teamModel = new TeamModel();
        $listModel = new TeamListModel();

        $team = $teamModel->orderBy('id', 'DESC')->first();
        if (!$team) {
            return $this->respond([
                'status'  => 'error',
                'message' => 'No team data found.'
            ], 404);
        }

        $list = $listModel->where('team_id', $team['id'])->orderBy('id', 'ASC')->findAll();

        return $this->respond([
            'team'  => $team,
            'list'  => $list
        ]);
    }
}
