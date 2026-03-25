<?php

namespace App\Controllers;

use App\Models\Assembling_model;
use App\Models\Login_model;
use App\Models\Other_model;
use App\Models\Quality_model;
use App\Models\Report_model;

class Other extends BaseController
{
	protected $other_model;
	protected $assembling_model;
	protected $login_model;
	protected $report_model;
	protected $quality_model;


	function __construct()
	{
		$this->other_model = new Other_model();
		$this->assembling_model = new Assembling_model();
		$this->login_model = new Login_model();
		$this->report_model = new Report_model();
		$this->quality_model = new Quality_model();
	}

	function edit_other()
	{
		$uri = $this->request->getUri();
		$segment1 = $uri->getSegment(1);
		$segment2 = $uri->getSegment(2);

		if ($this->login_model->check_menu($this->user->role, strtolower($segment1 . '/' . $segment2))) {
			$data['menu_code'] = urlencode(base64_encode(base64_decode(urldecode($_GET['code']))));
			$data['item_type'] =  $this->assembling_model->get_item_type();
			return $this->render('other/data_edit', $data, array('datatables'));
		} else {
			return $this->display_error("Invalid Page. You don't have access to this menu.");
		}
	}

	function get_sn_by_item()
	{
		if (isset($_POST) && $_POST['item_id'] != '') {
			echo json_encode($this->other_model->get_sn_by_item($_POST['item_id']));
		}
	}

	function search_process()
	{
		if (isset($_POST['sn_main_unit']) && $_POST['sn_main_unit'] != '') {
			echo json_encode($this->report_model->get_history_sn($_POST['sn_main_unit']));
		}
	}

	function form_other($id = '')
	{
		$uri = $this->request->getUri();
		$segment1 = $uri->getSegment(1);
		$segment2 = $uri->getSegment(2);

		if ($this->login_model->check_menu($this->user->role, strtolower($segment1 . '/' . $segment2))) {
			if ($id != '') {
				$dt = $this->login_model->get_data_view($id);
				if ($dt['header'][0]->process_code == 'A1') {
					$process = $this->assembling_model->get_process(array('item_id' => $dt['header'][0]->item_id, 'code' => $dt['header'][0]->process_code));
					foreach ($process as $row) {
						$data['process'][$row->pcode]['process_code'] = $row->pcode;
						$data['process'][$row->pcode]['process_name'] = $row->pname;
						$data['process'][$row->pcode]['det'] = array();
					}

					foreach ($dt['process'] as $row) {
						$data['process'][$row->process_code]['det'][] = $row;
					}
				} else {
					foreach ($dt['process'] as $row) {
						$data['process'][$row->id] = $row;
						$data['process'][$row->id]->det = array();
					}

					foreach ($dt['process_det'] as $row) {
						$data['process'][$row->assemble_process_id]->det[] = $row;
					}

					//untuk calculate result
					$process1 = $this->other_model->get_process_by_id($id);

					$data['process1'] = array();
					$data['process_det1'] = array();
					foreach ($process1 as $row) {
						$data['process1'][$row->pcode]['code'] = $row->pcode;
						$data['process1'][$row->pcode]['name'] = $row->pname;
						$data['process1'][$row->pcode]['subprocess'] = array();
					}
					foreach ($process1 as $row) {
						$data['process1'][$row->pcode]['subprocess'][$row->sub_process_code]['code'] = $row->sub_process_code;
						$data['process1'][$row->pcode]['subprocess'][$row->sub_process_code]['name'] = $row->name;
						$data['process1'][$row->pcode]['subprocess'][$row->sub_process_code]['description'] = $row->description;
						$data['process1'][$row->pcode]['subprocess'][$row->sub_process_code]['is_has_detail'] = $row->is_has_detail;
						$data['process1'][$row->pcode]['subprocess'][$row->sub_process_code]['is_optional'] = $row->is_optional;
						$data['process1'][$row->pcode]['subprocess'][$row->sub_process_code]['measurement_no'] = $row->measurement_no;
						$data['process1'][$row->pcode]['subprocess'][$row->sub_process_code]['col_no'] = $row->col_no;
						$data['process1'][$row->pcode]['subprocess'][$row->sub_process_code]['input_text1'] = $row->input_text1;
						$data['process1'][$row->pcode]['subprocess'][$row->sub_process_code]['input_text2'] = $row->input_text2;
						$data['process1'][$row->pcode]['subprocess'][$row->sub_process_code]['input_text3'] = $row->input_text3;
						$data['process1'][$row->pcode]['subprocess'][$row->sub_process_code]['m1_text'] = $row->m1_text;
						$data['process1'][$row->pcode]['subprocess'][$row->sub_process_code]['m2_text'] = $row->m2_text;
						$data['process1'][$row->pcode]['subprocess'][$row->sub_process_code]['m3_text'] = $row->m3_text;
						$data['process1'][$row->pcode]['subprocess'][$row->sub_process_code]['order_no'] = $row->process_order_no;
						$data['process1'][$row->pcode]['subprocess'][$row->sub_process_code]['unit'] = $row->unit;
						if ($row->order_no != '') {
							$data['process1'][$row->pcode]['subprocess'][$row->sub_process_code]['det'][] = array(
								'order_no' 			=> $row->order_no,
								'measurement_text' 	=> $row->measurement_text,
								'measurement_description'  => $row->measurement_description,
								'type'				=> $row->type,
								'default_1'			=> $row->default_1,
								'default_2'			=> $row->default_2,
								'tolerance_val'		=> $row->tolerance_val,
								'tolerance_text'    => $row->tolerance_text,
								'min_value'			=> $row->min_value,
								'max_value'			=> $row->max_value,
							);
						}
						$data['process_det1'][$row->sub_process_code . '_' . $row->order_no]['order_no'] = $row->order_no;
						$data['process_det1'][$row->sub_process_code . '_' . $row->order_no]['measurement_text'] = $row->measurement_text;
						$data['process_det1'][$row->sub_process_code . '_' . $row->order_no]['measurement_description'] = $row->measurement_description;
						$data['process_det1'][$row->sub_process_code . '_' . $row->order_no]['type'] = $row->type;
						$data['process_det1'][$row->sub_process_code . '_' . $row->order_no]['tolerance_text'] = $row->tolerance_text;
						$data['process_det1'][$row->sub_process_code . '_' . $row->order_no]['tolerance_val'] = $row->tolerance_val;
						$data['process_det1'][$row->sub_process_code . '_' . $row->order_no]['default_1'] = floatval($row->default_1);
						$data['process_det1'][$row->sub_process_code . '_' . $row->order_no]['default_2'] = floatval($row->default_2);
						$data['process_det1'][$row->sub_process_code . '_' . $row->order_no]['min_tolerance_val'] = floatval($row->default_1) - floatval($row->tolerance_val);
						$data['process_det1'][$row->sub_process_code . '_' . $row->order_no]['max_tolerance_val'] = floatval($row->default_1) + floatval($row->tolerance_val);
						$data['process_det1'][$row->sub_process_code . '_' . $row->order_no]['min_tolerance_val2'] = floatval($row->default_2) - floatval($row->tolerance_val);
						$data['process_det1'][$row->sub_process_code . '_' . $row->order_no]['max_tolerance_val2'] = floatval($row->default_2) + floatval($row->tolerance_val);
						$data['process_det1'][$row->sub_process_code . '_' . $row->order_no]['measurement_no'] = floatval($row->measurement_no);
						$data['process_det1'][$row->sub_process_code . '_' . $row->order_no]['col_no'] = floatval($row->col_no);
						$data['process_det1'][$row->sub_process_code . '_' . $row->order_no]['min_value'] = floatval($row->min_value);
						$data['process_det1'][$row->sub_process_code . '_' . $row->order_no]['max_value'] = floatval($row->max_value);
					}
				}

				if ($dt['header'][0]->process_code == 'Q1') {
					$cal_type = $this->quality_model->get_cal_type_by_process('Q101');
					$data['callibrator'] = $this->quality_model->get_part_callibrator($cal_type->callibrator_type);
				} else if ($dt['header'][0]->process_code == 'Q2') {
					$cal_type = $this->quality_model->get_cal_type_by_process('Q201');
					$data['callibrator'] = $this->quality_model->get_part_callibrator($cal_type->callibrator_type);
				}
				$data['header'] = $dt['header'];
				$data['flag'] = 'edit';
				$data['id'] = $id;
				$data['menu_code'] = $_GET['code'];
				// die(json_encode($data));
				$arr_page = array('A1' => 'assembling/view_assembling', 'Q1' => 'quality/view_callibration', 'Q2' => 'quality/view_electricity', 'P1' => 'packing/view_checking', 'P2' => 'packing/view_inspection', 'R1' => 'rework/view_rework');
				return $this->render($arr_page[$dt['header'][0]->process_code], $data);
			}
		} else {
			return $this->display_error("Invalid Page. You don't have access to this menu.");
		}
	}

	function save_edit_other()
	{
		if (isset($_POST) && !empty($_POST)) {
			if ($_POST['process_code'] == 'A1') {
				echo json_encode($this->other_model->save_assembling($_POST));
			} else if ($_POST['process_code'] == 'Q1') {
				// die(json_encode($_POST));
				echo json_encode($this->other_model->save_callibration($_POST));
			} else if ($_POST['process_code'] == 'Q2') {
				echo json_encode($this->other_model->save_electricity($_POST));
			} else if ($_POST['process_code'] == 'P1') {
				echo json_encode($this->other_model->save_checking($_POST));
			} else if ($_POST['process_code'] == 'P2') {
				echo json_encode($this->other_model->save_inspection($_POST));
			} else if ($_POST['process_code'] == 'R1') {
				echo json_encode($this->other_model->save_rework($_POST));
			}
		}
	}

	public function save_edit_rework()
	{
		if ($this->request->getPost()) {

			$err = '';
			$files = $this->request->getFiles();

			if (!empty($files)) {
				$no = 1;

				foreach ($files as $key => $file) {

					if ($file->isValid() && !$file->hasMoved()) {

						$max_size = 2097152;

						if ($file->getSize() >= $max_size) {
							$err = 'File too large. File must be less than 2 megabytes.';
						} else {

							$path = ROOTPATH . 'public/assets/img/upload/';
							$filename = 'Rework ' . $this->request->getPost('sn_main_unit') . '_' . date('Ymd His');

							$ext = $file->getExtension();
							$filename = $filename . '.' . $ext;

							$file->move($path, $filename);

							$_POST['attachment' . $no] = $filename;
						}

						$no++;
					}
				}
			}

			if ($err == '') {

				$_POST['det'] = json_decode($_POST['det'], true);

				echo json_encode($this->other_model->save_rework($_POST));
			} else {

				echo json_encode($err);
			}
		}
	}

	function delete_otherdel()
	{
		$uri = $this->request->getUri();
		$segment1 = $uri->getSegment(1);
		$segment2 = $uri->getSegment(2);

		if ($this->login_model->check_menu($this->user->role, strtolower($segment1 . '/' . $segment2))) {
			$data['menu_code'] = urlencode(base64_encode(base64_decode(urldecode($_GET['code']))));
			$data['item_type'] =  $this->assembling_model->get_item_type();
			return $this->render('other/data_delete', $data, array('datatables'));
		} else {
			return $this->display_error("Invalid Page. You don't have access to this menu.");
		}
	}

	function get_data_delete()
	{
		echo json_encode($this->other_model->get_data_delete($_POST['item_id']));
	}

	function delete_sn()
	{
		if (isset($_POST['sn_main_unit'])) {
			echo json_encode($this->other_model->delete_sn($_POST['sn_main_unit']));
		}
	}

	function search_process_delete()
	{
		if (isset($_POST['sn_main_unit']) && $_POST['sn_main_unit'] != '') {
			echo json_encode($this->other_model->get_history_sn_all($_POST['sn_main_unit']));
		}
	}
}
