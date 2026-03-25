<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Login_model;

class Assembling_model extends Model
{

	protected $login_model;
	protected $session;

	function __construct()
	{
		parent::__construct();
		$this->login_model = new Login_model();
		$this->session = service('session');
	}

	function get_item_type()
	{
		return $this->db->table('m_item_type')
			->where('active_status', 1)
			->orderBy('name')
			->get()
			->getResult();
	}

	function get_item($data)
	{
		return $this->db->table('m_item')
			->where([
				'active_status' => 1,
				'item_type_code' => $data['item_type']
			])
			->orderBy('name')
			->get()
			->getResult();
	}

	function get_det_item($data)
	{
		return $this->db->query("select i.id item_id,i.name item_name,it.code item_type_code,it.name item_type_name,i.endurance_duration
			from m_item i
			join m_item_type it on it.code = i.item_type_code
			where i.id='" . $data['item_id'] . "'")->getResult();
	}

	function get_process($data)
	{
		return $this->db->query("select im.process_menu_code,ip.process_code pcode,p1.name pname,isp.*
			from m_item_menu im
			join m_item_process ip on ip.item_menu_id = im.id
			left join m_item_sub_process isp on isp.item_process_id = ip.id
			join m_process p1 on p1.code = ip.process_code
			where im.item_id = '" . $data['item_id'] . "' and im.process_menu_code = '" . $data['code'] . "'
			order by ip.process_code,isp.sub_process_code")->getResult();
	}

	function get_data_assembling($code, $start, $end)
	{
		return $this->db->query("select a.*,p.name last_process_name,i.name item_name,al.is_rework
			from t_assemble a
			join m_item i on i.id = a.item_id
			left join t_assemble_last al on al.assemble_id = a.id
			left join m_process p on p.code = al.last_process_code
			where a.process_code = '" . $code . "' and a.trx_date between '" . $start . "' and '" . $end . "'
			order by a.trx_no desc")->getResult();
	}

	function get_det_by_assemble_id($id)
	{
		$header = $this->db->query("select a.*,al.last_process_code,al.next_process_code
			from t_assemble a
			join t_assemble_last al on al.assemble_id = a.id
			where a.id = '" . $id . "'")->getResult();

		$query_detail = $this->db->query("select sub_process_code,value 
			from t_assemble_process 
			where assemble_id = '" . $id . "' and is_replaced = 0
			order by process_code,sub_process_code,order_no")->getResult();

		$detail = array();
		foreach ($query_detail as $row) {
			$detail[$row->sub_process_code] = $row->value;
		}

		return array('header' => $header, 'detail' => $detail);
	}

	function get_det_by_sn_main_unit($sn)
	{
		$header = $this->db->query("select al.sn_main_unit,al.last_process_code,al.next_process_code,al.item_id
			from t_assemble_last al
			where al.sn_main_unit = '" . $sn . "'")->getResult();

		$query_detail = $this->db->query("select sub_process_code,value 
			from t_assemble_process ap
			JOIN t_assemble a on a.id = ap.assemble_id and a.sn_main_unit = '" . $sn . "'
			where ap.is_replaced = 0
			order by ap.process_code,ap.sub_process_code,ap.order_no")->getResult();

		$detail = array();
		foreach ($query_detail as $row) {
			$detail[$row->sub_process_code] = $row->value;
		}

		return array('header' => $header, 'detail' => $detail);
	}

	function cek_sn($data)
	{
		if ($data['is_rework'] == '0') {
			return $this->db->query("select distinct sn_main_unit as sn
				from t_assemble where sn_main_unit = '" . $data['sn_main_unit'] . "';")->getResult();
		} else {
			return array();
		}
	}

	function cek_sn_kosong($id)
	{
		$ret = $this->db->query("select * from t_assemble where id = '" . $id . "' and sn_main_unit is null")->getResult();
		return (!empty($ret) ? true : false);
	}

	function cek_process($data)
	{
		$valid_process = 1;

		if ($data['is_rework'] == '0') {
			$cek_last = $this->db->query("select * from t_assemble_last where assemble_id = '" . $data['id'] . "'")->getResult();
		} else {
			$cek_last = $this->db->query("select * from t_assemble_last where sn_main_unit = '" . $data['sn_main_unit'] . "'")->getResult();
		}
		if ($data['code'] == 'A101') {
			if (empty($cek_last) || (!empty($cek_last) && $cek_last[0]->next_process_menu_code == $data['menu_code'] && $cek_last[0]->next_process_code == $data['code'])) {
				$valid_process = 1;
			} else {
				$valid_process = 0;
			}
		} else {
			if (!empty($cek_last) && $cek_last[0]->next_process_menu_code == $data['menu_code'] && $cek_last[0]->next_process_code == $data['code']) {
				$valid_process = 1;
			} else {
				$valid_process = 0;
			}
		}

		return $valid_process;
	}

	function save_step($data)
	{
		$err = array();
		$this->db->transStart();
		$flag_is_ok = true;

		$userid = $this->session->get('auth_login')->id;
		$item_code = $this->db->table('m_item')
			->where(['id' => $data['item_id']])
			->get()
			->getRow();

		$trx_code = $this->db->table('m_process')
			->where(['code' => $data['menu_code']])
			->get()
			->getRow();

		$next_menu1 = $next_process1 = $next_menu2 = $next_process2 = null;

		if ($data['code'] == 'A101') {
			$trx_no = $this->login_model->generate_trx_no($trx_code->trx_code, $item_code->item_code);
			$dt = array(
				'id' 				=> $data['id'],
				'user_id'			=> $userid,
				'item_id'			=> $data['item_id'],
				'process_code'		=> $data['menu_code'],
				'technician_name' 	=> $data['data']['tech_name'],
				'trx_date'			=> $this->login_model->change_date($data['data']['date']),
				'trx_no'			=> $trx_no,
				'start_time'		=> $data['data']['start_time'],
				'finish_time'		=> $data['data']['finish_time'],
				'temperature'		=> $data['data']['temperature'],
				'humidity'			=> $data['data']['humidity'],
			);
			$ret = $this->login_model->insert_table('t_assemble', $dt);
			if ($ret[0] != 'success') {
				$err[] = 'Gagal insert to header';
			}
		} else if ($data['code'] == 'A102') {
			$dt = array(
				'class' 			=> $data['data']['class'],
				'sn_main_unit'	 	=> $data['data']['sn_main_unit'],
			);
			$ret = $this->login_model->update_table('t_assemble', $dt, array('id' => $data['id']));
			if ($ret[0] != 'success') {
				$err[] = 'Failed update assemble A102';
			}
		} else if ($data['code'] == 'A105') {
			$end_finish_time = $this->db->query("select addtime('" . $data['data']['endurance_start_time'] . "','" . $data['data']['duration'] . "') as time")->getResult();

			$dt = array(
				'duration' 				=> $data['data']['duration'],
				'endurance_temperature'	=> $data['data']['endurance_temperature'],
				'endurance_date'		=> $this->login_model->change_date($data['data']['endurance_date']),
				'endurance_start_time'	=> $data['data']['endurance_start_time'],
				'endurance_finish_time'	=> $end_finish_time[0]->time,
			);
			$ret = $this->login_model->update_table('t_assemble', $dt, array('id' => $data['id']));
			if ($ret[0] != 'success') {
				$err[] = 'Failed update assemble A105';
			}
		}

		if (!empty($data['data']['subprocess'])) {
			foreach ($data['data']['subprocess'] as $row) {
				if ($data['is_rework'] == '1') {
					if ($row['pcode'] == 'A102') {
						$get_all_part = $this->db->query("SELECT ap.*
							FROM t_assemble_process ap
							join t_assemble a on a.id = ap.assemble_id and a.sn_main_unit = '" . $data['data']['sn_main_unit'] . "'
							where ap.sub_process_code = '" . $row['sub_process_code'] . "' and ap.is_replaced = 0")->getResult();

						if (!empty($get_all_part)) {
							foreach ($get_all_part as $row1) {
								$ret = $this->login_model->update_table('t_assemble_process', array('is_replaced' => 1), array('id' => $row1->id));
								if ($ret[0] != 'success') {
									$err[] = 'Failed update replaced part';
								}
							}
						}
					}
				}
				$dt1 = array(
					'id' 				=> $this->login_model->generate_uuid(),
					'assemble_id'	 	=> $data['id'],
					'process_code'		=> $row['pcode'],
					'sub_process_code'	=> $row['sub_process_code'],
					'name'				=> $row['name'],
					'description'		=> $row['description'],
					'unit'				=> $row['unit'],
					'order_no' 			=> $row['order_no'],
					'is_optional' 		=> $row['is_optional'],
					'is_has_detail' 	=> $row['is_has_detail'],
					'measurement_no' 	=> $row['measurement_no'],
					'col_no' 			=> $row['col_no'],
					'input_text1' 		=> $row['input_text1'],
					'input_text2' 		=> $row['input_text2'],
					'input_text3' 		=> $row['input_text3'],
					'm1_text' 			=> $row['m1_text'],
					'm2_text' 			=> $row['m2_text'],
					'm3_text' 			=> $row['m3_text'],
					'value'				=> $row['val']
				);
				$ret = $this->login_model->insert_table('t_assemble_process', $dt1);
				if ($ret[0] != 'success') {
					$err[] = 'Failed insert subprocess';
				}
			}
		}

		$cek_last_process = $this->db->query("select b.process_code
			from(
				select item_menu_id,max(ip.order_no) order_no
				from m_item_menu im
				join m_item_process ip on ip.item_menu_id = im.id
				where im.item_id ='" . $data['item_id'] . "' and im.process_menu_code = 'A1'
				group by ip.item_menu_id
			) a
			join (
				select item_menu_id,ip.process_code,ip.order_no
				from m_item_menu im
				join m_item_process ip on ip.item_menu_id = im.id
				where im.item_id ='" . $data['item_id'] . "' and im.process_menu_code = 'A1'
			) b on a.item_menu_id = b.item_menu_id and a.order_no = b.order_no")->getResult();

		if ($cek_last_process[0]->process_code == $data['code']) {
			//cek is ok
			$cek_is_ok = $this->db->query("SELECT * 
				FROM t_assemble_process 
				WHERE assemble_id = '" . $data['id'] . "' and process_code in ('A103','A104') AND value <> 1")->getResult();

			if (!empty($cek_is_ok)) {
				$flag_is_ok = false;
			}

			$ret = $this->login_model->update_table('t_assemble', array(
				'is_submit'				=> 1,
				'is_ok'					=> ($flag_is_ok == false ? 0 : 1)
			), array('id' => $data['id']));
		}

		$dt_last = array(
			'last_process_menu_code' 	=> $data['menu_code'],
			'last_process_code'			=> $data['code'],
			'last_process_time'			=> date('Y-m-d H:i:s'),
			'last_user_id'				=> $userid
		);

		//jika flag ok, lanjut
		if ($flag_is_ok == true) {
			//insert into t_assemble_last
			$get_next = $this->db->query("SELECT b.*
				FROM(
				    select ROW_NUMBER() OVER (ORDER BY im.order_no, ip.order_no) AS new_order,
				           im.process_menu_code, ip.*
				    from m_item_menu im
				    join m_item_process ip on ip.item_menu_id = im.id
				    where im.item_id = '" . $data['item_id'] . "'
				    order by im.order_no, ip.order_no
				) b
				join(
				    select ROW_NUMBER() OVER (ORDER BY im.order_no, ip.order_no) AS new_order,
				           im.process_menu_code, ip.*
				    from m_item_menu im
				    join m_item_process ip on ip.item_menu_id = im.id
				    where im.item_id = '" . $data['item_id'] . "'
				    order by im.order_no, ip.order_no
				) a on b.new_order = (a.new_order + 1)
				where a.process_menu_code = '" . $data['menu_code'] . "' and a.process_code = '" . $data['code'] . "'")->getResult();

			if ($get_next[0]->process_menu_code == 'A1') {
				$next_menu1 		= $get_next[0]->process_menu_code;
				$next_process1 		= $get_next[0]->process_code;
			} else {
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
			}

			if (!empty($get_next)) {
				$dt_last['next_process_menu_code'] = $next_menu1;
				$dt_last['next_process_code'] = $next_process1;
				$dt_last['next_process_menu_code2'] = $next_menu2;
				$dt_last['next_process_code2'] = $next_process2;
			}
		} else {
			//jika tidak ok lempar ke rework
			$dt_last['next_process_menu_code'] = 'R1';
			$dt_last['next_process_code'] = 'R101';
		}

		if ($data['code'] == 'A102') {
			$dt_last['sn_main_unit'] = $data['data']['sn_main_unit'];
		}

		// cek udah ada row assemble last belum
		if ($data['is_rework'] == '0') {
			$cek_last = $this->db->query("select * from t_assemble_last where assemble_id = '" . $data['id'] . "'")->getResult();
			if (!empty($cek_last)) {
				//jika ada update
				$ret = $this->login_model->update_table('t_assemble_last', $dt_last, array('assemble_id' => $data['id']));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal update last';
				}
			} else {
				//jika tidak ada, insert
				$dt_last['item_id'] = $data['item_id'];
				$dt_last['assemble_id'] = $data['id'];
				$ret = $this->login_model->insert_table('t_assemble_last', $dt_last);
				if ($ret[0] != 'success') {
					$err[] = 'Gagal insert last';
				}
			}
		} else {
			$cek_last = $this->db->query("select * from t_assemble_last where sn_main_unit = '" . $data['sn_main_unit'] . "'")->getResult();
			if (!empty($cek_last)) {
				//jika ada update
				$ret = $this->login_model->update_table('t_assemble_last', $dt_last, array('sn_main_unit' => $data['sn_main_unit']));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal update last';
				}
			}
		}

		if (count($err) > 0)
			$this->db->transRollback();
		$this->db->transComplete();
		return $err;
	}

	function get_last_assemble_id($sn)
	{
		return $this->db->query("select a.id from t_assemble a where sn_main_unit = '" . $sn . "' order by modified_date desc limit 1")->getResult();
	}
}
