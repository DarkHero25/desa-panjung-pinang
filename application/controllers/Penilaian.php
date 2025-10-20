<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Penilaian extends CI_Controller
{
    public function tambah($nik_uniq)
    {
        try {
            $pendapatan = $this->input->post('pendapatan');
            $pekerjaan = $this->input->post('pekerjaan');
            $tempat_tinggal = $this->input->post('tempat_tinggal');
            $pendidikan = $this->input->post('pendidikan');
            $usia = $this->input->post('usia');
            $kesehatan = $this->input->post('kesehatan');


            $data_masyarakat = array(
                'penilaian' => $pendapatan . ',' . $pekerjaan . ',' . $tempat_tinggal . ',' . $pendidikan . ',' . $usia . ',' . $kesehatan
            );

            $this->db->where('nik', $nik_uniq);
            $this->db->update('masyarakat', $data_masyarakat);

            $data_bantuan = array(
                'status' => 'Terseleksi',
            );
            $this->db->where('nik', $nik_uniq);
            $this->db->update('bantuan', $data_bantuan);

            $this->session->set_flashdata('pesan', '
                <div class="alert alert-success alert-dismissible fade show" role="alert">
					<strong>Selamat Berhasil terkirim ! </strong>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
            ');

            echo "<script>window.history.go(-2);</script>";
        } catch (Exception $e) {
            // Handle error here
            $error_message = $e->getMessage();

            // Send error message as JSON response
            header('Content-Type: application/json');
            echo json_encode(['error' => $error_message]);
            http_response_code(500); // Set status code to 500 (Internal Server Error)
        }
    }
    public function form_edit($id)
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
        $data['id'] = $id;
        $data['type'] = $_GET['type'];
        $data['data'] = $this->M_umum->get_by_id('masyarakat', 'nik', $id);

        $this->load->view('umum/templates/header');
        $this->load->view('umum/penilaian', $data);
        $this->load->view('umum/templates/footer');
    }
}
