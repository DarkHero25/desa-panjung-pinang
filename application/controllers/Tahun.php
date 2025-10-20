<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tahun extends CI_Controller
{
    public function tambah()
    {
        try {
            $tahun = $this->input->post('tahun');
            $tgl_mulai = $this->input->post('tgl_mulai');
            $tgl_batas = $this->input->post('tgl_batas');

            $data = array(
                'tahun' => $tahun,
                'tgl_mulai' => $tgl_mulai,
                'tgl_batas' => $tgl_batas,
            );

            $this->db->insert('tahun', $data);

            $this->session->set_flashdata('pesan', '
                <div class="alert alert-success alert-dismissible fade show" role="alert">
					<strong>Tahun Di Tambahkan ! </strong>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
            ');
            redirect('umum/tahun_blt/');
        } catch (Exception $e) {
            $this->session->set_flashdata('pesan', '
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
					<strong>Gagal ! Tahun Gagal di Tambahkan ! </strong>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
            ');
            redirect('umum/tahun_blt/');
        }
    }
    public function hapus($id)
    {
        // Langkah 1: Ambil semua baris dengan id_tahun yang sama di tabel bantuan
        $this->db->where('id_tahun', $id);
        $query = $this->db->get('bantuan');
        $rows = $query->result_array();

        // Langkah 2: Proses setiap id_pengaju
        foreach ($rows as $row) {
            $id_pengaju = $row['id_pengaju'];

            // Cek jumlah baris dengan id_pengaju yang sama
            $this->db->where('id_pengaju', $id_pengaju);
            $count_query = $this->db->get('bantuan');
            $count = $count_query->num_rows();

            if ($count > 1) {
                // Jika ada lebih dari satu baris dengan id_pengaju yang sama, hapus semua baris
                $this->db->where('id_pengaju', $id_pengaju);
                $this->db->where('id_tahun', $id);
                $this->db->delete('bantuan');
            } elseif ($count == 1) {
                // Jika hanya satu baris dengan id_pengaju yang sama, set id_tahun menjadi NULL
                $this->db->where('id_pengaju', $id_pengaju);
                $this->db->where('id_tahun', $id);
                $this->db->update('bantuan', array('id_tahun' => NULL));
            }
        }

        // Langkah 3: Hapus data dari tabel tahun
        $this->M_umum->delete(array('id' => $id), 'tahun');

        // Set flash message dan redirect
        $this->session->set_flashdata('pesan', '
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Tahun Di Hapus ! </strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    ');
        redirect('umum/tahun_blt');
    }




    public function edit($id)
    {
        $tahun = $this->input->post('tahun');
        $tgl_mulai = $this->input->post('tgl_mulai');
        $tgl_batas = $this->input->post('tgl_batas');

        $data = array(
            'tahun' => $tahun,
            'tgl_mulai' => $tgl_mulai,
            'tgl_batas' => $tgl_batas,
        );
        $this->db->where('id', $id);
        $this->db->update('tahun', $data);

        $this->session->set_flashdata('pesan', '
                <div class="alert alert-success alert-dismissible fade show" role="alert">
					<strong>Tahun Di Edit ! </strong>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
            ');
        redirect('umum/tahun_blt/');
    }
}
