<?php

namespace App\Controllers;
use App\Models\M_Pengaduan;
use App\Models\M_log;

class Login extends BaseController
{
	public function __construct()
	{
		$this->session = \Config\Services::session();
		$this->M_Pengaduan = new \App\Models\M_Pengaduan();
		helper(['url', 'log']);
	}

	public function index()
	{
		$angka1 = rand(1, 10);
		$angka2 = rand(1, 10);
		$soal = "$angka1 + $angka2";
		session()->set('captcha_jawaban', $angka1 + $angka2);

		echo view('login', ['soal_captcha' => $soal]);
	}
	public function aksi_login()
	{
		$isOnline = $this->request->getPost('is_online');

		if ($isOnline == "1") {
			$recaptcha_secret = "6LfW-uArAAAAAMUqNUbMgjygjENArvbPBjGRkV69";
			$recaptcha_response = $_POST['g-recaptcha-response'];

			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify");
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
				'secret' => $recaptcha_secret,
				'response' => $recaptcha_response
			]));
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_TIMEOUT, 2);

			$response = curl_exec($ch);
			curl_close($ch);

			$response_keys = json_decode($response, true);

			if (empty($response_keys['success'])) {
				return redirect()->back()->with('error', 'reCAPTCHA gagal');
			}

		} else {
			$jawabanUser = $this->request->getPost('captcha_jawaban');
			$jawabanBenar = session()->get('captcha_jawaban');
			if ((int) $jawabanUser !== (int) $jawabanBenar) {
				return redirect()->back()->with('error', 'Jawaban captcha salah!');
			}
		}

		$username = $this->request->getPost('email');
		$password = $this->request->getPost('pswd');

		$model = new M_Pengaduan();

		$user = $model->getWhere('admin', ['username' => $username]);

		if (!$user) {
			return redirect()->back()->with('error', 'Akun tidak ditemukan');
		}

		if ($user->password !== MD5($password)) {
			return redirect()->back()->with('error', 'Password salah. Coba lagi');
		}

		session()->set('u', $user->username);
		return redirect()->to('/dashboard');
	}
	public function logout()
	{
		$id_user = session()->get('u');

		session()->destroy();

		return redirect()->to('/login');
	}

}