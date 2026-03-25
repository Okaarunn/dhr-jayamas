<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Login_model;

class Dashboard_model extends Model
{
	protected $login_model;
	function __construct()
	{
		parent::__construct();
		$this->login_model = new Login_model();
	}

	function get_annual($data)
	{
		return $this->db->query("select tgl.tahun, i.id item_id,i.name item_name, ifnull(sum(a.jumlah),0) jumlah
			from
			(
				select 
				  c.counter tahun
				from r_counter c
				where c.counter between '" . $data['start_year'] . "' and year(now())
			) tgl
			join m_item i on 1
			left join 
			(
			  select a.item_id , a.trx_date, count(*) jumlah
			  from t_assemble a
			  where a.process_code = 'P2'
			  group by a.trx_date, a.item_id  
			) a on tgl.tahun = year(a.trx_date) and a.item_id = i.id
			group by tgl.tahun, i.name
			order by tgl.tahun, i.name;")->getResult();
	}

	function get_monthly($data)
	{
		$last_month = $this->db->query("select if('" . $data['year'] . "' = year(curdate()), month(curdate()), 12) as last_month")->getResult();
		return $this->db->query("select tgl.bulan, i.id item_id,i.name item_name, ifnull(sum(a.jumlah),0) jumlah
			from
			(
				select 
				  c.counter bulan
				from r_counter c
				where c.counter between 1 and '" . $last_month[0]->last_month . "'
			) tgl
			join m_item i on 1
			left join 
			(
			  select a.item_id , a.trx_date, count(*) jumlah
			  from t_assemble a
			  where a.process_code = 'P2'
			    and year(a.trx_date) = '" . $data['year'] . "'
			  group by a.trx_date, a.item_id  
			) a on tgl.bulan = month(a.trx_date) and a.item_id = i.id
			group by tgl.bulan, i.name
			order by tgl.bulan, i.name")->getResult();
	}

	function get_daily($data)
	{
		return
			$this->db->query("select tgl.tanggal, tgl.counter, i.id item_id,i.name item_name, ifnull(sum(a.jumlah),0) jumlah
			from
			(
				select 
				  c.counter
				  , '" . $this->login_model->change_date('01-' . $data['date']) . "' + interval (c.counter -1) day tanggal	  
				from r_counter c
				where c.counter between 0 and datediff(last_day('" . $this->login_model->change_date('01-' . $data['date']) . "'), '" . $this->login_model->change_date('01-' . $data['date']) . "') + 1
			) tgl
			join m_item i on 1
			left join 
			(
			  select a.item_id , a.trx_date, count(*) jumlah
			  from t_assemble a
			  where a.process_code = 'P2'
			  group by a.trx_date, a.item_id  
			) a on tgl.tanggal = a.trx_date and i.id = a.item_id
			group by tgl.tanggal, i.name
			order by tgl.tanggal, i.name;")->getResult();
	}

	function get_rework()
	{
		return $this->db->query("select
		  item_name
		  , sum(if(rework_id is not null, 1,0)) total_rework
		  , sum(if(finish_id is not null, 1, 0)) repaired
		  , sum(if(rework_id is not null and finish_id is null, 1,0)) pending
		from  
		(
			select 
			  i.name item_name
			  , 1 sudah_rework
			  , r.id rework_id
			  , p.id finish_id
			  , min(p.trx_date) finish_date
			from m_item i 
			left join t_assemble r on r.item_id = i.id and r.process_code = 'R1'
			left join t_assemble p on r.item_id = p.item_id and p.trx_date >= r.trx_date and p.created_date >= r.created_date and p.process_code = 'P2'
			group by i.name, r.id
			union all
			select 
			  i.name item_name
			  , 0 sudah_rework
			  , concat(al.assemble_id,al.sn_main_unit,al.created_date) rework_id
			  , null finish_id
			  , null finish_date
			from m_item i 
			join t_assemble_last al on al.item_id = i.id
			where next_process_menu_code = 'R1'
		) r
		group by r.item_name")->getResult();
	}
}
