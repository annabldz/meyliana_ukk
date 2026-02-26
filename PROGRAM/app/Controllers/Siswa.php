<?php

namespace App\Controllers;

use App\Models\M_Pengaduan;

class Siswa extends BaseController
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

        $hehe['love'] = $this->M_Pengaduan->siswa();

        echo view('/admin/header', $hee);
        echo view('/siswa/siswa', $hehe);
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

        $love = $db->table('siswa')
            ->where('siswa.nis', $id_siswa)
            ->get()
            ->getRowArray();
        $hehe['love'] = $love;

        echo view('/admin/header', $hee);
        echo view('/siswa/editsiswa', $hehe);
        echo view('/admin/footer');
    }

    public function editsave()
    {
        $request = service('request');
        $id = $request->getPost('niss');

        $dataSiswa = [
            'nama' => $request->getPost('nama'),
            'nis' => $request->getPost('nis'),
            'kelas' => $request->getPost('kelas'),
        ];
        $this->M_Pengaduan->edit('siswa', $dataSiswa, ['nis' => $id]);

        return redirect()->to('siswa');
    }
    public function hapus($id_siswa)
    {
        $db = \Config\Database::connect();

        $siswa = $db->table('siswa')
            ->where('nis', $id_siswa)
            ->get()
            ->getRow();

        if (!$siswa) {
            session()->setFlashdata('error', 'Siswa tidak ditemukan');
            return redirect()->to('siswa');
        }

        $hapusSiswa = $db->table('siswa')->where('nis', $id_siswa)->delete();

        if ($hapusSiswa) {
            session()->setFlashdata('success', 'Data siswa berhasil dihapus');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus data siswa');
        }

        return redirect()->to('siswa');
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
        echo view('/siswa/inputsiswa');
        echo view('/admin/footer');
    }

    public function inputsave()
    {
        $session = session();

        $siswaData = [
            'nama' => $this->request->getPost('nama'),
            'nis' => $this->request->getPost('nis'),
            'kelas' => $this->request->getPost('kelas'),
        ];

        $this->M_Pengaduan->input('siswa', $siswaData);

        return redirect()->to(base_url('siswa'));
    }
}
