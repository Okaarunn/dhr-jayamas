<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Login_model;


class Other_model extends Model
{
	protected $login_model;
	protected $session;

	function __construct()
	{
		parent::__construct();
		$this->login_model = new Login_model();
		$this->session = service('session');
	}

	function get_sn_by_item($item_id)
	{
		return $this->db->query("select * from t_assemble_last where item_id = '" . $item_id . "' and sn_main_unit is not null order by sn_main_unit")->getResult();
	}

	function get_process_by_id($id)
	{
		return $this->db->query("select a.process_code process_menu_code,ap.process_code pcode,p1.name pname,ap.sub_process_code,ap.name,ap.description,ap.is_has_detail,ap.is_optional,ap.unit,ap.order_no process_order_no,ap.measurement_no,ap.col_no,ap.input_text1,ap.input_text2,ap.input_text3,ap.m1_text,ap.m2_text,ap.m3_text,apd.measurement_text,apd.measurement_description,apd.type,apd.order_no,apd.default_1,apd.default_2,apd.tolerance_text,apd.tolerance_val,apd.min_value,apd.max_value
			from t_assemble a
			join t_assemble_process ap on ap.assemble_id = a.id
            join m_process p1 on p1.code = ap.process_code
			left join t_assemble_process_det apd on apd.assemble_process_id = ap.id
			where a.id = '" . $id . "'
			order by ap.process_code,apd.order_no")->getResult();
	}

	function save_assembling($data)
	{
		$err = array();
		$this->db->transStart();

		//copy ke table log
		$max_no = $this->db->query("select max(seq_no) max_no from t_assemble_log where id = '" . $data['id'] . "'")->getResult();
		if (empty($max_no)) {
			$no = 1;
		} else {
			$no = ($max_no[0]->max_no) + 1;
		}

		$assemble = $this->db->table('t_assemble')
			->where(['id' => $data['id']])
			->get()
			->getResult();
		if (!empty($assemble)) {
			foreach ($assemble as $key => $row) {
				$ret = $this->login_model->insert_table('t_assemble_log', array(
					'id' => $row->id,
					'seq_no' => $no,
					'user_id' => $row->user_id,
					'process_code' => $row->process_code,
					'trx_date' => $row->trx_date,
					'trx_no' => $row->trx_no,
					'packing_no' => $row->packing_no,
					'item_id' => $row->item_id,
					'technician_name' => $row->technician_name,
					'temperature' => $row->temperature,
					'humidity' => $row->humidity,
					'start_time' => $row->start_time,
					'finish_time' => $row->finish_time,
					'class' => $row->class,
					'sn_main_unit' => $row->sn_main_unit,
					'duration' => $row->duration,
					'endurance_date' => $row->endurance_date,
					'endurance_temperature' => $row->endurance_temperature,
					'endurance_start_time' => $row->endurance_start_time,
					'endurance_finish_time' => $row->endurance_finish_time,
					'callibrator_id' => $row->callibrator_id,
					'tool_name' => $row->tool_name,
					'arrival_date' => $row->arrival_date,
					'is_submit' => $row->is_submit,
					'is_ok' => $row->is_ok,
					'conclusion_text' => $row->conclusion_text,
					'analisa' => $row->analisa,
					'tindakan' => $row->tindakan,
					'rework_process' => $row->rework_process,
					'attachment1' => $row->attachment1,
					'attachment2' => $row->attachment2,
					'attachment3' => $row->attachment3,
					'active_status' => $row->active_status,
					'created_date' => $row->created_date,
					'created_by' => $row->created_by,
					'modified_date' => $row->modified_date,
					'modified_by' => $row->modified_by,
				));
				$exist_ok = $row->is_ok;
				if ($ret[0] != 'success') {
					$err[] = 'Gagal clone assemble';
				}
			}
		}

		$assemble_process = $this->db->table('t_assemble_process')
			->where(['assemble_id' => $data['id']])
			->get()
			->getResult();
		if (!empty($assemble_process)) {
			foreach ($assemble_process as $row) {
				$ret = $this->login_model->insert_table('t_assemble_process_log', array(
					'id' => $row->id,
					'seq_no' => $no,
					'assemble_id' => $row->assemble_id,
					'process_code' => $row->process_code,
					'sub_process_code' => $row->sub_process_code,
					'name' => $row->name,
					'description' => $row->description,
					'unit' => $row->unit,
					'order_no' => $row->order_no,
					'is_optional' => $row->is_optional,
					'is_has_detail' => $row->is_has_detail,
					'is_hidden' => $row->is_hidden,
					'measurement_no' => $row->measurement_no,
					'col_no' => $row->col_no,
					'input_text1' => $row->input_text1,
					'input_text2' => $row->input_text2,
					'input_text3' => $row->input_text3,
					'm1_text' => $row->m1_text,
					'm2_text' => $row->m2_text,
					'm3_text' => $row->m3_text,
					'value' => $row->value,
					'old_value' => $row->old_value,
					'is_replaced' => $row->is_replaced,
					'created_date' => $row->created_date,
					'created_by' => $row->created_by,
					'modified_date' => $row->modified_date,
					'modified_by' => $row->modified_by,
				));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal clone assemble process';
				}
			}
		}

		//update
		$ret = $this->login_model->update_table('t_assemble', array(
			'trx_date'			=> $this->login_model->change_date($data['date']),
			'endurance_date'	=> (isset($data['endurance_date']) ? $this->login_model->change_date($data['endurance_date']) : null),
			'technician_name'	=> $data['technician_name'],
			'temperature'		=> $data['temperature'],
			'humidity'			=> $data['humidity'],
			'class'				=> $data['class'],
			'endurance_temperature'		=> (isset($data['endurance_temperature']) ? $data['endurance_temperature'] : null),
		), array('id' => $data['id']));
		if ($ret[0] != 'success') {
			$err[] = 'Gagal update assemble';
		}

		$is_ok_all = '1';

		if (isset($data['det']) && !empty($data['det'])) {
			foreach ($data['det'] as $row) {
				$ret = $this->login_model->update_table('t_assemble_process', array('value' => $row['val']), array('assemble_id' => $data['id'], 'sub_process_code' => $row['id']));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal update assemble process';
				}
				if ($row['val'] == '0') {
					$is_ok_all = '0';
				}
			}
		}

		if ($exist_ok != $is_ok_all) {
			$ret = $this->login_model->update_table('t_assemble', array('is_ok' => $is_ok_all), array('id' => $data['id']));
			if ($ret[0] != 'success') {
				$err[] = 'Gagal update last';
			}
		}

		if (count($err) > 0)
			$this->db->transRollback();
		$this->db->transComplete();
		return $err;
	}

	function save_callibration($data)
	{
		$err = array();
		$this->db->transStart();

		//copy ke table log
		$max_no = $this->db->query("select max(seq_no) max_no from t_assemble_log where id = '" . $data['id'] . "'")->getResult();
		if (empty($max_no)) {
			$no = 1;
		} else {
			$no = ($max_no[0]->max_no) + 1;
		}

		$assemble = $this->db->table('t_assemble')
			->where(['id' => $data['id']])
			->get()
			->getResult();
		if (!empty($assemble)) {
			foreach ($assemble as $key => $row) {
				$ret = $this->login_model->insert_table('t_assemble_log', array(
					'id' => $row->id,
					'seq_no' => $no,
					'user_id' => $row->user_id,
					'process_code' => $row->process_code,
					'trx_date' => $row->trx_date,
					'trx_no' => $row->trx_no,
					'packing_no' => $row->packing_no,
					'item_id' => $row->item_id,
					'technician_name' => $row->technician_name,
					'temperature' => $row->temperature,
					'humidity' => $row->humidity,
					'start_time' => $row->start_time,
					'finish_time' => $row->finish_time,
					'class' => $row->class,
					'sn_main_unit' => $row->sn_main_unit,
					'duration' => $row->duration,
					'endurance_date' => $row->endurance_date,
					'endurance_temperature' => $row->endurance_temperature,
					'endurance_start_time' => $row->endurance_start_time,
					'endurance_finish_time' => $row->endurance_finish_time,
					'callibrator_id' => $row->callibrator_id,
					'tool_name' => $row->tool_name,
					'arrival_date' => $row->arrival_date,
					'is_submit' => $row->is_submit,
					'is_ok' => $row->is_ok,
					'conclusion_text' => $row->conclusion_text,
					'analisa' => $row->analisa,
					'tindakan' => $row->tindakan,
					'rework_process' => $row->rework_process,
					'attachment1' => $row->attachment1,
					'attachment2' => $row->attachment2,
					'attachment3' => $row->attachment3,
					'active_status' => $row->active_status,
					'created_date' => $row->created_date,
					'created_by' => $row->created_by,
					'modified_date' => $row->modified_date,
					'modified_by' => $row->modified_by,
				));
				$exist_ok = $row->is_ok;
				if ($ret[0] != 'success') {
					$err[] = 'Gagal clone assemble';
				}
			}
		}

		$assemble_process = $this->db->table('t_assemble_process')
			->where(['assemble_id' => $data['id']])
			->get()
			->getResult();
		if (!empty($assemble_process)) {
			foreach ($assemble_process as $row) {
				$ret = $this->login_model->insert_table('t_assemble_process_log', array(
					'id' => $row->id,
					'seq_no' => $no,
					'assemble_id' => $row->assemble_id,
					'process_code' => $row->process_code,
					'sub_process_code' => $row->sub_process_code,
					'name' => $row->name,
					'description' => $row->description,
					'unit' => $row->unit,
					'order_no' => $row->order_no,
					'is_optional' => $row->is_optional,
					'is_has_detail' => $row->is_has_detail,
					'is_hidden' => $row->is_hidden,
					'measurement_no' => $row->measurement_no,
					'col_no' => $row->col_no,
					'input_text1' => $row->input_text1,
					'input_text2' => $row->input_text2,
					'input_text3' => $row->input_text3,
					'm1_text' => $row->m1_text,
					'm2_text' => $row->m2_text,
					'm3_text' => $row->m3_text,
					'value' => $row->value,
					'old_value' => $row->old_value,
					'is_replaced' => $row->is_replaced,
					'created_date' => $row->created_date,
					'created_by' => $row->created_by,
					'modified_date' => $row->modified_date,
					'modified_by' => $row->modified_by,
				));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal assemble process';
				}
			}
		}

		$assemble_process_det = $this->db->query("select apd.*
			from t_assemble a
			join t_assemble_process ap on ap.assemble_id = a.id
			join t_assemble_process_det apd on apd.assemble_process_id = ap.id
			where a.id = '" . $data['id'] . "'")->getResult();

		if (!empty($assemble_process_det)) {
			foreach ($assemble_process_det as $row) {
				$ret = $this->login_model->insert_table('t_assemble_process_det_log', array(
					'id' => $row->id,
					'seq_no' => $no,
					'assemble_id' => $row->assemble_id,
					'assemble_process_id' => $row->assemble_process_id,
					'order_no' => $row->order_no,
					'measurement_text' => $row->measurement_text,
					'measurement_description' => $row->measurement_description,
					'type' => $row->type,
					'tolerance_text' => $row->tolerance_text,
					'default_1' => $row->default_1,
					'default_2' => $row->default_2,
					'tolerance_val' => $row->tolerance_val,
					'min_value' => $row->min_value,
					'max_value' => $row->max_value,
					'value_1' => $row->value_1,
					'value_2' => $row->value_2,
					'value_3' => $row->value_3,
					'value_4' => $row->value_4,
					'value_5' => $row->value_5,
					'value_6' => $row->value_6,
					'is_ok' => $row->is_ok,
					'created_date' => $row->created_date,
					'created_by' => $row->created_by,
					'modified_date' => $row->modified_date,
					'modified_by' => $row->modified_by,
				));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal clone assemble process detail';
				}
			}
		}

		$is_ok_all = '1';

		//update
		$ret = $this->login_model->update_table('t_assemble', array(
			'trx_date'			=> $this->login_model->change_date($data['date']),
			'technician_name'	=> $data['technician_name'],
			'callibrator_id'	=> $data['callibrator_id'],
			'temperature'		=> $data['temperature'],
			'humidity'			=> $data['humidity'],
		), array('id' => $data['id']));
		if ($ret[0] != 'success') {
			$err[] = 'Gagal update assemble';
		}

		if (isset($data['det']) && !empty($data['det'])) {
			foreach ($data['det'] as $key => $row) {
				$ret = $this->login_model->update_table('t_assemble_process', array('is_hidden' => $row['process']['is_hidden']), array('assemble_id' => $data['id'], 'sub_process_code' => $row['process']['code']));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal update assemble process';
				}
				if (!empty($row['subprocess'])) {
					$arr_apd = [];
					foreach ($row['subprocess'] as $value) {
						$arr_apd['is_ok'] = $value['conclusion'];
						for ($i = 1; $i <= 6; $i++) {
							if (isset($value['value_' . $i])) {
								$arr_apd['value_' . $i] = $value['value_' . $i];
							}
						}

						$id_det = $this->db->query("select apd.id
							from t_assemble_process ap
							join t_assemble_process_det apd on apd.assemble_process_id = ap.id and apd.order_no = '" . $value['order_no'] . "'
							where ap.assemble_id = '" . $data['id'] . "' and ap.sub_process_code='" . $key . "'")->getResult();
						$ret = $this->login_model->update_table('t_assemble_process_det', $arr_apd, array('id' => $id_det[0]->id));
						if ($ret[0] != 'success') {
							$err[] = 'Gagal update assemble process detail';
						}

						if ($row['process']['is_hidden'] == '0' && $value['conclusion'] == '0') {
							$is_ok_all = '0';
						}
					}
				}
			}
		}

		if ($exist_ok != $is_ok_all) {
			$ret = $this->login_model->update_table('t_assemble', array('is_ok' => $is_ok_all), array('id' => $data['id']));
			if ($ret[0] != 'success') {
				$err[] = 'Gagal update last';
			}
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

		//copy ke table log
		$max_no = $this->db->query("select max(seq_no) max_no from t_assemble_log where id = '" . $data['id'] . "'")->getResult();
		if (empty($max_no)) {
			$no = 1;
		} else {
			$no = ($max_no[0]->max_no) + 1;
		}

		$assemble = $this->db->table('t_assemble')
			->where(['id' => $data['id']])
			->get()
			->getResult();
		if (!empty($assemble)) {
			foreach ($assemble as $key => $row) {
				$ret = $this->login_model->insert_table('t_assemble_log', array(
					'id' => $row->id,
					'seq_no' => $no,
					'user_id' => $row->user_id,
					'process_code' => $row->process_code,
					'trx_date' => $row->trx_date,
					'trx_no' => $row->trx_no,
					'packing_no' => $row->packing_no,
					'item_id' => $row->item_id,
					'technician_name' => $row->technician_name,
					'temperature' => $row->temperature,
					'humidity' => $row->humidity,
					'start_time' => $row->start_time,
					'finish_time' => $row->finish_time,
					'class' => $row->class,
					'sn_main_unit' => $row->sn_main_unit,
					'duration' => $row->duration,
					'endurance_date' => $row->endurance_date,
					'endurance_temperature' => $row->endurance_temperature,
					'endurance_start_time' => $row->endurance_start_time,
					'endurance_finish_time' => $row->endurance_finish_time,
					'callibrator_id' => $row->callibrator_id,
					'tool_name' => $row->tool_name,
					'arrival_date' => $row->arrival_date,
					'is_submit' => $row->is_submit,
					'is_ok' => $row->is_ok,
					'conclusion_text' => $row->conclusion_text,
					'analisa' => $row->analisa,
					'tindakan' => $row->tindakan,
					'rework_process' => $row->rework_process,
					'attachment1' => $row->attachment1,
					'attachment2' => $row->attachment2,
					'attachment3' => $row->attachment3,
					'active_status' => $row->active_status,
					'created_date' => $row->created_date,
					'created_by' => $row->created_by,
					'modified_date' => $row->modified_date,
					'modified_by' => $row->modified_by,
				));
				$exist_ok = $row->is_ok;
				if ($ret[0] != 'success') {
					$err[] = 'Gagal clone assemble';
				}
			}
		}

		$assemble_process = $this->db->table('t_assemble')->where(['id' => $data['id']])->get()->getResult();
		if (!empty($assemble_process)) {
			foreach ($assemble_process as $row) {
				$ret = $this->login_model->insert_table('t_assemble_process_log', array(
					'id' => $row->id,
					'seq_no' => $no,
					'assemble_id' => $row->assemble_id,
					'process_code' => $row->process_code,
					'sub_process_code' => $row->sub_process_code,
					'name' => $row->name,
					'description' => $row->description,
					'unit' => $row->unit,
					'order_no' => $row->order_no,
					'is_optional' => $row->is_optional,
					'is_has_detail' => $row->is_has_detail,
					'is_hidden' => $row->is_hidden,
					'measurement_no' => $row->measurement_no,
					'col_no' => $row->col_no,
					'input_text1' => $row->input_text1,
					'input_text2' => $row->input_text2,
					'input_text3' => $row->input_text3,
					'm1_text' => $row->m1_text,
					'm2_text' => $row->m2_text,
					'm3_text' => $row->m3_text,
					'value' => $row->value,
					'old_value' => $row->old_value,
					'is_replaced' => $row->is_replaced,
					'created_date' => $row->created_date,
					'created_by' => $row->created_by,
					'modified_date' => $row->modified_date,
					'modified_by' => $row->modified_by,
				));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal clone assemble process';
				}
			}
		}

		$assemble_process_det = $this->db->query("select apd.*
			from t_assemble a
			join t_assemble_process ap on ap.assemble_id = a.id
			join t_assemble_process_det apd on apd.assemble_process_id = ap.id
			where a.id = '" . $data['id'] . "'")->getResult();

		if (!empty($assemble_process_det)) {
			foreach ($assemble_process_det as $row) {
				$ret = $this->login_model->insert_table('t_assemble_process_det_log', array(
					'id' => $row->id,
					'seq_no' => $no,
					'assemble_id' => $row->assemble_id,
					'assemble_process_id' => $row->assemble_process_id,
					'order_no' => $row->order_no,
					'measurement_text' => $row->measurement_text,
					'measurement_description' => $row->measurement_description,
					'type' => $row->type,
					'tolerance_text' => $row->tolerance_text,
					'default_1' => $row->default_1,
					'default_2' => $row->default_2,
					'tolerance_val' => $row->tolerance_val,
					'min_value' => $row->min_value,
					'max_value' => $row->max_value,
					'value_1' => $row->value_1,
					'value_2' => $row->value_2,
					'value_3' => $row->value_3,
					'value_4' => $row->value_4,
					'value_5' => $row->value_5,
					'value_6' => $row->value_6,
					'is_ok' => $row->is_ok,
					'created_date' => $row->created_date,
					'created_by' => $row->created_by,
					'modified_date' => $row->modified_date,
					'modified_by' => $row->modified_by,
				));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal clone assemble process detail';
				}
			}
		}

		$is_ok_all = '1';

		//update
		$ret = $this->login_model->update_table('t_assemble', array(
			'trx_date'			=> $this->login_model->change_date($data['date']),
			'technician_name'	=> $data['technician_name'],
			'temperature'		=> $data['temperature'],
			'humidity'			=> $data['humidity'],
			'callibrator_id'	=> $data['callibrator_id'],
		), array('id' => $data['id']));
		if ($ret[0] != 'success') {
			$err[] = 'Gagal update assemble';
		}

		if (isset($data['det']) && !empty($data['det'])) {
			foreach ($data['det'] as $row) {
				$id_det = $this->db->query("select apd.id
					from t_assemble_process ap
					join t_assemble_process_det apd on apd.assemble_process_id = ap.id and apd.order_no = '" . $row['order_no'] . "'
					where ap.assemble_id = '" . $data['id'] . "' and ap.sub_process_code='" . $row['sub_process_code'] . "'")->getResult();
				$ret = $this->login_model->update_table('t_assemble_process_det', array('value_1' => $row['value_1'], 'is_ok' => $row['conclusion']), array('id' => $id_det[0]->id));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal update assemble process detail';
				}

				if ($row['conclusion'] == '0') {
					$is_ok_all = '0';
				}
			}
		}

		if ($exist_ok != $is_ok_all) {
			$ret = $this->login_model->update_table('t_assemble', array('is_ok' => $is_ok_all), array('id' => $data['id']));
			if ($ret[0] != 'success') {
				$err[] = 'Gagal update last';
			}
		}

		if (count($err) > 0)
			$this->db->transRollback();
		$this->db->transComplete();
		return $err;
	}

	function save_checking($data)
	{
		$err = array();
		$this->db->transStart();

		//copy ke table log
		$max_no = $this->db->query("select max(seq_no) max_no from t_assemble_log where id = '" . $data['id'] . "'")->getResult();
		if (empty($max_no)) {
			$no = 1;
		} else {
			$no = ($max_no[0]->max_no) + 1;
		}

		$assemble = $this->db->table('t_assemble')
			->where(['id' => $data['id']])
			->get()
			->getResult();
		if (!empty($assemble)) {
			foreach ($assemble as $key => $row) {
				$ret = $this->login_model->insert_table('t_assemble_log', array(
					'id' => $row->id,
					'seq_no' => $no,
					'user_id' => $row->user_id,
					'process_code' => $row->process_code,
					'trx_date' => $row->trx_date,
					'trx_no' => $row->trx_no,
					'packing_no' => $row->packing_no,
					'item_id' => $row->item_id,
					'technician_name' => $row->technician_name,
					'temperature' => $row->temperature,
					'humidity' => $row->humidity,
					'start_time' => $row->start_time,
					'finish_time' => $row->finish_time,
					'class' => $row->class,
					'sn_main_unit' => $row->sn_main_unit,
					'duration' => $row->duration,
					'endurance_date' => $row->endurance_date,
					'endurance_temperature' => $row->endurance_temperature,
					'endurance_start_time' => $row->endurance_start_time,
					'endurance_finish_time' => $row->endurance_finish_time,
					'callibrator_id' => $row->callibrator_id,
					'tool_name' => $row->tool_name,
					'arrival_date' => $row->arrival_date,
					'is_submit' => $row->is_submit,
					'is_ok' => $row->is_ok,
					'conclusion_text' => $row->conclusion_text,
					'analisa' => $row->analisa,
					'tindakan' => $row->tindakan,
					'rework_process' => $row->rework_process,
					'attachment1' => $row->attachment1,
					'attachment2' => $row->attachment2,
					'attachment3' => $row->attachment3,
					'active_status' => $row->active_status,
					'created_date' => $row->created_date,
					'created_by' => $row->created_by,
					'modified_date' => $row->modified_date,
					'modified_by' => $row->modified_by,
				));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal clone assemble';
				}
			}
		}

		$assemble_process = $this->db->table('t_assemble_process')
			->where(['assemble_id' => $data['id']])
			->get()
			->getResult();
		if (!empty($assemble_process)) {
			foreach ($assemble_process as $row) {
				$ret = $this->login_model->insert_table('t_assemble_process_log', array(
					'id' => $row->id,
					'seq_no' => $no,
					'assemble_id' => $row->assemble_id,
					'process_code' => $row->process_code,
					'sub_process_code' => $row->sub_process_code,
					'name' => $row->name,
					'description' => $row->description,
					'unit' => $row->unit,
					'order_no' => $row->order_no,
					'is_optional' => $row->is_optional,
					'is_has_detail' => $row->is_has_detail,
					'is_hidden' => $row->is_hidden,
					'measurement_no' => $row->measurement_no,
					'col_no' => $row->col_no,
					'input_text1' => $row->input_text1,
					'input_text2' => $row->input_text2,
					'input_text3' => $row->input_text3,
					'm1_text' => $row->m1_text,
					'm2_text' => $row->m2_text,
					'm3_text' => $row->m3_text,
					'value' => $row->value,
					'old_value' => $row->old_value,
					'is_replaced' => $row->is_replaced,
					'created_date' => $row->created_date,
					'created_by' => $row->created_by,
					'modified_date' => $row->modified_date,
					'modified_by' => $row->modified_by,
				));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal clone assemble process';
				}
			}
		}

		$assemble_process_det = $this->db->query("select apd.*
			from t_assemble a
			join t_assemble_process ap on ap.assemble_id = a.id
			join t_assemble_process_det apd on apd.assemble_process_id = ap.id
			where a.id = '" . $data['id'] . "'")->getResult();

		if (!empty($assemble_process_det)) {
			foreach ($assemble_process_det as $row) {
				$ret = $this->login_model->insert_table('t_assemble_process_det_log', array(
					'id' => $row->id,
					'seq_no' => $no,
					'assemble_id' => $row->assemble_id,
					'assemble_process_id' => $row->assemble_process_id,
					'order_no' => $row->order_no,
					'measurement_text' => $row->measurement_text,
					'measurement_description' => $row->measurement_description,
					'type' => $row->type,
					'tolerance_text' => $row->tolerance_text,
					'default_1' => $row->default_1,
					'default_2' => $row->default_2,
					'tolerance_val' => $row->tolerance_val,
					'min_value' => $row->min_value,
					'max_value' => $row->max_value,
					'value_1' => $row->value_1,
					'value_2' => $row->value_2,
					'value_3' => $row->value_3,
					'value_4' => $row->value_4,
					'value_5' => $row->value_5,
					'value_6' => $row->value_6,
					'is_ok' => $row->is_ok,
					'created_date' => $row->created_date,
					'created_by' => $row->created_by,
					'modified_date' => $row->modified_date,
					'modified_by' => $row->modified_by,
				));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal clone assemble process detail';
				}
			}
		}

		//update
		$ret = $this->login_model->update_table('t_assemble', array(
			'trx_date'			=> $this->login_model->change_date($data['date']),
			'technician_name'	=> $data['technician_name'],
			'tool_name'			=> $data['tool_name'],
			'conclusion_text'	=> $data['kesimpulan'],
		), array('id' => $data['id']));
		if ($ret[0] != 'success') {
			$err[] = 'Gagal update assemble';
		}

		if (isset($data['det']) && !empty($data['det'])) {
			foreach ($data['det'] as $row) {
				$id_det = $this->db->query("select apd.id
					from t_assemble_process ap
					join t_assemble_process_det apd on apd.assemble_process_id = ap.id and apd.order_no = '" . $row['order_no'] . "'
					where ap.assemble_id = '" . $data['id'] . "' and ap.sub_process_code='" . $row['sub_process_code'] . "'")->getResult();
				$ret = $this->login_model->update_table('t_assemble_process_det', array('value_1' => $row['value_1'], 'value_2' => $row['value_2'], 'value_3' => $row['value_3'], 'value_4' => $row['value_4']), array('id' => $id_det[0]->id));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal update assemble process detail';
				}
			}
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

		//copy ke table log
		$max_no = $this->db->query("select max(seq_no) max_no from t_assemble_log where id = '" . $data['id'] . "'")->getResult();
		if (empty($max_no)) {
			$no = 1;
		} else {
			$no = ($max_no[0]->max_no) + 1;
		}

		$assemble = $this->db->table('t_assemble')
			->where(['id' => $data['id']])
			->get()
			->getResult();
		if (!empty($assemble)) {
			foreach ($assemble as $key => $row) {
				$ret = $this->login_model->insert_table('t_assemble_log', array(
					'id' => $row->id,
					'seq_no' => $no,
					'user_id' => $row->user_id,
					'process_code' => $row->process_code,
					'trx_date' => $row->trx_date,
					'trx_no' => $row->trx_no,
					'packing_no' => $row->packing_no,
					'item_id' => $row->item_id,
					'technician_name' => $row->technician_name,
					'temperature' => $row->temperature,
					'humidity' => $row->humidity,
					'start_time' => $row->start_time,
					'finish_time' => $row->finish_time,
					'class' => $row->class,
					'sn_main_unit' => $row->sn_main_unit,
					'duration' => $row->duration,
					'endurance_date' => $row->endurance_date,
					'endurance_temperature' => $row->endurance_temperature,
					'endurance_start_time' => $row->endurance_start_time,
					'endurance_finish_time' => $row->endurance_finish_time,
					'callibrator_id' => $row->callibrator_id,
					'tool_name' => $row->tool_name,
					'arrival_date' => $row->arrival_date,
					'is_submit' => $row->is_submit,
					'is_ok' => $row->is_ok,
					'conclusion_text' => $row->conclusion_text,
					'analisa' => $row->analisa,
					'tindakan' => $row->tindakan,
					'rework_process' => $row->rework_process,
					'attachment1' => $row->attachment1,
					'attachment2' => $row->attachment2,
					'attachment3' => $row->attachment3,
					'active_status' => $row->active_status,
					'created_date' => $row->created_date,
					'created_by' => $row->created_by,
					'modified_date' => $row->modified_date,
					'modified_by' => $row->modified_by,
				));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal clone assemble';
				}
			}
		}

		$assemble_process = $this->db->table('t_assemble_process')
			->where(['assemble_id' => $data['id']])
			->get()
			->getResult();
		if (!empty($assemble_process)) {
			foreach ($assemble_process as $row) {
				$ret = $this->login_model->insert_table('t_assemble_process_log', array(
					'id' => $row->id,
					'seq_no' => $no,
					'assemble_id' => $row->assemble_id,
					'process_code' => $row->process_code,
					'sub_process_code' => $row->sub_process_code,
					'name' => $row->name,
					'description' => $row->description,
					'unit' => $row->unit,
					'order_no' => $row->order_no,
					'is_optional' => $row->is_optional,
					'is_has_detail' => $row->is_has_detail,
					'is_hidden' => $row->is_hidden,
					'measurement_no' => $row->measurement_no,
					'col_no' => $row->col_no,
					'input_text1' => $row->input_text1,
					'input_text2' => $row->input_text2,
					'input_text3' => $row->input_text3,
					'm1_text' => $row->m1_text,
					'm2_text' => $row->m2_text,
					'm3_text' => $row->m3_text,
					'value' => $row->value,
					'old_value' => $row->old_value,
					'is_replaced' => $row->is_replaced,
					'created_date' => $row->created_date,
					'created_by' => $row->created_by,
					'modified_date' => $row->modified_date,
					'modified_by' => $row->modified_by,
				));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal clone assemble process';
				}
			}
		}

		$assemble_process_det = $this->db->query("select apd.*
			from t_assemble a
			join t_assemble_process ap on ap.assemble_id = a.id
			join t_assemble_process_det apd on apd.assemble_process_id = ap.id
			where a.id = '" . $data['id'] . "'")->getResult();

		if (!empty($assemble_process_det)) {
			foreach ($assemble_process_det as $row) {
				$ret = $this->login_model->insert_table('t_assemble_process_det_log', array(
					'id' => $row->id,
					'seq_no' => $no,
					'assemble_id' => $row->assemble_id,
					'assemble_process_id' => $row->assemble_process_id,
					'order_no' => $row->order_no,
					'measurement_text' => $row->measurement_text,
					'measurement_description' => $row->measurement_description,
					'type' => $row->type,
					'tolerance_text' => $row->tolerance_text,
					'default_1' => $row->default_1,
					'default_2' => $row->default_2,
					'tolerance_val' => $row->tolerance_val,
					'min_value' => $row->min_value,
					'max_value' => $row->max_value,
					'value_1' => $row->value_1,
					'value_2' => $row->value_2,
					'value_3' => $row->value_3,
					'value_4' => $row->value_4,
					'value_5' => $row->value_5,
					'value_6' => $row->value_6,
					'is_ok' => $row->is_ok,
					'created_date' => $row->created_date,
					'created_by' => $row->created_by,
					'modified_date' => $row->modified_date,
					'modified_by' => $row->modified_by,
				));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal clone assemble process detail';
				}
			}
		}

		//update
		$ret = $this->login_model->update_table('t_assemble', array(
			'trx_date'			=> $this->login_model->change_date($data['date']),
			'conclusion_text'	=> $data['kesimpulan'],
		), array('id' => $data['id']));
		if ($ret[0] != 'success') {
			$err[] = 'Gagal update assemble';
		}

		if (isset($data['det']) && !empty($data['det'])) {
			foreach ($data['det'] as $row) {
				$id_det = $this->db->query("select apd.id
					from t_assemble_process ap
					join t_assemble_process_det apd on apd.assemble_process_id = ap.id and apd.order_no = '" . $row['order_no'] . "'
					where ap.assemble_id = '" . $data['id'] . "' and ap.sub_process_code='" . $row['sub_process_code'] . "'")->getResult();
				$ret = $this->login_model->update_table('t_assemble_process_det', array('value_1' => $row['value_1']), array('id' => $id_det[0]->id));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal update assemble process detail';
				}
			}
		}

		if (count($err) > 0)
			$this->db->transRollback();
		$this->db->transComplete();
		return $err;
	}

	function save_rework($data)
	{
		$err = array();
		$this->db->transStart();

		//copy ke table log
		$max_no = $this->db->query("select max(seq_no) max_no from t_assemble_log where id = '" . $data['id'] . "'")->getResult();
		if (empty($max_no)) {
			$no = 1;
		} else {
			$no = ($max_no[0]->max_no) + 1;
		}

		$assemble = $this->db->table('t_assemble')
			->where(['id' => $data['id']])
			->get()
			->getResult();
		if (!empty($assemble)) {
			foreach ($assemble as $key => $row) {
				$ret = $this->login_model->insert_table('t_assemble_log', array(
					'id' => $row->id,
					'seq_no' => $no,
					'user_id' => $row->user_id,
					'process_code' => $row->process_code,
					'trx_date' => $row->trx_date,
					'trx_no' => $row->trx_no,
					'packing_no' => $row->packing_no,
					'item_id' => $row->item_id,
					'technician_name' => $row->technician_name,
					'temperature' => $row->temperature,
					'humidity' => $row->humidity,
					'start_time' => $row->start_time,
					'finish_time' => $row->finish_time,
					'class' => $row->class,
					'sn_main_unit' => $row->sn_main_unit,
					'duration' => $row->duration,
					'endurance_date' => $row->endurance_date,
					'endurance_temperature' => $row->endurance_temperature,
					'endurance_start_time' => $row->endurance_start_time,
					'endurance_finish_time' => $row->endurance_finish_time,
					'callibrator_id' => $row->callibrator_id,
					'tool_name' => $row->tool_name,
					'arrival_date' => $row->arrival_date,
					'is_submit' => $row->is_submit,
					'is_ok' => $row->is_ok,
					'conclusion_text' => $row->conclusion_text,
					'analisa' => $row->analisa,
					'tindakan' => $row->tindakan,
					'rework_process' => $row->rework_process,
					'attachment1' => $row->attachment1,
					'attachment2' => $row->attachment2,
					'attachment3' => $row->attachment3,
					'active_status' => $row->active_status,
					'created_date' => $row->created_date,
					'created_by' => $row->created_by,
					'modified_date' => $row->modified_date,
					'modified_by' => $row->modified_by,
				));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal clone assemble';
				}
			}
		}

		$assemble_process = $this->db->table('t_assemble_process')
			->where(['assemble_id' => $data['id']])
			->get()
			->getResult();
		if (!empty($assemble_process)) {
			foreach ($assemble_process as $row) {
				$ret = $this->login_model->insert_table('t_assemble_process_log', array(
					'id' => $row->id,
					'seq_no' => $no,
					'assemble_id' => $row->assemble_id,
					'process_code' => $row->process_code,
					'sub_process_code' => $row->sub_process_code,
					'name' => $row->name,
					'description' => $row->description,
					'unit' => $row->unit,
					'order_no' => $row->order_no,
					'is_optional' => $row->is_optional,
					'is_has_detail' => $row->is_has_detail,
					'is_hidden' => $row->is_hidden,
					'measurement_no' => $row->measurement_no,
					'col_no' => $row->col_no,
					'input_text1' => $row->input_text1,
					'input_text2' => $row->input_text2,
					'input_text3' => $row->input_text3,
					'm1_text' => $row->m1_text,
					'm2_text' => $row->m2_text,
					'm3_text' => $row->m3_text,
					'value' => $row->value,
					'old_value' => $row->old_value,
					'is_replaced' => $row->is_replaced,
					'created_date' => $row->created_date,
					'created_by' => $row->created_by,
					'modified_date' => $row->modified_date,
					'modified_by' => $row->modified_by,
				));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal clone assemble process';
				}
			}
		}

		$assemble_process_det = $this->db->query("select apd.*
			from t_assemble a
			join t_assemble_process ap on ap.assemble_id = a.id
			join t_assemble_process_det apd on apd.assemble_process_id = ap.id
			where a.id = '" . $data['id'] . "'")->getResult();

		if (!empty($assemble_process_det)) {
			foreach ($assemble_process_det as $row) {
				$ret = $this->login_model->insert_table('t_assemble_process_det_log', array(
					'id' => $row->id,
					'seq_no' => $no,
					'assemble_id' => $row->assemble_id,
					'assemble_process_id' => $row->assemble_process_id,
					'order_no' => $row->order_no,
					'measurement_text' => $row->measurement_text,
					'measurement_description' => $row->measurement_description,
					'type' => $row->type,
					'tolerance_text' => $row->tolerance_text,
					'default_1' => $row->default_1,
					'default_2' => $row->default_2,
					'tolerance_val' => $row->tolerance_val,
					'min_value' => $row->min_value,
					'max_value' => $row->max_value,
					'value_1' => $row->value_1,
					'value_2' => $row->value_2,
					'value_3' => $row->value_3,
					'value_4' => $row->value_4,
					'value_5' => $row->value_5,
					'value_6' => $row->value_6,
					'is_ok' => $row->is_ok,
					'created_date' => $row->created_date,
					'created_by' => $row->created_by,
					'modified_date' => $row->modified_date,
					'modified_by' => $row->modified_by,
				));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal clone assemble process detail';
				}
			}
		}

		//update
		$ret = $this->login_model->update_table('t_assemble', array(
			'trx_date'			=> $this->login_model->change_date($data['date']),
			'arrival_date'		=> $data['arrival_date'],
			'technician_name'	=> $data['technician_name'],
			'tool_name'			=> $data['tool_name'],
			'humidity'			=> $data['humidity'],
			'temperature'		=> $data['temperature'],
			'tindakan'			=> $data['tindakan'],
			'analisa'			=> $data['analisa'],
			'attachment1'		=> (isset($data['attachment1']) ? $data['attachment1'] : null),
			'attachment2'		=> (isset($data['attachment2']) ? $data['attachment2'] : null),
			'attachment3'		=> (isset($data['attachment3']) ? $data['attachment3'] : null)
		), array('id' => $data['id']));
		if ($ret[0] != 'success') {
			$err[] = 'Gagal update assemble';
		}

		if (isset($data['det']) && !empty($data['det'])) {
			foreach ($data['det'] as $row) {
				$ret = $this->login_model->update_table('t_assemble_process', array('value' => $row['new_value']), array('id' => $row['id']));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal update assemble process';
				}
			}
		}

		if (count($err) > 0)
			$this->db->transRollback();
		$this->db->transComplete();
		return $err;
	}

	function get_data_delete($item_id)
	{
		$active = $this->db->query("select * 
			from t_assemble_last al 
			join t_assemble a on a.id = al.assemble_id and a.item_id = '" . $item_id . "'
			where al.sn_main_unit <> ''
			order by al.sn_main_unit")->getResult();
		$delete = $this->db->query("select al.sn_main_unit,al.delete_time,u.name
			from deleted_t_assemble_last al
			join deleted_t_assemble a on a.id = al.assemble_id and a.item_id = '" . $item_id . "'
			join m_user u on u.id = al.delete_user_id
			where al.sn_main_unit <> ''
			order by al.delete_time,al.sn_main_unit")->getResult();

		return array('active' => $active, 'delete' => $delete);
	}

	function delete_sn($sn_main_unit)
	{
		$err = array();
		$this->db->transStart();

		$assemble_process_det = $this->db->query("select apd.*
			from t_assemble a
			join t_assemble_process ap on ap.assemble_id = a.id
			join t_assemble_process_det apd on apd.assemble_process_id = ap.id
			where a.sn_main_unit = '" . $sn_main_unit . "'")->getResult();

		if (!empty($assemble_process_det)) {
			foreach ($assemble_process_det as $row) {
				$ret = $this->login_model->insert_table('deleted_t_assemble_process_det', array(
					'id' => $row->id,
					'assemble_id' => $row->assemble_id,
					'assemble_process_id' => $row->assemble_process_id,
					'order_no' => $row->order_no,
					'measurement_text' => $row->measurement_text,
					'measurement_description' => $row->measurement_description,
					'type' => $row->type,
					'tolerance_text' => $row->tolerance_text,
					'default_1' => $row->default_1,
					'default_2' => $row->default_2,
					'tolerance_val' => $row->tolerance_val,
					'min_value' => $row->min_value,
					'max_value' => $row->max_value,
					'value_1' => $row->value_1,
					'value_2' => $row->value_2,
					'value_3' => $row->value_3,
					'value_4' => $row->value_4,
					'value_5' => $row->value_5,
					'value_6' => $row->value_6,
					'is_ok' => $row->is_ok,
					'created_date' => $row->created_date,
					'created_by' => $row->created_by,
					'modified_date' => $row->modified_date,
					'modified_by' => $row->modified_by,
				));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal clone assemble process detail';
				}

				$this->db->table('t_assemble_process_det')
					->where(['id' => $row->id])
					->delete();
			}
		}

		$assemble_process = $this->db->query("select ap.*
			from t_assemble a
			join t_assemble_process ap on ap.assemble_id = a.id
			where a.sn_main_unit = '" . $sn_main_unit . "'")->getResult();

		if (!empty($assemble_process)) {
			foreach ($assemble_process as $row) {
				$ret = $this->login_model->insert_table('deleted_t_assemble_process', array(
					'id' => $row->id,
					'assemble_id' => $row->assemble_id,
					'process_code' => $row->process_code,
					'sub_process_code' => $row->sub_process_code,
					'name' => $row->name,
					'description' => $row->description,
					'unit' => $row->unit,
					'order_no' => $row->order_no,
					'is_optional' => $row->is_optional,
					'is_has_detail' => $row->is_has_detail,
					'is_hidden' => $row->is_hidden,
					'measurement_no' => $row->measurement_no,
					'col_no' => $row->col_no,
					'input_text1' => $row->input_text1,
					'input_text2' => $row->input_text2,
					'input_text3' => $row->input_text3,
					'm1_text' => $row->m1_text,
					'm2_text' => $row->m2_text,
					'm3_text' => $row->m3_text,
					'value' => $row->value,
					'old_value' => $row->old_value,
					'is_replaced' => $row->is_replaced,
					'created_date' => $row->created_date,
					'created_by' => $row->created_by,
					'modified_date' => $row->modified_date,
					'modified_by' => $row->modified_by,
				));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal clone assemble process';
				}

				$this->db->table('t_assemble_process')
					->where(['id' => $row->id])
					->delete();
			}
		}

		$assemble = $this->db->table('t_assemble')
			->where(['sn_main_unit' => $sn_main_unit])
			->get()
			->getResult();

		if (!empty($assemble)) {
			foreach ($assemble as $key => $row) {
				$ret = $this->login_model->insert_table('deleted_t_assemble', array(
					'id' => $row->id,
					'user_id' => $row->user_id,
					'process_code' => $row->process_code,
					'trx_date' => $row->trx_date,
					'trx_no' => $row->trx_no,
					'packing_no' => $row->packing_no,
					'item_id' => $row->item_id,
					'technician_name' => $row->technician_name,
					'temperature' => $row->temperature,
					'humidity' => $row->humidity,
					'start_time' => $row->start_time,
					'finish_time' => $row->finish_time,
					'class' => $row->class,
					'sn_main_unit' => $row->sn_main_unit,
					'duration' => $row->duration,
					'endurance_date' => $row->endurance_date,
					'endurance_temperature' => $row->endurance_temperature,
					'endurance_start_time' => $row->endurance_start_time,
					'endurance_finish_time' => $row->endurance_finish_time,
					'callibrator_id' => $row->callibrator_id,
					'tool_name' => $row->tool_name,
					'arrival_date' => $row->arrival_date,
					'is_submit' => $row->is_submit,
					'is_ok' => $row->is_ok,
					'conclusion_text' => $row->conclusion_text,
					'analisa' => $row->analisa,
					'tindakan' => $row->tindakan,
					'rework_process' => $row->rework_process,
					'attachment1' => $row->attachment1,
					'attachment2' => $row->attachment2,
					'attachment3' => $row->attachment3,
					'active_status' => $row->active_status,
					'created_date' => $row->created_date,
					'created_by' => $row->created_by,
					'modified_date' => $row->modified_date,
					'modified_by' => $row->modified_by,
				));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal clone assemble';
				}

				$this->db->table('t_assemble')
					->where(['id' => $row->id])
					->delete();
			}
		}

		$assemble_last = $this->db->table('t_assemble_last')
			->where(['sn_main_unit' => $sn_main_unit])
			->get()
			->getResult();
		if (!empty($assemble_last)) {
			foreach ($assemble_last as $key => $row) {
				$ret = $this->login_model->insert_table('deleted_t_assemble_last', array(
					'assemble_id' 				=> $row->assemble_id,
					'item_id'					=> $row->item_id,
					'sn_main_unit'				=> $row->sn_main_unit,
					'last_process_menu_code'	=> $row->last_process_menu_code,
					'last_process_code'			=> $row->last_process_code,
					'next_process_menu_code'	=> $row->next_process_menu_code,
					'next_process_code'			=> $row->next_process_code,
					'next_process_menu_code2'	=> $row->next_process_menu_code2,
					'next_process_code2'		=> $row->next_process_code2,
					'last_process_time'			=> $row->last_process_time,
					'last_user_id'				=> $row->last_user_id,
					'is_finish'					=> $row->is_finish,
					'is_rework'					=> $row->is_rework,
					'delete_time'				=> date('Y-m-d H:i:s'),
					'delete_user_id'			=> $this->session->get('auth_login')->id,
					'created_date'				=> $row->created_date,
					'created_by'				=> $row->created_by,
					'modified_date'				=> $row->modified_date,
					'modified_by'				=> $row->modified_by
				));
				if ($ret[0] != 'success') {
					$err[] = 'Gagal clone assemble last';
				}

				$this->db->table('t_assemble_last')
					->where(['assemble_id' => $row->assemble_id])
					->delete();
			}
		}


		if (count($err) > 0)
			$this->db->transRollback();
		$this->db->transComplete();
		return $err;
	}

	function get_history_sn_all($sn)
	{
		return $this->db->query("SELECT p.name process_name,a.*,i.name item_name,it.name item_type_name
			FROM t_assemble a
			join m_process p on p.code= a.process_code
			join m_item i on i.id = a.item_id
			join m_item_type it on it.code = i.item_type_code
			where a.sn_main_unit = '" . $sn . "'
			order by a.created_date,p.order_no,a.trx_no")->getResult();
	}
}
