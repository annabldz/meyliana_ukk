<?php

namespace App\Controllers;

use App\Models\M_Pengaduan;

class Logo extends BaseController
{
    protected $M_Pengaduan;
    protected $session;
    protected $db;

    public function __construct()
    {
        $this->M_Pengaduan = new M_Pengaduan();

        $this->session = session();
        $this->db = \Config\Database::connect();
        helper(['url', 'log']);
    }

    public function index()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('u');

        $db = \Config\Database::connect();

        $logo_setting = $db->table('logo_settings')
            ->get()
            ->getRowArray();

        $hee['logo_setting'] = $logo_setting;
        $where = ['admin.username' => $id_user];
        $hee['prof'] = $this->M_Pengaduan->profile();

        $hee['love'] = $this->M_Pengaduan->logo();


        echo view('/admin/header', $hee);
        echo view('/logo/logo', $hee);
        echo view('/admin/footer');
    }

    public function edit($id_siswa)
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('u');

        $db = \Config\Database::connect();

        $logo_setting = $db->table('logo_settings')
            ->get()
            ->getRowArray();

        $hee['logo_setting'] = $logo_setting;
        $where = ['admin.username' => $id_user];
        $hee['prof'] = $this->M_Pengaduan->profile();

        $love = $db->table('logo_settings')
            ->where('logo_settings.id_setting', $id_siswa)
            ->get()
            ->getRowArray();
        $hehe['love'] = $love;

        echo view('/admin/header', $hee);
        echo view('/logo/editlogo', $hehe);
        echo view('/admin/footer');
    }

    public function editsave()
    {
        $request = service('request');
        $id = $request->getPost('niss');

        $foto = $request->getFile('file');
        $namaFileFoto = null;

        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namaFileFoto = $foto->getRandomName();
            $foto->move('assets/img/', $namaFileFoto);

            $userLama = $this->M_Pengaduan->getWhere('logo_settings', ['id_setting' => $id]);
            if ($userLama && $userLama->logo && file_exists('assets/img/' . $userLama->logo)) {
                unlink('assets/img/' . $userLama->logo);
            }
        }

        $dataSiswa = [
            'title' => $request->getPost('title'),
        ];

        if ($namaFileFoto) {
            $dataSiswa['logo'] = $namaFileFoto;
        }
        $this->M_Pengaduan->edit('logo_settings', $dataSiswa, ['id_setting' => $id]);

        return redirect()->to('logo');
    }
    public function hapus($id_siswa)
    {
        $db = \Config\Database::connect();

        $siswa = $db->table('logo_settings')
            ->where('id_setting', $id_siswa)
            ->get()
            ->getRow();

        if (!$siswa) {
            session()->setFlashdata('error', 'Logo Settings tidak ditemukan');
            return redirect()->to('logo');
        }

        $hapusSiswa = $db->table('logo_settings')->where('id_setting', $id_siswa)->delete();

        if ($hapusSiswa) {
            session()->setFlashdata('success', 'Data logo berhasil dihapus');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus data logo');
        }

        return redirect()->to('logo');
    }
    public function input()
    {
        $level = $this->session->get('level');
        $id_user = $this->session->get('u');

        $db = \Config\Database::connect();

        $logo_setting = $db->table('logo_settings')
            ->get()
            ->getRowArray();

        $hee['logo_setting'] = $logo_setting;
        $where = ['admin.username' => $id_user];
        $hee['prof'] = $this->M_Pengaduan->profile();

        echo view('/admin/header', $hee);
        echo view('/logo/inputlogo');
        echo view('/admin/footer');
    }

    public function inputsave()
    {
        $session = session();
        $file = $this->request->getFile('file');
        $filename = '';

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $filename = $file->getRandomName();
            $file->move('assets/img', $filename);
        }

        $siswaData = [
            'logo' => $filename,
            'title' => $this->request->getPost('title'),
        ];

        $this->M_Pengaduan->input('logo_settings', $siswaData);

        return redirect()->to(base_url('logo'));
    }
}
