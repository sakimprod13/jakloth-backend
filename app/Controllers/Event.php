<?php

namespace App\Controllers;

use App\Models\EventModel;

class Event extends BaseAdminController
{
    /**
     * Menampilkan daftar event (READ)
     */
    public function index()
    {
        $model = new EventModel();
        $data = [
            'title'   => 'Event List',
            'events'  => $model->orderBy('id', 'DESC')->findAll(),
        ];

        return $this->render('event', $data);
    }

    /**
     * Form untuk menambah event baru (CREATE)
     */
    public function create()
    {
        $data['title'] = 'Tambah Event';
        return $this->render('event_form', $data);
    }

    /**
     * Simpan data baru ke database
     */
    public function store()
    {
        $model = new EventModel();

        $data = [
            'event_name' => $this->request->getPost('eventName'),
            'event_date' => $this->request->getPost('eventDate'),
        ];

        $model->insert($data);

        return redirect()->to(base_url('event'))
                         ->with('success', 'Event berhasil ditambahkan.');
    }

    /**
     * Form edit data event
     */
    public function edit($id)
    {
        $model = new EventModel();
        $event = $model->find($id);

        if (!$event) {
            return redirect()->to(base_url('event'))->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Event',
            'event' => $event,
        ];

        return $this->render('event_form', $data);
    }

    /**
     * Update data event di database
     */
    public function update($id)
    {
        $model = new EventModel();
        $event = $model->find($id);

        if (!$event) {
            return redirect()->to(base_url('event'))->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'event_name' => $this->request->getPost('eventName'),
            'event_date' => $this->request->getPost('eventDate'),
        ];

        $model->update($id, $data);

        return redirect()->to(base_url('event'))
                         ->with('success', 'Event berhasil diperbarui.');
    }

    /**
     * Hapus data event
     */
    public function delete($id)
    {
        $model = new EventModel();
        $event = $model->find($id);

        if ($event) {
            $model->delete($id);
            return redirect()->to(base_url('event'))->with('success', 'Event berhasil dihapus.');
        }

        return redirect()->to(base_url('event'))->with('error', 'Data tidak ditemukan.');
    }
}
