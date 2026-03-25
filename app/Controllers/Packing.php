<?php

namespace App\Controllers;

use App\Models\Login_model;
use App\Models\Packing_model;
use App\Models\Quality_model;

class Packing extends BaseController
{

	protected $packing_model;
	protected $login_model;
	protected $quality_model;

	function __construct()
	{

		// login packing quality

		$this->packing_model = new Packing_model();
		$this->login_model = new Login_model();
		$this->quality_model = new Quality_model();
	}

	function data_checking()
	{
		$uri = $this->request->getUri();
		$segment1 = $uri->getSegment(1);
		$segment2 = $uri->getSegment(2);

		if ($this->login_model->check_menu($this->user->role, strtolower($segment1 . '/' . $segment2))) {
			$data['menu_code'] = urlencode(base64_encode(base64_decode(urldecode($_GET['code']))));

			$data['start'] = (isset($_POST['filter_start']) ? $_POST['filter_start'] : date('d-m-Y', strtotime("-1 months")));
			$data['end'] = (isset($_POST['filter_end']) ? $_POST['filter_end'] : date('d-m-Y'));
			$start = $this->login_model->change_date($data['start']);
			$end = $this->login_model->change_date($data['end']);

			$data['data'] = $this->login_model->get_data_pending(base64_decode(urldecode($_GET['code'])), $start, $end);
			$data['data1'] = $this->login_model->get_data_done(base64_decode(urldecode($_GET['code'])), $start, $end);
			return $this->render('packing/data_checking', $data, array('datatables'));
		} else {
			return $this->display_error("Invalid Page. You don't have access to this menu.");
		}
	}

	function form_checking($id = '')
	{
		$uri = $this->request->getUri();
		$segment1 = $uri->getSegment(1);
		$segment2 = $uri->getSegment(2);

		if ($this->login_model->check_menu($this->user->role, strtolower($segment1 . '/' . $segment2))) {
			if ($id != '') {
				if ($this->cek_valid_process($id, base64_decode(urldecode($_GET['code'])))) {

					$data['det'] = $this->quality_model->get_det_trx_by_assembling_id($id, base64_decode(urldecode($_GET['code'])));
					$data['menu_code'] = $_POST['code'] = base64_decode(urldecode($_GET['code']));
					$data['item_id'] = $_POST['item_id'] = $data['det'][0]->item_id;

					$process = $this->packing_model->get_process_checking($_POST);
					foreach ($process as $row) {
						$data['process'][$row->pcode]['subprocess'][$row->sub_process_code]['code'] = $row->sub_process_code;
						$data['process'][$row->pcode]['subprocess'][$row->sub_process_code]['name'] = $row->name;
						$data['process'][$row->pcode]['subprocess'][$row->sub_process_code]['description'] = $row->description;
						$data['process'][$row->pcode]['subprocess'][$row->sub_process_code]['is_has_detail'] = $row->is_has_detail;
						$data['process'][$row->pcode]['subprocess'][$row->sub_process_code]['is_optional'] = $row->is_optional;
						$data['process'][$row->pcode]['subprocess'][$row->sub_process_code]['measurement_no'] = $row->measurement_no;
						$data['process'][$row->pcode]['subprocess'][$row->sub_process_code]['col_no'] = $row->col_no;
						$data['process'][$row->pcode]['subprocess'][$row->sub_process_code]['input_text1'] = $row->input_text1;
						$data['process'][$row->pcode]['subprocess'][$row->sub_process_code]['input_text2'] = $row->input_text2;
						$data['process'][$row->pcode]['subprocess'][$row->sub_process_code]['input_text3'] = $row->input_text3;
						$data['process'][$row->pcode]['subprocess'][$row->sub_process_code]['m1_text'] = $row->m1_text;
						$data['process'][$row->pcode]['subprocess'][$row->sub_process_code]['m2_text'] = $row->m2_text;
						$data['process'][$row->pcode]['subprocess'][$row->sub_process_code]['m3_text'] = $row->m3_text;
						$data['process'][$row->pcode]['subprocess'][$row->sub_process_code]['order_no'] = $row->process_order_no;
						$data['process'][$row->pcode]['subprocess'][$row->sub_process_code]['unit'] = $row->unit;
						if ($row->order_no != '') {
							$data['process'][$row->pcode]['subprocess'][$row->sub_process_code]['det'][] = array(
								'order_no' 			=> $row->order_no,
								'measurement_text' 	=> $row->measurement_text,
								'measurement_description' 	=> $row->measurement_description,
								'type'				=> $row->type,
								'default_1'			=> $row->default_1,
								'default_2'			=> $row->default_2,
								'tolerance_val'		=> $row->tolerance_val,
								'tolerance_text'    => $row->tolerance_text,
								'min_value'			=> $row->min_value,
								'max_value'			=> $row->max_value,
							);
						}
						$data['process_det'][$row->sub_process_code . '_' . $row->order_no]['order_no'] = $row->order_no;
						$data['process_det'][$row->sub_process_code . '_' . $row->order_no]['measurement_text'] = $row->measurement_text;
						$data['process_det'][$row->sub_process_code . '_' . $row->order_no]['measurement_description'] = $row->measurement_description;
						$data['process_det'][$row->sub_process_code . '_' . $row->order_no]['type'] = $row->type;
						$data['process_det'][$row->sub_process_code . '_' . $row->order_no]['tolerance_text'] = $row->tolerance_text;
						$data['process_det'][$row->sub_process_code . '_' . $row->order_no]['tolerance_val'] = $row->tolerance_val;
						$data['process_det'][$row->sub_process_code . '_' . $row->order_no]['default_1'] = floatval($row->default_1);
						$data['process_det'][$row->sub_process_code . '_' . $row->order_no]['default_2'] = floatval($row->default_2);
						$data['process_det'][$row->sub_process_code . '_' . $row->order_no]['min_tolerance_val'] = floatval($row->default_1) - floatval($row->tolerance_val);
						$data['process_det'][$row->sub_process_code . '_' . $row->order_no]['max_tolerance_val'] = floatval($row->default_1) + floatval($row->tolerance_val);
						$data['process_det'][$row->sub_process_code . '_' . $row->order_no]['min_tolerance_val2'] = floatval($row->default_2) - floatval($row->tolerance_val);
						$data['process_det'][$row->sub_process_code . '_' . $row->order_no]['max_tolerance_val2'] = floatval($row->default_2) + floatval($row->tolerance_val);
						$data['process_det'][$row->sub_process_code . '_' . $row->order_no]['measurement_no'] = floatval($row->measurement_no);
						$data['process_det'][$row->sub_process_code . '_' . $row->order_no]['col_no'] = floatval($row->col_no);
						$data['process_det'][$row->sub_process_code . '_' . $row->order_no]['min_value'] = floatval($row->min_value);
						$data['process_det'][$row->sub_process_code . '_' . $row->order_no]['max_value'] = floatval($row->max_value);
					}
					return $this->render('packing/form_checking', $data, array('datatables'));
				} else {
					return $this->display_error('Invalid Process');
				}
			}
		} else {
			return $this->display_error("Invalid Page. You don't have access to this menu.");
		}
	}

	function save_checking()
	{
		if (isset($_POST) && !empty($_POST)) {
			echo json_encode($this->packing_model->save_checking($_POST));
		}
	}

	function form_inspection($id = '')
	{
		$uri = $this->request->getUri();
		$segment1 = $uri->getSegment(1);
		$segment2 = $uri->getSegment(2);

		if ($this->login_model->check_menu($this->user->role, strtolower($segment1 . '/' . $segment2))) {
			if ($id != '') {
				if ($this->cek_valid_process($id, base64_decode(urldecode($_GET['code'])))) {

					$data['det'] = $this->quality_model->get_det_trx_by_assembling_id($id, base64_decode(urldecode($_GET['code'])));
					$data['item_id'] = $data['det'][0]->item_id;
					$criteria = $this->packing_model->get_process_checking(array('item_id' => $data['item_id'], 'code' => base64_decode(urldecode($_GET['code']))));
					foreach ($criteria as $row) {
						$process[$row->pcode]['subprocess'][$row->sub_process_code]['code'] = $row->sub_process_code;
						$process[$row->pcode]['subprocess'][$row->sub_process_code]['name'] = $row->name;
						$process[$row->pcode]['subprocess'][$row->sub_process_code]['description'] = $row->description;
						$process[$row->pcode]['subprocess'][$row->sub_process_code]['is_has_detail'] = $row->is_has_detail;
						$process[$row->pcode]['subprocess'][$row->sub_process_code]['is_optional'] = $row->is_optional;
						$process[$row->pcode]['subprocess'][$row->sub_process_code]['measurement_no'] = $row->measurement_no;
						$process[$row->pcode]['subprocess'][$row->sub_process_code]['col_no'] = $row->col_no;
						$process[$row->pcode]['subprocess'][$row->sub_process_code]['input_text1'] = $row->input_text1;
						$process[$row->pcode]['subprocess'][$row->sub_process_code]['input_text2'] = $row->input_text2;
						$process[$row->pcode]['subprocess'][$row->sub_process_code]['input_text3'] = $row->input_text3;
						$process[$row->pcode]['subprocess'][$row->sub_process_code]['m1_text'] = $row->m1_text;
						$process[$row->pcode]['subprocess'][$row->sub_process_code]['m2_text'] = $row->m2_text;
						$process[$row->pcode]['subprocess'][$row->sub_process_code]['m3_text'] = $row->m3_text;
						$process[$row->pcode]['subprocess'][$row->sub_process_code]['order_no'] = $row->process_order_no;
						$process[$row->pcode]['subprocess'][$row->sub_process_code]['unit'] = $row->unit;
						if ($row->order_no != '') {
							$process[$row->pcode]['subprocess'][$row->sub_process_code]['det'][] = array(
								'order_no' 			=> $row->order_no,
								'measurement_text' 	=> $row->measurement_text,
								'measurement_description' 	=> $row->measurement_description,
								'type'				=> $row->type,
								'default_1'			=> $row->default_1,
								'default_2'			=> $row->default_2,
								'tolerance_val'		=> $row->tolerance_val,
								'tolerance_text'    => $row->tolerance_text,
								'min_value'			=> $row->min_value,
								'max_value'			=> $row->max_value,
							);
						}
						$process_det[$row->sub_process_code . '_' . $row->order_no]['order_no'] = $row->order_no;
						$process_det[$row->sub_process_code . '_' . $row->order_no]['measurement_text'] = $row->measurement_text;
						$process_det[$row->sub_process_code . '_' . $row->order_no]['measurement_description'] = $row->measurement_description;
						$process_det[$row->sub_process_code . '_' . $row->order_no]['type'] = $row->type;
						$process_det[$row->sub_process_code . '_' . $row->order_no]['tolerance_text'] = $row->tolerance_text;
						$process_det[$row->sub_process_code . '_' . $row->order_no]['tolerance_val'] = $row->tolerance_val;
						$process_det[$row->sub_process_code . '_' . $row->order_no]['default_1'] = floatval($row->default_1);
						$process_det[$row->sub_process_code . '_' . $row->order_no]['default_2'] = floatval($row->default_2);
						$process_det[$row->sub_process_code . '_' . $row->order_no]['min_tolerance_val'] = floatval($row->default_1) - floatval($row->tolerance_val);
						$process_det[$row->sub_process_code . '_' . $row->order_no]['max_tolerance_val'] = floatval($row->default_1) + floatval($row->tolerance_val);
						$process_det[$row->sub_process_code . '_' . $row->order_no]['min_tolerance_val2'] = floatval($row->default_2) - floatval($row->tolerance_val);
						$process_det[$row->sub_process_code . '_' . $row->order_no]['max_tolerance_val2'] = floatval($row->default_2) + floatval($row->tolerance_val);
						$process_det[$row->sub_process_code . '_' . $row->order_no]['measurement_no'] = floatval($row->measurement_no);
						$process_det[$row->sub_process_code . '_' . $row->order_no]['col_no'] = floatval($row->col_no);
						$process_det[$row->sub_process_code . '_' . $row->order_no]['min_value'] = floatval($row->min_value);
						$process_det[$row->sub_process_code . '_' . $row->order_no]['max_value'] = floatval($row->max_value);
					}
					$data['menu_code'] = $_POST['code'] = base64_decode(urldecode($_GET['code']));
					$data['process'] = $process;
					$data['process_det'] = $process_det;
					return $this->render('packing/form_inspection', $data, array('datatables'));
				} else {
					return $this->display_error('Invalid Process');
				}
			}
		} else {
			return $this->display_error("Invalid Page. You don't have access to this menu.");
		}
	}

	function save_inspection()
	{
		if (isset($_POST) && !empty($_POST)) {
			echo json_encode($this->packing_model->save_inspection($_POST));
		}
	}

	function data_inspection()
	{
		$uri = $this->request->getUri();
		$segment1 = $uri->getSegment(1);
		$segment2 = $uri->getSegment(2);

		if ($this->login_model->check_menu($this->user->role, strtolower($segment1 . '/' . $segment2))) {
			$data['menu_code'] = urlencode(base64_encode(base64_decode(urldecode($_GET['code']))));

			$data['start'] = (isset($_POST['filter_start']) ? $_POST['filter_start'] : date('d-m-Y', strtotime("-1 months")));
			$data['end'] = (isset($_POST['filter_end']) ? $_POST['filter_end'] : date('d-m-Y'));
			$start = $this->login_model->change_date($data['start']);
			$end = $this->login_model->change_date($data['end']);

			$data['data'] = $this->login_model->get_data_done(base64_decode(urldecode($_GET['code'])), $start, $end);
			$data['data1'] = $this->login_model->get_data_pending(base64_decode(urldecode($_GET['code'])), $start, $end);
			return $this->render('packing/data_inspection', $data, array('datatables'));
		} else {
			return $this->display_error("Invalid Page. You don't have access to this menu.");
		}
	}

	function view_checking($id)
	{
		$uri = $this->request->getUri();
		$segment1 = $uri->getSegment(1);
		$segment2 = $uri->getSegment(2);

		if ($this->login_model->check_menu($this->user->role, strtolower($segment1 . '/' . $segment2))) {
			if ($id != '') {
				$dt = $this->login_model->get_data_view($id);

				foreach ($dt['process'] as $row) {
					$data['process'][$row->id] = $row;
					$data['process'][$row->id]->det = array();
				}

				foreach ($dt['process_det'] as $row) {
					$data['process'][$row->assemble_process_id]->det[] = $row;
				}
				$data['header'] = $dt['header'];
				$data['flag'] = 'view';
				$data['id'] = $id;
				$data['menu_code'] = $_GET['code'];
				return $this->render('packing/view_checking', $data);
			}
		} else {
			return $this->display_error("Invalid Page. You don't have access to this menu.");
		}
	}

	function view_inspection($id)
	{
		$uri = $this->request->getUri();
		$segment1 = $uri->getSegment(1);
		$segment2 = $uri->getSegment(2);

		if ($this->login_model->check_menu($this->user->role, strtolower($segment1 . '/' . $segment2))) {
			if ($id != '') {
				$dt = $this->login_model->get_data_view($id);

				foreach ($dt['process'] as $row) {
					$data['process'][$row->id] = $row;
					$data['process'][$row->id]->det = array();
				}

				foreach ($dt['process_det'] as $row) {
					$data['process'][$row->assemble_process_id]->det[] = $row;
				}
				$data['header'] = $dt['header'];
				$data['flag'] = 'view';
				$data['id'] = $id;
				$data['menu_code'] = $_GET['code'];
				return $this->render('packing/view_inspection', $data);
			}
		} else {
			return $this->display_error("Invalid Page. You don't have access to this menu.");
		}
	}
}
