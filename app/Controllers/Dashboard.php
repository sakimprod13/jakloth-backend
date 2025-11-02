<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\HeroModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $heroModel = new HeroModel();

        $data = [
            'title' => 'General Form - Dashboard',
            'hero'  => $heroModel->orderBy('id', 'DESC')->first(), // ambil data terakhir
        ];

        return view('dashboard', $data);
    }

    public function save()
    {
        $heroModel = new HeroModel();

        // Ambil data dari form
        $data = [
            'hero_code'       => 'event-' . date('ymd'),
            'hero_name'       => $this->request->getPost('heroName'),
            'hero_city'       => $this->request->getPost('heroCity'),
            'hero_address'    => $this->request->getPost('heroAddress'),
            'hero_start_date' => $this->request->getPost('heroStartDate'),
            'hero_end_date'   => $this->request->getPost('heroEndDate'),
        ];

        // Handle upload file
        $file = $this->request->getFile('heroFile');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Buat folder upload jika belum ada
            $uploadPath = FCPATH . 'uploads/heroes';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $newName = $file->getRandomName();
            $file->move($uploadPath, $newName);
            $data['hero_file'] = 'uploads/heroes/' . $newName;
        }

        // Simpan atau update data hero terakhir
        $existing = $heroModel->orderBy('id', 'DESC')->first();
        if ($existing) {
            $heroModel->update($existing['id'], $data);
        } else {
            $heroModel->insert($data);
        }

        // Redirect ke dashboard dengan flash message
        return redirect()
            ->to('/dashboard')
            ->with('success', 'Hero section berhasil disimpan!');
    }
}
