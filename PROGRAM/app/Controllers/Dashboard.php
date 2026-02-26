<?php

namespace App\Controllers;
use App\Models\M_Pengaduan;

class Dashboard extends BaseController
{

    protected $session;
    protected $M_Pengaduan;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->M_Pengaduan = new \App\Models\M_Pengaduan();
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

        echo view('/admin/header', $hee);
        echo view('/dashboard');
        echo view('/admin/footer');
    }


}