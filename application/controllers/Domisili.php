<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Domisili extends CI_Controller
{
    public function tambah($url, $ket, $db)
    {
        try {
            $nama = $this->input->post('nama');
            $wa = $this->input->post('wa');
            $nik = $this->input->post('nik');
            $jk = $this->input->post('jk');
            $rw = $this->input->post('rw');
            $rt = $this->input->post('rt');
            $agama = $this->input->post('agama');
            $alamat = $this->input->post('alamat');
            $tempat_lahir = $this->input->post('tempat_lahir');
            $tanggal_lahir = $this->input->post('tanggal_lahir');
            $alamat_ktp = $this->input->post('alamat_ktp');
            $pekerjaan = $this->input->post('pekerjaan');

            $id_pengaju = $this->session->userdata('id');

            $config['upload_path'] = FCPATH . 'assets/domisili/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg'; // Allowed file types
            $config['max_size'] = 10048; // Maximum file size (in kilobytes)
            $config['encrypt_name'] = TRUE; // Encrypt the file name
            $this->load->library('upload', $config);

            $ktp_file = '';
            $kk_file = '';

            // Upload KTP file
            if ($this->upload->do_upload('ktp')) {
                $ktp_data = $this->upload->data();
                $ktp_file = $ktp_data['file_name'];
            }

            // Upload KK file
            if ($this->upload->do_upload('kk')) {
                $kk_data = $this->upload->data();
                $kk_file = $kk_data['file_name'];
            }

            if ($ktp_file && $kk_file) {
                $data_domisili = array(
                    'id_pengaju' => $id_pengaju,
                    'nama' => $nama,
                    'wa' => $wa,
                    'nik' => $nik,
                    'jk' => $jk,
                    'rt' => $rt,
                    'rw' => $rw,
                    'agama' => $agama,
                    'alamat' => $alamat,
                    'tempat_lahir' => $tempat_lahir,
                    'tanggal_lahir' => $tanggal_lahir,
                    'alamat_ktp' => $alamat_ktp,
                    'pekerjaan' => $pekerjaan,
                    'ktp' => $ktp_file,
                    'kk' => $kk_file,
                    'status' => 'Pending',
                );

                // Insert data into 'domisili' table
                $this->db->insert('domisili', $data_domisili);
            } else {
                // Handle the error
                if (!$ktp_file) {
                    $this->session->set_flashdata('pesan', '
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>KTP Gagal ! </strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    ');
                }
                if (!$kk_file) {
                    $this->session->set_flashdata('pesan', '
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>KK Gagal ! </strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    ');
                }
            }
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
        // Dapatkan nama file dari database sebelum menghapus data
        $ktp_img = $this->M_umum->get_where('domisili', $where, 'ktp');
        $ktp = $ktp_img['ktp'];

        $kk_img = $this->M_umum->get_where('domisili', $where, 'kk');
        $kk = $kk_img['kk'];

        // Hapus data dari database
        $this->M_umum->delete($where, 'domisili');

        // Hapus file jika ada 
        if (!empty($ktp)) {
            $file_path = FCPATH . 'assets/domisili/' . $ktp;
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
        if (!empty($kk)) {
            $file_path = FCPATH . 'assets/domisili/' . $kk;
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }

        $message = 'Data Surat Domisili berhasil dihapus';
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
        $data['agama_options'] = $this->M_umum->get_enum_values('domisili', 'agama');
        $data['data'] = $this->M_umum->get_by_id($db, 'id', $id);

        $this->load->view('umum/templates/header');
        $this->load->view('umum/form_domisili', $data);
        $this->load->view('umum/templates/footer');
    }
    public function edit($id, $url, $ket, $db)
    {
        // Ambil data yang akan diperbarui
        $nama = $this->input->post('nama');
        $wa = $this->input->post('wa');
        $nik = $this->input->post('nik');
        $jk = $this->input->post('jk');
        $rw = $this->input->post('rw');
        $rt = $this->input->post('rt');
        $agama = $this->input->post('agama');
        $tempat_lahir = $this->input->post('tempat_lahir');
        $tanggal_lahir = $this->input->post('tanggal_lahir');
        $alamat_ktp = $this->input->post('alamat_ktp');
        $pekerjaan = $this->input->post('pekerjaan');

        $id_pengaju = $this->session->userdata('id');
        // Ambil kk baru jika ada
        $kk = $_FILES['kk']['name'];
        $ktp = $_FILES['ktp']['name'];
        // Cek apakah kk baru diunggah
        if (!empty($ktp)) {
            // Hapus ktp lama dari server
            $old_ktp = $this->db->select('ktp')->get_where('domisili', ['id' => $id])->row()->ktp;
            if (!empty($old_ktp)) {
                $file_path = FCPATH . 'assets/domisili/' . $old_ktp;
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
            }
            // Upload ktp baru
            $config['upload_path'] = FCPATH . 'assets/domisili/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['max_size'] = 10048;
            $config['encrypt_name'] = TRUE;
            $this->load->library('upload', $config);
            if ($this->upload->do_upload('ktp')) {
                $ktp = $this->upload->data('file_name');
            } else {
                // Jika upload ktp baru gagal
                $error = array('error' => $this->upload->display_errors());
                $this->session->set_flashdata('pesan', '
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <strong>Gagal!</strong> ' .  $error . '
                    </div>
                ');
                redirect('umum/daftar_surat/' . $url . '/' . $ket . '/' . $db);
            }
        } else {
            // Jika tidak ada ktp baru yang diunggah, gunakan ktp lama
            $ktp = $this->db->select('ktp')->get_where('domisili', ['id' => $id])->row()->ktp;
        }

        // Cek apakah kk baru diunggah
        if (!empty($kk)) {
            // Hapus kk lama dari server
            $old_kk = $this->db->select('kk')->get_where('domisili', ['id' => $id])->row()->kk;
            if (!empty($old_kk)) {
                $file_path = FCPATH . 'assets/domisili/' . $old_kk;
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
            }
            // Upload kk baru
            $config['upload_path'] = FCPATH . 'assets/domisili/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['max_size'] = 10048;
            $config['encrypt_name'] = TRUE;
            $this->load->library('upload', $config);
            if ($this->upload->do_upload('kk')) {
                $kk = $this->upload->data('file_name');
            } else {
                // Jika upload kk baru gagal
                $error = array('error' => $this->upload->display_errors());
                $this->session->set_flashdata('pesan', '
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <strong>Gagal!</strong> ' .  $error . '
                </div>
                ');
                redirect('umum/daftar_surat/' . $url . '/' . $ket . '/' . $db);
            }
        } else {
            // Jika tidak ada kk baru yang diunggah, gunakan kk lama
            $kk = $this->db->select('kk')->get_where('domisili', ['id' => $id])->row()->kk;
        }

        // Simpan data yang diperbarui ke database
        $data = array(
            'id_pengaju' => $id_pengaju,
            'nama' => $nama,
            'wa' => $wa,
            'nik' => $nik,
            'jk' => $jk,
            'rt' => $rt,
            'rw' => $rw,
            'agama' => $agama,
            'tempat_lahir' => $tempat_lahir,
            'tanggal_lahir' => $tanggal_lahir,
            'alamat_ktp' => $alamat_ktp,
            'pekerjaan' => $pekerjaan,
            'ktp' => $ktp,
            'kk' => $kk, // Nama file yang benar dengan ekstensi
            'status' => 'Pending',
        );
        $this->db->where('id', $id);
        $this->db->update('domisili', $data);

        $message = 'Data domisili berhasil diEdit';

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
