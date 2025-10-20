<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Agenda extends CI_Controller
{
    public function tambah()
    {
        try {
            $judul = $this->input->post('judul');
            $tanggal = $this->input->post('tanggal');
            

            $config['upload_path'] = FCPATH . 'assets/agenda/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg'; // Allowed file types
            $config['max_size'] = 10048; // Maximum file size (in kilobytes)
            $config['encrypt_name'] = TRUE; // Encrypt the file name
            $this->load->library('upload', $config);

            $gambar_file = '';

            // Upload gambar file
            if ($this->upload->do_upload('gambar')) {
                $gambar_data = $this->upload->data();
                $gambar_file = $gambar_data['file_name'];
            }


            if ($gambar_file) {
                $data_agenda = array(
                    'judul' => $judul,
                    'tanggal' => $tanggal,
                    'gambar' => $gambar_file,
                );

                // Insert data into 'agenda' table
                $this->db->insert('agenda', $data_agenda);
                $this->session->set_flashdata('pesan', '
                <div class="alert alert-success alert-dismissible fade show" role="alert">
					<strong>Selamat Berhasil terkirim ! </strong>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
            ');
                redirect('umum/daftar_agenda');
            } else {
                $this->session->set_flashdata('pesan', '
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
					<strong>Gagal terkirim ! </strong>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
                ');
                redirect('umum/daftar_agenda');
            }
        } catch (Exception $e) {
            $this->session->set_flashdata('pesan', '
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
					<strong>Gagal terkirim ! </strong>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
                ');
            redirect('umum/daftar_agenda');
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
        $data['type'] = $_GET['type'];

        $data['data'] = $this->M_umum->get_by_id('agenda', 'id', $id);

        $this->load->view('umum/templates/header');
        $this->load->view('umum/form_agenda', $data);
        $this->load->view('umum/templates/footer');
    }
    public function edit($id)
    {
        try {
            $judul = $this->input->post('judul');
            $tanggal = $this->input->post('tanggal');
            

            // Get the existing record
            $agenda = $this->db->get_where('agenda', ['id' => $id])->row();

            $config['upload_path'] = FCPATH . 'assets/agenda/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg'; // Allowed file types
            $config['max_size'] = 10048; // Maximum file size (in kilobytes)
            $config['encrypt_name'] = TRUE; // Encrypt the file name
            $this->load->library('upload', $config);

            $gambar_file = $agenda->gambar; // Existing file

            // If a new file is uploaded, replace the old file
            if ($this->upload->do_upload('gambar')) {
                // Delete the old file if it exists
                if ($gambar_file && file_exists(FCPATH . 'assets/agenda/' . $gambar_file)) {
                    unlink(FCPATH . 'assets/agenda/' . $gambar_file); // Delete the old file
                }

                // Upload the new file
                $gambar_data = $this->upload->data();
                $gambar_file = $gambar_data['file_name']; // Use new file name
            }

            // Prepare data to update
            $data_agenda = array(
                'judul' => $judul,
                'tanggal' => $tanggal,
                'gambar' => $gambar_file, // Either new or old file
            );

            // Update the 'agenda' table with the new data
            $this->db->where('id', $id);
            $this->db->update('agenda', $data_agenda);

            $this->session->set_flashdata('pesan', '
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Data berhasil diperbarui!</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        ');
            redirect('umum/daftar_agenda');
        } catch (Exception $e) {
            $this->session->set_flashdata('pesan', '
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Gagal memperbarui data!</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        ');
            redirect('umum/daftar_agenda');
        }
    }
    public function hapus($id)
    {
        try {
            // Get the record from the database to retrieve the file name
            $agenda = $this->db->get_where('agenda', ['id' => $id])->row();

            // Check if the record exists
            if ($agenda) {
                // Delete the file from the server if it exists
                if ($agenda->gambar && file_exists(FCPATH . 'assets/agenda/' . $agenda->gambar)) {
                    unlink(FCPATH . 'assets/agenda/' . $agenda->gambar); // Delete the file
                }

                // Delete the record from the 'agenda' table
                $this->db->delete('agenda', ['id' => $id]);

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

            redirect('umum/daftar_agenda');
        } catch (Exception $e) {
            // Set error flash message in case of an exception
            $this->session->set_flashdata('pesan', '
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Terjadi kesalahan, data gagal dihapus!</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        ');
            redirect('umum/daftar_agenda');
        }
    }
    public function detail($id)
    {
        $data['data'] = $this->M_umum->get_by_id('agenda', 'id', $id);

		$data['data_all'] = $this->M_umum->tampil_data('agenda', 'id');
        
        $this->load->view('umum/templates/header');
        $this->load->view('umum/detail_agenda', $data);
        $this->load->view('umum/templates/footer');
    }
}
