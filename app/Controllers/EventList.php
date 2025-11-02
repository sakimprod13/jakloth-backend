<?php

namespace App\Controllers;

use App\Models\EventListModel;
use App\Models\EventModel;

class EventList extends BaseAdminController
{
    /**
     * Menampilkan semua event list (READ)
     */
    public function index()
    {
        $model = new EventListModel();
        $eventModel = new EventModel();

        $data = [
            'title'      => 'Event List (Artis & Jadwal)',
            'eventLists' => $model->select('jakloth_event_list.*, jakloth_event.event_name')
                                  ->join('jakloth_event', 'jakloth_event.id = jakloth_event_list.event_id', 'left')
                                  ->orderBy('jakloth_event_list.id', 'DESC')
                                  ->findAll(),
            'events'     => $eventModel->orderBy('id', 'DESC')->findAll()
        ];

        return $this->render('event_list', $data);
    }

    /**
     * Form untuk menambah event list baru
     */
    public function create()
    {
        $eventModel = new EventModel();

        $data = [
            'title'  => 'Tambah Event Detail',
            'events' => $eventModel->orderBy('id', 'DESC')->findAll(),
        ];

        return $this->render('event_list_form', $data);
    }

    /**
     * Simpan data baru (CREATE)
     */
    public function store()
    {
        $model = new EventListModel();

        $file = $this->request->getFile('listImage');
        $filePath = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('assets/img/event', $newName);
            $filePath = '/assets/img/event/' . $newName;
        }

        $data = [
            'event_id'        => $this->request->getPost('eventId'),
            'list_image'      => $filePath ?? '',
            'list_artist'     => $this->request->getPost('listArtist'),
            'list_url'        => $this->request->getPost('listUrl'),
            'list_time_start' => $this->request->getPost('listTimeStart'),
            'list_time_end'   => $this->request->getPost('listTimeEnd'),
            'list_place'      => $this->request->getPost('listPlace'),
            'list_text'       => $this->request->getPost('listText'),
            'list_subtext'    => $this->request->getPost('listSubtext'),
        ];

        $model->insert($data);

        return redirect()->to(base_url('event-list'))
                         ->with('success', 'Event list berhasil ditambahkan.');
    }

    /**
     * Form edit data
     */
    public function edit($id)
    {
        $model = new EventListModel();
        $eventModel = new EventModel();
        $eventList = $model->find($id);

        if (!$eventList) {
            return redirect()->to(base_url('event-list'))->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'title'      => 'Edit Event Detail',
            'eventList'  => $eventList,
            'events'     => $eventModel->orderBy('id', 'DESC')->findAll(),
        ];

        return $this->render('event_list_form', $data);
    }

    /**
     * Update data (UPDATE)
     */
    public function update($id)
    {
        $model = new EventListModel();
        $eventList = $model->find($id);

        if (!$eventList) {
            return redirect()->to(base_url('event-list'))->with('error', 'Data tidak ditemukan.');
        }

        $file = $this->request->getFile('listImage');
        $filePath = $eventList['list_image'];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            if (!empty($filePath) && file_exists('.' . $filePath)) {
                unlink('.' . $filePath);
            }

            $newName = $file->getRandomName();
            $file->move('assets/img/event', $newName);
            $filePath = '/assets/img/event/' . $newName;
        }

        $data = [
            'event_id'        => $this->request->getPost('eventId'),
            'list_image'      => $filePath,
            'list_artist'     => $this->request->getPost('listArtist'),
            'list_url'        => $this->request->getPost('listUrl'),
            'list_time_start' => $this->request->getPost('listTimeStart'),
            'list_time_end'   => $this->request->getPost('listTimeEnd'),
            'list_place'      => $this->request->getPost('listPlace'),
            'list_text'       => $this->request->getPost('listText'),
            'list_subtext'    => $this->request->getPost('listSubtext'),
        ];

        $model->update($id, $data);

        return redirect()->to(base_url('event-list'))
                         ->with('success', 'Event list berhasil diperbarui.');
    }

    /**
     * Hapus data (DELETE)
     */
    public function delete($id)
    {
        $model = new EventListModel();
        $eventList = $model->find($id);

        if ($eventList) {
            if (!empty($eventList['list_image']) && file_exists('.' . $eventList['list_image'])) {
                unlink('.' . $eventList['list_image']);
            }

            $model->delete($id);
            return redirect()->to(base_url('event-list'))->with('success', 'Event list berhasil dihapus.');
        }

        return redirect()->to(base_url('event-list'))->with('error', 'Data tidak ditemukan.');
    }
}
