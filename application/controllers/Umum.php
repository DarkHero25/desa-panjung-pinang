<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Umum extends CI_Controller
{

	public function index()
	{
		$data['data_berita'] = $this->M_umum->tampil_data('berita', 'id');
		$data['data_pengumuman'] = $this->M_umum->tampil_data('pengumuman', 'id');
		$data['data_agenda'] = $this->M_umum->tampil_data('agenda', 'id');
		$data['data_galeri'] = $this->M_umum->tampil_data('galeri', 'id');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/home', $data);
	}
	public function visi_misi()
	{
		$this->load->view('umum/templates/header');
		$this->load->view('umum/visi_misi');
		$this->load->view('umum/templates/footer');
	}
	public function organisasi()
	{
		$this->load->view('umum/templates/header');
		$this->load->view('umum/organisasi');
		$this->load->view('umum/templates/footer');
	}
	public function karang_taruna()
	{
		$this->load->view('umum/templates/header');
		$this->load->view('umum/karang_taruna');
		$this->load->view('umum/templates/footer');
	}

	public function pkk()
	{
		$this->load->view('umum/templates/header');
		$this->load->view('umum/pkk');
		$this->load->view('umum/templates/footer');
	}
	public function profil_desa()
	{
		$this->load->view('umum/templates/header');
		$this->load->view('umum/profil_desa');
		$this->load->view('umum/templates/footer');
	}
	public function bantuan()
	{
		$data['count_tahun'] = $this->M_umum->count_data('tahun');
		$data['count_masyarakat'] = $this->M_umum->count_data('masyarakat');
		$data['count_bantuan'] = $this->M_umum->count_data('bantuan');
		$data['count_kk'] = $this->M_umum->count_data_kk('user');

		$data['bantuan'] = $this->M_umum->tampil_data('bantuan', 'id');
		$data['tahun'] = $this->M_umum->tampil_data('tahun', 'id');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/bantuan', $data);
		$this->load->view('umum/templates/footer');
	}
	public function profil($id, $role)
	{
		if (!$this->session->userdata('id')) {
			// Set a flash message for alerting the user to log in first
			$this->session->set_flashdata('pesan', '
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					<strong>Maaf!</strong> Login Terlebih Dahulu !
				</div>
			');

			// Redirect to the login page
			redirect('umum/login');
		}
		// $data['masyarakat'] = $this->M_umum->tampil_data_masyarakat();
		if ($role == "Masyarakat") {
			$data['user'] = $this->M_umum->tampil_data_masyarakat_row($id);
		} else {
			$data['user'] = $this->M_umum->get_where_row('user', 'id', $id);
		}
		// $data['level'] = $role;
		$data['jk_options'] = $this->M_umum->get_enum_values('masyarakat', 'jk');
		$data['agama_options'] = $this->M_umum->get_enum_values('masyarakat', 'agama');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/profil', $data);
	}
	public function pelayanan()
	{

		$data = array();

		// Daftar tabel yang ingin Anda ambil datanya
		$tables = array('domisili', 'kehilangan', 'kematian', 'pindah_desa', 'rekomendasi', 'tidak_mampu', 'usaha');

		foreach ($tables as $table) {
			$result = $this->M_umum->tampil_data($table, 'id');
			foreach ($result as $row) {
				$row->source_table = $table; // Tambahkan informasi tentang tabel asal
				$data[] = $row;
			}
		}

		$data['data'] = $data;
		$data['count_domisili'] = $this->M_umum->count_data('domisili');
		$data['count_kematian'] = $this->M_umum->count_data('kematian');
		$data['count_pindah_desa'] = $this->M_umum->count_data('pindah_desa');
		$data['count_usaha'] = $this->M_umum->count_data('usaha');
		$data['count_kehilangan'] = $this->M_umum->count_data('kehilangan');
		$data['count_tidak_mampu'] = $this->M_umum->count_data('tidak_mampu');
		$data['count_rekomendasi'] = $this->M_umum->count_data('rekomendasi');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/pelayanan', $data);
		$this->load->view('umum/templates/footer');
	}
	public function form_domisili($url, $ket, $db)
	{
		if (!$this->session->userdata('id')) {
			// Set a flash message for alerting the user to log in first
			$this->session->set_flashdata('pesan', '
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					<strong>Maaf!</strong> Login Terlebih Dahulu !
				</div>
			');

			// Redirect to the login page
			redirect('umum/login');
		}
		$data['ket'] = $ket;
		$data['url'] = $url;
		$data['db'] = $db;

		$data['jk_options'] = $this->M_umum->get_enum_values('domisili', 'jk');
		$data['agama_options'] = $this->M_umum->get_enum_values('domisili', 'agama');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/form_domisili', $data);
		$this->load->view('umum/templates/footer');
	}
	public function form_kematian($url, $ket, $db)
	{
		if (!$this->session->userdata('id')) {
			// Set a flash message for alerting the user to log in first
			$this->session->set_flashdata('pesan', '
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					<strong>Maaf!</strong> Login Terlebih Dahulu !
				</div>
			');

			// Redirect to the login page
			redirect('umum/login');
		}
		$data['ket'] = $ket;
		$data['url'] = $url;
		$data['db'] = $db;

		$data['jk_options'] = $this->M_umum->get_enum_values('domisili', 'jk');
		$this->load->view('umum/templates/header');
		$this->load->view('umum/form_kematian', $data);
		$this->load->view('umum/templates/footer');
	}
	public function form_pindah_desa($url, $ket, $db)
	{
		if (!$this->session->userdata('id')) {
			// Set a flash message for alerting the user to log in first
			$this->session->set_flashdata('pesan', '
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					<strong>Maaf!</strong> Login Terlebih Dahulu !
				</div>
			');

			// Redirect to the login page
			redirect('umum/login');
		}
		$data['ket'] = $ket;
		$data['url'] = $url;
		$data['db'] = $db;

		$data['agama_options'] = $this->M_umum->get_enum_values('pindah_desa', 'agama');
		$data['status_kawin_options'] = $this->M_umum->get_enum_values('pindah_desa', 'status_kawin');
		$data['kewarganegaraan_options'] = $this->M_umum->get_enum_values('pindah_desa', 'kewarganegaraan');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/form_pindah_desa', $data);
		$this->load->view('umum/templates/footer');
	}
	public function form_usaha($url, $ket, $db)
	{
		if (!$this->session->userdata('id')) {
			// Set a flash message for alerting the user to log in first
			$this->session->set_flashdata('pesan', '
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					<strong>Maaf!</strong> Login Terlebih Dahulu !
				</div>
			');

			// Redirect to the login page
			redirect('umum/login');
		}
		$data['ket'] = $ket;
		$data['url'] = $url;
		$data['db'] = $db;

		$this->load->view('umum/templates/header');
		$this->load->view('umum/form_usaha', $data);
		$this->load->view('umum/templates/footer');
	}
	public function form_kehilangan($url, $ket, $db)
	{
		if (!$this->session->userdata('id')) {
			// Set a flash message for alerting the user to log in first
			$this->session->set_flashdata('pesan', '
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					<strong>Maaf!</strong> Login Terlebih Dahulu !
				</div>
			');

			// Redirect to the login page
			redirect('umum/login');
		}
		$data['ket'] = $ket;
		$data['url'] = $url;
		$data['db'] = $db;

		$data['jk_options'] = $this->M_umum->get_enum_values('domisili', 'jk');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/form_kehilangan', $data);
		$this->load->view('umum/templates/footer');
	}
	public function form_tidak_mampu($url, $ket, $db)
	{
		if (!$this->session->userdata('id')) {
			// Set a flash message for alerting the user to log in first
			$this->session->set_flashdata('pesan', '
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					<strong>Maaf!</strong> Login Terlebih Dahulu !
				</div>
			');

			// Redirect to the login page
			redirect('umum/login');
		}
		$data['ket'] = $ket;
		$data['url'] = $url;
		$data['db'] = $db;

		$data['jk_options'] = $this->M_umum->get_enum_values('tidak_mampu', 'jk');
		$data['agama_options'] = $this->M_umum->get_enum_values('tidak_mampu', 'agama');
		$data['status_kawin_options'] = $this->M_umum->get_enum_values('tidak_mampu', 'status_kawin');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/form_tidak_mampu', $data);
		$this->load->view('umum/templates/footer');
	}
	public function form_rekomendasi($url, $ket, $db)
	{
		if (!$this->session->userdata('id')) {
			// Set a flash message for alerting the user to log in first
			$this->session->set_flashdata('pesan', '
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					<strong>Maaf!</strong> Login Terlebih Dahulu !
				</div>
			');

			// Redirect to the login page
			redirect('umum/login');
		}
		$data['ket'] = $ket;
		$data['url'] = $url;
		$data['db'] = $db;

		$this->load->view('umum/templates/header');
		$this->load->view('umum/form_rekomendasi', $data);
		$this->load->view('umum/templates/footer');
	}
	public function grafik_pelayanan()
	{
		$data['jumlah_domisili'] = $this->M_umum->jumlah_data('domisili');
		$data['jumlah_kematian'] = $this->M_umum->jumlah_data('kematian');
		$data['jumlah_tidak_mampu'] = $this->M_umum->jumlah_data('tidak_mampu');
		$data['jumlah_rekomendasi'] = $this->M_umum->jumlah_data('rekomendasi');
		$data['jumlah_pindah_desa'] = $this->M_umum->jumlah_data('pindah_desa');
		$data['jumlah_usaha'] = $this->M_umum->jumlah_data('usaha');
		$data['jumlah_kehilangan'] = $this->M_umum->jumlah_data('kehilangan');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/grafik_pelayanan', $data);
		$this->load->view('umum/templates/footer');
	}
	public function login()
	{
		$data['level_options'] = $this->M_umum->get_enum_values('user', 'level');
		$this->load->view('umum/templates/header');
		$this->load->view('umum/login', $data);
	}
	public function dashboard_surat($url, $ket, $db)
	{
		if (!$this->session->userdata('id')) {
			// Set a flash message for alerting the user to log in first
			$this->session->set_flashdata('pesan', '
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					<strong>Maaf!</strong> Login Terlebih Dahulu !
				</div>
			');

			// Redirect to the login page
			redirect('umum/login');
		}
		$data['ket'] = $ket;
		$data['url'] = $url;
		$data['db'] = $db;

		$data['jumlah_surat'] = $this->M_umum->jumlah_data($db);
		$data['jumlah_surat_acc'] = $this->M_umum->jumlah_data_where($db, 'Acc');
		$data['jumlah_surat_pending'] = $this->M_umum->jumlah_data_where($db, 'Pending');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/dashboard_surat', $data);
		$this->load->view('umum/templates/footer');
	}
	public function daftar_surat($url, $ket, $db, $status = null)
	{
		if (!$this->session->userdata('id')) {
			// Set a flash message for alerting the user to log in first
			$this->session->set_flashdata('pesan', '
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					<strong>Maaf!</strong> Login Terlebih Dahulu !
				</div>
			');

			// Redirect to the login page
			redirect('umum/login');
		}
		$data['ket'] = $ket;
		$data['url'] = $url;
		$data['db'] = $db;
		$id_pengaju = $this->session->userdata('id');
		$level = $this->session->userdata('level');
		if (isset($status)) {
			if ($level == 'Admin' || $level == 'Sekdes') {
				$data['data'] = $this->M_umum->tampil_data_by_status($db, 'id', $status, 'status');
			} else {
				$data['data'] = $this->M_umum->tampil_data_by_user_by_status($db, 'id', $status, 'status', $id_pengaju, 'id_pengaju');
			}
		} else {
			if ($level == 'Admin' || $level == 'Sekdes') {
				$data['data'] = $this->M_umum->tampil_data($db, 'id');
			} else {
				$data['data'] = $this->M_umum->tampil_data_by_user($db, 'id', 'id_pengaju', $id_pengaju);
			}
		}

		$this->load->view('umum/templates/header');
		$this->load->view('umum/daftar_surat', $data);
		$this->load->view('umum/templates/footer');
	}
	public function daftar_blt()
	{
		if (!$this->session->userdata('id')) {
			// Set a flash message for alerting the user to log in first
			$this->session->set_flashdata('pesan', '
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					<strong>Maaf!</strong> Login Terlebih Dahulu !
				</div>
			');

			// Redirect to the login page
			redirect('umum/login');
		}
		$id_tahun = intval($this->input->get('id_tahun'));
		$data['datas'] = $this->M_umum->tampil_data('tahun', 'id');
		if ($id_tahun) {
			$data['bantuan'] = $this->M_umum->tampil_data_where_not('bantuan', 'id', 'id_tahun', $id_tahun, 'nik');
		}
		$this->load->view('umum/templates/header');
		$this->load->view('umum/daftar_blt', $data);
		$this->load->view('umum/templates/footer');
	}

	public function penilaian($nik_uniq)
	{
		$data['id'] = $nik_uniq;
		$data['data'] = $this->M_umum->get_by_id('masyarakat', 'nik', $nik_uniq);

		$this->load->view('umum/templates/header');
		$this->load->view('umum/penilaian', $data);
		$this->load->view('umum/templates/footer');
	}
	public function daftar_masyarakat()
	{
		if (!$this->session->userdata('id')) {
			// Set a flash message for alerting the user to log in first
			$this->session->set_flashdata('pesan', '
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					<strong>Maaf!</strong> Login Terlebih Dahulu !
				</div>
			');

			// Redirect to the login page
			redirect('umum/login');
		}

		$data['masyarakat'] = $this->M_umum->tampil_data_masyarakat();

		$data['jk_options'] = $this->M_umum->get_enum_values('masyarakat', 'jk');
		$data['agama_options'] = $this->M_umum->get_enum_values('masyarakat', 'agama');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/daftar_masyarakat', $data);
		$this->load->view('umum/templates/footer');
	}
	public function input_masyarakat()
	{
		try {
			$nama = $this->input->post('nama');
			$nik = $this->input->post('nik');
			$no_rekening = $this->input->post('no_rekening');
			$bank = $this->input->post('bank');
			$jk = $this->input->post('jk');
			$agama = $this->input->post('agama');
			$tempat_lahir = $this->input->post('tempat_lahir');
			$tanggal_lahir = $this->input->post('tanggal_lahir');
			$alamat = $this->input->post('alamat');
			$username = $this->input->post('username');
			$password = $this->input->post('password');
			$email = $this->input->post('email');
			$level = 'Masyarakat';

			$data_user = array(
				'username' => $username,
				'password' => md5($password),
				'level' => $level,
			);
			// Insert data into 'user' table
			$this->db->insert('user', $data_user);

			// Get the ID of the newly inserted user
			$id_pengaju = $this->db->insert_id();
			$data_masyarakat = array(
				'id_pengaju' => $id_pengaju,
				'nama' => $nama,
				'nik' => $nik,
				'jk' => $jk,
				'agama' => $agama,
				'tempat_lahir' => $tempat_lahir,
				'tanggal_lahir' => $tanggal_lahir,
				'alamat' => $alamat,
				'username' => $username,
				'password' => $password,
				'email' => $email,
			);

			// Insert data into 'masyarakat' table
			$this->db->insert('masyarakat', $data_masyarakat);

			$data_bantuan = array(
				'id_pengaju' => $id_pengaju,
				'nama' => $nama,
				'nik' => $nik,
				'bank' => $bank,
				'no_rekening' => $no_rekening,
				'status' => 'Penilaian',
			);

			// Insert data into 'bantuan' table
			$this->db->insert('bantuan', $data_bantuan);

			$this->session->set_flashdata('pesan', '
                <div class="alert alert-success alert-dismissible fade show" role="alert">
					<strong>Selamat Anda Sudah Berhasil Menambah Masyarakat ! </strong>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
            ');
			redirect('umum/daftar_masyarakat');
		} catch (Exception $e) {
			// Handle error here
			$error_message = $e->getMessage();

			// Send error message as JSON response
			header('Content-Type: application/json');
			echo json_encode(['error' => $error_message]);
			http_response_code(500); // Set status code to 500 (Internal Server Error)
		}
	}
	public function edit_masyarakat($nik_uniq)
	{
		try {
			$nama = $this->input->post('nama');
			$nik = $this->input->post('nik');
			$no_rekening = $this->input->post('no_rekening');
			$bank = $this->input->post('bank');
			$jk = $this->input->post('jk');
			$agama = $this->input->post('agama');
			$tempat_lahir = $this->input->post('tempat_lahir');
			$tanggal_lahir = $this->input->post('tanggal_lahir');
			$alamat = $this->input->post('alamat');
			$username = $this->input->post('username');
			$password = $this->input->post('password');
			$email = $this->input->post('email');


			$data_masyarakat = array(
				'nama' => $nama,
				'nik' => $nik,
				'jk' => $jk,
				'agama' => $agama,
				'tempat_lahir' => $tempat_lahir,
				'tanggal_lahir' => $tanggal_lahir,
				'alamat' => $alamat,
				'username' => $username,
				'password' => $password,
				'email' => $email,
			);

			// Insert data into 'masyarakat' table
			$this->db->where('nik', $nik_uniq);
			$this->db->update('masyarakat', $data_masyarakat);

			$data_bantuan = array(
				'nama' => $nama,
				'nik' => $nik,
				'no_rekening' => $no_rekening,
				'bank' => $bank,
			);

			// Insert data into 'bantuan' table
			$this->db->where('nik', $nik_uniq);
			$this->db->update('bantuan', $data_bantuan);

			$this->session->set_flashdata('pesan', '
                <div class="alert alert-success alert-dismissible fade show" role="alert">
					<strong>Data terupdate ! </strong>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
            ');
			redirect('umum/daftar_masyarakat');
		} catch (Exception $e) {
			// Handle error here
			$error_message = $e->getMessage();

			// Send error message as JSON response
			header('Content-Type: application/json');
			echo json_encode(['error' => $error_message]);
			http_response_code(500); // Set status code to 500 (Internal Server Error)
		}
	}
	public function edit_akun($id)
	{
		try {
			$nama = $this->input->post('nama');
			$nik = $this->input->post('nik');
			$no_rekening = $this->input->post('no_rekening');
			$bank = $this->input->post('bank');
			$jk = $this->input->post('jk');
			$agama = $this->input->post('agama');
			$tempat_lahir = $this->input->post('tempat_lahir');
			$tanggal_lahir = $this->input->post('tanggal_lahir');
			$alamat = $this->input->post('alamat');
			$username = $this->input->post('username');
			$password = $this->input->post('password');
			$email = $this->input->post('email');
			$level = 'Masyarakat';

			$foto = $_FILES['foto']['name'];
			// Cek apakah kk baru diunggah
			if (!empty($foto)) {
				// Hapus ktp lama dari server
				$old_foto = $this->db->select('foto')->get_where('user', ['id' => $id])->row()->foto;
				if (!empty($old_foto)) {
					$file_path = FCPATH . 'assets/foto/' . $old_foto;
					if (file_exists($file_path)) {
						unlink($file_path);
					}
				}
				// Upload foto baru
				$config['upload_path'] = FCPATH . 'assets/foto/';
				$config['allowed_types'] = 'gif|jpg|png|jpeg';
				$config['max_size'] = 10048;
				$config['encrypt_name'] = TRUE;
				$this->load->library('upload', $config);
				if ($this->upload->do_upload('foto')) {
					$foto = $this->upload->data('file_name');
				} else {
					// Jika upload foto baru gagal
					$error = array('error' => $this->upload->display_errors());
					$this->session->set_flashdata('pesan', '
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <strong>Gagal!</strong> ' .  $error . '
                    </div>
                	');
					redirect('umum/profil/' . $id . '/' . $this->session->userdata('level'));
				}
			} else {
				// Jika tidak ada ktp baru yang diunggah, gunakan ktp lama
				$foto = null;
			}
			$data_user = array(
				'username' => $username,
				'password' => md5($password),
				'level' => $level,
				'foto' => $foto,
			);
			// Insert data into 'user' table
			$this->db->where('id', $id);
			$this->db->update('user', $data_user);

			$data_masyarakat = array(
				'id_pengaju' => $id,
				'nama' => $nama,
				'nik' => $nik,
				'jk' => $jk,
				'agama' => $agama,
				'tempat_lahir' => $tempat_lahir,
				'tanggal_lahir' => $tanggal_lahir,
				'alamat' => $alamat,
				'username' => $username,
				'password' => $password,
				'email' => $email,
			);

			// Insert data into 'masyarakat' table
			$this->db->where('id_pengaju', $id);
			$this->db->update('masyarakat', $data_masyarakat);

			$data_bantuan = array(
				'id_pengaju' => $id,
				'nama' => $nama,
				'nik' => $nik,
				'no_rekening' => $no_rekening,
				'bank' => $bank,
				'status' => 'Penilaian',
			);

			// Insert data into 'bantuan' table
			$this->db->where('id_pengaju', $id);
			$this->db->update('bantuan', $data_bantuan);

			$this->session->set_flashdata('pesan', '
                <div class="alert alert-success alert-dismissible fade show" role="alert">
					<strong>Selamat Anda Sudah Berhasil Edit Akun ! </strong>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
            ');
			redirect('umum/profil/' . $id . '/' . $this->session->userdata('level'));
		} catch (Exception $e) {
			// Handle error here
			$error_message = $e->getMessage();

			// Send error message as JSON response
			header('Content-Type: application/json');
			echo json_encode(['error' => $error_message]);
			http_response_code(500); // Set status code to 500 (Internal Server Error)
		}
	}

	public function edit_username($id)
	{
		try {
			$username = $this->input->post('username');
			$password = $this->input->post('password');

			$foto = $_FILES['foto']['name'];
			// Cek apakah kk baru diunggah
			if (!empty($foto)) {
				// Hapus ktp lama dari server
				$old_foto = $this->db->select('foto')->get_where('user', ['id' => $id])->row()->foto;
				if (!empty($old_foto)) {
					$file_path = FCPATH . 'assets/foto/' . $old_foto;
					if (file_exists($file_path)) {
						unlink($file_path);
					}
				}
				// Upload foto baru
				$config['upload_path'] = FCPATH . 'assets/foto/';
				$config['allowed_types'] = 'gif|jpg|png|jpeg';
				$config['max_size'] = 10048;
				$config['encrypt_name'] = TRUE;
				$this->load->library('upload', $config);
				if ($this->upload->do_upload('foto')) {
					$foto = $this->upload->data('file_name');
				} else {
					// Jika upload foto baru gagal
					$error = array('error' => $this->upload->display_errors());
					$this->session->set_flashdata('pesan', '
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <strong>Gagal!</strong> ' .  $error . '
                    </div>
                	');
					redirect('umum/profil/' . $id . '/' . $this->session->userdata('level'));
				}
			} else {
				// Jika tidak ada ktp baru yang diunggah, gunakan ktp lama
				$foto = null;
			}
			$data_user = array(
				'username' => $username,
				'password' => md5($password),
				'foto' => $foto,
			);
			// Insert data into 'user' table
			$this->db->where('id', $id);
			$this->db->update('user', $data_user);

			$this->session->set_flashdata('pesan', '
                <div class="alert alert-success alert-dismissible fade show" role="alert">
					<strong>Selamat Anda Sudah Berhasil Edit Akun ! </strong>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
            ');
			redirect('umum/profil/' . $id . '/' . $this->session->userdata('level'));
		} catch (Exception $e) {
			// Handle error here
			$error_message = $e->getMessage();

			// Send error message as JSON response
			header('Content-Type: application/json');
			echo json_encode(['error' => $error_message]);
			http_response_code(500); // Set status code to 500 (Internal Server Error)
		}
	}
	public function hapus_masyarakat($nik_uniq)
	{
		$nik = array('nik' => $nik_uniq);
		// Hapus data dari database
		$this->M_umum->delete($nik, 'masyarakat');
		$this->M_umum->delete($nik, 'bantuan');

		$message = 'Data Berhasil dihapus';
		$this->session->set_flashdata('pesan', '
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Selamat ! </strong>' . $message . '
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        ');
		redirect('umum/daftar_masyarakat/');
	}
	public function form_registrasi()
	{
		$data['jk_options'] = $this->M_umum->get_enum_values('masyarakat', 'jk');
		$data['agama_options'] = $this->M_umum->get_enum_values('masyarakat', 'agama');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/form_registrasi', $data);
	}
	public function registrasi()
	{
		try {
			$nama = $this->input->post('nama');
			$nik = $this->input->post('nik');
			$bank = $this->input->post('bank');
			$no_rekening = $this->input->post('no_rekening');
			$jk = $this->input->post('jk');
			$agama = $this->input->post('agama');
			$tempat_lahir = $this->input->post('tempat_lahir');
			$tanggal_lahir = $this->input->post('tanggal_lahir');
			$alamat = $this->input->post('alamat');
			$username = $this->input->post('username');
			$password = $this->input->post('password');
			$email = $this->input->post('email');
			$level = 'Masyarakat';

			$data_user = array(
				'username' => $username,
				'password' => md5($password),
				'level' => $level,
			);

			// Insert data into 'user' table
			$this->db->insert('user', $data_user);

			// Get the ID of the newly inserted user
			$id_pengaju = $this->db->insert_id();

			$data_masyarakat = array(
				'id_pengaju' => $id_pengaju,
				'nama' => $nama,
				'nik' => $nik,
				'jk' => $jk,
				'agama' => $agama,
				'tempat_lahir' => $tempat_lahir,
				'tanggal_lahir' => $tanggal_lahir,
				'alamat' => $alamat,
				'username' => $username,
				'password' => $password,
				'email' => $email,
			);

			// Insert data into 'masyarakat' table
			$this->db->insert('masyarakat', $data_masyarakat);

			$data_bantuan = array(
				'id_pengaju' => $id_pengaju,
				'nama' => $nama,
				'nik' => $nik,
				'bank' => $bank,
				'no_rekening' => $no_rekening,
				'status' => 'Penilaian',
			);

			// Insert data into 'bantuan' table
			$this->db->insert('bantuan', $data_bantuan);

			$this->session->set_flashdata('pesan', '
                <div class="alert alert-success alert-dismissible fade show" role="alert">
					<strong>Selamat Anda Sudah Berhasil Mendaftar, silahkan login ! </strong>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
            ');
			redirect('umum/login');
		} catch (Exception $e) {
			// Handle error here
			$error_message = $e->getMessage();

			// Send error message as JSON response
			header('Content-Type: application/json');
			echo json_encode(['error' => $error_message]);
			http_response_code(500); // Set status code to 500 (Internal Server Error)
		}
	}
	public function check_username()
	{
		$username = $this->input->post('username');
		if (empty($username)) {
			echo json_encode(['status' => 'error', 'message' => 'No username provided']);
			return;  // Adding a return after sending response
		}
		$this->load->model('M_umum');  // Ensure model is loaded
		$result = $this->M_umum->is_username_exist($username);
		echo json_encode(['status' => $result ? 'taken' : 'available']);
	}
	public function pdf($id, $db)
	{

		// Get data by ID
		$data['data_pemohon'] = $this->M_umum->get_by_id($db, 'id', $id);

		if ($data['data_pemohon']) {
			if (!empty($data['data_pemohon']['nama'])) {
				$nama = $data['data_pemohon']['nama'];
			} else {
				$nama = $data['data_pemohon']['pemilik'];
			}
		} else {
			show_404();
		}


		$this->load->view('umum/' . $db, $data);

		$html = $this->output->get_output();

		$this->dompdf->loadHtml($html);
		$this->dompdf->setPaper('A4', 'portrait');
		$this->dompdf->render();
		$this->dompdf->stream("Surat_$nama.pdf", array("Attachment" => 0));
	}
	public function tahun_blt()
	{
		if (!$this->session->userdata('id')) {
			// Set a flash message for alerting the user to log in first
			$this->session->set_flashdata('pesan', '
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					<strong>Maaf!</strong> Login Terlebih Dahulu !
				</div>
			');

			// Redirect to the login page
			redirect('umum/login');
		}

		$data['datas'] = $this->M_umum->tampil_data('tahun', 'id');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/tahun_blt', $data);
		$this->load->view('umum/templates/footer');
	}
	public function daftar_blt_tahun($id_tahun)
	{
		if (!$this->session->userdata('id')) {
			// Set a flash message for alerting the user to log in first
			$this->session->set_flashdata('pesan', '
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					<strong>Maaf!</strong> Login Terlebih Dahulu !
				</div>
			');

			// Redirect to the login page
			redirect('umum/login');
		}

		$data['bantuan'] = $this->M_umum->tampil_data_where_not('bantuan', 'id', 'id_tahun', $id_tahun, 'nik');
		$data['datas'] = $this->M_umum->tampil_data('tahun', 'id');
		$data['id_tahun'] = $id_tahun;
		

		$this->load->view('umum/templates/header');
		$this->load->view('umum/daftar_blt_tahun', $data);
		$this->load->view('umum/templates/footer');
	}



	public function hapus_bantuan_tahun($id, $id_tahun, $nik)
	{
		// Cek jumlah entri dengan nik yang sama
		$this->db->where('nik', $nik);
		$this->db->from('bantuan');
		$count = $this->db->count_all_results();

		if ($count > 1) {
			// Jika lebih dari satu entri, hapus data sesuai id
			$this->db->where('id', $id);
			$this->db->delete('bantuan');
		} else {
			// Jika hanya satu entri, kosongkan kolom id_tahun
			$this->db->where('nik', $nik);
			$this->db->update('bantuan', ['id_tahun' => NULL]);
		}

		// Set flash message
		$this->session->set_flashdata('pesan', '
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <strong>Berhasil !</strong> Masyarakat dihapus !
        </div>
    ');

		// Redirect
		redirect('umum/daftar_blt/?id_tahun=' . $id_tahun);
	}
	public function update_status_bantuan($id, $id_tahun)
	{
		$kelayakan = $this->input->post('kelayakan');
		$data = array(
			'kelayakan' => $kelayakan,
		);
		$this->db->where('id', $id);
		$this->db->update('bantuan', $data);

		$this->session->set_flashdata('pesan', '
                <div class="alert alert-success alert-dismissible fade show" role="alert">
					<strong>Data Berhasil Diupdate ! </strong>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
            ');
		redirect('umum/daftar_blt/?id_tahun=' . $id_tahun);
	}

	public function update_bantuan($id_pengaju, $id_tahun)
	{
		$bank = $this->input->post('bank');
		$no_rekening = $this->input->post('no_rekening');
		$data = array(
			'bank' => $bank,
			'no_rekening' => $no_rekening,
		);
		$this->db->where('id_pengaju', $id_pengaju);
		$this->db->where('id_tahun', $id_tahun);
		$this->db->update('bantuan', $data);

		$this->session->set_flashdata('pesan', '
                <div class="alert alert-success alert-dismissible fade show" role="alert">
					<strong>Bank Dan Rekening Berhasil di Sesuaikan ! </strong>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
            ');
		redirect('umum/daftar_blt/?id_tahun=' . $id_tahun);
	}

	public function daftar_kk()
	{
		if (!$this->session->userdata('id')) {
			// Set a flash message for alerting the user to log in first
			$this->session->set_flashdata('pesan', '
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					<strong>Maaf!</strong> Login Terlebih Dahulu !
				</div>
			');

			// Redirect to the login page
			redirect('umum/login');
		}

		$data['user'] = $this->M_umum->tampil_where('user', 'id', ['no_kk !=' => null]);

		$data['jk_options'] = $this->M_umum->get_enum_values('masyarakat', 'jk');
		$data['agama_options'] = $this->M_umum->get_enum_values('masyarakat', 'agama');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/daftar_kk', $data);
		$this->load->view('umum/templates/footer');
	}
	public function tentang_kami()
	{
		$this->load->view('umum/templates/header');
		$this->load->view('umum/tentang_kami');
		$this->load->view('umum/templates/footer');
	}
	public function galeri()
	{
		$data['data'] = $this->M_umum->tampil_data('galeri', 'id');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/galeri', $data);
		$this->load->view('umum/templates/footer');
	}
	public function berita($id = null)
	{
		if ($id) {
			$data['data'] = $this->M_umum->tampil_data_where('berita', 'id', 'id_kategori', $id);
			$data['data_all'] = $this->M_umum->tampil_data('berita', 'id');
		} else {

			$data['data'] = $this->M_umum->tampil_data('berita', 'id');
			$data['data_all'] = $this->M_umum->tampil_data('berita', 'id');
		}

		$data['data_kategori'] = $this->M_umum->tampil_data('kategori', 'id');
		$data['id_kategori'] = $id;

		$this->load->view('umum/templates/header');
		$this->load->view('umum/berita', $data);
		$this->load->view('umum/templates/footer');
	}
	public function detail_berita()
	{
		$this->load->view('umum/templates/header');
		$this->load->view('umum/detail_berita');
		$this->load->view('umum/templates/footer');
	}
	public function pengumuman()
	{
		$data['data'] = $this->M_umum->tampil_data('pengumuman', 'id');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/pengumuman', $data);
		$this->load->view('umum/templates/footer');
	}
	public function detail_pengumuman()
	{
		$this->load->view('umum/templates/header');
		$this->load->view('umum/detail_pengumuman');
		$this->load->view('umum/templates/footer');
	}
	public function agenda()
	{
		$data['data'] = $this->M_umum->tampil_data('agenda', 'id');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/agenda', $data);
		$this->load->view('umum/templates/footer');
	}
	public function detail_agenda()
	{
		$this->load->view('umum/templates/header');
		$this->load->view('umum/detail_agenda');
		$this->load->view('umum/templates/footer');
	}
	public function panel_informasi()
	{
		$data['count_berita'] = $this->M_umum->count_data('berita');
		$data['count_pengumuman'] = $this->M_umum->count_data('pengumuman');
		$data['count_agenda'] = $this->M_umum->count_data('agenda');
		$data['count_galeri'] = $this->M_umum->count_data('galeri');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/panel_informasi', $data);
		$this->load->view('umum/templates/footer');
	}

	public function daftar_berita()
	{
		if (!$this->session->userdata('id')) {
			// Set a flash message for alerting the user to log in first
			$this->session->set_flashdata('pesan', '
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					<strong>Maaf!</strong> Login Terlebih Dahulu !
				</div>
			');

			// Redirect to the login page
			redirect('umum/login');
		}

		$data['data'] = $this->M_umum->tampil_data('berita', 'id');
		$data['data_kategori'] = $this->M_umum->tampil_data('kategori', 'id');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/daftar_berita', $data);
		$this->load->view('umum/templates/footer');
	}
	public function tambah_berita()
	{
		$data['data_kategori'] = $this->M_umum->tampil_data('kategori', 'id');
		$this->load->view('umum/templates/header');
		$this->load->view('umum/form_berita', $data);
		$this->load->view('umum/templates/footer');
	}

	public function daftar_pengumuman()
	{
		if (!$this->session->userdata('id')) {
			// Set a flash message for alerting the user to log in first
			$this->session->set_flashdata('pesan', '
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					<strong>Maaf!</strong> Login Terlebih Dahulu !
				</div>
			');

			// Redirect to the login page
			redirect('umum/login');
		}

		$data['data'] = $this->M_umum->tampil_data('pengumuman', 'id');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/daftar_pengumuman', $data);
		$this->load->view('umum/templates/footer');
	}
	public function tambah_pengumuman()
	{
		$this->load->view('umum/templates/header');
		$this->load->view('umum/form_pengumuman');
		$this->load->view('umum/templates/footer');
	}

	public function daftar_agenda()
	{
		if (!$this->session->userdata('id')) {
			// Set a flash message for alerting the user to log in first
			$this->session->set_flashdata('pesan', '
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					<strong>Maaf!</strong> Login Terlebih Dahulu !
				</div>
			');

			// Redirect to the login page
			redirect('umum/login');
		}

		$data['data'] = $this->M_umum->tampil_data('agenda', 'id');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/daftar_agenda', $data);
		$this->load->view('umum/templates/footer');
	}
	public function tambah_agenda()
	{
		$this->load->view('umum/templates/header');
		$this->load->view('umum/form_agenda');
		$this->load->view('umum/templates/footer');
	}

	public function daftar_galeri()
	{
		if (!$this->session->userdata('id')) {
			// Set a flash message for alerting the user to log in first
			$this->session->set_flashdata('pesan', '
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					<strong>Maaf!</strong> Login Terlebih Dahulu !
				</div>
			');

			// Redirect to the login page
			redirect('umum/login');
		}

		$data['data'] = $this->M_umum->tampil_data('galeri', 'id');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/daftar_galeri', $data);
		$this->load->view('umum/templates/footer');
	}
	public function tambah_galeri()
	{
		$this->load->view('umum/templates/header');
		$this->load->view('umum/form_galeri');
		$this->load->view('umum/templates/footer');
	}
	public function daftar_keluarga($id)
	{
		if (!$this->session->userdata('id')) {
			// Set a flash message for alerting the user to log in first
			$this->session->set_flashdata('pesan', '
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					<strong>Maaf!</strong> Login Terlebih Dahulu !
				</div>
			');

			// Redirect to the login page
			redirect('umum/login');
		}

		$data['masyarakat'] = $this->M_umum->tampil_data_masyarakat_id($id);
		$data['kk'] = $this->M_umum->get_by_id('user', 'id', $id);

		$data['jk_options'] = $this->M_umum->get_enum_values('masyarakat', 'jk');
		$data['agama_options'] = $this->M_umum->get_enum_values('masyarakat', 'agama');

		$this->load->view('umum/templates/header');
		$this->load->view('umum/daftar_keluarga', $data);
		$this->load->view('umum/templates/footer');
	}
	public function input_keluarga($id)
	{
		try {
			$nama = $this->input->post('nama');
			$nik = $this->input->post('nik');
			$no_rekening = $this->input->post('no_rekening');
			$bank = $this->input->post('bank');
			$jk = $this->input->post('jk');
			$agama = $this->input->post('agama');
			$tempat_lahir = $this->input->post('tempat_lahir');
			$tanggal_lahir = $this->input->post('tanggal_lahir');
			$alamat = $this->input->post('alamat');
			$username = $this->input->post('username');
			$password = $this->input->post('password');
			$email = $this->input->post('email');
			$sebagai = $this->input->post('sebagai');

			$data_masyarakat = array(
				'id_pengaju' => $id,
				'nama' => $nama,
				'nik' => $nik,
				'jk' => $jk,
				'agama' => $agama,
				'tempat_lahir' => $tempat_lahir,
				'tanggal_lahir' => $tanggal_lahir,
				'alamat' => $alamat,
				'username' => $username,
				'password' => $password,
				'email' => $email,
				'sebagai' => $sebagai,
			);

			// Insert data into 'masyarakat' table
			$this->db->insert('masyarakat', $data_masyarakat);

			$data_bantuan = array(
				'id_pengaju' => $id,
				'nama' => $nama,
				'nik' => $nik,
				'bank' => $bank,
				'no_rekening' => $no_rekening,
				'status' => 'Penilaian',
			);

			// Insert data into 'bantuan' table
			$this->db->insert('bantuan', $data_bantuan);

			$this->session->set_flashdata('pesan', '
                <div class="alert alert-success alert-dismissible fade show" role="alert">
					<strong>Selamat Anda Sudah Berhasil Menambah Keluarga ! </strong>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
            ');
			redirect('umum/daftar_keluarga/' . $id);
		} catch (Exception $e) {
			// Handle error here
			$error_message = $e->getMessage();

			// Send error message as JSON response
			header('Content-Type: application/json');
			echo json_encode(['error' => $error_message]);
			http_response_code(500); // Set status code to 500 (Internal Server Error)
		}
	}
	public function hapus_keluarga($id, $id_pengaju)
	{
		$id_array = array('id' => $id);
		// Hapus data dari database
		$this->M_umum->delete($id_array, 'masyarakat');
		$this->M_umum->delete($id_array, 'bantuan');

		$message = 'Data Berhasil dihapus';
		$this->session->set_flashdata('pesan', '
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Selamat ! </strong>' . $message . '
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        ');
		redirect('umum/daftar_keluarga/' . $id_pengaju);
	}
	public function edit_keluarga($id)
	{
		try {
			$nama = $this->input->post('nama');
			$nik = $this->input->post('nik');
			$no_rekening = $this->input->post('no_rekening');
			$bank = $this->input->post('bank');
			$jk = $this->input->post('jk');
			$agama = $this->input->post('agama');
			$tempat_lahir = $this->input->post('tempat_lahir');
			$tanggal_lahir = $this->input->post('tanggal_lahir');
			$alamat = $this->input->post('alamat');
			$username = $this->input->post('username');
			$password = $this->input->post('password');
			$email = $this->input->post('email');
			$sebagai = $this->input->post('sebagai');

			$data_masyarakat = array(
				'id_pengaju' => $id,
				'nama' => $nama,
				'nik' => $nik,
				'jk' => $jk,
				'agama' => $agama,
				'tempat_lahir' => $tempat_lahir,
				'tanggal_lahir' => $tanggal_lahir,
				'alamat' => $alamat,
				'username' => $username,
				'password' => $password,
				'email' => $email,
				'sebagai' => $sebagai,
			);

			// Insert data into 'masyarakat' table
			$this->db->where('id_pengaju', $id);
			$this->db->update('masyarakat', $data_masyarakat);

			$data_bantuan = array(
				'id_pengaju' => $id,
				'nama' => $nama,
				'nik' => $nik,
				'no_rekening' => $no_rekening,
				'bank' => $bank,
				'status' => 'Penilaian',
			);

			// Insert data into 'bantuan' table
			$this->db->where('id_pengaju', $id);
			$this->db->update('bantuan', $data_bantuan);

			$this->session->set_flashdata('pesan', '
                <div class="alert alert-success alert-dismissible fade show" role="alert">
					<strong>Selamat Berhasil diedit ! </strong>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
            ');
			redirect('umum/daftar_keluarga/' . $id);
		} catch (Exception $e) {
			// Handle error here
			$error_message = $e->getMessage();

			// Send error message as JSON response
			header('Content-Type: application/json');
			echo json_encode(['error' => $error_message]);
			http_response_code(500); // Set status code to 500 (Internal Server Error)
		}
	}
	public function tambah_blt_tahun($id_tahun)
	{
		// Pastikan id_tahun tersedia
		if ($id_tahun) {
			// Ambil data yang dikirimkan melalui checkbox
			$id_pengaju_list = $this->input->post('id'); // Ini adalah array id_pengaju

			if ($id_pengaju_list) {
				// Array untuk melacak id_pengaju yang sudah diproses
				$processed_id_pengaju = [];

				// Loop untuk setiap id_pengaju yang dipilih
				foreach ($id_pengaju_list as $id_pengaju) {
					// Cek apakah id_pengaju sudah diproses
					if (in_array($id_pengaju, $processed_id_pengaju)) {
						continue; // Lewati jika sudah diproses
					}

					// Ambil data dari tabel bantuan berdasarkan id_pengaju
					$bantuan_data = $this->M_umum->get_bantuan_by_id($id_pengaju);

					if ($bantuan_data) {
						// Ambil data pertama yang ditemukan (untuk id_pengaju yang unik)
						$data = $bantuan_data[0]; // Ambil data pertama dari hasil query

						// Periksa apakah id_tahun sudah ada
						if ($data->id_tahun === NULL) {
							// Update jika id_tahun NULL
							$data_bantuan = [
								'id_tahun' => $id_tahun,
								'nama' => $data->nama,
								'nik' => $data->nik,
								'no_rekening' => $data->no_rekening,
								'bank' => $data->bank,
								'status' => $data->status,
								'kelayakan' => 'Proses',
							];
							$this->M_umum->update_bantuan($id_pengaju, $data_bantuan);
						} else {
							// Insert jika id_tahun sudah ada
							$data_bantuan = [
								'id_pengaju' => $data->id_pengaju,
								'id_tahun' => $id_tahun,
								'nama' => $data->nama,
								'nik' => $data->nik,
								'no_rekening' => $data->no_rekening,
								'bank' => $data->bank,
								'status' => $data->status,
								'kelayakan' => 'Proses',
							];
							$this->M_umum->insert($data_bantuan, 'bantuan');
						}

						// Tandai id_pengaju sebagai sudah diproses
						$processed_id_pengaju[] = $id_pengaju;
					}
				}

				// Redirect atau tampilkan pesan sukses
				$this->session->set_flashdata('pesan', '
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    <strong>Berhasil !</strong> ditambahkan !
                </div>
            ');
				redirect('umum/daftar_blt/?id_tahun=' . $id_tahun); // Sesuaikan dengan path yang diinginkan
			}
		}
	}

	public function edit_kk($id)
	{
		try {
			$username = $this->input->post('username');
			$no_kk = $this->input->post('no_kk');
			$password = $this->input->post('password');

			// Get the existing record
			$user = $this->db->get_where('user', ['id' => $id])->row();

			$config['upload_path'] = FCPATH . 'assets/foto/';
			$config['allowed_types'] = 'gif|jpg|png|jpeg'; // Allowed file types
			$config['max_size'] = 10048; // Maximum file size (in kilobytes)
			$config['encrypt_name'] = TRUE; // Encrypt the file name
			$this->load->library('upload', $config);

			$foto_file = $user->foto; // Existing file

			// If a new file is uploaded, replace the old file
			if ($this->upload->do_upload('foto')) {
				// Delete the old file if it exists
				if ($foto_file && file_exists(FCPATH . 'assets/foto/' . $foto_file)) {
					unlink(FCPATH . 'assets/foto/' . $foto_file); // Delete the old file
				}

				// Upload the new file
				$foto_data = $this->upload->data();
				$foto_file = $foto_data['file_name']; // Use new file name
			}

			// Prepare data to update
			$data_user = array(
				'username' => $username,
				'no_kk' => $no_kk,
				'foto' => $foto_file, // Either new or old file
			);

			// Check if password is provided, hash it using MD5
			if (!empty($password)) {
				$data_user['password'] = md5($password);
			}

			// Update the 'user' table with the new data
			$this->db->where('id', $id);
			$this->db->update('user', $data_user);

			$this->session->set_flashdata('pesan', '
				<div class="alert alert-success alert-dismissible fade show" role="alert">
					<strong>Data berhasil diperbarui!</strong>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
			');
			redirect('umum/daftar_kk');
		} catch (Exception $e) {
			$this->session->set_flashdata('pesan', '
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Gagal memperbarui data!</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        ');
			redirect('umum/daftar_kk');
		}
	}
	public function tambah_kk()
	{
		try {
			$username = $this->input->post('username');
			$no_kk = $this->input->post('no_kk');
			$password = $this->input->post('password');

			$config['upload_path'] = FCPATH . 'assets/foto/';
			$config['allowed_types'] = 'gif|jpg|png|jpeg'; // Allowed file types
			$config['max_size'] = 10048; // Maximum file size (in kilobytes)
			$config['encrypt_name'] = TRUE; // Encrypt the file name
			$this->load->library('upload', $config);

			// If a new file is uploaded, replace the old file
			if ($this->upload->do_upload('foto')) {
				// Upload the new file
				$foto_data = $this->upload->data();
				$foto_file = $foto_data['file_name']; // Use new file name
			}

			// Prepare data to update
			$data_user = array(
				'username' => $username,
				'no_kk' => $no_kk,
				'foto' => $foto_file,
				'level' => 'Masyarakat',
			);

			// Check if password is provided, hash it using MD5
			if (!empty($password)) {
				$data_user['password'] = md5($password);
			}

			// Update the 'user' table with the new data
			$this->db->insert('user', $data_user);

			$this->session->set_flashdata('pesan', '
				<div class="alert alert-success alert-dismissible fade show" role="alert">
					<strong>Data berhasil ditambah !</strong>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
			');
			redirect('umum/daftar_kk');
		} catch (Exception $e) {
			$this->session->set_flashdata('pesan', '
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Gagal memperbarui data!</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        ');
			redirect('umum/daftar_kk');
		}
	}
	public function hapus_kk($id)
	{
		try {
			// Get the record from the database to retrieve the file name
			$user = $this->db->get_where('user', ['id' => $id])->row();

			// Check if the record exists
			if ($user) {
				// Delete the record from the 'user' table
				$this->db->delete('user', ['id' => $id]);

				// Set success flash message
				$this->session->set_flashdata('pesan', '
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Data berhasil dihapus!</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            ');
			} else {
				// Set error flash message if the record doesn't exist
				$this->session->set_flashdata('pesan', '
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Data tidak ditemukan!</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            ');
			}

			redirect('umum/daftar_kk');
		} catch (Exception $e) {
			// Set error flash message in case of an exception
			$this->session->set_flashdata('pesan', '
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Terjadi kesalahan, data gagal dihapus!</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        ');
			redirect('umum/daftar_kk');
		}
	}
}
