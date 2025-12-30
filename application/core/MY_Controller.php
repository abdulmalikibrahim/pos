<?php
date_default_timezone_set('Asia/Jakarta');
class MY_Controller extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
		$this->page = $this->uri->segment(1);
    }

    function fb($array)
	{
		header('Content-Type: application/json; charset=utf-8'); // Pastikan JSON
		$code = isset($array["statusCode"]) ? $array["statusCode"] : 200;
		http_response_code($code);
		echo json_encode($array);
		exit; // exit lebih clean dibanding die()
	}

	public function getFiscalYear($date = null) {
		// Kalau nggak ada parameter, pakai tanggal hari ini
		if ($date === null) {
			$date = new DateTime();
		} else {
			$date = new DateTime($date);
		}

		$year = (int)$date->format('Y');
		$month = (int)$date->format('n'); // 1-12

		// Fiscal year mulai April
		if ($month < 4) {
			$year -= 1;
		}

		return $year;
	}
	
	public function getDataOrder($master_hikiate, $prod_volume, $working_day, $date_input = null)
	{
		$date_input = empty($date_input) ? date("Y-m-d") : $date_input;
		$working_array = $this->model->gd("working_days","*","work_date >= '$date_input' AND tipe != '0'","result_array");
		$return_data = [];
		if(!empty($master_hikiate)){
			foreach ($master_hikiate as $data) {
				$suffix = !empty($data->suffix) ? json_decode($data->suffix, TRUE) : [];
				$ratio = !empty($data->ratio_order) ? number_format($data->ratio_order,0,"","") : 0;
				if(empty($suffix)) continue;
				$volume = 0;

				//MERGE SUFFIX WITH COLOR
				$suffix_only = [];
				foreach ($suffix as $key => $value) {
					$suffix_only[] = $key." ({$value})";
					if(!empty($prod_volume[$key.$data->color])){
						$volume += $prod_volume[$key.$data->color] * $value;
					}
				}

				$suffix_label = '';
				if(!empty($suffix)){
					$suffix_label = implode(", ",$suffix_only);
				}

				$std_order = ceil($volume / $working_day);
				$stock_sap = $data->stock <= $std_order ? 0 : $data->stock - $std_order;
				$cycle_issue = (int)$data->cycle_issue;

				//GET DELIVERY DATE
				if(empty($working_array)) continue;
				
				$index = array_search($date_input, array_column($working_array, 'work_date'));
				$delivery_date = 0;
				if ($index !== false) {

					// ambil 3 hari ke depan (termasuk target)
					$next_dates = [];
					for ($i = $index; $i < $index + ($cycle_issue+1) && $i < count($working_array); $i++) {
						$next_dates[] = $working_array[$i]['work_date'];
					}

					$delivery_date = end($next_dates);
				}else{
					$remark = "Belum setting working date bulan depan";
				}

				$order_qty = ceil($std_order * ($ratio/100) * $cycle_issue - $stock_sap);
				$hitung_order_qty = "{$std_order} * ({$ratio}/100) * {$cycle_issue} - {$stock_sap}";
				$qty_kbn = !empty($data->qty_case) ? ceil($order_qty / $data->qty_case) : "Qty Case not valid (empty)";

				if((int)$qty_kbn > 0){
					$return_data[] = [
						"order_date" 		=> $date_input ?? "",
						"delivery_date" 	=> $delivery_date ?? "",
						"shop_code" 		=> $data->shop_code ?? "",
						"type" 				=> $data->type ?? "",
						"part_no" 			=> $data->part_no ?? "",
						"part_category" 	=> $data->part_category ?? "",
						"part_name" 		=> $data->part_name ?? "",
						"job_no" 			=> $data->job_no ?? "",
						"color" 			=> $data->color ?? "",
						"vendor_code" 		=> $data->vendor_code ?? "",
						"vendor_site" 		=> $data->vendor_site ?? "",
						"vendor_alias" 		=> $data->vendor_alias ?? "",
						"ratio" 			=> !empty($ratio) ? $ratio."%" : "",
						"suffix_label" 		=> !empty($suffix_label) ? $suffix_label : "-",
						"volume" 			=> !empty($volume) ? number_format($volume,0,"",".") : "",
						"working_day" 		=> $working_day ?? "",
						"std_order" 		=> $std_order ?? "",
						"stock_sap" 		=> $data->stock ?? "",
						"cycle_issue" 		=> $cycle_issue ?? "",
						"hitung_order_qty" 	=> $hitung_order_qty ?? "",
						"order_qty" 		=> $order_qty ?? "",
						"qty_kbn" 			=> $qty_kbn ?? "",
						"remark"			=> $remark ?? ""
					];
				}
			}
		}
		return $return_data;
	}
	
	public function getDataOrderIDM($master_data, $working_day, $date_input = null)
	{
		// header('Content-Type: application/json');
		$date_input = empty($date_input) ? date("Y-m-d") : $date_input;
		$working_array = $this->model->gd("working_days","*","work_date >= '$date_input' AND tipe != '0'","result_array");
		$return_data = [];
		if(!empty($master_data)){
			foreach ($master_data as $data) {
				$suffix = !empty($data->suffix) ? json_decode($data->suffix, TRUE) : [];
				$ratio = !empty($data->ratio_order) ? number_format($data->ratio_order,0,"","") : 0;
				if(empty($suffix)) continue;

				//MERGE SUFFIX WITH COLOR
				$volume = (float)$data->average;

				$suffix_label = '';

				$std_order = ceil($volume / $working_day);
				$stock_sap = $data->stock <= $std_order ? 0 : $data->stock - $std_order;
				$cycle_issue = (int)$data->cycle_issue;

				//GET DELIVERY DATE
				if(empty($working_array)) continue;
				
				$index = array_search($date_input, array_column($working_array, 'work_date'));
				$delivery_date = 0;
				if ($index !== false) {

					// ambil 3 hari ke depan (termasuk target)
					$next_dates = [];
					for ($i = $index; $i < $index + ($cycle_issue+1) && $i < count($working_array); $i++) {
						$next_dates[] = $working_array[$i]['work_date'];
					}

					$delivery_date = end($next_dates);
				}else{
					$remark = "Belum setting working date bulan depan";
				}

				$order_qty = ceil($std_order * ($ratio/100) * $cycle_issue - $stock_sap);
				$hitung_order_qty = "({$volume} / {$working_day}) * ({$ratio}/100) * {$cycle_issue} - {$stock_sap}";
				$qty_kbn = !empty($data->qty_case) ? ceil($order_qty / $data->qty_case) : "Qty Case not valid (empty)";

				if((int)$qty_kbn > 0){
					$return_data[] = [
						"order_date" 		=> $date_input ?? "",
						"delivery_date" 	=> $delivery_date ?? "",
						"shop_code" 		=> $data->shop_code ?? "",
						"type" 				=> $data->type ?? "",
						"part_no" 			=> $data->part_no ?? "",
						"part_category" 	=> $data->part_category ?? "",
						"part_name" 		=> $data->part_name ?? "",
						"job_no" 			=> $data->job_no ?? "",
						"color" 			=> $data->color ?? "",
						"vendor_code" 		=> $data->vendor_code ?? "",
						"vendor_site" 		=> $data->vendor_site ?? "",
						"vendor_alias" 		=> $data->vendor_alias ?? "",
						"ratio" 			=> !empty($ratio) ? $ratio."%" : "",
						"suffix_label" 		=> !empty($suffix_label) ? $suffix_label : "-",
						"volume" 			=> !empty($volume) ? number_format($volume,0,"",".") : "",
						"working_day" 		=> $working_day ?? "",
						"std_order" 		=> $std_order ?? "",
						"stock_sap" 		=> $data->stock ?? "",
						"cycle_issue" 		=> $cycle_issue ?? "",
						"hitung_order_qty" 	=> $hitung_order_qty ?? "",
						"order_qty" 		=> $order_qty ?? "",
						"qty_kbn" 			=> $qty_kbn ?? "",
						"remark"			=> $remark ?? ""
					];
				}
			}
		}
		return $return_data;
	}
}
?>
