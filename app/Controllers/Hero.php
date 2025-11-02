<?php

namespace App\Controllers;

use App\Models\HeroModel;

class Hero extends BaseAdminController
{
    /**
     * Menampilkan daftar hero banner (READ)
     */
    public function index()
    {
        $model = new HeroModel();
        $data = [
            'title'  => 'Hero Banner List',
            'heroes' => $model->orderBy('id', 'DESC')->findAll(),
        ];

        return $this->render('hero_list', $data);
    }

    /**
     * Form untuk menambah hero baru (CREATE)
     */
    public function create()
    {
        $data['title'] = 'Tambah Hero Banner';
        return $this->render('hero_form', $data);
    }

    /**
     * Simpan data baru ke database
     */
    public function store()
    {
        $model = new HeroModel();

        $file = $this->request->getFile('heroFile');
        $filePath = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('assets/img/hero', $newName);
            $filePath = '/assets/img/hero/' . $newName;
        }

        $data = [
            'hero_code'       => 'event-' . date('dmy'),
            'hero_name'       => $this->request->getPost('heroName'),
            'hero_city'       => $this->request->getPost('heroCity'),
            'hero_address'    => $this->request->getPost('heroAddress'),
            'hero_start_date' => $this->request->getPost('heroStartDate'),
            'hero_end_date'   => $this->request->getPost('heroEndDate'),
            'hero_file'       => $filePath ?? '',
        ];

        $model->insert($data);

        return redirect()->to(base_url('hero'))
                         ->with('success', 'Hero banner berhasil ditambahkan.');
    }

    /**
     * Form edit data hero
     */
    public function edit($id)
    {
        $model = new HeroModel();
        $hero = $model->find($id);

        if (!$hero) {
            return redirect()->to(base_url('hero'))->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Hero Banner',
            'hero'  => $hero,
        ];

        return $this->render('hero_form', $data);
    }

    /**
     * Update data hero di database
     */
    public function update($id)
    {
        $model = new HeroModel();
        $hero = $model->find($id);

        if (!$hero) {
            return redirect()->to(base_url('hero'))->with('error', 'Data tidak ditemukan.');
        }

        $file = $this->request->getFile('heroFile');
        $filePath = $hero['hero_file']; // default pakai file lama

        if ($file && $file->isValid() && !$file->hasMoved()) {
            // hapus file lama jika ada
            if (!empty($filePath) && file_exists('.' . $filePath)) {
                unlink('.' . $filePath);
            }

            $newName = $file->getRandomName();
            $file->move('assets/img/hero', $newName);
            $filePath = '/assets/img/hero/' . $newName;
        }

        $data = [
            'hero_name'       => $this->request->getPost('heroName'),
            'hero_city'       => $this->request->getPost('heroCity'),
            'hero_address'    => $this->request->getPost('heroAddress'),
            'hero_start_date' => $this->request->getPost('heroStartDate'),
            'hero_end_date'   => $this->request->getPost('heroEndDate'),
            'hero_file'       => $filePath,
        ];

        $model->update($id, $data);

        return redirect()->to(base_url('hero'))
                         ->with('success', 'Hero banner berhasil diperbarui.');
    }

    /**
     * Hapus data hero dari database
     */
    public function delete($id)
    {
        $model = new HeroModel();
        $hero = $model->find($id);

        if ($hero) {
            // hapus file image jika ada
            if (!empty($hero['hero_file']) && file_exists('.' . $hero['hero_file'])) {
                unlink('.' . $hero['hero_file']);
            }

            $model->delete($id);
            return redirect()->to(base_url('hero'))->with('success', 'Hero banner berhasil dihapus.');
        }

        return redirect()->to(base_url('hero'))->with('error', 'Data tidak ditemukan.');
    }
}
