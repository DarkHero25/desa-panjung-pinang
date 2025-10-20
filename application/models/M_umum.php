<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_umum extends CI_Model
{
	public function get_login($where, $table)
	{
		return $this->db->get_where($table, $where);
	}
	public function insert($data, $table)
	{
		$this->db->insert($table, $data);
	}
	public function delete($where, $table)
	{
		$this->db->delete($table, $where);
	}

	public function tampil_data($table, $id)
	{
		$this->db->order_by($id, 'DESC');
		return $this->db->get($table)->result();
	}
	public function count_data($table)
	{
		return $this->db->count_all($table);
	}
	public function count_data_kk($table)
	{
		// Tambahkan kondisi where untuk hanya menghitung data dengan no_kk tidak null dan level = 'Masyarakat'
		$this->db->where('no_kk IS NOT NULL');
		$this->db->where('level', 'Masyarakat');
		return $this->db->count_all_results($table);
	}

	public function tampil_data_where($table, $id, $param, $id_param)
	{
		// Apply the 'WHERE' condition and ordering
		$this->db->order_by($id, 'DESC');
		$query = $this->db->get_where($table, array($param => $id_param));

		// Return the result of the query
		return $query->result();
	}
	public function tampil_data_masyarakat_id($id)
	{
		// Lakukan join antara tabel masyarakat dan bantuan
		$this->db->select('masyarakat.*, bantuan.no_rekening, bantuan.bank');
		$this->db->from('masyarakat');
		$this->db->join('bantuan', 'masyarakat.id_pengaju = bantuan.id_pengaju', 'left');

		// Apply the WHERE condition correctly
		$this->db->where('masyarakat.id_pengaju', $id);

		// Group by to ensure only unique entries
		$this->db->group_by('masyarakat.username');  // Pastikan hanya 1 id_pengaju yang sama

		// Order the results
		$this->db->order_by('masyarakat.id', 'DESC');

		// Execute the query and return the result
		return $this->db->get()->result();
	}



	public function tampil_where($table, $field, $where)
	{
		$this->db->where($where);
		return $this->db->get($table)->result();
	}

	public function tampil_data_where_not($table, $id, $param, $id_param, $id_pengaju_field)
	{
		// Step 1: Cari id_pengaju berdasarkan id_tahun yang diberikan
		$this->db->select($id_pengaju_field);
		$this->db->from($table);
		$this->db->where($param, $id_param);
		$subquery = $this->db->get_compiled_select();

		// Step 2: Tampilkan data dengan kondisi tambahan
		$this->db->order_by($id, 'DESC');

		// Tambahkan kondisi untuk menangani null pada kolom $param
		$this->db->group_start();
		$this->db->where($param . ' IS NULL');
		$this->db->or_where($param . ' !=', $id_param);
		$this->db->group_end();

		// Where NOT IN id_pengaju dari subquery
		$this->db->where_not_in($id_pengaju_field, $subquery, false);

		// Group by untuk memastikan hanya satu entri yang ditampilkan untuk setiap nilai id_pengaju_field
		$this->db->group_by($id_pengaju_field);

		$query = $this->db->get($table);

		return $query->result();
	}




	public function jumlah_data($table)
	{
		return $this->db->count_all($table);
	}
	public function jumlah_data_where($table, $status)
	{
		$this->db->where('status', $status);
		return $this->db->count_all_results($table);
	}
	public function tampil_data_by_user($table, $id, $param, $id_pengaju)
	{
		$this->db->order_by($id, 'DESC');
		$this->db->where($param, $id_pengaju);
		return $this->db->get($table)->result();
	}
	public function get_by_id($table, $param, $id)
	{
		$query = $this->db->get_where($table, array($param => $id));
		return $query->row_array();
	}
	public function get_by_id_row($table, $param, $id)
	{
		$query = $this->db->get_where($table, array($param => $id));
		return $query->row(); // Returns an object
	}

	public function get_by_id_table($table, $column, $value)
	{
		$this->db->where($column, $value);
		$query = $this->db->get($table);
		return $query->result();  // This will return an array of objects
	}

	public function get_where($table, $where, $select = '*')
	{
		$this->db->select($select);
		$this->db->from($table);
		$this->db->where($where);
		$query = $this->db->get();

		return $query->row_array(); // Mengembalikan satu baris hasil dalam bentuk array
	}
	public function is_username_exist($username)
	{
		$this->db->where('username', $username);
		$query = $this->db->get('user');
		return $query->num_rows() > 0;
	}
	public function get_enum_values($table, $field)
	{
		$query = $this->db->query("SHOW COLUMNS FROM {$table} LIKE '{$field}'");
		$result = $query->row()->Type;

		preg_match('/^enum\((.*)\)$/', $result, $matches);
		$enum = array();
		if ($matches) {
			foreach (explode(',', $matches[1]) as $value) {
				$enum[] = trim($value, "'");
			}
		}
		return $enum;
	}
	// Method to get data by status
	public function tampil_data_by_status($table, $order_by_field, $status_value, $status_field)
	{
		$this->db->from($table);
		$this->db->where($status_field, $status_value);
		$this->db->order_by($order_by_field, 'ASC');
		$query = $this->db->get();
		return $query->result();
	}

	// Method to get data by user and status
	public function tampil_data_by_user_by_status($table, $order_by_field, $status_value, $status_field, $user_value, $user_field)
	{
		$this->db->from($table);
		$this->db->where($status_field, $status_value);
		$this->db->where($user_field, $user_value);
		$this->db->order_by($order_by_field, 'ASC');
		$query = $this->db->get();
		return $query->result();
	}
	public function tampil_data_masyarakat()
	{
		// Lakukan join antara tabel masyarakat dan bantuan
		$this->db->select('masyarakat.*, bantuan.no_rekening, bantuan.bank');
		$this->db->from('masyarakat');
		$this->db->join('bantuan', 'masyarakat.nik = bantuan.nik', 'left');
		$this->db->group_by('masyarakat.nik');  // Pastikan hanya 1 nik yang sama
		$this->db->order_by('masyarakat.id', 'DESC');

		return $this->db->get()->result();
	}

	public function tampil_data_masyarakat_row($id)
	{
		// Select fields from masyarakat and bantuan tables
		$this->db->select('masyarakat.*, bantuan.no_rekening, bantuan.bank, user.level, user.foto');
		$this->db->from('masyarakat');

		// Apply the WHERE condition to filter by id
		$this->db->where('masyarakat.id', $id);

		// Perform the join between masyarakat and bantuan
		$this->db->join('bantuan', 'masyarakat.id_pengaju = bantuan.id_pengaju', 'left');
		$this->db->join('user', 'masyarakat.id_pengaju = user.id', 'left');

		// Order the results by masyarakat.id in descending order
		$this->db->order_by('masyarakat.id', 'DESC');

		// Get the single row as an object
		return $this->db->get()->row();
	}
	public function get_where_row($table, $param, $id)
	{
		// Mengambil satu baris dari tabel berdasarkan parameter
		$query = $this->db->get_where($table, array($param => $id));
		return $query->row(); // Mengembalikan satu baris sebagai objek
	}
	public function get_bantuan_by_pengaju($id_pengaju)
	{
		$this->db->where('id_pengaju', $id_pengaju);
		$query = $this->db->get('bantuan');
		return $query->result();
	}
	public function get_bantuan_by_id($id)
	{
		$this->db->where('nik', $id);
		$query = $this->db->get('bantuan');
		return $query->result();
	}
	public function update_bantuan($id_pengaju, $data_bantuan)
	{
		$this->db->where('nik', $id_pengaju);
		$this->db->update('bantuan', $data_bantuan);
	}
}
