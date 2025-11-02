<?php

namespace App\Controllers;

use App\Models\TicketListModel;
use App\Models\TicketModel;

class TicketList extends BaseAdminController
{
    /**
     * Menampilkan daftar ticket list (READ)
     */
    public function index()
    {
        $model = new TicketListModel();
        $data = [
            'title'       => 'Ticket List',
            'ticketLists' => $model
                ->select('jakloth_ticket_list.*, jakloth_ticket.ticket_text')
                ->join('jakloth_ticket', 'jakloth_ticket.id = jakloth_ticket_list.ticket_id', 'left')
                ->orderBy('jakloth_ticket_list.id', 'DESC')
                ->findAll(),
        ];

        return $this->render('ticket_list', $data);
    }

    /**
     * Form untuk menambah ticket list baru (CREATE)
     */
    public function create()
    {
        $ticketModel = new TicketModel();
        $data = [
            'title'   => 'Tambah Ticket List',
            'tickets' => $ticketModel->orderBy('id', 'DESC')->findAll(),
        ];

        return $this->render('ticket_list_form', $data);
    }

    /**
     * Simpan ticket list baru
     */
    public function store()
    {
        $model = new TicketListModel();

        $data = [
            'ticket_id'   => $this->request->getPost('ticketId'),
            'list_name'   => $this->request->getPost('listName'),
            'list_text'   => $this->request->getPost('listText'),
            'list_price'  => $this->request->getPost('listPrice'),
            'list_include'=> $this->request->getPost('listInclude'),
            'list_url'    => $this->request->getPost('listUrl'),
        ];

        $model->insert($data);

        return redirect()->to(base_url('ticket-list'))
                         ->with('success', 'Ticket list berhasil ditambahkan.');
    }

    /**
     * Form edit ticket list
     */
    public function edit($id)
    {
        $model = new TicketListModel();
        $ticketModel = new TicketModel();
        $ticketList = $model->find($id);

        if (!$ticketList) {
            return redirect()->to(base_url('ticket-list'))->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'title'       => 'Edit Ticket List',
            'ticketList'  => $ticketList,
            'tickets'     => $ticketModel->orderBy('id', 'DESC')->findAll(),
        ];

        return $this->render('ticket_list_form', $data);
    }

    /**
     * Update ticket list
     */
    public function update($id)
    {
        $model = new TicketListModel();
        $ticketList = $model->find($id);

        if (!$ticketList) {
            return redirect()->to(base_url('ticket-list'))->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'ticket_id'   => $this->request->getPost('ticketId'),
            'list_name'   => $this->request->getPost('listName'),
            'list_text'   => $this->request->getPost('listText'),
            'list_price'  => $this->request->getPost('listPrice'),
            'list_include'=> $this->request->getPost('listInclude'),
            'list_url'    => $this->request->getPost('listUrl'),
        ];

        $model->update($id, $data);

        return redirect()->to(base_url('ticket-list'))
                         ->with('success', 'Ticket list berhasil diperbarui.');
    }

    /**
     * Hapus ticket list
     */
    public function delete($id)
    {
        $model = new TicketListModel();
        $ticketList = $model->find($id);

        if ($ticketList) {
            $model->delete($id);
            return redirect()->to(base_url('ticket-list'))->with('success', 'Ticket list berhasil dihapus.');
        }

        return redirect()->to(base_url('ticket-list'))->with('error', 'Data tidak ditemukan.');
    }
}
