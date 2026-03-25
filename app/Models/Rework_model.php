<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Login_model;

class Rework_model extends Model
{
	protected $login_model;
	function __construct()
	{
		parent::__construct();
		$this->login_model = new Login_model();
	}

	function get_det_trx_by_assembling_id($id, $code)
	{
		return $this->db->table('t_assemble a')
			->select('a.sn_main_unit, i.id item_id, i.name item_name, it.name item_type_name')
			->join('m_item_menu im', 'im.item_id = a.item_id')
			->join('m_item i', 'i.id = im.item_id')
			->join('m_item_type it', 'it.code = i.item_type_code')
			->where(['a.id' => $id])
			->get()
			->getResult();
	}

	function get_data_part($id)
	{
		$sn_old = $this->db->query("select * from t_assemble_last where assemble_id = '" . $id . "'")->getResult();

		return $this->db->table('t_assemble a')
			->select('ap.*')
			->join('t_assemble_process ap', 'ap.assemble_id = a.id AND ap.is_replaced = 0')
			->whereIn('ap.process_code', ['A102', 'R101'])
			->where([
				'a.sn_main_unit' => $sn_old[0]->sn_main_unit,
				'a.is_submit' => 1
			])
			->orderBy('ap.order_no')
			->get()
			->getResult();
	}

	function get_data_part_from_master($id)
	{
		$arr_id = explode('_', $id);
		return $this->db->query("SELECT isp.*,'' value
			FROM m_item_menu im
			join m_item_process ip on ip.item_menu_id = im.id
			join m_item_sub_process isp on isp.item_process_id = ip.id and isp.process_code = 'A102'
			WHERE im.item_id= '" . $arr_id[1] . "'")->getResult();
	}

	function get_det_unknown_rework($id)
	{
		$arr_id = explode('_', $id);
		return $this->db->query("select '" . $arr_id[0] . "' as sn_main_unit,it.name item_type_name,i.name item_name,i.id item_id
			from m_item i
			join m_item_type it on it.code = i.item_type_code
			where i.id = '" . $arr_id[1] . "'")->getResult();
	}

	function save_rework($data)
	{
		$err = array();
		$this->db->transStart();
		$userid = $this->session->userdata('auth_login')->id;

		$item_code = $this->db->table('m_item')
			->where(['id' => $data['item_id']])
			->get()
			->getRow();

		$trx_code = $this->db->table('m_process')
			->where(['code' => $data['menu_code']])
			->get()
			->getRow();

		$trx_no = $this->login_model->generate_trx_no($trx_code->trx_code, $item_code->item_code);
		$dt = array(
			'id' 				=> $this->login_model->generate_uuid(),
			'user_id'			=> $userid,
			'item_id'			=> $data['item_id'],
			'process_code'		=> $data['menu_code'],
			'technician_name' 	=> $data['technician_name'],
			'trx_date'			=> $this->login_model->change_date($data['date']),
			'arrival_date'		=> $this->login_model->change_date($data['arrival_date']),
			'trx_no'			=> $trx_no,
			'sn_main_unit'		=> $data['sn_main_unit'],
			'tool_name'			=> $data['tool_name'],
			'temperature'		=> $data['temperature'],
			'humidity'			=> $data['humidity'],
			'analisa'			=> $data['analisa'],
			'tindakan'			=> $data['tindakan'],
			'attachment1'		=> (isset($data['attachment1']) ? $data['attachment1'] : null),
			'attachment2'		=> (isset($data['attachment2']) ? $data['attachment2'] : null),
			'attachment3'		=> (isset($data['attachment3']) ? $data['attachment3'] : null),
			'rework_process'	=> $data['process_id'],
			'is_submit'			=> 1
		);
		$ret = $this->login_model->insert_table('t_assemble', $dt);
		if ($ret[0] != 'success') {
			$err[] = 'Gagal insert to header';
		}

		if (!empty($data['det'])) {
			foreach ($data['det'] as $row) {
				$get_all_part = $this->db->query("SELECT ap.*
					FROM t_assemble_process ap
					join t_assemble a on a.id = ap.assemble_id and a.sn_main_unit = '" . $data['sn_main_unit'] . "'
					where ap.sub_process_code = '" . $row['sub_process_code'] . "' and ap.is_replaced = 0")->getResult();

				if (!empty($get_all_part)) {
					foreach ($get_all_part as $row1) {
						$ret = $this->login_model->update_table('t_assemble_process', array('is_replaced' => 1), array('id' => $row1->id));
						if ($ret[0] != 'success') {
							$err[] = 'Failed update replaced part';
						}
					}
				}

				if ($data['is_unknown'] == '0' || ($data['is_unknown'] == '1' && $row['value'] != '')) {
					$dt_assemble_process = array(
						'id' 			=> $this->login_model->generate_uuid(),
						'assemble_id'	=> $dt['id'],
						'process_code'	=> $data['code'],
						'sub_process_code'	=> $row['sub_process_code'],
						'name'			=> $row['name'],
						'description'	=> $row['description'],
						'unit'			=> $row['unit'],
						'order_no'		=> $row['order_no'],
						'is_optional'	=> $row['is_optional'],
						'is_has_detail'	=> $row['is_has_detail'],
						'measurement_no' => $row['measurement_no'],
						'col_no'		=> $row['col_no'],
						'input_text1'	=> $row['input_text1'],
						'input_text2' 	=> $row['input_text2'],
						'input_text3'	=> $row['input_text3'],
						'm1_text'		=> $row['m1_text'],
						'm2_text'		=> $row['m2_text'],
						'm3_text'		=> $row['m3_text'],
						'value'			=> $row['new_value'],
						'old_value'		=> $row['value']
					);
					$ret = $this->login_model->insert_table('t_assemble_process', $dt_assemble_process);
					if ($ret[0] != 'success') {
						$err[] = 'Failed insert process';
					}
				}
			}
		}

		$next_menu1 = $next_process1 = $next_menu2 = $next_process2 = null;
		//update t_assemble_last
		$dt_last = array(
			'last_process_menu_code' 	=> $data['menu_code'],
			'last_process_code'			=> $data['code'],
			'last_process_time'			=> date('Y-m-d H:i:s'),
			'last_user_id'				=> $userid,
			'is_rework'					=> 1
		);
		if ($data['process_id'] == 'Q') {
			$get_next2 = $this->db->query("select process_menu_code, concat(process_menu_code,'01') process_code
				from m_item_menu
				where item_id = '" . $data['item_id'] . "' and process_menu_code in ('Q1','Q2')
				order by process_menu_code")->getResult();
			if (!empty($get_next2)) {
				$next_menu1 	= $get_next2[0]->process_menu_code;
				$next_process1 	= $get_next2[0]->process_code;
				if (isset($get_next2[1])) {
					$next_menu2		= $get_next2[1]->process_menu_code;
					$next_process2 	= $get_next2[1]->process_code;
				}
			}
			$dt_last['next_process_menu_code'] = $next_menu1;
			$dt_last['next_process_code'] = $next_process1;
			$dt_last['next_process_menu_code2'] = $next_menu2;
			$dt_last['next_process_code2'] = $next_process2;
		} else {
			$dt_last['next_process_menu_code'] = $data['process_id'];
			$dt_last['next_process_code'] = $data['process_id'] . '01';
		}

		//jika bukan existing unit
		if ($data['is_unknown'] == '1') {
			$ret = $this->login_model->insert_table('t_assemble_last', array(
				'assemble_id'		=> $dt['id'],
				'item_id'			=> $data['item_id'],
				'sn_main_unit'		=> $data['sn_main_unit'],
				'last_process_menu_code' 	=> $data['menu_code'],
				'last_process_code'			=> $data['code'],
				'next_process_menu_code'	=> (isset($dt_last['next_process_menu_code']) ? $dt_last['next_process_menu_code'] : null),
				'next_process_code'			=> (isset($dt_last['next_process_code']) ? $dt_last['next_process_code'] : null),
				'next_process_menu_code2'	=> (isset($dt_last['next_process_menu_code2']) ? $dt_last['next_process_menu_code2'] : null),
				'next_process_code2'		=> (isset($dt_last['next_process_code2']) ? $dt_last['next_process_code2'] : null),
				'last_process_time'			=> $dt_last['last_process_time'],
				'last_user_id'				=> $dt_last['last_user_id'],
				'is_rework'					=> $dt_last['is_rework']
			));
			if ($ret[0] != 'success') {
				$err[] = 'Gagal insert last';
			}
		} else {
			$ret = $this->login_model->update_table('t_assemble_last', $dt_last, array('sn_main_unit' => $data['sn_main_unit']));
			if ($ret[0] != 'success') {
				$err[] = 'Gagal update last';
			}
		}

		if (count($err) > 0)
			$this->db->transRollback();
		$this->db->transComplete();
		return $err;
	}

	function get_available_sn_main_unit($data)
	{
		return $this->db->query("select al.sn_main_unit,al.assemble_id
			from t_assemble_last al
			join t_assemble a on a.id = al.assemble_id
			where al.item_id = '" . $data['item_id'] . "' and (al.next_process_menu_code not in ('R1') or al.next_process_menu_code is null) and a.is_submit = 1
			order by al.sn_main_unit")->getResult();
	}
}
