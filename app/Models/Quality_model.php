<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Login_model;


class Quality_model extends Model
{
	protected $login_model;
	protected $session;

	function __construct()
	{
		parent::__construct();
		$this->login_model = new Login_model();
		$this->session = service('session');
	}

	function get_det_trx_by_assembling_id($id, $code)
	{
		return $this->db->table('t_assemble a')
			->select('p.callibrator_type, a.sn_main_unit, i.id item_id, i.name item_name, it.name item_type_name')
			->join('m_item_menu im', 'im.item_id = a.item_id AND im.process_menu_code = "' . $code . '"')
			->join('m_item_process ip', 'ip.item_menu_id = im.id')
			->join('m_process p', 'p.code = ip.process_code')
			->join('m_item i', 'i.id = im.item_id')
			->join('m_item_type it', 'it.code = i.item_type_code')
			->where(['a.id' => $id])
			->get()
			->getResult();
	}

	function get_part_callibrator($data)
	{
		return $this->db->table('m_callibrator')
			->where(['type' => $data])
			->orderBy('part_id')
			->get()
			->getResult();
	}

	function get_process($data)
	{
		return $this->db->query("select im.process_menu_code,ip.process_code pcode,p1.name pname,isp.sub_process_code,isp.name,isp.description,isp.is_has_detail,isp.is_optional,isp.unit,isp.order_no process_order_no,isp.measurement_no,isp.col_no,isp.input_text1,isp.input_text2,isp.input_text3,isp.m1_text,isp.m2_text,isp.m3_text,ispd.measurement_text,ispd.measurement_description,ispd.type,ispd.order_no,ispd.default_1,ispd.default_2,ispd.tolerance_text,ispd.tolerance_val,ispd.min_value,ispd.max_value
			from m_item_menu im
			join m_item_process ip on ip.item_menu_id = im.id
			left join m_item_sub_process isp on isp.item_process_id = ip.id
			join m_process p1 on p1.code = ip.process_code and p1.callibrator_type = isp.callibrator_type
			left join m_item_sub_process_det ispd on ispd.item_sub_process_id = isp.id
			where im.item_id = '" . $data['item_id'] . "' and im.process_menu_code = '" . $data['code'] . "'
			order by ip.process_code,isp.order_no,ispd.order_no")->getResult();
	}

	function save_callibration($data)
	{
		$err = array();
		$this->db->transStart();
		$userid = $this->session->get('auth_login')->id;
		$item_code = $this->db->table('m_item')
			->where(['id' => $data['item_id']])
			->get()
			->getRow();
		$trx_code = $this->db->table('m_process')
			->where(['code' => $data['menu_code']])
			->get()
			->getRow();

		$valid_process = 1;

		$cek_last = $this->db->query("select * from t_assemble_last where sn_main_unit = '" . $data['sn_main_unit'] . "'")->getResult();
		if ($cek_last[0]->next_process_menu_code == $data['menu_code'] && $cek_last[0]->next_process_code == $data['menu_code'] . '01' || $cek_last[0]->next_process_menu_code2 == $data['menu_code'] && $cek_last[0]->next_process_code2 == $data['menu_code'] . '01') {
			$valid_process = 1;
		} else {
			$valid_process = 0;
		}

		if ($valid_process) {
			$trx_no = $this->login_model->generate_trx_no($trx_code->trx_code, $item_code->item_code);
			$dt = array(
				'id' 				=> $this->login_model->generate_uuid(),
				'user_id'			=> $userid,
				'item_id'			=> $data['item_id'],
				'process_code'		=> $data['menu_code'],
				'technician_name' 	=> $data['technician_name'],
				'callibrator_id'	=> $data['callibrator_id'],
				'trx_date'			=> $this->login_model->change_date($data['date']),
				'trx_no'			=> $trx_no,
				'start_time'		=> $data['start_time'],
				'finish_time'		=> $data['finish_time'],
				'temperature'		=> $data['temperature'],
				'humidity'			=> $data['humidity'],
				'sn_main_unit'		=> $data['sn_main_unit'],
				'is_submit'			=> 1
			);
			$ret = $this->login_model->insert_table('t_assemble', $dt);
			if ($ret[0] != 'success') {
				$err[] = 'Gagal insert to header';
			}

			$is_ok_all = '1';

			if (!empty($data['det'])) {
				foreach ($data['det'] as $row) {
					$dt_assemble_process = array(
						'id' 			=> $this->login_model->generate_uuid(),
						'assemble_id'	=> $dt['id'],
						'process_code'	=> $data['code'],
						'sub_process_code'	=> $row['process']['code'],
						'name'			=> $row['process']['name'],
						'description'	=> $row['process']['description'],
						'unit'			=> $row['process']['unit'],
						'order_no'		=> $row['process']['order_no'],
						'is_optional'	=> $row['process']['is_optional'],
						'is_has_detail'	=> $row['process']['is_has_detail'],
						'is_hidden'		=> $row['process']['is_hidden'],
						'measurement_no' => $row['process']['measurement_no'],
						'col_no'		=> $row['process']['col_no'],
						'input_text1'	=> $row['process']['input_text1'],
						'input_text2' 	=> $row['process']['input_text2'],
						'input_text3'	=> $row['process']['input_text3'],
						'm1_text'		=> $row['process']['m1_text'],
						'm2_text'		=> $row['process']['m2_text'],
						'm3_text'		=> $row['process']['m3_text']
					);
					$ret = $this->login_model->insert_table('t_assemble_process', $dt_assemble_process);
					if ($ret[0] != 'success') {
						$err[] = 'Failed insert process';
					}

					if (isset($row['subprocess'])) {
						foreach ($row['subprocess'] as $row1) {
							$dt_assemble_det = array(
								'id'			=> $this->login_model->generate_uuid(),
								'assemble_id'	=> $dt['id'],
								'assemble_process_id'	=> $dt_assemble_process['id'],
								'order_no'			=> $row1['order_no'],
								'measurement_text'	=> $row1['measurement_text'],
								'measurement_description'	=> $row1['measurement_description'],
								'type'				=> $row1['type'],
								'tolerance_text'	=> $row1['tolerance_text'],
								'default_1'			=> $row1['default_1'],
								'default_2'			=> $row1['default_2'],
								'tolerance_val'		=> $row1['tolerance_val'],
								'min_value'			=> $row1['min_value'],
								'max_value'			=> $row1['max_value'],
								'is_ok'				=> $row1['conclusion'],
							);
							for ($i = 1; $i <= 6; $i++) {
								if (isset($row1['value_' . $i])) {
									$dt_assemble_det['value_' . $i] = $row1['value_' . $i];
								}
							}

							$ret = $this->login_model->insert_table('t_assemble_process_det', $dt_assemble_det);
							if ($ret[0] != 'success') {
								$err[] = 'Failed insert process detail';
							}


							if ($row['process']['is_hidden'] == '0' && $row1['conclusion'] == '0') {
								$is_ok_all = '0';
							}
						}
					}
				}
			}

			//insert into t_assemble_last
			if ($is_ok_all == '1') {
				$cek_last = $this->db->query("select * from t_assemble_last where sn_main_unit = '" . $data['sn_main_unit'] . "'")->getResult();
				$column = '-';
				if ($cek_last[0]->next_process_menu_code == 'Q1') {
					$column = '';
				} else if ($cek_last[0]->next_process_menu_code2 == 'Q1') {
					$column = '2';
				}

				$dt_last = array(
					'last_process_menu_code' 	=> $data['menu_code'],
					'last_process_code'			=> $data['code'],
					'last_process_time'			=> date('Y-m-d H:i:s'),
					'last_user_id'				=> $userid
				);

				if ($column != '-') {
					$dt_last['next_process_menu_code' . $column] = null;
					$dt_last['next_process_code' . $column] = null;
				}

				$ret = $this->login_model->update_table('t_assemble_last', $dt_last, array('sn_main_unit' => $data['sn_main_unit']));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal update last';
				}

				$cek_last = $this->db->query("select * from t_assemble_last where sn_main_unit = '" . $data['sn_main_unit'] . "'")->getResult();
				if ($cek_last[0]->next_process_menu_code == '' && $cek_last[0]->next_process_menu_code2 == '') {
					$ret = $this->login_model->update_table('t_assemble_last', array(
						'next_process_menu_code' => 'P1',
						'next_process_code' => 'P101'
					), array('sn_main_unit' => $data['sn_main_unit']));

					if ($ret[0] != 'success') {
						$err[] = 'Gagal update last';
					}
				}
			} else {
				$dt_last = array(
					'last_process_menu_code' 	=> $data['menu_code'],
					'last_process_code'			=> $data['code'],
					'last_process_time'			=> date('Y-m-d H:i:s'),
					'last_user_id'				=> $userid,
					'next_process_menu_code'	=> 'R1',
					'next_process_code'			=> 'R101',
					'next_process_menu_code2'	=> null,
					'next_process_code2'		=> null,
					'is_rework'					=> 1
				);
				$ret = $this->login_model->update_table('t_assemble_last', $dt_last, array('sn_main_unit' => $data['sn_main_unit']));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal update last';
				}
			}

			if ($is_ok_all == '1') {
				$ret = $this->login_model->update_table('t_assemble', array('is_ok' => $is_ok_all), array('id' => $dt['id']));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal update last';
				}
			}
		} else {
			$err[] = 'Failed. Transaction has been processed';
		}

		if (count($err) > 0)
			$this->db->transRollback();
		$this->db->transComplete();
		return $err;
	}

	function save_electricity($data)
	{
		$err = array();
		$this->db->transStart();
		$userid = $this->session->get('auth_login')->id;
		$item_code = $this->db->table('m_item')
			->where(['id' => $data['item_id']])
			->get()
			->getRow();
		$trx_code = $this->db->table('m_process')
			->where(['code' => $data['menu_code']])
			->get()
			->getRow();

		$valid_process = 1;

		$cek_last = $this->db->query("select * from t_assemble_last where sn_main_unit = '" . $data['sn_main_unit'] . "'")->getResult();
		if ($cek_last[0]->next_process_menu_code == $data['menu_code'] && $cek_last[0]->next_process_code == $data['menu_code'] . '01' || $cek_last[0]->next_process_menu_code2 == $data['menu_code'] && $cek_last[0]->next_process_code2 == $data['menu_code'] . '01') {
			$valid_process = 1;
		} else {
			$valid_process = 0;
		}

		if ($valid_process) {
			$trx_no = $this->login_model->generate_trx_no($trx_code->trx_code, $item_code->item_code);
			$dt = array(
				'id' 				=> $this->login_model->generate_uuid(),
				'user_id'			=> $userid,
				'item_id'			=> $data['item_id'],
				'process_code'		=> $data['menu_code'],
				'technician_name' 	=> $data['technician_name'],
				'callibrator_id'	=> $data['callibrator_id'],
				'trx_date'			=> $this->login_model->change_date($data['date']),
				'trx_no'			=> $trx_no,
				'start_time'		=> $data['start_time'],
				'finish_time'		=> $data['finish_time'],
				'temperature'		=> $data['temperature'],
				'humidity'			=> $data['humidity'],
				'sn_main_unit'		=> $data['sn_main_unit'],
				'is_submit'			=> 1
			);
			$ret = $this->login_model->insert_table('t_assemble', $dt);
			if ($ret[0] != 'success') {
				$err[] = 'Gagal insert to header';
			}

			$is_ok_all = '1';

			if (!empty($data['det'])) {
				foreach ($data['det'] as $row) {
					$dt_assemble_process = array(
						'id' 			=> $this->login_model->generate_uuid(),
						'assemble_id'	=> $dt['id'],
						'process_code'	=> $data['code'],
						'sub_process_code'	=> $row['process']['code'],
						'name'			=> $row['process']['name'],
						'description'	=> $row['process']['description'],
						'unit'			=> $row['process']['unit'],
						'order_no'		=> $row['process']['order_no'],
						'is_optional'	=> $row['process']['is_optional'],
						'is_has_detail'	=> $row['process']['is_has_detail'],
						'measurement_no'	=> $row['process']['measurement_no'],
						'col_no'		=> $row['process']['col_no'],
						'input_text1'	=> $row['process']['input_text1'],
						'input_text2' 	=> $row['process']['input_text2'],
						'input_text3'	=> $row['process']['input_text3'],
						'm1_text'		=> $row['process']['m1_text'],
						'm2_text'		=> $row['process']['m2_text'],
						'm3_text'		=> $row['process']['m3_text']
					);
					$ret = $this->login_model->insert_table('t_assemble_process', $dt_assemble_process);
					if ($ret[0] != 'success') {
						$err[] = 'Failed insert process';
					}

					if (isset($row['subprocess'])) {
						foreach ($row['subprocess'] as $row1) {
							$dt_assemble_det = array(
								'id'			=> $this->login_model->generate_uuid(),
								'assemble_id'	=> $dt['id'],
								'assemble_process_id'	=> $dt_assemble_process['id'],
								'order_no'			=> $row1['order_no'],
								'measurement_text'	=> $row1['measurement_text'],
								'measurement_description'	=> $row1['measurement_description'],
								'type'				=> $row1['type'],
								'tolerance_text'	=> $row1['tolerance_text'],
								'default_1'			=> $row1['default_1'],
								'default_2'			=> $row1['default_2'],
								'tolerance_val'		=> $row1['tolerance_val'],
								'min_value'			=> $row1['min_value'],
								'max_value'			=> $row1['max_value'],
								'is_ok'				=> $row1['conclusion'],
							);
							for ($i = 1; $i <= 6; $i++) {
								if (isset($row1['value_' . $i])) {
									$dt_assemble_det['value_' . $i] = $row1['value_' . $i];
								}
							}

							$ret = $this->login_model->insert_table('t_assemble_process_det', $dt_assemble_det);
							if ($ret[0] != 'success') {
								$err[] = 'Failed insert process detail';
							}

							if ($row1['conclusion'] == '0') {
								$is_ok_all = '0';
							}
						}
					}
				}
			}

			if ($is_ok_all == '1') {
				//insert into t_assemble_last
				$cek_last = $this->db->query("select * from t_assemble_last where sn_main_unit = '" . $data['sn_main_unit'] . "'")->getResult();
				$column = '-';
				if ($cek_last[0]->next_process_menu_code == 'Q2') {
					$column = '';
				} else if ($cek_last[0]->next_process_menu_code2 == 'Q2') {
					$column = '2';
				}

				$dt_last = array(
					'last_process_menu_code' 	=> $data['menu_code'],
					'last_process_code'			=> $data['code'],
					'last_process_time'			=> date('Y-m-d H:i:s'),
					'last_user_id'				=> $userid
				);

				if ($column != '-') {
					$dt_last['next_process_menu_code' . $column] = null;
					$dt_last['next_process_code' . $column] = null;
				}

				$ret = $this->login_model->update_table('t_assemble_last', $dt_last, array('sn_main_unit' => $data['sn_main_unit']));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal update last';
				}

				$cek_last = $this->db->query("select * from t_assemble_last where sn_main_unit = '" . $data['sn_main_unit'] . "'")->getResult();
				if ($cek_last[0]->next_process_menu_code == '' && $cek_last[0]->next_process_menu_code2 == '') {
					$ret = $this->login_model->update_table('t_assemble_last', array(
						'next_process_menu_code' => 'P1',
						'next_process_code' => 'P101'
					), array('sn_main_unit' => $data['sn_main_unit']));

					if ($ret[0] != 'success') {
						$err[] = 'Gagal update last';
					}
				}
			} else {
				$dt_last = array(
					'last_process_menu_code' 	=> $data['menu_code'],
					'last_process_code'			=> $data['code'],
					'last_process_time'			=> date('Y-m-d H:i:s'),
					'last_user_id'				=> $userid,
					'next_process_menu_code'	=> 'R1',
					'next_process_code'			=> 'R101',
					'next_process_menu_code2'	=> null,
					'next_process_code2'		=> null,
					'is_rework'					=> 1
				);
				$ret = $this->login_model->update_table('t_assemble_last', $dt_last, array('sn_main_unit' => $data['sn_main_unit']));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal update last';
				}
			}

			if ($is_ok_all == '1') {
				$ret = $this->login_model->update_table('t_assemble', array('is_ok' => $is_ok_all), array('id' => $dt['id']));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal update last';
				}
			}
		} else {
			$err[] = 'Failed. Transaction has been processed';
		}

		if (count($err) > 0)
			$this->db->transRollback();
		$this->db->transComplete();
		return $err;
	}

	function get_cal_type_by_process($code)
	{
		return $this->db->table('m_process')
			->where(['code' => $code])
			->get()
			->getRow();
	}
}
