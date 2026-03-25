<?php

namespace App\Models;

use CodeIgniter\Model;

class Login_model extends Model
{
	function __construct()
	{
		parent::__construct();
	}

	function cek_login($username, $pwd)
	{
		return $this->db->query("select id,name,role_id role,username from m_user where username = '" . $username . "' and password=md5('" . $pwd . "') and active_status = 1")->getResult();
	}

	function update_token($id, $token)
	{
		$err = array();
		$this->db->transStart();

		$res = $this->update_table('m_user', array('token' => $token), array('id' => $id));
		if ($res[0] != 'success') {
			$err[] = 'Error update token';
		}

		if (count($err) > 0)
			$this->db->transRollback();
		$this->db->transComplete();
		return $err;
	}

	function cek_token($id, $token)
	{
		return $this->db->table('m_user')
			->where([
				'id' => $id,
				'token' => $token
			])
			->get()
			->getResult();
	}

	function check_menu($role, $url)
	{
		$arr_url = explode('/', $url);
		$arr_suburl = explode('_', $arr_url[1]);

		return $this->db->query("select *
			from m_role_menu rm
			join m_process p on p.code= rm.menu_code and p.keyword='" . $arr_suburl[1] . "'
			where role_id= '" . $role . "'")->getResult();
	}

	function load_menu($role)
	{
		return $this->db->query("select rm.id,p.code,p.url,p.parent_code,p.name
			from m_role_menu rm
			join m_process p on p.code = rm.menu_code
			where rm.active_status = 1  and rm.role_id = '" . $role . "'
			order by p.type,p.order_no")->getResult();
	}

	function get_menu_code($url)
	{
		return $this->db->query("select * from m_process where url = '" . $url . "'")->getResult();
	}

	function get_process($code)
	{
		return $this->db->query("select * from m_process where parent_code = '" . $code . "' order by order_no")->getResult();
	}

	public function generate_uuid()
	{
		return $this->db->query("SELECT UUID() AS id")->getResult()[0]->id;
	}

	public function generate_trx_no($code, $item_code)
	{
		$res = $this->db->query("select * from m_counter where year = year(current_date()) and month=month(current_date()) and date=day(current_date()) and trx_code='" . $code . "' and item_code = '" . $item_code . "'")->getResult();
		if (empty($res)) {
			$ret = $this->insert_table('m_counter', array(
				'year' => date('Y'),
				'month' => date('m'),
				'date'	=> date('d'),
				'trx_code' => $code,
				'item_code'	=> $item_code,
				'next_no' => 2
			));
			if ($ret[0] == 'success') {
				return $code . '-' . $item_code . '-' . date('Ymd') . '-' . str_pad('1', 4, "0", STR_PAD_LEFT);
			} else {
				return 'failed';
			}
		} else {
			$ret = $this->update_table('m_counter', array('next_no' => $res[0]->next_no + 1), array('year' => date('Y'), 'month' => date('m'), 'date' => date('d'), 'trx_code' => $code, 'item_code' => $item_code));
			if ($ret[0] == 'success') {
				return $code . '-' . $item_code . '-' . date('Ymd') . '-' . str_pad($res[0]->next_no, 4, "0", STR_PAD_LEFT);
			} else {
				return 'failed';
			}
		}
	}

	public function generate_trx_no_packing($code, $item_code)
	{
		$arr_romawi = array('1' => 'I', '2' => 'II', '3' => 'III', '4' => 'IV', '5' => 'V', '6' => 'VI', '7' => 'VII', '8' => 'VIII', '9' => 'IX', '10' => 'X', '11' => 'XI', '12' => 'XII');

		$res = $this->db->query("select * from m_counter where year = year(current_date()) and month=month(current_date()) and trx_code = '" . $code . "'")->getResult();
		if (empty($res)) {
			$ret = $this->insert_table('m_counter', array(
				'year' => date('Y'),
				'month' => date('m'),
				'trx_code' => $code,
				'next_no' => 2
			));
			if ($ret[0] == 'success') {
				return str_pad('1', 4, "0", STR_PAD_LEFT) . '/' . $code . '/' . $arr_romawi[date('n')] . '/' . date('y');
			} else {
				return 'failed';
			}
		} else {
			$ret = $this->update_table('m_counter', array('next_no' => $res[0]->next_no + 1), array('year' => date('Y'), 'month' => date('m'), 'trx_code' => $code));
			if ($ret[0] == 'success') {
				return str_pad($res[0]->next_no, 4, "0", STR_PAD_LEFT) . '/' . $code . '/' . $arr_romawi[date('n')] . '/' . date('y');
			} else {
				return 'failed';
			}
		}
	}

	public function insert_table($table, $data)
	{
		date_default_timezone_set('Asia/Jakarta');

		$authLogin = session()->get('auth_login');
		$userid = $authLogin ? $authLogin->id : null;

		$builder = $this->db->table($table);

		if (!isset($data['modified_date'])) $builder->set('modified_date', 'NOW()', false);
		if (!isset($data['created_date'])) $builder->set('created_date', 'NOW()', false);
		if (!isset($data['modified_by']) && $userid) $builder->set('modified_by', $userid);
		if (!isset($data['created_by']) && $userid) $builder->set('created_by', $userid);

		$builder->insert($data);

		if ($this->db->affectedRows() > 0) {
			return ['success', $this->db->getLastQuery()];
		} else {
			return ['failed', $this->db->getLastQuery()];
		}
	}

	public function update_table($table, $data, $where)
	{
		date_default_timezone_set('Asia/Jakarta');

		$authLogin = session()->get('auth_login');
		$userid = $authLogin ? $authLogin->id : null;

		$builder = $this->db->table($table);

		if (!isset($data['modified_date'])) $builder->set('modified_date', 'NOW()', false);
		if (!isset($data['modified_by']) && $userid) $builder->set('modified_by', $userid);

		$builder->where($where)->update($data);

		if ($this->db->affectedRows() > 0) {
			return ['success'];
		} else {
			return ['failed', $this->db->getLastQuery()];
		}
	}

	public function change_date($date)
	{
		return date('Y-m-d', strtotime($date));
	}

	function get_data_pending($code, $start, $end, $is_ok = '1')
	{
		return $this->db->query("select a.*,i.name item_name,al.is_rework,date(al.modified_date) date
			from t_assemble_last al
			join t_assemble a on a.id = al.assemble_id
			join m_item i on i.id = a.item_id
			where (al.next_process_menu_code = '" . $code . "' or al.next_process_menu_code2 = '" . $code . "') and (a.is_ok = '" . $is_ok . "' or al.is_rework = 1) and a.is_submit = 1 and date(al.modified_date) between '" . $start . "' and '" . $end . "';")->getResult();
	}

	function get_data_done($code, $start, $end)
	{
		return $this->db->query("select a.*,i.name item_name,concat(part_id,' - ',ca.name) callibrator_name
			from t_assemble a
			join m_item i on i.id = a.item_id
			left join m_callibrator ca on ca.id = a.callibrator_id
			where a.process_code='" . $code . "' and a.is_submit = 1 and a.trx_date between '" . $start . "' and '" . $end . "';")->getResult();
	}

	function get_data_view($id)
	{
		$head = $this->db->query("select i.name item_name,it.name item_type_name,a.*,concat(c.part_id,'-',c.name) callibrator_name,c.manufacture,c.type_callibrator,c.sn
			from t_assemble a
			join m_item i on i.id = a.item_id
			join m_item_type it on it.code = i.item_type_code
			left join m_callibrator c on c.id = a.callibrator_id
			where a.id = '" . $id . "';")->getResult();

		$process = $this->db->query("select ap.*
			from t_assemble a
			join t_assemble_process ap on ap.assemble_id = a.id
			where a.id = '" . $id . "'
			order by ap.process_code,ap.sub_process_code,ap.order_no;")->getResult();

		$process_det = $this->db->query("select apd.*
			from t_assemble a
			join t_assemble_process ap on ap.assemble_id = a.id
			join t_assemble_process_det apd on apd.assemble_process_id = ap.id
			where a.id = '" . $id . "'
			order by ap.process_code,ap.sub_process_code,ap.order_no,apd.order_no;")->getResult();

		return array('header' => $head, 'process' => $process, 'process_det' => $process_det);
	}

	function cek_valid_process($id, $code)
	{
		$sn = $this->db->query("SELECT * FROM t_assemble WHERE id = ?", [$id])->getRow();

		//cek last harusnya dia ada dimana
		return $this->db->query("select * from t_assemble_last where sn_main_unit = '" . $sn->sn_main_unit . "' and (next_process_menu_code = '" . $code . "' or next_process_menu_code2='" . $code . "')")->getResult();
	}

	function get_convert()
	{
		return $this->db->query("select * from r_convert")->getResult();
	}
}
