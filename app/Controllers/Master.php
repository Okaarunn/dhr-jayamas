<?php

namespace App\Controllers;

use App\Models\Assembling_model;
use App\Models\Login_model;
use App\Models\Master_model;

class Master extends BaseController
{

	// model
	protected $master_model;
	protected $login_model;
	protected $assembling_model;


	function __construct()
	{
		$this->master_model = new Master_model();
		$this->login_model = new Login_model();
		$this->assembling_model = new Assembling_model();
	}

	function index()
	{
		// die(json_encode($this->session->userdata('auth_login')));
		$data['user'] = $this->user;
		return $this->render('master/form_change_password', $data, array('datatables'));
	}

	function data_role()
	{
		$uri = $this->request->getUri();
		$segment1 = $uri->getSegment(1);
		$segment2 = $uri->getSegment(2);

		if ($this->login_model->check_menu($this->user->role, strtolower($segment1 . '/' . $segment2))) {
			$data['menu_code'] = urlencode(base64_encode(base64_decode(urldecode($_GET['code']))));
			$data['data'] = $this->master_model->get_data_role();
			return $this->render('master/data_role', $data, array('datatables'));
		} else {
			return $this->display_error("Invalid Page. You don't have access to this menu.");
		}
	}

	function form_role($id = '')
	{
		$uri = $this->request->getUri();
		$segment1 = $uri->getSegment(1);
		$segment2 = $uri->getSegment(2);

		if ($this->login_model->check_menu($this->user->role, strtolower($segment1 . '/' . $segment2))) {
			$data['menu_code'] = base64_decode(urldecode($_GET['code']));
			$data['id'] = $id;

			if ($id != '') {
				$data['data'] = $this->master_model->get_role_by_id($id);
			}
			$menu = $this->master_model->get_all_menu();
			foreach ($menu as $row) {
				$data['menu'][$row->code]['code'] = $row->code;
				$data['menu'][$row->code]['name'] = $row->name;
				$data['menu'][$row->code]['child'][] = $row;
			}
			return $this->render('master/form_role', $data, array('datatables'));
		} else {
			return $this->display_error("Invalid Page. You don't have access to this menu.");
		}
	}

	function save_role()
	{
		if (isset($_POST)) {
			echo json_encode($this->master_model->save_role($_POST));
		}
	}

	function data_user()
	{
		$uri = $this->request->getUri();
		$segment1 = $uri->getSegment(1);
		$segment2 = $uri->getSegment(2);

		if ($this->login_model->check_menu($this->user->role, strtolower($segment1 . '/' . $segment2))) {
			$data['menu_code'] = urlencode(base64_encode(base64_decode(urldecode($_GET['code']))));
			$data['data'] = $this->master_model->get_data_user();
			$data['role'] = $this->master_model->get_data_role();
			return $this->render('master/data_user', $data, array('datatables'));
		} else {
			return $this->display_error("Invalid Page. You don't have access to this menu.");
		}
	}

	function get_user()
	{
		if (isset($_POST) && $_POST['id'] != '') {
			echo json_encode($this->master_model->get_user($_POST));
		}
	}

	function save_user()
	{
		if (isset($_POST)) {
			echo json_encode($this->master_model->save_user($_POST));
		}
	}

	function data_callibrator()
	{
		$uri = $this->request->getUri();
		$segment1 = $uri->getSegment(1);
		$segment2 = $uri->getSegment(2);

		if ($this->login_model->check_menu($this->user->role, strtolower($segment1 . '/' . $segment2))) {
			$data['menu_code'] = urlencode(base64_encode(base64_decode(urldecode($_GET['code']))));
			$data['data'] = $this->master_model->get_data_callibrator();
			return $this->render('master/data_callibrator', $data, array('datatables'));
		} else {
			return $this->display_error("Invalid Page. You don't have access to this menu.");
		}
	}

	function get_callibrator()
	{
		if (isset($_POST) && $_POST['id'] != '') {
			echo json_encode($this->master_model->get_callibrator($_POST));
		}
	}

	function save_callibrator()
	{
		if (isset($_POST)) {
			echo json_encode($this->master_model->save_callibrator($_POST));
		}
	}

	function data_itemtype()
	{
		$uri = $this->request->getUri();
		$segment1 = $uri->getSegment(1);
		$segment2 = $uri->getSegment(2);

		if ($this->login_model->check_menu($this->user->role, strtolower($segment1 . '/' . $segment2))) {
			$data['menu_code'] = urlencode(base64_encode(base64_decode(urldecode($_GET['code']))));
			$data['data'] = $this->master_model->get_data_itemtype();
			return $this->render('master/data_itemtype', $data, array('datatables'));
		} else {
			return $this->display_error("Invalid Page. You don't have access to this menu.");
		}
	}

	function get_itemtype()
	{
		if (isset($_POST) && $_POST['id'] != '') {
			echo json_encode($this->master_model->get_itemtype($_POST));
		}
	}

	function save_itemtype()
	{
		if (isset($_POST)) {
			echo json_encode($this->master_model->save_itemtype($_POST));
		}
	}

	function data_item()
	{
		$uri = $this->request->getUri();
		$segment1 = $uri->getSegment(1);
		$segment2 = $uri->getSegment(2);

		if ($this->login_model->check_menu($this->user->role, strtolower($segment1 . '/' . $segment2))) {
			$data['menu_code'] = urlencode(base64_encode(base64_decode(urldecode($_GET['code']))));
			$data['data'] = $this->master_model->get_data_item();
			return $this->render('master/data_item', $data, array('datatables'));
		} else {
			return $this->display_error("Invalid Page. You don't have access to this menu.");
		}
	}

	function form_item($id = '')
	{
		$uri = $this->request->getUri();
		$segment1 = $uri->getSegment(1);
		$segment2 = $uri->getSegment(2);

		if ($this->login_model->check_menu($this->user->role, strtolower($segment1 . '/' . $segment2))) {
			$data['menu_code'] = base64_decode(urldecode($_GET['code']));
			$data['id'] = $id;

			if ($id != '') {
				$data['arr_process'] = $data['arr_subprocess'] = $data['arr_subprocess_det'] = array();
				$data['chosen_subprocess'] = $data['all_subprocess_det'] = array();

				$det_item = $this->master_model->get_data_item_by_id($id);
				$data['dt_item'] = $det_item['item'][0];
				foreach ($det_item['item_process'] as $key1 => $row1) {
					$data['arr_process'][] = $row1->process_code;
					$data['chosen_subprocess'][$row1->process_code] = [];
				}
				foreach ($det_item['item_subprocess'] as $key1 => $row1) {
					$data['arr_subprocess'][] = $row1->sub_process_code;
					$data['arr_subprocess_det'][$row1->sub_process_code] = [];
					$data['all_subprocess_det'][$row1->process_code . '_' . $row1->sub_process_code] = [];
					$data['chosen_subprocess'][$row1->process_code][$row1->sub_process_code] = $row1;
				}
				foreach ($det_item['item_subprocess_det'] as $key1 => $row1) {
					$data['arr_subprocess_det'][$row1->sub_process_code][$row1->sub_process_code . '_' . $row1->order_no] = $row1;
				}
				foreach ($det_item['ori_subprocess_det'] as $key1 => $row1) {
					$data['all_subprocess_det'][$row1->process_code . '_' . $row1->sub_process_code][$row1->sub_process_code . '_' . $row1->order_no] = $row1;
				}
			}

			$menu = $this->master_model->get_all_menu_for_item();
			$data['processGroups'] = [];
			foreach ($menu as $row) {
				$data['menu'][$row->parent_code]['code'] = $row->parent_code;
				$data['menu'][$row->parent_code]['name'] = $row->parent_name;
				$data['menu'][$row->parent_code]['child'][] = $row;

				if (!isset($data['processGroups'][$row->parent_code])) {
					$data['processGroups'][$row->parent_code] = [
						'label' => $row->parent_name,
						'code' => $row->parent_code,
						'items' => []
					];
				}
				$data['processGroups'][$row->parent_code]['items'][] = [
					'code' => $row->code,
					'name' => $row->name
				];
			}

			$data['item_type'] = $this->assembling_model->get_item_type();
			return $this->render('master/form_item', $data, array('datatables'));
		} else {
			return $this->display_error("Invalid Page. You don't have access to this menu.");
		}
	}

	function check_pwd()
	{
		if (isset($_POST) && !empty($_POST)) {
			echo json_encode($this->master_model->check_pwd($_POST));
		}
	}

	function get_sub_process()
	{
		if (isset($_POST) && !empty($_POST)) {
			$sub_process = $this->master_model->get_sub_process($_POST);
			$arr_sub_process = [];
			foreach ($sub_process as $row) {
				$arr_sub_process[$row->process_code]['process_code'] = $row->process_code;
				$arr_sub_process[$row->process_code]['process_name'] = $row->process_name;
				$arr_sub_process[$row->process_code]['max_number'] = intval($row->max_number);
				$arr_sub_process[$row->process_code]['detail'][] = $row;
			}
			echo json_encode($arr_sub_process);
		}
	}

	function get_sub_process_det()
	{
		if (isset($_POST) && !empty($_POST)) {
			$sub_process_det = $this->master_model->get_sub_process_det($_POST);
			$arr_sub_process_det = [];
			foreach ($sub_process_det as $row) {
				$arr_sub_process_det[$row->process_code]['process_code'] = $row->process_code;
				$arr_sub_process_det[$row->process_code]['process_name'] = $row->process_name;
				$arr_sub_process_det[$row->process_code]['sub_process'][$row->sub_process_code]['subprocess_code'] = $row->subprocess_code;
				$arr_sub_process_det[$row->process_code]['sub_process'][$row->sub_process_code]['subprocess_name'] = $row->subprocess_name;
				$arr_sub_process_det[$row->process_code]['sub_process'][$row->sub_process_code]['detail'][] = $row;
			}
			echo json_encode($arr_sub_process_det);
		}
	}

	function save_item()
	{
		if (isset($_POST) && !empty($_POST)) {
			echo json_encode($this->master_model->save_item($_POST));
		}
	}
}
