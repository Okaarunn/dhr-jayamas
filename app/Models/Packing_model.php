<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Login_model;

class Packing_model extends Model
{

	protected $login_model;
	protected $session;
	function __construct()
	{
		parent::__construct();
		$this->login_model = new Login_model();
		$this->session = service('session');
	}

	function get_process_checking($data)
	{
		return $this->db->query("select im.process_menu_code,ip.process_code pcode,p1.name pname,isp.sub_process_code,isp.name,isp.description,isp.is_has_detail,isp.is_optional,isp.unit,isp.order_no process_order_no,isp.measurement_no,isp.col_no,isp.input_text1,isp.input_text2,isp.input_text3,isp.m1_text,isp.m2_text,isp.m3_text,ispd.measurement_text,ispd.measurement_description,ispd.measurement_description,ispd.type,ispd.order_no,ispd.default_1,ispd.default_2,ispd.tolerance_text,ispd.tolerance_val,ispd.min_value,ispd.max_value
			from m_item_menu im
			join m_item_process ip on ip.item_menu_id = im.id
			left join m_item_sub_process isp on isp.item_process_id = ip.id
			join m_process p1 on p1.code = ip.process_code
			join m_item_sub_process_det ispd on ispd.item_sub_process_id = isp.id
			where im.item_id = '" . $data['item_id'] . "' and im.process_menu_code = '" . $data['code'] . "'
			order by ip.process_code,isp.sub_process_code,ispd.order_no")->getResult();
	}

	function save_checking($data)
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
		if ($cek_last[0]->next_process_menu_code == $data['menu_code'] && $cek_last[0]->next_process_code == $data['menu_code'] . '01') {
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
				'trx_date'			=> $this->login_model->change_date($data['date']),
				'trx_no'			=> $trx_no,
				'sn_main_unit'		=> $data['sn_main_unit'],
				'tool_name'			=> $data['tool_name'],
				'conclusion_text'	=> $data['kesimpulan'],
				'is_submit'			=> 1,
				'is_ok'				=> 1
			);
			$ret = $this->login_model->insert_table('t_assemble', $dt);
			if ($ret[0] != 'success') {
				$err[] = 'Gagal insert to header';
			}

			//insert into t_assemble_last
			$cek_last = $this->db->query("select * from t_assemble_last where sn_main_unit = '" . $data['sn_main_unit'] . "'")->getResult();
			$get_next = $this->db->query("SELECT b.*
				FROM(
				    select @no := @no+1 new_order,a.*
				    from(
				        select im.order_no menu_order,im.process_menu_code,ip.*
				        from m_item_menu im
				        join m_item_process ip on ip.item_menu_id = im.id
				        where im.item_id = '" . $data['item_id'] . "'
				        order by im.order_no,ip.order_no
				        limit 1000
				    ) a
				    join (select @no := 0) b
				    order by menu_order,order_no
				    limit 1000
				 ) b
				 join(
					select *
				    from(
				        select @noa := @noa+1 new_order,a.*
				        from(
				            select im.order_no menu_order,im.process_menu_code,ip.*
				            from m_item_menu im
				            join m_item_process ip on ip.item_menu_id = im.id
				            where im.item_id = '" . $data['item_id'] . "'
				            order by im.order_no,ip.order_no
				            limit 1000
				        ) a
				        join (select @noa := 0) b
				        order by menu_order,order_no
				        limit 1000
				     ) a
				     where a.process_menu_code = '" . $data['menu_code'] . "' and a.process_code = '" . $data['code'] . "'
				     limit 1000
				) a on b.new_order = (a.new_order+1)")->getResult();

			$dt_last = array(
				'last_process_menu_code' 	=> $data['menu_code'],
				'last_process_code'			=> $data['code'],
				'last_process_time'			=> date('Y-m-d H:i:s'),
				'last_user_id'				=> $userid
			);
			if (!empty($get_next)) {
				$dt_last['next_process_menu_code'] = $get_next[0]->process_menu_code;
				$dt_last['next_process_code'] = $get_next[0]->process_code;
			}

			$ret = $this->login_model->update_table('t_assemble_last', $dt_last, array('sn_main_unit' => $data['sn_main_unit']));
			if ($ret[0] != 'success') {
				$err[] = 'Gagal update last';
			}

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

					if (isset($row['process']['det'])) {
						foreach ($row['process']['det'] as $row1) {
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
						}
					}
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

	function save_inspection($data)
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
		$trx_no = $this->login_model->generate_trx_no($trx_code->trx_code, $item_code->item_code);

		$valid_process = 1;

		$cek_last = $this->db->query("select * from t_assemble_last where sn_main_unit = '" . $data['sn_main_unit'] . "'")->getResult();
		if ($cek_last[0]->next_process_menu_code == $data['menu_code'] && $cek_last[0]->next_process_code == $data['menu_code'] . '01') {
			$valid_process = 1;
		} else {
			$valid_process = 0;
		}

		if ($valid_process) {
			//liat apa ada yang sudah ada no packingnya
			$exist_packing_no = $this->db->query("select distinct a.packing_no
				from t_assemble a
				where a.process_code='" . $data['menu_code'] . "' and item_id='" . $data['item_id'] . "' and a.packing_no is not null")->getResult();
			if (!empty($exist_packing_no)) {
				$trx_no_packing = $exist_packing_no[0]->packing_no;
			} else {
				$trx_no_packing = $this->login_model->generate_trx_no_packing('QC/EM/PJ', $item_code->item_code);
			}

			$dt = array(
				'id' 				=> $this->login_model->generate_uuid(),
				'user_id'			=> $userid,
				'item_id'			=> $data['item_id'],
				'process_code'		=> $data['menu_code'],
				'trx_date'			=> $this->login_model->change_date($data['tanggal_pemeriksaan']),
				'trx_no'			=> $trx_no,
				'packing_no'		=> $trx_no_packing,
				'sn_main_unit'		=> $data['sn_main_unit'],
				'conclusion_text'	=> $data['kesimpulan'],
				'is_submit'			=> 1,
				'is_ok'				=> 1
			);
			$ret = $this->login_model->insert_table('t_assemble', $dt);
			if ($ret[0] != 'success') {
				$err[] = 'Gagal insert to header';
			}

			$dt_last = array(
				'last_process_menu_code' 	=> $data['menu_code'],
				'last_process_code'			=> $data['code'],
				'last_process_time'			=> date('Y-m-d H:i:s'),
				'last_user_id'				=> $userid,
				'is_finish'					=> 1,
				'next_process_menu_code'	=> null,
				'next_process_code'			=> null,
				'next_process_menu_code2'	=> null,
				'next_process_code2'		=> null
			);

			$ret = $this->login_model->update_table('t_assemble_last', $dt_last, array('sn_main_unit' => $data['sn_main_unit']));
			if ($ret[0] != 'success') {
				$err[] = 'Gagal update last';
			}


			//det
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

					if (isset($row['process']['det'])) {
						foreach ($row['process']['det'] as $row1) {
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
						}
					}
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
}
