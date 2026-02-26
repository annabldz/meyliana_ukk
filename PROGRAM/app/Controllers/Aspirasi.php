<?php

namespace App\Controllers;

use App\Models\M_Pengaduan;
use App\Models\M_log;

class Aspirasi extends BaseController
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
        $hee['prof'] = $this->M_Pengaduan->profile();

        $tgl = $this->request->getGet('tgl');
        $bulan = $this->request->getGet('bulan');
        $nis = $this->request->getGet('nis');
        $kategori = $this->request->getGet('kategori');

        $hehe['love'] = $this->M_Pengaduan->aspirasi($tgl, $bulan, $nis, $kategori);
        $hehe['kategori'] = $this->M_Pengaduan->kategori();

        echo view('/admin/header', $hee);
        echo view('/aspirasi/aspirasi', $hehe);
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

        $love = $db->table('input_aspirasi')
            ->where('input_aspirasi.id_pelaporan', $id_siswa)
            ->get()
            ->getRowArray();
        $hehe['love'] = $love;
        $hehe['kategori'] = $this->M_Pengaduan->kategori();

        echo view('/aspirasi/editaspirasi', $hehe);
    }

    public function editsave()
    {
        $request = service('request');
        $id = $request->getPost('niss');
        $nis = $this->request->getPost('nis');

        $dataSiswa = [
            'id_kategori' => $request->getPost('kategori'),
            'nis' => $nis,
            'lokasi' => $request->getPost('lokasi'),
            'keterangan' => $request->getPost('keterangan'),

        ];
        $this->M_Pengaduan->edit('input_aspirasi', $dataSiswa, ['id_pelaporan' => $id]);

        return redirect()->to('datapengaduan/' . $nis);
    }
    public function hapus($id_siswa)
    {
        $db = \Config\Database::connect();

        $siswa = $db->table('input_aspirasi')
            ->where('id_pelaporan', $id_siswa)
            ->get()
            ->getRow();

        if (!$siswa) {
            session()->setFlashdata('error', 'Aspirasi tidak ditemukan');
            return redirect()->to('aspirasi');
        }

        $nis = $siswa->nis;

        $hapusSiswa = $db->table('input_aspirasi')
            ->where('id_pelaporan', $id_siswa)
            ->delete();

        if ($hapusSiswa) {
            session()->setFlashdata('success', 'Data aspirasi berhasil dihapus');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus data aspirasi');
        }

        return redirect()->to('datapengaduan/' . $nis);
    }
    public function input($nis = null)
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
        $hehe['kategori'] = $this->M_Pengaduan->kategori();
        $kategori = $db->table('kategori')->get()->getResultArray();

        $data = [
            'kategori' => $kategori,
            'nis' => $nis
        ];

        return view('aspirasi/inputaspirasi', $data);

    }
    public function inputsave()
    {
        $nis = $this->request->getPost('nis');
        $siswaData = [
            'id_kategori' => $this->request->getPost('kategori'),
            'nis' => $nis,
            'lokasi' => $this->request->getPost('lokasi'),
            'keterangan' => $this->request->getPost('keterangan'),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $this->M_Pengaduan->input('input_aspirasi', $siswaData);

        return redirect()->to(base_url('datapengaduan/' . $nis));
    }

    public function dashboard()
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

        $hehe['love'] = $this->M_Pengaduan->aspirasi();

        echo view('/pengaduan', $hehe);
    }

    public function cekNim()
    {
        $nis = $this->request->getPost('nis');
        $db = \Config\Database::connect();

        $siswa = $db->table('siswa')
            ->where('nis', $nis)
            ->get()
            ->getRow();

        if ($siswa) {
            return redirect()->to('datapengaduan/' . $nis);
        } else {
            session()->setFlashdata('error', 'NIM tidak tersedia, silakan cek kembali.');
            return redirect()->to('/pengaduan');
        }
    }
    public function data($nis)
    {
        $builder = $this->db->table('input_aspirasi');
        $pengaduan = $this->M_Pengaduan->aspirasibynis($nis);
        
        $siswa = $this->db->table('siswa')
                      ->select('nama')
                      ->where('nis', $nis)
                      ->get()
                      ->getRow();

        $nama = $siswa ? $siswa->nama : '-';

        $data = [
            'nama' => $nama,
            'nis' => $nis,
            'pengaduan' => $pengaduan
        ];

        echo view('datapengaduan', $data);
    }

    public function detail($id_pelaporan)
    {
        $data['aspirasi'] = $this->M_Pengaduan->getById($id_pelaporan);

        $data['history'] = $this->db
            ->table('aspirasi')
            ->select('aspirasi.*, admin.username')
            ->join('admin', 'admin.username = aspirasi.created_by', 'left')
            ->where('aspirasi.id_pelaporan', $id_pelaporan)
            ->orderBy('created_at', 'ASC')
            ->get()
            ->getResult();

        echo view('aspirasi/detail', $data);
    }
    public function detail2($id_pelaporan)
    {
        $data['aspirasi'] = $this->M_Pengaduan->getById($id_pelaporan);

        $data['history'] = $this->db
            ->table('aspirasi')
            ->select('aspirasi.*, admin.username')
            ->join('admin', 'admin.username = aspirasi.created_by', 'left')
            ->where('aspirasi.id_pelaporan', $id_pelaporan)
            ->orderBy('created_at', 'ASC')
            ->get()
            ->getResult();

        echo view('/pengaduandetail', $data);
    }
    public function update_status()
    {
        $id = $this->request->getPost('id_pelaporan');
        $status = $this->request->getPost('status');
        $feedback = $this->request->getPost('feedback');
        $user_id = session()->get('u');

        $current = $this->db
            ->table('input_aspirasi')
            ->select('status')
            ->where('id_pelaporan', $id)
            ->get()
            ->getRow();

        $status_final = $current->status;

        if (!empty($status)) {
            $status_final = $status;

            $this->db
                ->table('input_aspirasi')
                ->where('id_pelaporan', $id)
                ->update([
                    'status' => $status
                ]);
        }

        if (!empty($status) || !empty($feedback)) {
            $this->db
                ->table('aspirasi')
                ->insert([
                    'id_pelaporan' => $id,
                    'status' => $status_final,
                    'feedback' => $feedback,
                    'created_by' => $user_id,
                    'created_at' => date('Y-m-d H:i:s')
                ]);
        }

        return redirect()->back()->with('success', 'Data berhasil diperbarui');
    }
}
