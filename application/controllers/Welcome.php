<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Welcome extends CI_Controller
{

	public function index()
	{

		$this->load->view('login');
	}

	public function login()
	{
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		$level = $this->input->post('level');

		$where = array(
			'username' => $username,
			'password' => md5($password)
		);
		$where_kk = array(
			'no_kk' => $username,
			'password' => md5($password)
		);
		$where_sebagai = array(
			'username' => $username,
			'password' => $password
		);

		if ($level == 'Masyarakat') {
			$cek_kk = $this->M_umum->get_login($where_kk, 'user')->num_rows();

			if ($cek_kk > 0) {
				$akun = $this->M_umum->get_login($where_kk, 'user')->result();
				foreach ($akun as $usr) {
					$datauser = array(
						'id'        => $usr->id,
						'username'  => $usr->username,
						'password'  => $usr->password,
						'level' 	=> 'KK',
						'foto' 	=> $usr->foto
					);
				}
				$this->session->set_userdata($datauser);
				$this->session->set_flashdata('pesan', '
					<div class="alert alert-success alert-dismissible fade show" role="alert">
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
						<strong>Selamat !</strong> KK terdaftar! 
					</div>
				');
				$id_pengaju = $this->session->userdata('id');
				if ($id_pengaju) {
					// Fetch family members from 'masyarakat' where id_pengaju matches
					$this->db->where('id_pengaju', $id_pengaju);
					$family_members = $this->db->get('masyarakat')->result();
					$this->session->set_userdata('family_members', $family_members);
				}
				redirect('umum/login');
			}

			$cek = $this->M_umum->get_login($where, 'user')->num_rows();
			if ($cek > 0) {
				// var_dump($this->input->post());
				// die;
				$akun = $this->M_umum->get_login($where, 'user')->result();
				foreach ($akun as $usr) {
					$datauser = array(
						'id'        => $usr->id,
						'username'  => $usr->username,
						'password'  => $usr->password,
						'level' 	=> $usr->level,
						'foto' 	=> $usr->foto
					);
				}
				$this->session->set_userdata($datauser);

				if ($level == 'Admin' && $this->session->userdata('level') == 'Admin') {
					redirect('umum');
				} else if ($level == 'Sekdes' && $this->session->userdata('level') == 'Sekdes') {
					redirect('umum');
				} else if ($level == 'Kades' && $this->session->userdata('level') == 'Kades') {
					redirect('umum');
				} else if ($level == 'Masyarakat' && $this->session->userdata('level') == 'Masyarakat') {
					redirect('umum');
				} else {
					$this->session->unset_userdata($datauser);
					$this->session->set_flashdata('pesan', '
						<div class="alert alert-danger alert-dismissible fade show" role="alert">
							<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
							<strong>Maaf!</strong> Login gagal ! Level User Tidak Terdaftar !
						</div>
						');
					redirect('umum/login');
				}
			}

			$cek_sebagai = $this->M_umum->get_login($where_sebagai, 'masyarakat')->num_rows();
			if ($cek_sebagai > 0) {
				$akun = $this->M_umum->get_login($where_sebagai, 'masyarakat')->result();
				foreach ($akun as $usr) {
					$datauser = array(
						'id'        => $usr->id,
						'username'  => $usr->username,
						'password'  => $usr->password,
						'level' 	=> 'Masyarakat',
						'foto' 	=> $usr->foto
					);
				}
				$this->session->set_userdata($datauser);
				$this->session->set_flashdata('pesan', '
					<div class="alert alert-success alert-dismissible fade show" role="alert">
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
						<strong>Selamat !</strong> Login berhasil ! 
					</div>
					');
				redirect('umum');
			}
			// echo $this->db->last_query();
			// die;
			$this->session->set_flashdata('pesan', '
					<div class="alert alert-danger alert-dismissible fade show" role="alert">
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
						<strong>Maaf!</strong> Login gagal ! login sebagai gagal !
					</div>
					');
			redirect('umum/login');
		} elseif ($level != 'Masyarakat') {
			$akun = $this->M_umum->get_login($where, 'user')->result();
			foreach ($akun as $usr) {
				$datauser = array(
					'id'        => $usr->id,
					'username'  => $usr->username,
					'password'  => $usr->password,
					'level' 	=> $usr->level,
					'foto' 	=> $usr->foto
				);
			}
			$this->session->set_userdata($datauser);

			if ($level == 'Admin' && $this->session->userdata('level') == 'Admin') {
				redirect('umum');
			} else if ($level == 'Sekdes' && $this->session->userdata('level') == 'Sekdes') {
				redirect('umum');
			} else if ($level == 'Kades' && $this->session->userdata('level') == 'Kades') {
				redirect('umum');
			} else if ($level == 'Masyarakat' && $this->session->userdata('level') == 'Masyarakat') {
				redirect('umum');
			} else {
				$this->session->unset_userdata($datauser);
				$this->session->set_flashdata('pesan', '
						<div class="alert alert-danger alert-dismissible fade show" role="alert">
							<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
							<strong>Maaf!</strong> Login gagal ! Level User Tidak Terdaftar !
						</div>
						');
				redirect('umum/login');
			}
		} else {
			$this->session->set_flashdata('pesan', '
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					<strong>Maaf!</strong> Login gagal. Silahkan coba lagi.
				</div>
			');
			redirect('umum/login');
		}
	}
	public function logout()
	{
		$this->session->sess_destroy();
		redirect('umum');
	}
}
