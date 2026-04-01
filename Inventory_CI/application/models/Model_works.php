<?php 

class Model_works extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	/* get the active store data */
	public function getActiveStore()
	{
		$sql = "SELECT * FROM stores WHERE active = ?";
		$query = $this->db->query($sql, array(1));
		return $query->result_array();
	}

	/* get the brand data */
	public function getWorksData($id = null)
	{
		if($id) {
			$sql = "SELECT * FROM works where workId = ?";
			$query = $this->db->query($sql, array($id));
			return $query->row_array();
		}

		$sql = "SELECT * FROM works";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function create($data)
	{
		if($data) {
			$insert = $this->db->insert('works', $data);
			return ($insert == true) ? true : false;
		}
	}

	public function update($data, $id)
	{
		if($data && $id) {
			$this->db->where('workId', $id);
			$update = $this->db->update('works', $data);
			return ($update == true) ? true : false;
		}
	}

	public function remove($id)
	{
		if($id) {
			$this->db->where('workId', $id);
			$delete = $this->db->delete('works');
			return ($delete == true) ? true : false;
		}
	}

	public function countTotalWorks()
	{
		$sql = "SELECT * FROM works WHERE active = ?";
		$query = $this->db->query($sql, array(1));
		return $query->num_rows();
	}

}