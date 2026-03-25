<?php

namespace App\Controllers;

use App\Models\Dashboard_model;

class Dashboard extends BaseController
{

	// model
	protected $dashboard_model;

	function __construct()
	{

		$this->dashboard_model = new Dashboard_model();
	}

	public function index()
	{
		$data = array();
		return $this->render('dashboard', $data);
	}

	function get_annual()
	{
		$dt = $this->dashboard_model->get_annual($_POST);
		foreach ($dt as $row) {
			$annual[$row->item_id]['name'] = $row->item_name;
			$annual[$row->item_id]['data'][] = intval($row->jumlah);
		}
		echo json_encode(array('annual' => $annual, 'start_year' => $_POST['start_year'], 'end_year' => date('Y')));
	}

	function get_monthly()
	{
		$dt = $this->dashboard_model->get_monthly($_POST);
		foreach ($dt as $row) {
			$monthly[$row->item_id]['name'] = $row->item_name;
			$monthly[$row->item_id]['data'][] = intval($row->jumlah);
		}
		echo json_encode(array('monthly' => $monthly, 'year' => $_POST['year']));
	}

	function get_daily()
	{
		$dt = $this->dashboard_model->get_daily($_POST);
		foreach ($dt as $row) {
			$tanggal[] = date('d', strtotime($row->tanggal));
			$daily[$row->item_id]['name'] = $row->item_name;
			$daily[$row->item_id]['data'][] = intval($row->jumlah);
		}
		$tgl = array_values(array_unique($tanggal));
		echo json_encode(array('daily' => $daily, 'date' => $this->login_model->change_date('01-' . $_POST['date']), 'tanggal' => $tgl));
	}

	function get_rework()
	{
		$all_rework = $all_repaired = $all_pending = 0;
		$dt = $this->dashboard_model->get_rework();
		foreach ($dt as $row) {
			$all_rework += $row->total_rework;
			$all_repaired += $row->repaired;
			$all_pending += $row->pending;
		}
		echo json_encode(array('rework' => $dt, 'all_rework' => $all_rework, 'all_repaired' => $all_repaired, 'all_pending' => $all_pending));
	}
}
