<?php 

class Model_entries extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	/* get the orders data */
	public function getEntriesData($id = null)
	{
		if($id) {
			$sql = "SELECT
entries.id,
entries.invoiceNumber,
entries.invoiceDate,
entries.vendorId,
entries.invoicePaper,
entries.description,
entries.user_id,
vendors.name as vendor,
vendors.phone,
vendors.email
FROM
entries
Inner Join vendors ON vendors.id = entries.vendorId
WHERE entries.id = ?";
			$query = $this->db->query($sql, array($id));
			return $query->row_array();
		}

		// $sql = "SELECT * FROM entries ORDER BY id DESC";
		// $query = $this->db->query($sql);
		// return $query->result_array();

		$sql = "
		SELECT
	entries.id, 
	entries.invoiceNumber, 
	entries.invoiceDate, 
	vendors.`name`, 
	SUM(entries_item.amount) AS totalAmount, 
	COUNT(entries_item.product_id), 
	entries.invoicePaper, 
	entries_item.amount
FROM
	entries
	INNER JOIN
	vendors
	ON 
		entries.vendorId = vendors.id
	INNER JOIN
	entries_item
	ON 
		entries.id = entries_item.entry_id
WHERE
	entries.vendorId = vendors.id AND
	entries_item.entry_id = entries.id
GROUP BY
	entries.id
ORDER BY
	entries.id
		";
		$query = $this->db->query($sql);
		return $query->result_array();


	}

	// get the orders item data
	public function getEntriesItemData($entry_id = null)
	{
		if(!$entry_id) {
			return false;
		}

		// $sql = "SELECT * FROM entries_item WHERE entry_id = ?";
		 $sql = "SELECT
		 entries_item.entriesItemId,
		 entries_item.entry_id,
		 entries_item.product_id,
		 entries_item.qty,
		 entries_item.amount,
		 products.price
		 FROM
		 entries_item
		 Inner Join products ON products.id = entries_item.product_id
		 WHERE entry_id = ?";
		$query = $this->db->query($sql, array($entry_id));
		return $query->result_array();
	}

	public function create()
	{

		//var_dump($_POST);die;
		$user_id = $this->session->userdata('id');
		// $bill_no = 'INVOUT-'.strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 4));
		$vendorId=$this->input->post('vendor');
		$invoiceNumber=$this->input->post('invoiceNumber');
		$invoiceDate=$this->input->post('invoiceDate');
		$invoicePaper=$this->input->post('invoice_image');
		$description=$this->input->post('description');
    	$data = array(
    		'vendorId' => $vendorId,
    		'invoiceNumber' => $invoiceNumber,
			'invoiceDate'=>$invoiceDate,
			'invoicePaper'=>$invoicePaper,
			'description'=>$description,
			'user_id' => $user_id,
				);

		$insert = $this->db->insert('entries', $data);
		$entry_id = $this->db->insert_id();

		$this->load->model('model_products');

		$count_product = count($this->input->post('product'));
    	for($x = 0; $x < $count_product; $x++) {
    		$items = array(
    			'entry_id' => $entry_id,
    			'product_id' => $this->input->post('product')[$x],
    			'qty' => $this->input->post('qty')[$x],
    			//'rate' => $this->input->post('rate_value')[$x],
    			'amount' => $this->input->post('amount_value')[$x],
    		);

    		$this->db->insert('entries_item', $items);

    		// now incresase the stock from the product
    		$product_data = $this->model_products->getProductData($this->input->post('product')[$x]);
    		$qty = (int) $product_data['qty'] + (int) $this->input->post('qty')[$x];

    		$update_product = array('qty' => $qty);


    		$this->model_products->update($update_product, $this->input->post('product')[$x]);
    	}

		return ($entry_id) ? $entry_id : false;
	}

	

	public function countEntryItem($entry_id)
	{
		if($entry_id) {
			$sql = "SELECT * FROM entries_item WHERE entry_id = ?";
			$query = $this->db->query($sql, array($entry_id));
			return $query->num_rows();
		}
	}

	public function update($id)
	{  //var_dump($_POST);die;
		if($id) {//var_dump($_REQUEST);die;
			$user_id = $this->session->userdata('id');
			// fetch the order data 

			$vendorId=$this->input->post('vendor');
		    $invoiceNumber=$this->input->post('invoiceNumber');
		    $invoiceDate=$this->input->post('invoiceDate');
		    $invoicePaper=$this->input->post('invoice_image_edit');

			$description=$this->input->post('description');
			$data = array(
    		'vendorId' => $vendorId,
    		'invoiceNumber' => $invoiceNumber,
			'invoiceDate'=>$invoiceDate,
			'invoicePaper'=>$invoicePaper,
			'description'=>$description,
			'user_id' => $user_id,
				);

			$this->db->where('id', $id);
			$update = $this->db->update('entries', $data);

			// now the order item 
			// first we will replace the product qty to original and subtract the qty again
			$this->load->model('model_products');
			$get_entry_item = $this->getEntriesItemData($id);
			//var_dump($get_entry_item);die;
			foreach ($get_entry_item as $k => $v) {
				$product_id = $v['product_id'];
				$qty = $v['qty'];
				// get the product 
				$product_data = $this->model_products->getProductData($product_id);
				//var_dump($product_data);die;
				// $update_qty = $qty - $product_data['qty'];
				$update_qty = $product_data['qty']-$qty ;
				$update_product_data = array('qty' => $update_qty);
				
				// update the product qty
				$this->model_products->update($update_product_data, $product_id);
			}

			// now remove the order item data 
			$this->db->where('entry_id', $id);
			$this->db->delete('entries_item');

			// now increase again the product qty
			$count_product = count($this->input->post('product'));
	    	for($x = 0; $x < $count_product; $x++) {
	    		$items = array(
	    			'entry_id' => $id,
	    			'product_id' => $this->input->post('product')[$x],
	    			'qty' => $this->input->post('qty')[$x],
	    			//'rate' => $this->input->post('rate_value')[$x],
	    			'amount' => $this->input->post('amount_value')[$x],
	    		);
	    		$this->db->insert('entries_item', $items);

	    		// now increase  the stock from the product after click update entry
	    		$product_data = $this->model_products->getProductData($this->input->post('product')[$x]);
	    		$qty = (int) $product_data['qty'] + (int) $this->input->post('qty')[$x];

	    		$update_product = array('qty' => $qty);
	    		$this->model_products->update($update_product, $this->input->post('product')[$x]);
	    	}

			return true;
		}
	}



	// public function remove($id)
	// {
	// 	if($id) {
	// 		$this->db->where('id', $id);
	// 		$delete = $this->db->delete('orders');

	// 		$this->db->where('order_id', $id);
	// 		$delete_item = $this->db->delete('orders_item');
	// 		return ($delete == true && $delete_item) ? true : false;
	// 	}
	// }

	// public function countTotalPaidOrders()
	// {
	// 	$sql = "SELECT * FROM orders WHERE paid_status = ?";
	// 	$query = $this->db->query($sql, array(1));
	// 	return $query->num_rows();
	// }

}