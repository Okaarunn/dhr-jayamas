<?php

namespace App\Controllers;

use App\Models\Login_model;
use App\Models\Rework_model;
use App\Models\Assembling_model;

class Rework extends BaseController
{
	protected $rework_model;
	protected $login_model;
	protected $assembling_model;

	function __construct()
	{
		$this->rework_model = new Rework_model();
		$this->login_model = new Login_model();
		$this->assembling_model = new Assembling_model();
	}

	function data_rework()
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

			$data['data'] = $this->login_model->get_data_pending(base64_decode(urldecode($_GET['code'])), $start, $end, 0);
			$data['data1'] = $this->login_model->get_data_done(base64_decode(urldecode($_GET['code'])), $start, $end);

			$data['item_type'] = $this->assembling_model->get_item_type();
			return $this->render('rework/data_rework', $data, array('datatables'));
		} else {
			return $this->display_error("Invalid Page. You don't have access to this menu.");
		}
	}

	function form_rework($id = '')
	{
		$uri = $this->request->getUri();
		$segment1 = $uri->getSegment(1);
		$segment2 = $uri->getSegment(2);

		if ($this->login_model->check_menu($this->user->role, strtolower($segment1 . '/' . $segment2))) {
			if ($id != '') {
				$valid = true;
				if (!isset($_GET['in'])) {
					$valid = $this->cek_valid_process($id, base64_decode(urldecode($_GET['code'])));
				}
				if ($valid) {
					$data['menu_code'] = $_POST['code'] = base64_decode(urldecode($_GET['code']));
					if (!isset($_GET['in']) || (isset($_GET['in']) && $_GET['in'] == '1')) {
						$data['data_part'] = $this->rework_model->get_data_part($id);
						$data['det'] = $this->rework_model->get_det_trx_by_assembling_id($id, base64_decode(urldecode($_GET['code'])));
					} else if (isset($_GET['in']) && $_GET['in'] == '2') {
						$data['data_part'] = $this->rework_model->get_data_part_from_master($id);
						$data['det'] = $this->rework_model->get_det_unknown_rework($id);
						$data['is_unknown'] = 1;
					}
					$data['item_id'] = $_POST['item_id'] = $data['det'][0]->item_id;
					return $this->render('rework/form_rework', $data, array('datatables'));
				} else {
					return $this->display_error('Invalid Process');
				}
			}
		} else {
			return $this->display_error("Invalid Page. You don't have access to this menu.");
		}
	}

	function save_rework()
	{
		if (isset($_POST) && !empty($_POST)) {
			$_POST['det'] = json_decode($_POST['det'], true);
			echo json_encode($this->rework_model->save_rework($_POST));
		}
	}

	function get_available_sn_main_unit()
	{
		if (isset($_POST) && !empty($_POST)) {
			echo json_encode($this->rework_model->get_available_sn_main_unit($_POST));
		}
	}

	function view_rework($id)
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
				return $this->render('rework/view_rework', $data);
			}
		} else {
			return $this->display_error("Invalid Page. You don't have access to this menu.");
		}
	}
}
