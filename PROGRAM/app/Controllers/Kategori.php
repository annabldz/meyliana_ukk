<?php

namespace App\Controllers;

use App\Models\M_Pengaduan;
use App\Models\M_log;

class Kategori extends BaseController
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

        $hehe['love'] = $this->M_Pengaduan->kategori();

        echo view('/admin/header', $hee);
        echo view('/kategori/kategori', $hehe);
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

        $love = $db->table('kategori')
            ->where('kategori.id_kategori', $id_siswa)
            ->get()
            ->getRowArray();
        $hehe['love'] = $love;

        echo view('/admin/header', $hee);
        echo view('/kategori/editkategori', $hehe);
        echo view('/admin/footer');
    }

    public function editsave()
    {
        $request = service('request');
        $id = $request->getPost('id_kategori');

        $dataSiswa = [
            'nama_kategori' => $request->getPost('nama'),
        ];
        $this->M_Pengaduan->edit('kategori', $dataSiswa, ['id_kategori' => $id]);

        return redirect()->to('kategori');
    }
    public function hapus($id_siswa)
    {
        $db = \Config\Database::connect();

        $siswa = $db->table('kategori')
            ->where('id_kategori', $id_siswa)
            ->get()
            ->getRow();

        if (!$siswa) {
            session()->setFlashdata('error', 'kategori tidak ditemukan');
            return redirect()->to('kategori');
        }

        $hapusSiswa = $db->table('kategori')->where('id_kategori', $id_siswa)->delete();

        if ($hapusSiswa) {
            session()->setFlashdata('success', 'Data kategori berhasil dihapus');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus data kategori');
        }

        return redirect()->to('kategori');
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
        echo view('/kategori/inputkategori');
        echo view('/admin/footer');
    }

    public function inputsave()
    {
        $session = session();

        $siswaData = [
            'nama_kategori' => $this->request->getPost('nama'),
        ];

        $this->M_Pengaduan->input('kategori', $siswaData);

        return redirect()->to(base_url('kategori'));
    }
}
