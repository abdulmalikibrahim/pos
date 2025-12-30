<?php
require_once FCPATH . 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

class API extends MY_Controller {

	// 💡 GANTI DENGAN SECRET KEY LO
    private $xendit_secret_key = 'xnd_development_dVlbJqFUaTWzlBqmcQ5A1fh4wWWe7wV9bsv6Ihp9WGyv2zKSsj4YKM3Bek1D8';
	// private $xendit_secret_key = 'xnd_production_uVFuTtLf749b8Nb2vHEWGK1180JAPmZFuGVs378jVNy1kHusNBDmwJRNwIuMwQ';
    private $base_url = 'https://api.xendit.co/qr_codes';

    public function __construct() {
        parent::__construct();
        // Load library yang diperlukan (jika ada)
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->model('model');
        // Lo bisa load Model Order di sini jika diperlukan
    }

    public function get_category()
    {
		$data = $this->model->gd("categories","*","id !=","result");
		$return = [];
		if(!empty($data)){
			foreach($data as $getData){
				$return[] = $getData;
			}
		}

		$this->fb($return);
    }

    public function get_menus($id_category)
    {
		if($id_category == 1){
			$data = $this->model->gd("menus","id, stock, id_category, name, price, COALESCE(link_image, 'https://cdn-icons-png.flaticon.com/512/7910/7910571.png') AS link_image","id !=","result");
		}else{
			$data = $this->model->gd("menus","id, stock, id_category, name, price, COALESCE(link_image, 'https://cdn-icons-png.flaticon.com/512/7910/7910571.png') AS link_image","id_category = '$id_category'","result");
		}
		$return = [];
		if(!empty($data)){
			foreach($data as $getData){
				$return[] = $getData;
			}
		}

		$this->fb($return);
    }

	public function create_qris_charge() {
		header('Content-Type: application/json');

		$amount = (float)$this->input->post('amount');
		$external_id = 'order-' . time();
		
		// Xendit minta format ISO8601 untuk expires_at
		// Kita set 15 menit dari sekarang
		$date = new DateTime('now', new DateTimeZone('UTC'));
		$date->modify('+10 minutes');
		$expires_at = $date->format("Y-m-d\TH:i:s.v\Z");

		$payload = [
			'reference_id' => $external_id,
			'type'         => 'DYNAMIC', // Sesuai dokumen lo
			'currency'     => 'IDR',
			'amount'       => $amount,
			'expires_at'   => $expires_at
		];

		$ch = curl_init($this->base_url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json',
			'api-version: 2022-07-31', // WAJIB tambahin header version ini!
			'Authorization: Basic ' . base64_encode($this->xendit_secret_key . ':')
		]);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
		
		$response = curl_exec($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		$result = json_decode($response, true);

		if ($http_code == 200 || $http_code == 201) {
			$expires_at = $result['expires_at']; 

			// Paksa pake UTC biar gak selisih 7 jam
			$expiry_dt = new DateTime($expires_at, new DateTimeZone('UTC'));
			$now_dt = new DateTime('now', new DateTimeZone('UTC'));

			// Hitung selisihnya
			$remaining_seconds = $expiry_dt->getTimestamp() - $now_dt->getTimestamp();

			echo json_encode([
				'success'           => true,
				'external_id'      	=> $result['reference_id'],
				'id'				=> $result['id'],
				'qris_url'         	=> $result['qr_string'],
				'remaining_seconds' => $remaining_seconds,
				'alldata' 			=> $result
			]);
		} else {
			echo json_encode([
				'success' => false, 
				'message' => 'Gagal membuat QRIS.', 
				'error_detail' => $result
			]);
		}
	}
	
	public function check_status() {
		$id = $this->input->post('id');
		
		// 1. Tembak API Xendit buat cek status terbaru
		// URL: https://api.xendit.co/qr_codes/{id}/payments
		$ch = curl_init("https://api.xendit.co/qr_codes/" . $id . "/payments");
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Authorization: Basic ' . base64_encode($this->xendit_secret_key . ':')
		]);
		
		$response = curl_exec($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		$result = json_decode($response, true);

		// 2. Jika ada data di array, berarti sudah ada pembayaran masuk
		if ($http_code == 200 && !empty($result)) {
			if($result[0]["status"] == "SUCCEEDED" || $result[0]["status"] == "PAID" || $result[0]["status"] == "COMPLETED"){
				echo json_encode([
					'success' => true,
					'status' => 'PAID' // Di QR API v2, kalau array gak kosong = lunas
				]);
			}else{
				echo json_encode([
					'success' => true,
					'status' => 'PENDING'
				]);
			}
		} else {
			echo json_encode([
				'success' => true,
				'status' => 'PENDING'
			]);
		}
	}

	public function simulate_payment() {
		header('Content-Type: application/json');
		// ID QRIS yang mau disimulasiin (bisa ambil dari POST atau hardcode buat test)
		$qr_id = $this->input->get('id'); 
		
		if (empty($qr_id)) {
			// Kalau gak ada ID dari client, kita pake ID yang lo kasih tadi buat contoh
			echo json_encode([
				'success' => false,
				'message' => 'ID Pesanan tidak boleh kosong',
			]);
			die();
		}

		$url = "https://api.xendit.co/qr_codes/" . $qr_id . "/payments/simulate";

		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true); // Simulasi butuh method POST
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Authorization: Basic ' . base64_encode($this->xendit_secret_key . ':'),
			'Content-Type: application/json',
			'api-version: 2022-07-31'
		]);

		$response = curl_exec($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		$result = json_decode($response, true);

		if ($http_code == 200) {
			echo json_encode([
				'success' => true,
				'message' => 'Simulasi sukses! Status QR sekarang harusnya PAID.',
				'data' => $result
			]);
		} else {
			echo json_encode([
				'success' => false,
				'message' => 'Gagal simulasi, bro. Cek ID QR atau Secret Key lo.',
				'error' => $result
			]);
		}
	}
	
	public function save_pesanan() {
		$id_transaction = $this->input->post('external_id');
		$total = $this->input->post('total_price');
		$items_raw = $this->input->post('items');
		$payment_method = $this->input->post('payment_method');
		$items = json_decode($items_raw, true);

		if (json_last_error() !== JSON_ERROR_NONE) {
			echo json_encode(['success' => false, 'message' => 'Format JSON items rusak']);
			return;
		}

		// 1. Insert ke table list_order
		$data_order = [
			'id_transaction' => $id_transaction,
			'total'          => $total,
			'status_pembayaran' => 'PAID', // Optional: biar tau udah bayar
			'created_at'     => date('Y-m-d H:i:s'),
			'metode'		 => $payment_method
		];
		$this->db->insert('list_order', $data_order);

		// 2. Insert ke table detail_order
		foreach ($items as $item) {
			// Ambil qty dari Android, kalau gak ada default ke 1
			$qty = isset($item['qty']) ? $item['qty'] : 1;
			$price = $item['price'];
			
			$data_detail = [
				'id_transaction' => $id_transaction,
				'id_menu'        => $item['id'],
				'menu'           => isset($item['name']) ? $item['name'] : $item['nama_menu'], 
				'price'          => $price,
				'qty'            => $qty,
				'subtotal'       => $price * $qty, // Itung otomatis di sini bro!
			];
			
			$this->db->insert('detail_order', $data_detail);

			//UPDATE STOK MENU
			$this->db->where('id', $item['id']);
			$this->db->set('stock', 'stock - '.$qty, FALSE);
			$this->db->update('menus');
		}

		echo json_encode(['success' => true]);
	}

	public function check_detail_status() {
		$id_transaction = $this->input->get('id_transaction');
		
		// Pake JOIN supaya field link_image dari tabel menu bisa diambil
		$this->db->select('detail_order.id, detail_order.id_transaction, detail_order.qty, detail_order.status, menus.link_image, menus.name as menu'); // Sesuaikan nama field 'link_image' dengan DB lo
		$this->db->from('detail_order');
		$this->db->join('menus', 'menus.id = detail_order.id_menu'); // Join berdasarkan nama menu
		$this->db->where('id_transaction', $id_transaction);
		$details = $this->db->get()->result_array();
		
		$all_finished = true;
		
		if (empty($details)) {
			$all_finished = false;
		} else {
			foreach ($details as $d) {
				if (strtolower($d['status']) !== 'finish') {
					$all_finished = false;
					break;
				}
			}
		}
		
		echo json_encode([
			'success' => true,
			'all_finished' => $all_finished,
			'details' => $details
		]);
	}
	
	// Ambil daftar yang perlu dimasak
	public function get_cooking_orders() {
		$data = $this->db->where('status', 'COOKING')
						->order_by('id_transaction', 'ASC')
						->get('detail_order')->result();
		echo json_encode($data);
	}

	// Update status jadi finish
	public function mark_as_finish() {
		$id = $this->input->post('id'); // ID dari primary key detail_order
		$update = $this->db->where('id', $id)->update('detail_order', ['status' => 'finish']);
		
		if($update) {
			echo json_encode(['success' => true]);
		} else {
			echo json_encode(['success' => false]);
		}
	}
}
