<?php

namespace App\Models;
use CodeIgniter\Model;

class M_Pengaduan extends Model
{

	public function tampil($table, $by)
	{
		return $this->db->table($table)
			->orderby($by, 'asc')
			->get()
			->getResult();
	}

	public function profile()
	{
		$id = session()->get('u');

		return $this->db->table('admin')
			->where('admin.username', $id)
			->get()
			->getRow();
	}

	public function siswa()
	{
		return $this->db->table('siswa')
			->get()
			->getResult();
	}
	public function kategori()
	{
		return $this->db->table('kategori')
			->get()
			->getResultArray();
	}
	public function logo()
	{
		return $this->db->table('logo_settings')
			->get()
			->getResult();
	}
	public function aspirasi($tgl = null, $bulan = null, $nis = null, $kategori = null)
	{
		$builder = $this->db->table('input_aspirasi')
			->select('input_aspirasi.*, kategori.nama_kategori')
			->join('kategori', 'kategori.id_kategori = input_aspirasi.id_kategori');

		if ($tgl) {
			$builder->where('DATE(input_aspirasi.created_at)', $tgl);
		}

		if ($bulan) {
			$builder->where('DATE_FORMAT(input_aspirasi.created_at, "%Y-%m")', $bulan);
		}

		if ($nis) {
			$builder->like('input_aspirasi.nis', $nis);
		}

		if ($kategori) {
			$builder->where('input_aspirasi.id_kategori', $kategori);
		}

		return $builder->get()->getResult();
	}
	public function getById($id_pelaporan)
	{
		return $this->db
			->table('input_aspirasi')
			->select('
            input_aspirasi.*,
            kategori.nama_kategori,
            siswa.nis
        ')
			->join('kategori', 'kategori.id_kategori = input_aspirasi.id_kategori', 'left')
			->join('siswa', 'siswa.nis = input_aspirasi.nis', 'left')
			->where('input_aspirasi.id_pelaporan', $id_pelaporan)
			->get()
			->getRow();
	}
	public function aspirasibynis($nis)
	{
		return $this->db->table('input_aspirasi')
			->join('kategori', 'input_aspirasi.id_kategori = kategori.id_kategori')
			->where('input_aspirasi.nis', $nis)
			->orderBy('input_aspirasi.created_at', 'DESC')
			->get()
			->getResult();
	}
	public function feedback()
	{
		return $this->db->table('aspirasi')
			->get()
			->getResult();
	}

	public function join($table, $table2, $on)
	{
		return $this->db->table($table)
			->join($table2, $on)
			->get()
			->getResult();
	}
	public function jwhere($table, $table2, $on, $where)
	{
		return $this->db->table($table)
			->join($table2, $on)
			->where($where)
			->get()
			->getResult();
	}
	public function jwhere1($table, $table2, $on, $where)
	{
		return $this->db->table($table)
			->join($table2, $on)
			->where($where)
			->get()
			->getRow();
	}

	public function jwhere2($table, $table2, $table3, $on, $on2, $where)
	{
		return $this->db->table($table)
			->join($table2, $on)
			->join($table3, $on2)
			->where($where)
			->get()
			->getRow();
	}

	public function create($data)
	{
		$query = $this->db->table($this->table)
			->insert($data);
		return $query;
	}

	public function input($table, $data)
	{
		$this->db->table($table)
			->insert($data);
		return $this->db->insertID();
	}

	public function hapus($table, $where)
	{
		return $this->db->table($table)
			->delete($where);
	}
	public function getWhere($table, $where)
	{
		return $this->db->table($table)
			->getWhere($where)
			->getRow();
	}
	public function edit($table, $data, $where)
	{
		return $this->db->table($table)
			->update($data, $where);
	}
	public function joinw($table, $table2, $on, $w)
	{
		return $this->db->table($table)
			->join($table2, $on)
			->where($w)
			->get()
			->getRow();
	}

}