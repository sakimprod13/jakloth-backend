<?php

namespace App\Controllers;

use App\Models\TicketModel;

class Ticket extends BaseAdminController
{
    /**
     * Menampilkan daftar ticket (READ)
     */
    public function index()
    {
        $model = new TicketModel();
        $data = [
            'title'   => 'Ticket',
            'tickets' => $model->orderBy('id', 'DESC')->findAll(),
        ];

        return $this->render('ticket', $data);
    }

    /**
     * Form untuk menambah ticket baru (CREATE)
     */
    public function create()
    {
        $data['title'] = 'Tambah Ticket';
        return $this->render('ticket_form', $data);
    }

    /**
     * Simpan data ticket baru ke database
     */
    public function store()
    {
        $model = new TicketModel();

        $data = [
            'ticket_text'    => $this->request->getPost('ticketText'),
            'ticket_subtext' => $this->request->getPost('ticketSubtext'),
        ];

        $model->insert($data);

        return redirect()->to(base_url('ticket'))
                         ->with('success', 'Ticket berhasil ditambahkan.');
    }

    /**
     * Form edit ticket
     */
    public function edit($id)
    {
        $model  = new TicketModel();
        $ticket = $model->find($id);

        if (!$ticket) {
            return redirect()->to(base_url('ticket'))->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'title'  => 'Edit Ticket',
            'ticket' => $ticket,
        ];

        return $this->render('ticket_form', $data);
    }

    /**
     * Update data ticket
     */
    public function update($id)
    {
        $model  = new TicketModel();
        $ticket = $model->find($id);

        if (!$ticket) {
            return redirect()->to(base_url('ticket'))->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'ticket_text'    => $this->request->getPost('ticketText'),
            'ticket_subtext' => $this->request->getPost('ticketSubtext'),
        ];

        $model->update($id, $data);

        return redirect()->to(base_url('ticket'))
                         ->with('success', 'Ticket berhasil diperbarui.');
    }

    /**
     * Hapus data ticket dari database
     */
    public function delete($id)
    {
        $model  = new TicketModel();
        $ticket = $model->find($id);

        if ($ticket) {
            $model->delete($id);
            return redirect()->to(base_url('ticket'))->with('success', 'Ticket berhasil dihapus.');
        }

        return redirect()->to(base_url('ticket'))->with('error', 'Data tidak ditemukan.');
    }
}
