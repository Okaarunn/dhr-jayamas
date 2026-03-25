<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Login_model;

class Report_model extends Model
{
	protected $login_model;
	function __construct()
	{
		parent::__construct();
		$this->login_model = new Login_model();
	}

	function get_report_rprocess($start, $end)
	{
		$report1 = $this->db->query("select 
			  i.name item,
			  sum(if(p.code='A1',1,0)) jumlah_asm,
			  sum(if(p.code='Q1',1,0)) jumlah_callib,
			  sum(if(p.code='Q2',1,0)) jumlah_elect,
			  sum(if(p.code='P1',1,0)) jumlah_packing,
			  sum(if(p.code='P2',1,0)) jumlah_finish,
			  sum(if(p.code='R1' and a.rework_process='A',1,0)) jumlah_rework_to_assembling,
			  sum(if(p.code='R1' and a.rework_process='Q',1,0)) jumlah_rework_to_qc,
			  sum(if(p.code='R1',1,0)) jumlah_rework_total
			from t_assemble a
			join m_process p on a.process_code = p.code
			join m_item i on a.item_id = i.id
			where a.trx_date between '" . $start . "' and '" . $end . "' and a.is_submit = 1
			group by a.item_id
			order by i.name;")->getResult();

		$report2 = $this->db->query("select 
			  i.name item,
			  a.trx_date, 
			  sum(if(p.code='A1',1,0)) jumlah_asm,
			  sum(if(p.code='Q1',1,0)) jumlah_callib,
			  sum(if(p.code='Q2',1,0)) jumlah_elect,
			  sum(if(p.code='P1',1,0)) jumlah_packing,
			  sum(if(p.code='P2',1,0)) jumlah_finish,
			  sum(if(p.code='R1' and a.rework_process='A',1,0)) jumlah_rework_to_assembling,
			  sum(if(p.code='R1' and a.rework_process='Q',1,0)) jumlah_rework_to_qc 
			from t_assemble a
			join m_process p on a.process_code = p.code
			join m_item i on a.item_id = i.id
			where a.trx_date between '" . $start . "' and '" . $end . "' and a.is_submit = 1
			group by a.item_id, a.trx_date
			order by i.name, a.trx_date;")->getResult();

		$report3 = $this->db->query("select 
			  ifnull(ap.name, '-- [Perbaikan saja]') part_name
			  , a.trx_date
			  , i.name item_name
			  , a.trx_no
			  , a.analisa
			  , a.tindakan
			  , ifnull(ap.old_value,'[]') part_asal
			  , ifnull(ap.value,'[]') part_pengganti 
			  , p.name kirim_ke
			from t_assemble a
			join m_item i on a.item_id = i.id
			left join t_assemble_process ap on a.id = ap.assemble_id and ap.old_value <> ap.value
			join m_process p on a.rework_process = p.code
			where a.process_code = 'R1'
			  and a.trx_date between '" . $start . "' and '" . $end . "' and a.is_submit = 1
			order by ap.name, a.trx_date, i.name;")->getResult();

		return array('report1' => $report1, 'report2' => $report2, 'report3' => $report3);
	}

	function search_sn($data)
	{
		return $this->db->query("select i.name item_name,a.id,a.sn_main_unit
			from t_assemble a
			join m_item i on i.id = a.item_id
			join t_assemble_last al on al.sn_main_unit = a.sn_main_unit
			where al.is_finish = 1 and a.process_code = 'P2' and a.trx_date = '" . date('Y-m-d', strtotime($data['date'])) . "' and al.item_id = '" . $data['item_id'] . "'
			#where al.is_finish = 1 and al.next_process_menu_code is null and al.next_process_menu_code2 is null and al.item_id = '" . $data['item_id'] . "'
			order by a.sn_main_unit")->getResult();
	}

	function get_history_sn($sn)
	{
		return $this->db->query("SELECT p.name process_name,a.*,i.name item_name,it.name item_type_name
			FROM t_assemble a
			join m_process p on p.code= a.process_code
			join m_item i on i.id = a.item_id
			join m_item_type it on it.code = i.item_type_code
			where a.sn_main_unit = '" . $sn . "' and a.is_submit = 1
			order by a.created_date,p.order_no,a.trx_no")->getResult();
	}

	function get_last_process_sn($sn, $date)
	{
		return $this->db->query("select a.*,p.code pcode,p.name pname
			 from t_assemble a
			 join(
			    SELECT max(trx_no) trx_no,process_code
			    FROM `t_assemble`
			    where sn_main_unit = '" . $sn . "' and trx_date <= '" . $this->login_model->change_date($date) . "'
			    group by process_code
			 ) b on a.trx_no = b.trx_no
			 join m_process p on p.code = a.process_code
			 join m_process p1 on p1.code = p.parent_code
			 where a.process_code <> 'R1'
			 order by p1.order_no,p.order_no")->getResult();
	}

	function get_last_process_sn_inspection($sn, $date)
	{
		return $this->db->query("select a.*,p.code pcode,p.name pname
			 from t_assemble a
			 join(
			    SELECT max(trx_no) trx_no,process_code
			    FROM `t_assemble`
			    where process_code = 'P2' and trx_date <= '" . $this->login_model->change_date($date) . "' and sn_main_unit IN ('" . implode("','", $sn) . "')
			    group by sn_main_unit
			 ) b on a.trx_no = b.trx_no
			 join m_process p on p.code = a.process_code
			 join m_process p1 on p1.code = p.parent_code
			 where a.process_code <> 'R1'
			 order by p1.order_no,p.order_no,a.created_date")->getResult();
	}

	function get_data_view_inspection($arr_id)
	{
		$head = $this->db->query("select distinct i.name item_name,it.name item_type_name,a.packing_no,a.conclusion_text,a.trx_date
			from t_assemble a
			join m_item i on i.id = a.item_id
			join m_item_type it on it.code = i.item_type_code
			where a.id IN ('" . implode("','", $arr_id) . "');")->getResult();

		$process = $this->db->query("select apd.order_no,max(apd.measurement_text) measurement_text,max(apd.measurement_description) measurement_description,min(apd.value_1) is_ok
			from t_assemble a
			join t_assemble_process ap on ap.assemble_id = a.id
			join t_assemble_process_det apd on apd.assemble_process_id = ap.id
			where a.id IN ('" . implode("','", $arr_id) . "')
			group by apd.order_no
			order by ap.process_code,ap.sub_process_code,ap.order_no;")->getResult();

		return array('header' => $head, 'process' => $process);
	}
}
