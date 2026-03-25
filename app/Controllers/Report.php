<?php

namespace App\Controllers;

use App\Models\Assembling_model;
use App\Models\Login_model;
use App\Models\Report_model;
use App\Libraries\Convert;

class Report extends BaseController
{
    protected $assembling_model;
    protected $login_model;
    protected $report_model;
    protected $convert;

    function __construct()
    {
        $this->login_model = new Login_model();
        $this->assembling_model = new Assembling_model();
        $this->report_model = new Report_model();
        $this->convert = new Convert();
    }

    function report_rprocess()
    {
        $data['menu_code'] = urlencode(base64_encode(base64_decode(urldecode($_GET['code']))));

        $data['start'] = (isset($_POST['filter_start']) ? $_POST['filter_start'] : date('d-m-Y', strtotime("-1 months")));
        $data['end'] = (isset($_POST['filter_end']) ? $_POST['filter_end'] : date('d-m-Y'));
        $start = $this->login_model->change_date($data['start']);
        $end = $this->login_model->change_date($data['end']);

        $data['data'] = $this->report_model->get_report_rprocess($start, $end);

        return $this->render('report/report_process', $data, array('datatables'));
    }

    function excel()
    {
        $start = $this->login_model->change_date($_GET['start']);
        $end = $this->login_model->change_date($_GET['end']);
        $data = $this->report_model->get_report_rprocess($start, $end);

        $xdata  = array();
        $xdata1 = array();
        $xdata2 = array();
        $xdata[1] = array(
            'A' => 'Report Process (per Item) ' . $_GET['start'] . ' until ' . $_GET['end'],
        );
        $xdata[3] = array(
            'A' => 'Item Name',
            'B' => 'Num of Assembling',
            'C' => 'Num of Callibration',
            'D' => 'Num of Electricity',
            'E' => 'Num of Tool Checking',
            'F' => 'Num of Finish Inspection',
            'G' => 'Num of Rework to Assembling',
            'H' => 'Num of Rework to QC Checking',
            'I' => 'Num of Rework Total',
        );

        foreach ($data['report1'] as $key => $value) {
            $xdata[$key + 4]['A'] = $value->item;
            $xdata[$key + 4]['B'] = $value->jumlah_asm;
            $xdata[$key + 4]['C'] = $value->jumlah_callib;
            $xdata[$key + 4]['D'] = $value->jumlah_elect;
            $xdata[$key + 4]['E'] = $value->jumlah_packing;
            $xdata[$key + 4]['F'] = $value->jumlah_finish;
            $xdata[$key + 4]['G'] = $value->jumlah_rework_to_assembling;
            $xdata[$key + 4]['H'] = $value->jumlah_rework_to_qc;
            $xdata[$key + 4]['I'] = $value->jumlah_rework_total;
        }

        $excel['per Item'] = $xdata;

        $xdata1[1] = array(
            'A' => 'Report Process (per Item per Date) ' . $_GET['start'] . ' until ' . $_GET['end'],
        );
        $xdata1[3] = array(
            'A' => 'Item Name',
            'B' => 'Transaction Date',
            'C' => 'Num of Assembling',
            'D' => 'Num of Callibration',
            'E' => 'Num of Electricity',
            'F' => 'Num of Tool Checking',
            'G' => 'Num of Finish Inspection',
            'H' => 'Num of Rework to Assembling',
            'I' => 'Num of Rework to QC Checking',
        );

        foreach ($data['report2'] as $key => $value) {
            $xdata1[$key + 4]['A'] = $value->item;
            $xdata1[$key + 4]['B'] = $value->trx_date;
            $xdata1[$key + 4]['C'] = $value->jumlah_asm;
            $xdata1[$key + 4]['D'] = $value->jumlah_callib;
            $xdata1[$key + 4]['E'] = $value->jumlah_elect;
            $xdata1[$key + 4]['F'] = $value->jumlah_packing;
            $xdata1[$key + 4]['G'] = $value->jumlah_finish;
            $xdata1[$key + 4]['H'] = $value->jumlah_rework_to_assembling;
            $xdata1[$key + 4]['I'] = $value->jumlah_rework_to_qc;
        }

        $excel['per Item per Date'] = $xdata1;

        $xdata2[1] = array(
            'A' => 'Report Process (Rework per Item per Date) ' . $_GET['start'] . ' until ' . $_GET['end'],
        );
        $xdata2[3] = array(
            'A' => 'Item Name',
            'B' => 'Transaction Date',
            'C' => 'Part Name',
            'D' => 'Transaction No.',
            'E' => 'Analisa',
            'F' => 'Tindakan',
            'G' => 'Origin Part',
            'H' => 'Replacement Part',
            'I' => 'Rework to',
        );

        foreach ($data['report3'] as $key => $value) {
            $xdata2[$key + 4]['A'] = $value->item_name;
            $xdata2[$key + 4]['B'] = $value->trx_date;
            $xdata2[$key + 4]['C'] = $value->part_name;
            $xdata2[$key + 4]['D'] = $value->trx_no;
            $xdata2[$key + 4]['E'] = $value->analisa;
            $xdata2[$key + 4]['F'] = $value->tindakan;
            $xdata2[$key + 4]['G'] = $value->part_asal;
            $xdata2[$key + 4]['H'] = $value->part_pengganti;
            $xdata2[$key + 4]['I'] = $value->kirim_ke;
        }

        $excel['Rework per Item per Date'] = $xdata1;

        $fname = 'Report Process ' . date('dmY Hi');
        $this->convert->to_excel_multi_sheets($fname, $excel);
    }

    function report_rsn()
    {
        $data['menu_code'] = urlencode(base64_encode(base64_decode(urldecode($_GET['code']))));
        $data['item_type'] =  $this->assembling_model->get_item_type();
        return $this->render('report/report_sn', $data, array('datatables'));
    }

    function search_sn()
    {
        if (isset($_POST) && !empty($_POST)) {
            echo json_encode($this->report_model->search_sn($_POST));
        }
    }

    function pdf()
    {
        if ($_GET['sn'] && $_GET['sn'] != '') {
            $last_process = $this->report_model->get_last_process_sn($_GET['sn'], $_GET['date']);
            foreach ($last_process as $row) {
                $arr_id[] = array('id' => $row->id, 'code' => $row->pcode, 'name' => $row->pname);
            }

            // $this->load->model('assembling_model');
            foreach ($arr_id as $value) {
                $dt = $this->login_model->get_data_view($value['id']);

                $process = $this->assembling_model->get_process(array('item_id' => $dt['header'][0]->item_id, 'code' => 'A1'));
                foreach ($process as $row) {
                    if ($dt['header'][0]->process_code == 'A1') {
                        $data['data'][$value['id']]['process'][$row->pcode]['process_code'] = $row->pcode;
                        $data['data'][$value['id']]['process'][$row->pcode]['process_name'] = $row->pname;
                        $data['data'][$value['id']]['process'][$row->pcode]['det'] = array();
                    }
                }
                foreach ($dt['process'] as $row) {
                    $data['data'][$value['id']]['code'] = $value['code'];
                    $data['data'][$value['id']]['name'] = $value['name'];
                    if ($value['code'] == 'A1') {
                        $data['data'][$value['id']]['process'][$row->process_code]['det'][] = $row;
                    } else {
                        $data['data'][$value['id']]['process'][$row->id] = (object)array_merge((array)$row, ['det' => []]);
                    }
                }

                foreach ($dt['process_det'] as $row) {
                    if (isset($data['data'][$value['id']]['process'][$row->assemble_process_id])) {
                        $process_item = $data['data'][$value['id']]['process'][$row->assemble_process_id];
                        if (is_array($process_item)) {
                            $data['data'][$value['id']]['process'][$row->assemble_process_id]['det'][] = $row;
                        } elseif (is_object($process_item)) {
                            /** @var object $process_item */
                            $process_item->det[] = $row;
                        }
                    }
                }
                $data['data'][$value['id']]['header'] = $dt['header'];
            }
            $html = view('report/pdf_sn', $data);
            $fname = 'Detail ' . $_GET['sn'] . ' ' . date('dmY Hi');
            $this->convert->to_pdf($fname, $html);
        }
    }

    function view_rsn()
    {
        if (isset($_GET['sn'])) {
            $data['data'] = $arr_id = array();
            $data['menu_code'] = $_GET['code'];
            $data['history'] = $this->report_model->get_history_sn($_GET['sn']);
            $last_process = $this->report_model->get_last_process_sn($_GET['sn'], $_GET['date']);
            foreach ($last_process as $row) {
                $arr_id[] = array('id' => $row->id, 'code' => $row->pcode, 'name' => $row->pname);
            }

            foreach ($arr_id as $value) {
                $dt = $this->login_model->get_data_view($value['id']);

                $process = $this->assembling_model->get_process(array('item_id' => $dt['header'][0]->item_id, 'code' => 'A1'));
                foreach ($process as $row) {
                    if ($dt['header'][0]->process_code == 'A1') {
                        $data['data'][$value['id']]['process'][$row->pcode]['process_code'] = $row->pcode;
                        $data['data'][$value['id']]['process'][$row->pcode]['process_name'] = $row->pname;
                        $data['data'][$value['id']]['process'][$row->pcode]['det'] = array();
                    }
                }
                foreach ($dt['process'] as $row) {
                    $data['data'][$value['id']]['code'] = $value['code'];
                    $data['data'][$value['id']]['name'] = $value['name'];
                    if ($value['code'] == 'A1') {
                        $data['data'][$value['id']]['process'][$row->process_code]['det'][] = $row;
                    } else {
                        $data['data'][$value['id']]['process'][$row->id] = (object)array_merge((array)$row, ['det' => []]);
                    }
                }

                foreach ($dt['process_det'] as $row) {
                    if (isset($data['data'][$value['id']]['process'][$row->assemble_process_id])) {
                        $process_item = $data['data'][$value['id']]['process'][$row->assemble_process_id];
                        if (is_array($process_item)) {
                            $data['data'][$value['id']]['process'][$row->assemble_process_id]['det'][] = $row;
                        } elseif (is_object($process_item)) {
                            /** @var object $process_item */
                            $process_item->det[] = $row;
                        }
                    }
                }
                $data['data'][$value['id']]['header'] = $dt['header'];
            }
            return $this->render('report/view_sn', $data, array('datatables'));
        }
    }

    function pdf_inspection()
    {
        if (isset($_POST) && !empty($_POST)) {
            $post = array('date' => $_POST['filter_start'], 'item_id' => $_POST['item_id']);
            $sn = $this->report_model->search_sn($post);
            $arr_sn = $arr_id = array();
            foreach ($sn as $row) {
                $arr_sn[] = $row->sn_main_unit;
            }

            $last_process = $this->report_model->get_last_process_sn_inspection($arr_sn, $_POST['filter_start']);
            foreach ($last_process as $row) {
                $arr_id[] = $row->id;
            }
            $data['arr_sn'] = $arr_sn;
            $data['data'] = $this->report_model->get_data_view_inspection($arr_id);
            $html = view('report/pdf_inspection', $data);
            $fname = 'Inspection Report ' . (isset($sn[0]->item_name) ? $sn[0]->item_name : '') . ' per ' . $_POST['filter_start'] . '_' . date('dmY Hi');
            $this->convert->to_pdf($fname, $html);
        }
    }

    function pdf_rework($id)
    {
        if ($id != '') {
            $dt = $this->login_model->get_data_view($id);
            foreach ($dt['process'] as $row) {
                $data['process'][$row->id] = (object)array_merge((array)$row, ['det' => []]);
            }

            foreach ($dt['process_det'] as $row) {
                if (isset($data['process'][$row->assemble_process_id])) {
                    $data['process'][$row->assemble_process_id]->det[] = $row;
                }
            }
            $data['header'] = $dt['header'];
            $html = view('report/pdf_rework', $data);
            $fname = 'Rework ' . $data['header'][0]->sn_main_unit . '_' . date('dmY Hi');
            $this->convert->to_pdf($fname, $html);
        }
    }
}
