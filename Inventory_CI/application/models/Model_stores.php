<?php 

class Model_stores extends CI_Model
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
	public function getStoresData($id = null)
	{
		if($id) {
			$sql = "SELECT * FROM stores where id = ?";
			$query = $this->db->query($sql, array($id));
			return $query->row_array();
		}

		$sql = "SELECT * FROM stores";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function create($data)
	{
		if($data) {
			$insert = $this->db->insert('stores', $data);
			return ($insert == true) ? true : false;
		}
	}

	public function update($data, $id)
	{
		if($data && $id) {
			$this->db->where('id', $id);
			$update = $this->db->update('stores', $data);
			return ($update == true) ? true : false;
		}
	}

	public function remove($id)
	{
		if($id) {
			$this->db->where('id', $id);
			$delete = $this->db->delete('stores');
			return ($delete == true) ? true : false;
		}
	}

	public function countTotalStores()
	{
		$sql = "SELECT * FROM stores WHERE active = ?";
		$query = $this->db->query($sql, array(1));
		return $query->num_rows();
	}

	//////////////////LOCATIONS/////////////////////////////
	/* get the brand data */
	public function getStoresLocationsData($id = null)
	{
		if($id) {
			$sql = "SELECT store_locations.id,store_locations.name,store_locations.active FROM store_locations where store_id = ?";
			$query = $this->db->query($sql, array($id));
			return $query->result_array();
		}
       else{
		// $sql = "SELECT * FROM stores";
		 $sql = "SELECT store_locations.id,store_locations.name,store_locations.active
					FROM
					stores
					Inner Join store_locations ON stores.id = store_locations.store_id";
		$query = $this->db->query($sql);
		return $query->result_array();
	       }
	}

	public function create_location($data)
	{
		if($data) {
			$insert = $this->db->insert('store_locations', $data);
			return ($insert == true) ? true : false;
		}
	}

	public function getStoresLocationData($id = null)
	{
		if($id) {
			$sql = "SELECT * FROM store_locations where id = ?";
			$query = $this->db->query($sql, array($id));
			// return $query->row_array();
			return $query->result_array();
		}

		$sql = "SELECT * FROM store_locations";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function getStoresLocationDataByStoreId($id = null)
	{
		if($id) {
			$sql = "SELECT * FROM store_locations where store_id = ?";
			$query = $this->db->query($sql, array($id));
			// return $query->row_array();
			// return $query->result_array();
			return $query->result();
		}

		$sql = "SELECT * FROM store_locations";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function update_location($data, $id)
	{
		if($data && $id) {
			$this->db->where('id', $id);
			$update = $this->db->update('store_locations', $data);
			return ($update == true) ? true : false;
		}
	}

}