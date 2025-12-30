<?php

class model extends CI_Model
{
	function __construct()
	{
		parent::__construct();
	}
	public function insert($table,$data)
	{
		$this->db->insert($table,$data);
		return true;
	}
	public function insert_batch($table,$data)
	{
		$this->db->insert_batch($table,$data);
		return true;
	}
	public function update($table,$where,$data)
	{
		$this->db->where($where);
		$this->db->update($table,$data);
		return true;
	}
	public function update_batch($table,$primary_key,$data)
	{
		$this->db->update_batch($table, $data, $primary_key);
		return true;
	}
	public function delete($table,$where)
	{
		$this->db->where($where);
		$this->db->delete($table);
		return true;
	}
	public function query_exec($query,$status)
	{
		$query = $this->db->query($query);
		if($status == 'result'){
			return $query->result();
		}else{
			return $query->row();
		}
	}
	public function gd($table,$select,$where,$status)
	{
		$this->db->where($where);
		$this->db->select($select);
		$this->db->from($table);
		return $this->db->get()->$status();
	}
	public function join_data($table, $table_join, $on_join, $select, $where, $status)
	{
		$this->db->select($select);
		$this->db->where($where);
		$this->db->from($table);
		$this->db->join($table_join, $on_join);
		if ($status == 'result') {
			return $this->db->get()->result();
		} else {
			return $this->db->get()->row();
		}
	}
	public function join3_data($table1, $table2, $table3, $join1, $join2, $select, $where, $status)
	{
		$this->db->select($select);
		$this->db->from($table1); 
		$this->db->join($table2, $join1, 'left');
		$this->db->join($table3, $join2, 'left');
		$this->db->where($where);
		return $this->db->get()->$status();
	}
	public function join4_data($table1, $table2, $table3, $table4, $join1, $join2, $join3, $select, $where, $status)
	{
		$this->db->select($select);
		$this->db->from($table1); 
		$this->db->join($table2, $join1, 'left');
		$this->db->join($table3, $join2, 'left');
		$this->db->join($table4, $join3, 'left');
		$this->db->where($where);
		return $this->db->get()->$status();
	}
	
	public function insert_or_update_bulk($table, $data_array)
	{
		if (empty($data_array)) return false;

		// Ambil semua kolom dari array pertama
		$fields = implode(',', array_keys($data_array[0]));

		// Siapkan values
		$values_arr = [];
		foreach ($data_array as $row) {
			// pastikan semua kolom ada meski kosong
			$row = array_map(function ($v) {
				return $v === null ? "NULL" : "'" . $this->db->escape_str($v) . "'";
			}, $row);
			$values_arr[] = '(' . implode(',', $row) . ')';
		}
		$values_sql = implode(',', $values_arr);

		// Buat bagian update untuk ON DUPLICATE
		$update_arr = [];
		foreach (array_keys($data_array[0]) as $col) {
			$update_arr[] = "$col = VALUES($col)";
		}
		$update_sql = implode(',', $update_arr);

		$sql = "INSERT INTO `$table` ($fields) VALUES $values_sql
				ON DUPLICATE KEY UPDATE $update_sql";

		return $this->db->query($sql);
	}


}
