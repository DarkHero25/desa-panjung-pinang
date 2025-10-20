<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tidak_mampu extends CI_Controller
{
    public function tambah($url, $ket, $db)
    {
        try {
            $nama = $this->input->post('nama');
            $nik = $this->input->post('nik');
            $alamat = $this->input->post('alamat');
            $agama = $this->input->post('agama');
            $jk = $this->input->post('jk');
            $rw = $this->input->post('rw');
            $rt = $this->input->post('rt');
            $tempat_lahir = $this->input->post('tempat_lahir');
            $tanggal_lahir = $this->input->post('tanggal_lahir');
            $status_kawin = $this->input->post('status_kawin');
            $pekerjaan = $this->input->post('pekerjaan');
            $tanggal_kk = $this->input->post('tanggal_kk');
            $tanggal_ktp = $this->input->post('tanggal_ktp');
            $nama_anak = $this->input->post('nama_anak');
            $nomor_wa = $this->input->post('nomor_wa');


            $id_pengaju = $this->session->userdata('id');


            $data_tidak_mampu = array(
                'id_pengaju' => $id_pengaju,
                'nama' => $nama,
                'nik' => $nik,
                'alamat' => $alamat,
                'agama' => $agama,
                'jk' => $jk,
                'rw' => $rw,
                'rt' => $rt,
                'tempat_lahir' => $tempat_lahir,
                'tanggal_lahir' => $tanggal_lahir,
                'status_kawin' => $status_kawin,
                'pekerjaan' => $pekerjaan,
                'tanggal_kk' => $tanggal_kk,
                'tanggal_ktp' => $tanggal_ktp,
                'nama_anak' => $nama_anak,
                'nomor_wa' => $nomor_wa,
                'status' => 'Pending',

            );

            // Insert data into 'tidak_mampu' table
            $this->db->insert('tidak_mampu', $data_tidak_mampu);

            $this->session->set_flashdata('pesan', '
                <div class="alert alert-success alert-dismissible fade show" role="alert">
					<strong>Selamat Berhasil terkirim ! </strong>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
            ');
            redirect('umum/daftar_surat/' . $url . '/' . $ket . '/' . $db);
        } catch (Exception $e) {
            // Handle error here
            $error_message = $e->getMessage();

            // Send error message as JSON response
            header('Content-Type: application/json');
            echo json_encode(['error' => $error_message]);
            http_response_code(500); // Set status code to 500 (Internal Server Error)
        }
    }
    public function hapus($id, $url, $ket, $db)
    {
        $where = array('id' => $id);

        // Hapus data dari database
        $this->M_umum->delete($where, 'tidak_mampu');

        $message = 'Data Surat tidak_mampu berhasil dihapus';
        $this->session->set_flashdata('pesan', '
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Selamat ! </strong>' . $message . '
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        ');
        redirect('umum/daftar_surat/' . $url . '/' . $ket . '/' . $db);
    }
    public function form_edit($id, $url, $ket, $db)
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
        $data['type'] = $_GET['type'];

        $data['jk_options'] = $this->M_umum->get_enum_values('domisili', 'jk');
        $data['agama_options'] = $this->M_umum->get_enum_values('pindah_desa', 'agama');
        $data['status_kawin_options'] = $this->M_umum->get_enum_values('pindah_desa', 'status_kawin');
        $data['data'] = $this->M_umum->get_by_id($db, 'id', $id);

        $this->load->view('umum/templates/header');
        $this->load->view('umum/form_tidak_mampu', $data);
        $this->load->view('umum/templates/footer');
    }
    public function edit($id, $url, $ket, $db)
    {
        $nama = $this->input->post('nama');
        $nik = $this->input->post('nik');
        $alamat = $this->input->post('alamat');
        $agama = $this->input->post('agama');
        $jk = $this->input->post('jk');
        $rw = $this->input->post('rw');
        $rt = $this->input->post('rt');
        $tempat_lahir = $this->input->post('tempat_lahir');
        $tanggal_lahir = $this->input->post('tanggal_lahir');
        $status_kawin = $this->input->post('status_kawin');
        $pekerjaan = $this->input->post('pekerjaan');
        $tanggal_kk = $this->input->post('tanggal_kk');
        $tanggal_ktp = $this->input->post('tanggal_ktp');
        $nama_anak = $this->input->post('nama_anak');
        $nomor_wa = $this->input->post('nomor_wa');


        $id_pengaju = $this->session->userdata('id');


        $data = array(
            'id_pengaju' => $id_pengaju,
            'nama' => $nama,
            'nik' => $nik,
            'alamat' => $alamat,
            'agama' => $agama,
            'jk' => $jk,
            'rw' => $rw,
            'rt' => $rt,
            'tempat_lahir' => $tempat_lahir,
            'tanggal_lahir' => $tanggal_lahir,
            'status_kawin' => $status_kawin,
            'pekerjaan' => $pekerjaan,
            'tanggal_kk' => $tanggal_kk,
            'tanggal_ktp' => $tanggal_ktp,
            'nama_anak' => $nama_anak,
            'nomor_wa' => $nomor_wa,
            'status' => 'Pending',

        );
        $this->db->where('id', $id);
        $this->db->update('tidak_mampu', $data);

        $message = 'Data foto berhasil diEdit';

        $this->session->set_flashdata('pesan', '
			<div class="alert alert-success alert-dismissible" role="alert">
				<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<strong>Selamat!</strong> ' . $message . '
			</div>
		');
        redirect('umum/daftar_surat/' . $url . '/' . $ket . '/' . $db);
    }
    public function update($id, $url, $ket, $db)
    {
        $status = $this->input->post('status');
        $keterangan = $this->input->post('ket'); 
    
        // Initialize response data
        $response = [
            'success' => false,
            'message' => 'Data tidak dapat diupdate.',
            'no_surat_awal' => null,
            'no_surat' => null,
            'latest_id' => null, // to store the latest id
            'urutan' => null, // to store urutan for debugging
        ];
    
        if ($status !== null) {
            $data = array('status' => $status);
    
            if ($status === 'Acc') {
                // Get the last 'no_surat' based on the largest 'id'
                $this->db->select('no_surat, id');
                $this->db->from($db);
                $this->db->where('no_surat IS NOT NULL'); // Exclude null values
                $this->db->where('no_surat !=', ''); // Exclude empty strings
                $this->db->order_by('id', 'DESC'); 
                $this->db->limit(1);
                $last_surat = $this->db->get()->row_array();
    
                $urutan = 1;
                $max_urutan = 141;
    
                if ($last_surat) {
                    // Check if no_surat has the correct format
                    preg_match('/\/(\d{3})\//', $last_surat['no_surat'], $matches);
                    if (isset($matches[1])) {
                        $urutan = (int)$matches[1] + 1; // Increment the urutan
                    }
    
                    // If urutan exceeds the max value, reset it to 1
                    if ($urutan > $max_urutan) {
                        $urutan = 1;
                    }
    
                    // Store latest id and no_surat in response for debugging
                    $response['latest_id'] = $last_surat['id']; // Store latest id
                    $response['no_surat_awal'] = $last_surat['no_surat']; // Store last no_surat
                    $response['urutan'] = $urutan; // Include urutan in the response
                }
    
                // Generate the new no_surat
                $year = 2024;
                $no_surat = sprintf('141/%03d/SKD/KD-TP/X/%s', $urutan, $year);
                $data['no_surat'] = $no_surat;
                $data['ket'] = null;
    
                // Update the database with the new no_surat and status
                $this->db->where('id', $id);
                $this->db->update($db, $data);
    
                // Include new no_surat in the response
                $response['no_surat'] = $no_surat;
            } else if ($status === 'Tolak') {
                $data['ket'] = $keterangan; // Only set 'ket' for 'Tolak' status
                $this->db->where('id', $id);
                $this->db->update($db, $data);
            }
    
            // Update response status
            $response['success'] = true;
            $response['message'] = 'Data domisili berhasil di Update!';
        }
    
        // Return the response as JSON, including all debugging info
        echo json_encode($response);
    }
}
