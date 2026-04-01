<?php 

class Model_products extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	/* get the brand data */
	public function getProductData($id = null)
	{
		if($id) {
			$sql = "SELECT * FROM products where id = ?";
			$query = $this->db->query($sql, array($id));
			return $query->row_array();
		}

		$sql = "SELECT * FROM products ORDER BY id DESC";
		$sql = $this->db->escape_str($sql);
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function getProductReportByFutureTaks($taskAmount)
	{
		$sql = "SELECT * FROM products where ((products.low_qty/2)*$taskAmount)>products.qty ORDER BY id DESC";
		$sql = $this->db->escape_str($sql);
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function getActiveProductData()
	{
		$sql = "SELECT * FROM products WHERE availability = ? ORDER BY id DESC";
		$query = $this->db->query($sql, array(1));
		return $query->result_array();
	}

	public function create($data)
	{
		if($data) {
			$insert = $this->db->insert('products', $data);
			return ($insert == true) ? true : false;
		}
	}

	public function update($data, $id)
	{
		if($data && $id) {
			$this->db->where('id', $id);
			$update = $this->db->update('products', $data);
			return ($update == true) ? true : false;
		}
	}

	public function remove($id)
	{
		if($id) {
			$this->db->where('id', $id);
			$delete = $this->db->delete('products');
			return ($delete == true) ? true : false;
		}
	}

	public function countTotalProducts()
	{
		$sql = "SELECT * FROM products";
		$query = $this->db->query($sql);
		return $query->num_rows();
	}


	public function countTotalbrands()
	{
		$sql = "SELECT * FROM brands";
		$query = $this->db->query($sql);
		return $query->num_rows();
	}

	public function countTotalcategory()
	{
		$sql = "SELECT * FROM categories";
		$query = $this->db->query($sql);
		return $query->num_rows();
	}


	public function countTotalattribures()
	{
		$sql = "SELECT * FROM attributes";
		$query = $this->db->query($sql);
		return $query->num_rows();
	}
	public function TaskNameById($id)
	{
		$sql = "SELECT
				attribute_value.id,
				attribute_value.value,
				attribute_value.attribute_parent_id
				FROM
				attribute_value
				WHERE
				attribute_value.id =  $id
";
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function ProductHistory($productId)
	{
		$sql = "SELECT
			entries.id as EntradaSalidaId,
			products.id as ProductId,
			products.name as Producto,
			entries_item.qty,
			entries.invoiceNumber as NumeroDocumento,
			entries.invoiceDate as fecha,
			entries_item.product_id,
			products.name,
			products.qty as ExistenciaRealProducto,
			entries_item.entry_id,
			'entrada' AS tipo_movimiento
			FROM
			entries
			Inner Join entries_item ON entries.id = entries_item.entry_id
			Inner Join products ON products.id = entries_item.product_id
			where products.id=$productId
			Union All
			SELECT
			orders.id as SalidaId,
			products.id ProductId,
			products.name as Producto,
			orders_item.qty,
			orders.bill_no as NumeroDocumento,
			orders.date_time as fecha,
			orders_item.product_id,
			products.name,
			products.qty as ExistenciaRealProducto,
			orders_item.order_id,
			'salida' AS tipo_movimiento
			FROM
			orders
			Inner Join orders_item ON orders.id = orders_item.order_id
			Inner Join products ON products.id = orders_item.product_id
			WHERE
			products.id =$productId
			order by fecha ASC

";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

}