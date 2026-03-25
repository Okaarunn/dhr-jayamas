<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Login_model;



class Master_model extends Model
{

	protected $login_model;
	function __construct()
	{
		parent::__construct();
		$this->login_model = new Login_model();
	}

	function get_data_role()
	{
		return $this->db->table('m_role')
			->orderBy('name')
			->get()
			->getResult();
	}

	function get_role_by_id($id)
	{
		return $this->db->table('m_role r')
			->select('r.name, rm.*')
			->join('m_role_menu rm', 'rm.role_id = r.id')
			->where(['r.id' => $id])
			->orderBy('rm.menu_code')
			->get()
			->getResult();
	}

	function get_all_menu()
	{
		return $this->db->query("select p1.code parent_code,p1.name parent_name,p.*
			from m_process p
			join m_process p1 on p1.code = p.parent_code
			where p.type='2' and p.active_status = 1 and p.parent_code <> 'R1'
			order by p1.order_no,p.order_no")->getResult();
	}

	function get_all_menu_for_item()
	{
		return $this->db->query("select p1.code parent_code,p1.name parent_name,p.*
			from m_process p
			join m_process p1 on p1.code = p.parent_code
			join m_process p2 on p2.code = p1.parent_code
			where p.type='3' and p.active_status = 1 and p.parent_code <> 'R1'
			order by p2.order_no,p1.order_no,p.order_no")->getResult();
	}

	function check_pwd($data)
	{
		$err = array();
		$this->db->transStart();
		$ret = $this->db->query("select * from m_user where id = '" . $data['user_id'] . "' and password = md5('" . $data['current_pwd'] . "')")->getResult();
		if (empty($ret)) {
			$err[] = 'Current Password is not match';
		} else {
			$ret = $this->login_model->update_table('m_user', array('password' => md5($data['pwd'])), array('id' => $data['user_id']));
			if ($ret[0] != 'success') {
				$err[] = 'Failed update password';
			}
		}
		if (count($err) > 0)
			$this->db->transRollback();
		$this->db->transComplete();
		return $err;
	}

	function save_role($data)
	{
		$err = array();
		$this->db->transStart();

		if ($data['flag'] == '1') {
			$cek = $this->db->query("select * from m_role where name='" . $data['role_name'] . "'")->getResult();
			if (empty($cek)) {
				$dt_role = array('id' => $this->login_model->generate_uuid(), 'name' => $data['role_name']);

				$ret = $this->login_model->insert_table('m_role', $dt_role);
				if ($ret[0] != 'success') {
					$err[] = 'Gagal insert to role';
				}

				$parent_list = $this->db->table('m_process')
					->distinct()
					->select('parent_code')
					->whereIn('code', $data['arr_menu'])
					->get()
					->getResult();

				foreach ($parent_list as $value) {
					$data['arr_menu'][] = $value->parent_code;
				}

				if (!empty($data['arr_menu'])) {
					foreach ($data['arr_menu'] as $row) {
						$ret = $this->login_model->insert_table('m_role_menu', array(
							'id' => $this->login_model->generate_uuid(),
							'role_id' => $dt_role['id'],
							'menu_code' => $row,
							'active_status' => 1
						));
						if ($ret[0] != 'success') {
							$err[] = 'Gagal insert to role menu';
						}
					}
				}
			} else {
				$err[] = 'Role already exist. Please change role name';
			}
		} else {
			$cek = $this->db->query("select * from m_role where name='" . $data['role_name'] . "' and id <> '" . $data['id'] . "'")->getResult();
			if (empty($cek)) {
				$ret = $this->login_model->update_table('m_role', array('name' => $data['role_name']), array('id' => $data['id']));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal update to role';
				}

				$parent_list = $this->db->table('m_process')
					->distinct()
					->select('parent_code')
					->whereIn('code', $data['arr_menu'])
					->get()
					->getResult();

				foreach ($parent_list as $value) {
					$data['arr_menu'][] = $value->parent_code;
				}

				$this->db->table('m_role_menu')
					->where(['role_id' => $data['id']])
					->delete();

				if (!empty($data['arr_menu'])) {
					foreach ($data['arr_menu'] as $row) {
						$ret = $this->login_model->insert_table('m_role_menu', array(
							'id' => $this->login_model->generate_uuid(),
							'role_id' => $data['id'],
							'menu_code' => $row,
							'active_status' => 1
						));
						if ($ret[0] != 'success') {
							$err[] = 'Gagal insert to role menu';
						}
					}
				}
			} else {
				$err[] = 'Role already exist. Please change role name';
			}
		}

		if (count($err) > 0)
			$this->db->transRollback();
		$this->db->transComplete();
		return $err;
	}

	function get_data_user()
	{
		return $this->db->table('m_user u')
			->select('u.id, u.name, r.name role, u.username')
			->join('m_role r', 'r.id = u.role_id')
			->orderBy('u.name')
			->get()
			->getResult();
	}

	function get_data_callibrator()
	{
		return $this->db->table('m_callibrator')
			->orderBy('part_id')
			->get()
			->getResult();
	}

	function get_callibrator($data)
	{
		return $this->db->table('m_callibrator')
			->where(['id' => $data['id']])
			->get()
			->getResult();
	}

	function save_callibrator($data)
	{
		$err = array();
		$this->db->transStart();

		if ($data['id'] == '') {
			$ret = $this->login_model->insert_table('m_callibrator', array(
				'id' => $this->login_model->generate_uuid(),
				'part_id' => $data['code'],
				'name' => $data['name'],
				'manufacture' => $data['manufacture'],
				'type_callibrator' => $data['type_callibrator'],
				'sn' => $data['sn'],
				'type' => $data['type'],
				'active_status' => 1
			));
			if ($ret[0] != 'success') {
				$err[] = 'Failed insert callibrator';
			}
		} else {
			$ret = $this->login_model->update_table('m_callibrator', array(
				'part_id' => $data['code'],
				'name' => $data['name'],
				'manufacture' => $data['manufacture'],
				'type_callibrator' => $data['type_callibrator'],
				'sn' => $data['sn']
			), array('id' => $data['id']));
			if ($ret[0] != 'success') {
				$err[] = 'Failed update callibrator';
			}
		}

		if (count($err) > 0)
			$this->db->transRollback();
		$this->db->transComplete();
		return $err;
	}

	function get_user($data)
	{
		return $this->db->table('m_user')
			->where(['id' => $data['id']])
			->get()
			->getResult();
	}

	function save_user($data)
	{
		$err = array();
		$this->db->transStart();

		if ($data['id'] == '') {
			$cek = $this->db->query("select * from m_user where username='" . $data['username'] . "'")->getResult();
			if (empty($cek)) {
				$ret = $this->login_model->insert_table('m_user', array(
					'id' => $this->login_model->generate_uuid(),
					'name' => $data['name'],
					'role_id' => $data['role_id'],
					'username' => $data['username'],
					'password' => md5($data['password']),
					'active_status' => 1
				));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal insert user';
				}
			} else {
				$err[] = 'Username already exist. Please change another username';
			}
		} else {
			$cek = $this->db->query("select * from m_user where username='" . $data['username'] . "' and id <> '" . $data['id'] . "'")->getResult();
			if (empty($cek)) {
				$dt_update = array(
					'name' => $data['name'],
					'role_id' => $data['role_id'],
					'username' => $data['username'],
				);
				if ($data['password'] != '') {
					$dt_update['password'] = md5($data['password']);
				}
				$ret = $this->login_model->update_table('m_user', $dt_update, array('id' => $data['id']));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal update user';
				}
			} else {
				$err[] = 'Username already exist. Please change another username';
			}
		}

		if (count($err) > 0)
			$this->db->transRollback();
		$this->db->transComplete();
		return $err;
	}

	function get_data_itemtype()
	{
		return $this->db->table('m_item_type')
			->orderBy('name')
			->get()
			->getResult();
	}

	function get_itemtype($data)
	{
		return $this->db->table('m_item_type')
			->where(['code' => $data['id']])
			->get()
			->getResult();
	}

	function save_itemtype($data)
	{
		$err = array();
		$this->db->transStart();

		if ($data['id'] == '') {
			$cek = $this->db->query("select * from m_item_type where code='" . $data['code'] . "' or name='" . $data['name'] . "'")->getResult();
			if (empty($cek)) {
				$ret = $this->login_model->insert_table('m_item_type', array(
					'code' => $data['code'],
					'name' => $data['name'],
					'active_status' => 1
				));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal insert item type';
				}
			} else {
				$err[] = 'Code or name already exist. Please change another code or name';
			}
		} else {
			$cek = $this->db->query("select * from m_item_type where (code='" . $data['code'] . "' or name='" . $data['name'] . "') and code <> '" . $data['code'] . "'")->getResult();
			if (empty($cek)) {
				$ret = $this->login_model->update_table('m_item_type', array('name' => $data['name']), array('code' => $data['code']));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal update item type';
				}
			} else {
				$err[] = 'Code or name already exist. Please change another code or name';
			}
		}

		if (count($err) > 0)
			$this->db->transRollback();
		$this->db->transComplete();
		return $err;
	}

	function get_data_item()
	{
		return $this->db->table('m_item i')
			->select('i.id, i.item_code, i.name, it.name item_type_name')
			->join('m_item_type it', 'it.code = i.item_type_code')
			->orderBy('it.name, i.name')
			->get()
			->getResult();
	}

	function get_sub_process($data)
	{
		return $this->db->table('m_sub_process sp')
			->select('p.code process_code,p.name process_name,sp.*,a.max_number')
			->whereIn('sp.process_code', $data['arr_process'])
			->join('m_process p', 'p.code = sp.process_code')
			->join('m_process p1', 'p1.code = p.parent_code')
			->join('m_process p2', 'p2.code = p1.parent_code')
			->join("(
        SELECT sp.process_code, MAX(SUBSTRING(sp.code,-2)) max_number
        FROM m_sub_process sp
        WHERE sp.process_code IN ('" . implode("','", $data['arr_process']) . "')
        GROUP BY sp.process_code
    ) a", "a.process_code = sp.process_code", 'left', false)
			->orderBy('p2.order_no,p1.order_no,p.order_no,sp.order_no')
			->get()
			->getResult();
	}

	function get_sub_process_det($data)
	{
		return $this->db->table('m_sub_process_det spd')
			->select('p.code process_code,p.name process_name,sp.code subprocess_code,sp.name subprocess_name,spd.*')
			->whereIn('spd.sub_process_code', $data['arr_subprocess'])
			->join('m_sub_process sp', 'sp.code = spd.sub_process_code')
			->join('m_process p', 'p.code = sp.process_code')
			->join('m_process p1', 'p1.code = p.parent_code')
			->join('m_process p2', 'p2.code = p1.parent_code')
			->orderBy('p2.order_no,p1.order_no,p.order_no,sp.order_no,spd.order_no')
			->get()
			->getResult();
	}

	function save_item($data)
	{
		$err = array();
		$this->db->transStart();
		if ($data['id'] == '') {
			$cek = $this->db->query("select * from m_item where item_code='" . $data['item_code'] . "' or name='" . $data['item_name'] . "'")->getResult();
		} else {
			$cek = $this->db->query("select * from m_item where (item_code='" . $data['item_code'] . "' or name='" . $data['item_name'] . "') and id <> '" . $data['id'] . "'")->getResult();
		}
		if (empty($cek)) {
			if ($data['id'] == '') {
				$dt_item = array(
					'id'				=> $this->login_model->generate_uuid(),
					'name'				=> $data['item_name'],
					'item_code'			=> $data['item_code'],
					'item_type_code'	=> $data['item_type_id'],
					'endurance_duration' => $data['endurance_duration'],
					'active_status'		=> 1
				);
				$ret = $this->login_model->insert_table('m_item', $dt_item);
				if ($ret[0] != 'success') {
					$err[] = 'Gagal insert item';
				}
			} else {
				$ret = $this->login_model->update_table('m_item', array(
					'item_type_code' 		=> $data['item_type_id'],
					'endurance_duration'	=> $data['endurance_duration']
				), array('id' => $data['id']));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal insert item';
				}
			}

			if (empty($err)) {
				if ($data['id'] != '') {
					$max_no = $this->db->query("select max(seq_no) max_no from m_item_menu_log where item_id = '" . $data['id'] . "'")->getResult();
					if (empty($max_no)) {
						$no = 1;
					} else {
						$no = ($max_no[0]->max_no) + 1;
					}

					//delete insert aja
					$item_subprocess_det = $this->db->query("select ispd.*
						from m_item i
						join m_item_menu im on im.item_id = i.id
						join m_item_process ip on ip.item_menu_id = im.id
						join m_item_sub_process isp on isp.item_process_id = ip.id
						join m_item_sub_process_det ispd on ispd.item_sub_process_id= isp.id
						where i.id = '" . $data['id'] . "'")->getResult();
					if (!empty($item_subprocess_det)) {
						foreach ($item_subprocess_det as $ispd) {
							foreach ($ispd as $key => $value) {
								$dt_copy_ispd[$key] = $value;
								$dt_copy_ispd['seq_no'] = $no;
							}
							$ret = $this->login_model->insert_table('m_item_sub_process_det_log', $dt_copy_ispd);
							if ($ret[0] != 'success') {
								$err[] = 'Gagal insert log sub process det';
							}
						}
						foreach ($item_subprocess_det as $ispd) {
							$this->db->table('m_item_sub_process_det')
								->where('id', $ispd->id)
								->delete();
						}
					}

					$item_subprocess = $this->db->query("select isp.*
						from m_item i
						join m_item_menu im on im.item_id = i.id
						join m_item_process ip on ip.item_menu_id = im.id
						join m_item_sub_process isp on isp.item_process_id = ip.id
						where i.id = '" . $data['id'] . "'")->getResult();
					if (!empty($item_subprocess)) {
						foreach ($item_subprocess as $isp) {
							foreach ($isp as $key => $value) {
								$dt_copy_isp[$key] = $value;
								$dt_copy_isp['seq_no'] = $no;
							}
							$ret = $this->login_model->insert_table('m_item_sub_process_log', $dt_copy_isp);
							if ($ret[0] != 'success') {
								$err[] = 'Gagal insert log sub process';
							}
						}

						foreach ($item_subprocess as $isp) {
							$this->db->table('m_item_sub_process')
								->where('id', $isp->id)
								->delete();
						}
					}

					$item_process = $this->db->query("select ip.*
						from m_item i
						join m_item_menu im on im.item_id = i.id
						join m_item_process ip on ip.item_menu_id = im.id
						where i.id = '" . $data['id'] . "'")->getResult();
					if (!empty($item_process)) {
						foreach ($item_process as $ip) {
							foreach ($ip as $key => $value) {
								$dt_copy_ip[$key] = $value;
								$dt_copy_ip['seq_no'] = $no;
							}
							$ret = $this->login_model->insert_table('m_item_process_log', $dt_copy_ip);
							if ($ret[0] != 'success') {
								$err[] = 'Gagal insert log process';
							}
						}
						foreach ($item_process as $ip) {
							$this->db->table('m_item_process')
								->where('id', $ip->id)
								->delete();
						}
					}

					$item_menu = $this->db->query("select im.*
						from m_item i
						join m_item_menu im on im.item_id = i.id
						where i.id = '" . $data['id'] . "'")->getResult();
					if (!empty($item_menu)) {
						foreach ($item_menu as $im) {
							foreach ($im as $key => $value) {
								$dt_copy_im[$key] = $value;
								$dt_copy_im['seq_no'] = $no;
							}
							$ret = $this->login_model->insert_table('m_item_menu_log', $dt_copy_im);
							if ($ret[0] != 'success') {
								$err[] = 'Gagal insert log menu';
							}
						}

						foreach ($item_menu as $im) {
							$this->db->table('m_item_menu')
								->where('id', $im->id)
								->delete();
						}
					}
				}

				if (!empty($data['arr_process'])) {
					$menu = [];
					$in_list = "'" . implode("','", $data['arr_process']) . "'";
					$get_menu = $this->db->query("
						SELECT DISTINCT p.parent_code, p1.order_no as p1_order
						FROM m_process p
						JOIN m_process p1 ON p1.code = p.parent_code
						WHERE p.code IN ($in_list)
						ORDER BY p1.order_no
					");

					if ($get_menu) {
						$get_menu = $get_menu->getResult();
						$menu = [];
						$order_menu = 1;
						foreach ($get_menu as $row1) {
							// Skip duplicate menu group entries (DISTINCT may still return dupes across joins)
							if (isset($menu[$row1->parent_code])) {
								continue;
							}
							$dt_menu = array(
								'id'		=> $this->login_model->generate_uuid(),
								'item_id'	=> ($data['id'] != '' ? $data['id'] : $dt_item['id']),
								'process_menu_code' => $row1->parent_code,
								'order_no'	=> $order_menu
							);
							$menu[$row1->parent_code] = $dt_menu['id'];
							$ret = $this->login_model->insert_table('m_item_menu', $dt_menu);
							if ($ret[0] != 'success') {
								$err[] = 'Gagal insert item menu: ' . $row1->parent_code;
							}
							$order_menu++;
						}
					}

					if (empty($err)) {
						if (empty($menu)) {
							$err[] = 'Gagal: tidak ada menu group yang ditemukan untuk process yang dipilih. Pastikan struktur m_process sudah benar (type=3 dengan parent_code yang valid).';
						}
					}

					if (empty($err)) {
						$get_process = $this->db->query("
							SELECT code, parent_code, order_no
							FROM m_process
							WHERE code IN ($in_list)
						")->getResult();
						if (!empty($get_process)) {
							$process = [];
							foreach ($get_process as $row2) {
								if (!isset($menu[$row2->parent_code])) {
									$err[] = 'Gagal: menu group "' . $row2->parent_code . '" tidak ditemukan untuk process "' . $row2->code . '". Pastikan parent_code di m_process sudah sesuai.';
									continue;
								}
								$dt_process = array(
									'id'	=> $this->login_model->generate_uuid(),
									'item_menu_id'  => $menu[$row2->parent_code],
									'process_code'	=> $row2->code,
									'order_no'		=> $row2->order_no
								);
								$process[$row2->code] = $dt_process['id'];
								$ret = $this->login_model->insert_table('m_item_process', $dt_process);
								if ($ret[0] != 'success') {
									$err[] = 'Gagal insert item process';
								}
							}

							if (empty($err)) {
								if (!empty($data['arr_subprocess'])) {
									$subprocess = [];
									foreach ($data['arr_subprocess'] as $key3 => $row3) {
										if (!isset($process[$key3])) {
											$err[] = 'Gagal: process ID tidak ditemukan untuk subprocess dengan process_code "' . $key3 . '". Pastikan process ini dipilih di arr_process.';
											continue;
										}
										foreach ($row3 as $key4 => $row4) {
											//masukkan ke master juga
											if (isset($row4['created_by']) && $row4['created_by'] == 'new') {
												$ret = $this->login_model->insert_table('m_sub_process', array(
													'process_code' 		=> $key3,
													'code'				=> $row4['code'],
													'callibrator_type' 	=> ($key3 == 'Q101' ? 'VS' : ($key3 == 'Q201' ? 'ES' : null)),
													'name'				=> $row4['name'],
													'description'		=> (isset($row4['description']) ? $row4['description'] : null),
													'unit'				=> (isset($row4['unit']) ? $row4['unit'] : null),
													'order_no'			=> intval(substr($row4['code'], -2)),
													'is_optional'		=> (isset($row4['is_optional']) ? $row4['is_optional'] : 0),
													'is_has_detail' 	=> (in_array($key3, array('Q101', 'Q201')) ? '1' : '0'),
													'measurement_no'	=> (isset($row4['measurement_no']) ? $row4['measurement_no'] : 0),
													'col_no'			=> (isset($row4['col_no']) ? $row4['col_no'] : 0),
													'm1_text'			=> (isset($row4['m1_text']) ? $row4['m1_text'] : null),
													'm2_text'			=> (isset($row4['m2_text']) ? $row4['m2_text'] : null),
													'm3_text'			=> (isset($row4['m3_text']) ? $row4['m3_text'] : null),
													'input_text1'		=> (isset($row4['input_text1']) ? $row4['input_text1'] : null),
													'input_text2'		=> (isset($row4['input_text2']) ? $row4['input_text2'] : null),
													'input_text3'		=> (isset($row4['input_text3']) ? $row4['input_text3'] : null)
												));
												if ($ret[0] != 'success') {
													$err[] = 'Gagal insert master sub process';
												}
											}

											$dt_sub_process = array(
												'id'				=> $this->login_model->generate_uuid(),
												'item_process_id'	=> $process[$key3],
												'sub_process_code'  => $row4['code'],
												'process_code'		=> $key3,
												'callibrator_type'	=> ($key3 == 'Q101' ? 'VS' : ($key3 == 'Q201' ? 'ES' : null)),
												'name'				=> $row4['name'],
												'description'		=> (isset($row4['description']) ? $row4['description'] : null),
												'unit'				=> (isset($row4['unit']) ? $row4['unit'] : null),
												'order_no'			=> (isset($row4['order_no']) ? $row4['order_no'] : '1'),
												'is_optional'		=> (isset($row4['is_optional']) ? $row4['is_optional'] : 0),
												'is_has_detail'		=> (isset($row4['process_code']) && in_array($row4['process_code'], array('Q101', 'Q201')) ? '1' : '0'),
												'measurement_no'	=> (isset($row4['measurement_no']) ? $row4['measurement_no'] : 0),
												'col_no'			=> (isset($row4['col_no']) ? $row4['col_no'] : 0),
												'm1_text'			=> (isset($row4['m1_text']) ? $row4['m1_text'] : null),
												'm2_text'			=> (isset($row4['m2_text']) ? $row4['m2_text'] : null),
												'm3_text'			=> (isset($row4['m3_text']) ? $row4['m3_text'] : null),
												'input_text1'		=> (isset($row4['input_text1']) ? $row4['input_text1'] : null),
												'input_text2'		=> (isset($row4['input_text2']) ? $row4['input_text2'] : null),
												'input_text3'		=> (isset($row4['input_text3']) ? $row4['input_text3'] : null)
											);
											$subprocess[$row4['code']] = $dt_sub_process['id'];
											$ret = $this->login_model->insert_table('m_item_sub_process', $dt_sub_process);
											if ($ret[0] != 'success') {
												$err[] = 'Gagal insert item sub process';
											}
										}
									}

									if (empty($err)) {
										if (!empty($data['arr_subprocess_det'])) {
											foreach ($data['arr_subprocess_det'] as $key5 => $row5) {
												if (!isset($subprocess[$key5])) {
													$err[] = 'Gagal: subprocess ID tidak ditemukan untuk subprocess_det dengan code "' . $key5 . '". Pastikan subprocess ini sudah ditambahkan di arr_subprocess.';
													continue;
												}
												foreach ($row5 as $key6 => $row6) {
													//masukkan ke master juga
													if (isset($row6['created_by']) && $row6['created_by'] == 'new') {
														$get_last_det = $this->db->query("select max(order_no) order_no from m_sub_process_det where sub_process_code='" . $key5 . "'")->getResult();
														if (!empty($get_last_det)) {
															$last_det = intval($get_last_det[0]->order_no) + 1;
														} else {
															$last_det = 1;
														}
														$ret = $this->login_model->insert_table('m_sub_process_det', array(
															'sub_process_code' 	=> $key5,
															'order_no'			=> $last_det,
															'measurement_description' => (isset($row6['measurement_description']) ? $row6['measurement_description'] : null),
															'measurement_text'		=> (isset($row6['measurement_text']) ? $row6['measurement_text'] : null),
															'type'					=> (isset($row6['type']) ? $row6['type'] : null),
															'tolerance_text'		=> (isset($row6['tolerance_text']) ? $row6['tolerance_text'] : null),
															'default_1'				=> (isset($row6['default_1']) ? $row6['default_1'] : null),
															'default_2'				=> (isset($row6['default_2']) ? $row6['default_2'] : null),
															'tolerance_val'			=> (isset($row6['tolerance_val']) ? $row6['tolerance_val'] : null),
															'min_value'				=> (isset($row6['min_value']) ? $row6['min_value'] : null),
															'max_value'				=> (isset($row6['max_value']) ? $row6['max_value'] : null),
														));
														if ($ret[0] != 'success') {
															$err[] = 'Gagal insert master sub process det';
														}
													}

													$dt_sub_process_det = array(
														'id'					=> $this->login_model->generate_uuid(),
														'item_sub_process_id'	=> $subprocess[$key5],
														'order_no'				=> (isset($row6['order_no']) ? $row6['order_no'] : 1),
														'measurement_description' => (isset($row6['measurement_description']) ? $row6['measurement_description'] : null),
														'measurement_text'		=> (isset($row6['measurement_text']) ? $row6['measurement_text'] : null),
														'type'					=> (isset($row6['type']) ? $row6['type'] : null),
														'tolerance_text'		=> (isset($row6['tolerance_text']) ? $row6['tolerance_text'] : null),
														'default_1'				=> (isset($row6['default_1']) ? $row6['default_1'] : null),
														'default_2'				=> (isset($row6['default_2']) ? $row6['default_2'] : null),
														'tolerance_val'			=> (isset($row6['tolerance_val']) ? $row6['tolerance_val'] : null),
														'min_value'				=> (isset($row6['min_value']) ? $row6['min_value'] : null),
														'max_value'				=> (isset($row6['max_value']) ? $row6['max_value'] : null),
													);
													$ret = $this->login_model->insert_table('m_item_sub_process_det', $dt_sub_process_det);
													if ($ret[0] != 'success') {
														$err[] = 'Gagal insert item sub process det';
													}
												}
											}
										}
									}
								}
							}
						}
					}
				}
			}
		} else {
			$err[] = 'Code or name already exist. Please change another code or name';
		}
		if (count($err) > 0)
			$this->db->transRollback();
		$this->db->transComplete();
		return $err;
	}

	function get_data_item_by_id($id)
	{
		$item = $this->db->query("select it.code item_type_code,it.name item_type_name,i.*
			from m_item i 
			join m_item_type it on it.code = i.item_type_code
			where i.id = '" . $id . "'")->getResult();

		$item_menu = $this->db->query("select im.*
			from m_item i
			join m_item_menu im on im.item_id = i.id
			where i.id = '" . $id . "'")->getResult();

		$item_process = $this->db->query("select i.id item_id,ip.*
			from m_item i
			join m_item_menu im on im.item_id = i.id
			join m_item_process ip on ip.item_menu_id = im.id
			where i.id = '" . $id . "'")->getResult();

		$item_subprocess = $this->db->query("select im.process_menu_code,i.id item_id,im.id item_menu_id,isp.*,isp.sub_process_code code
			from m_item i
			join m_item_menu im on im.item_id = i.id
			join m_item_process ip on ip.item_menu_id = im.id
			join m_item_sub_process isp on isp.item_process_id = ip.id
			where i.id = '" . $id . "'")->getResult();

		$item_subprocess_det = $this->db->query("select im.process_menu_code,i.id item_id,im.id item_menu_id,isp.id item_process_id,isp.sub_process_code,isp.process_code,isp.sub_process_code code,ispd.*,isp.sub_process_code subprocess_code,isp.name subprocess_name
			from m_item i
			join m_item_menu im on im.item_id = i.id
			join m_item_process ip on ip.item_menu_id = im.id
			join m_item_sub_process isp on isp.item_process_id = ip.id
			join m_item_sub_process_det ispd on ispd.item_sub_process_id= isp.id
			where i.id = '" . $id . "'")->getResult();

		$ori_subprocess_det = $this->db->query("select sp.process_code,spd.*
			from m_process p
			join m_process p1 on p1.code = p.parent_code
			join m_process p2 on p2.code = p1.parent_code
			join m_sub_process sp on sp.process_code = p2.code
			join m_sub_process_det spd on spd.sub_process_code = sp.code
			where p.code in ('Q','P')")->getResult();

		return array('item' => $item, 'item_menu' => $item_menu, 'item_process' => $item_process, 'item_subprocess' => $item_subprocess, 'item_subprocess_det' => $item_subprocess_det, 'ori_subprocess_det' => $ori_subprocess_det);
	}
}
