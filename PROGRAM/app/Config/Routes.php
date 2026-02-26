<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/login', 'Login::index');
$routes->post('/aksi_login', 'Login::aksi_login');
$routes->get('/logout', 'Login::logout');

$routes->get('/menu', 'Menu::index');

$routes->get('/datamenu', 'Menu::data');
$routes->get('/menu/input', 'Menu::input');
$routes->post('/menu/inputsave', 'Menu::inputsave');
$routes->get('/menu/edit/(:num)', 'Menu::edit/$1');
$routes->post('/menu/editsave', 'Menu::editsave');
$routes->get('/menu/hapus/(:num)', 'Menu::hapus/$1');
$routes->post('/menu/save', 'Menu::save');

$routes->get('/dashboard', 'Dashboard::index');
$routes->get('/log', 'User::log');
$routes->get('/logsession', 'User::session');


$routes->get('/user', 'User::index');
$routes->get('/user/input', 'User::input');
$routes->post('/user/inputsave', 'User::inputsave');
$routes->get('/user/edit/(:num)', 'User::edit/$1');
$routes->post('/user/editsave', 'User::editsave');
$routes->get('/user/hapus/(:num)', 'User::hapus/$1');
$routes->get('/user/reset_password/(:num)', 'User::reset_password/$1');

$routes->get('/level', 'Level::index');
$routes->get('/level/input', 'Level::input');
$routes->post('/level/inputsave', 'Level::inputsave');
$routes->get('/level/edit/(:num)', 'Level::edit/$1');
$routes->post('/level/editsave', 'Level::editsave');
$routes->get('/level/hapus/(:num)', 'Level::hapus/$1');

$routes->get('/kelas', 'Kelas::index');
$routes->get('/kelas/input', 'Kelas::input');
$routes->post('/kelas/inputsave', 'Kelas::inputsave');
$routes->get('/kelas/edit/(:num)', 'Kelas::edit/$1');
$routes->post('/kelas/editsave', 'Kelas::editsave');
$routes->get('/kelas/hapus/(:num)', 'Kelas::hapus/$1');

$routes->get('/jurusan', 'Jurusan::index');
$routes->get('/jurusan/input', 'Jurusan::input');
$routes->post('/jurusan/inputsave', 'Jurusan::inputsave');
$routes->get('/jurusan/edit/(:num)', 'Jurusan::edit/$1');
$routes->post('/jurusan/editsave', 'Jurusan::editsave');
$routes->get('/jurusan/hapus/(:num)', 'Jurusan::hapus/$1');

$routes->get('/siswa', 'Siswa::index');
$routes->get('/siswa/input', 'Siswa::input');
$routes->post('/siswa/inputsave', 'Siswa::inputsave');
$routes->get('/siswa/edit/(:num)', 'Siswa::edit/$1');
$routes->post('/siswa/editsave', 'Siswa::editsave');
$routes->get('/siswa/hapus/(:num)', 'Siswa::hapus/$1');

$routes->get('/kategori', 'Kategori::index');
$routes->get('/kategori/input', 'Kategori::input');
$routes->post('/kategori/inputsave', 'Kategori::inputsave');
$routes->get('/kategori/edit/(:num)', 'Kategori::edit/$1');
$routes->post('/kategori/editsave', 'Kategori::editsave');
$routes->get('/kategori/hapus/(:num)', 'Kategori::hapus/$1');

$routes->get('/logo', 'Logo::index');
$routes->get('/logo/input', 'Logo::input');
$routes->post('/logo/inputsave', 'Logo::inputsave');
$routes->get('/logo/edit/(:num)', 'Logo::edit/$1');
$routes->post('/logo/editsave', 'Logo::editsave');
$routes->get('/logo/hapus/(:num)', 'Logo::hapus/$1');

$routes->get('/aspirasi', 'Aspirasi::index');
$routes->get('/aspirasi/input/(:num)', 'Aspirasi::input/$1');

$routes->post('/aspirasi/inputsave', 'Aspirasi::inputsave');
$routes->get('/aspirasi/edit/(:num)', 'Aspirasi::edit/$1');
$routes->post('/aspirasi/editsave', 'Aspirasi::editsave');
$routes->get('/aspirasi/hapus/(:num)', 'Aspirasi::hapus/$1');
$routes->post('/aspirasi/cekNim', 'Aspirasi::cekNim');
$routes->get('/aspirasi/detail/(:num)', 'Aspirasi::detail/$1');
$routes->post('/aspirasi/update_status', 'Aspirasi::update_status');

$routes->get('/pengaduan', 'Aspirasi::dashboard');
$routes->get('/datapengaduan/(:num)', 'Aspirasi::data/$1');
$routes->get('/datapengaduan/detail/(:num)', 'Aspirasi::detail2/$1');

$routes->get('/guru', 'Guru::index');
$routes->get('/guru/input', 'Guru::input');

$routes->post('/guru/inputsave', 'Guru::inputsave');
$routes->get('/guru/edit/(:num)', 'Guru::edit/$1');
$routes->post('/guru/editsave', 'Guru::editsave');
$routes->get('/guru/hapus/(:num)', 'Guru::hapus/$1');

$routes->get('/kesiswaan', 'Kesiswaan::index');
$routes->get('/kesiswaan/input', 'Kesiswaan::input');
$routes->post('/kesiswaan/inputsave', 'Kesiswaan::inputsave');
$routes->get('/kesiswaan/edit/(:num)', 'Kesiswaan::edit/$1');
$routes->post('/kesiswaan/editsave', 'Kesiswaan::editsave');
$routes->get('/kesiswaan/hapus/(:num)', 'Kesiswaan::hapus/$1');

$routes->get('/rombel', 'Rombel::index');
$routes->get('/rombel/input', 'Rombel::input');
$routes->post('/rombel/inputsave', 'Rombel::inputsave');
$routes->get('/rombel/edit/(:num)', 'Rombel::edit/$1');
$routes->post('/rombel/editsave', 'Rombel::editsave');
$routes->get('/rombel/hapus/(:num)', 'Rombel::hapus/$1');

$routes->get('/ekskul', 'Ekskul::index');
$routes->get('/ekskul/input', 'Ekskul::input');
$routes->post('/ekskul/inputsave', 'Ekskul::inputsave');
$routes->get('/ekskul/edit/(:num)', 'Ekskul::edit/$1');
$routes->post('/ekskul/editsave', 'Ekskul::editsave');
$routes->get('/ekskul/hapus/(:num)', 'Ekskul::hapus/$1');

$routes->get('/jadwal', 'Jadwal::index');
$routes->get('/jadwal/input', 'Jadwal::input');
$routes->post('/jadwal/inputsave', 'Jadwal::inputsave');
$routes->get('/jadwal/edit/(:num)', 'Jadwal::edit/$1');
$routes->post('/jadwal/editsave', 'Jadwal::editsave');
$routes->get('/jadwal/hapus/(:num)', 'Jadwal::hapus/$1');

$routes->get('/pendaftaran', 'Pendaftaran::index');
$routes->get('/pendaftaranapprove', 'Pendaftaran::indexapprove');
$routes->get('/pendaftaran/approve/(:num)', 'Pendaftaran::approve/$1');
$routes->get('/pendaftaran/input', 'Pendaftaran::input');
$routes->post('/pendaftaran/inputsave', 'Pendaftaran::inputsave');
$routes->get('/pendaftaran/edit/(:num)', 'Pendaftaran::edit/$1');
$routes->post('/pendaftaran/editsave', 'Pendaftaran::editsave');
$routes->get('/pendaftaran/hapus/(:num)', 'Pendaftaran::hapus/$1');

$routes->get('/absensi', 'Absensi::index');
$routes->get('/absensi/input', 'Absensi::input');
$routes->post('/absensi/simpan', 'Absensi::simpan');
$routes->get('absensi/detail/(:num)', 'Absensi::detail/$1');
$routes->get('absensi/siswa/(:num)', 'Absensi::siswa/$1');
$routes->get('absensi/datasiswa', 'Absensi::siswaview');

$routes->get('/nilai', 'Nilai::index');
$routes->get('/nilai/input', 'Nilai::input');
$routes->post('/nilai/simpan', 'Nilai::simpan');
$routes->get('nilai/list/(:num)', 'Nilai::list/$1');
$routes->get('nilai/detail/(:num)', 'Nilai::detail/$1');
$routes->get('nilai/siswa/(:num)', 'Nilai::siswa/$1');
$routes->get('nilai/cetak/(:num)', 'Nilai::pdf/$1');
$routes->get('/nilai/nilaisiswa', 'Nilai::indexsiswa');
$routes->get('nilai/pdfsiswa/(:num)', 'Nilai::pdfsiswa/$1');

$routes->get('/nilai/listsiswa', 'Nilai::listSiswaWali');
$routes->get('nilai/ekskulSiswa/(:num)', 'Nilai::ekskulSiswa/$1');


$routes->post('/absensi/inputsave', 'Absensi::inputsave');
$routes->get('/absensi/edit/(:num)', 'Absensi::edit/$1');
$routes->post('/absensi/editsave', 'Absensi::editsave');
$routes->get('/absensi/hapus/(:num)', 'Absensi::hapus/$1');

$routes->post('/updatestatus', 'Todolist::updatestatus');
$routes->get('/input', 'Todolist::input');
$routes->post('/inputsave', 'Todolist::inputsave');
$routes->get('/edit/(:num)', 'Todolist::edit/$1');
$routes->post('/editsave', 'Todolist::editsave');
$routes->get('/delete/(:num)', 'Todolist::delete/$1');
