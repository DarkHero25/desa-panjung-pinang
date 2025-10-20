<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kategori extends CI_Controller
{
    public function tambah()
    {
        try {
            $kategori = $this->input->post('kategori');

            $data_kategori = array(
                'kategori' => $kategori,
            );

            // Insert data into 'kategori' table
            $this->db->insert('kategori', $data_kategori);
            $this->session->set_flashdata('pesan_kategori', '
                <div class="alert alert-success alert-dismissible fade show" role="alert">
					<strong>Selamat Berhasil terkirim ! </strong>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
            ');
            redirect('umum/daftar_berita');
        } catch (Exception $e) {
            $this->session->set_flashdata('pesan_kategori', '
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
					<strong>Gagal terkirim ! </strong>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
                ');
            redirect('umum/daftar_berita');
        }
    }
    public function edit($id)
    {
        try {
            $kategori = $this->input->post('kategori');

            // Prepare data to update
            $data_kategori = array(
                'kategori' => $kategori,
            );

            // Update the 'kategori' table with the new data
            $this->db->where('id', $id);
            $this->db->update('kategori', $data_kategori);

            $this->session->set_flashdata('pesan_kategori', '
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Data berhasil diperbarui!</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        ');
            redirect('umum/daftar_berita');
        } catch (Exception $e) {
            $this->session->set_flashdata('pesan_kategori', '
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Gagal memperbarui data!</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        ');
            redirect('umum/daftar_berita');
        }
    }
    public function hapus($id)
    {
        try {
            // Get the record from the database to retrieve the file name
            $kategori = $this->db->get_where('kategori', ['id' => $id])->row();

            // Check if the record exists
            if ($kategori) {
                // Delete the record from the 'kategori' table
                $this->db->delete('kategori', ['id' => $id]);

                // Set success flash message
                $this->session->set_flashdata('pesan_kategori', '
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Data berhasil dihapus!</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            ');
            } else {
                // Set error flash message if the record doesn't exist
                $this->session->set_flashdata('pesan_kategori', '
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Data tidak ditemukan!</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            ');
            }

            redirect('umum/daftar_berita');
        } catch (Exception $e) {
            // Set error flash message in case of an exception
            $this->session->set_flashdata('pesan_kategori', '
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Terjadi kesalahan, data gagal dihapus!</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        ');
            redirect('umum/daftar_berita');
        }
    }
}
