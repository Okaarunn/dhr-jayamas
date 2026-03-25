<?php

namespace App\Controllers;

use App\Models\Assembling_model;
use App\Models\Login_model;


class Assembling extends BaseController
{

    protected $assembling_model;
    protected $login_model;

    function __construct()
    {



        $this->assembling_model = new Assembling_model();
        $this->login_model = new Login_model();
    }

    function data_assembling()
    {
        $uri = $this->request->getUri();
        $segment1 = $uri->getSegment(1);
        $segment2 = $uri->getSegment(2);

        if ($this->login_model->check_menu($this->user->role, strtolower($segment1 . '/' . $segment2))) {
            $data['menu_code'] = urlencode(base64_encode(base64_decode(urldecode($_GET['code']))));

            $data['start'] = (isset($_POST['filter_start']) ? $_POST['filter_start'] : date('d-m-Y', strtotime("-1 months")));
            $data['end'] = (isset($_POST['filter_end']) ? $_POST['filter_end'] : date('d-m-Y'));
            $start = $this->login_model->change_date($data['start']);
            $end = $this->login_model->change_date($data['end']);

            $data['data'] = $this->assembling_model->get_data_assembling(base64_decode(urldecode($_GET['code'])), $start, $end);
            $data['data1'] = $this->login_model->get_data_pending(base64_decode(urldecode($_GET['code'])), $start, $end);
            $data['item_type'] = $this->assembling_model->get_item_type();
            return $this->render('assembling/data_assembling', $data, array('datatables', 'wizard'));
        } else {
            $this->display_error("Invalid Page. You don't have access to this menu.");
        }
    }

    function input_assembling($id = '')
    {
        $uri = $this->request->getUri();
        $segment1 = $uri->getSegment(1);
        $segment2 = $uri->getSegment(2);

        if ($this->login_model->check_menu($this->user->role, strtolower($segment1 . '/' . $segment2))) {
            if ($id == '') {
                if (isset($_POST) && !empty($_POST)) {
                    $data['process'] = array();
                    $data['count_process'] = 0;
                    $data['is_rework'] = 0;
                    $data['sn_main_unit'] = '';
                    $_POST['code'] = $data['menu_code'] = base64_decode(urldecode($_GET['code']));

                    $data['data_item'] = $this->assembling_model->get_det_item($_POST);

                    $process = $this->assembling_model->get_process($_POST);
                    foreach ($process as $row) {
                        $data['process'][$row->pcode]['code'] = $row->pcode;
                        $data['process'][$row->pcode]['name'] = $row->pname;
                        $data['process'][$row->pcode]['subprocess'] = array();
                    }
                    foreach ($process as $row) {
                        if ($row->id != '') {
                            $data['process'][$row->pcode]['subprocess'][$row->sub_process_code] = $row;
                        }
                    }
                    $data['item_id'] = $_POST['item_id'];
                    $data['count_process'] = (empty($data['process']) ? 0 : count($data['process']));
                    $data['assemble_id'] = $this->login_model->generate_uuid();
                    return $this->render('assembling/form_assembling', $data, array('wizard'));
                } else {
                    return redirect('assembling/data_assembling?code=' . $_GET['code']);
                }
            } else {
                if ($this->cek_valid_process($id, base64_decode(urldecode($_GET['code']))) || $this->assembling_model->cek_sn_kosong($id)) {
                    $data['is_rework'] = (isset($_GET['ir']) ? $_GET['ir'] : 0);
                    $data['process'] = array();
                    $data['count_process'] = 0;
                    $_POST['code'] = $data['menu_code'] = base64_decode(urldecode($_GET['code']));
                    if ($data['is_rework'] == '0') {
                        $data['assemble_id'] = $id;
                        $data['dt_ass'] = $this->assembling_model->get_det_by_assemble_id($id);
                        $data['sn_main_unit'] = $data['dt_ass']['header'][0]->item_id;
                    } else {
                        $sn_old = $this->assembling_model->get_det_by_assemble_id($id)['header'][0]->sn_main_unit;
                        $data['dt_ass'] = $this->assembling_model->get_det_by_sn_main_unit($sn_old);
                        if ($data['dt_ass']['header'][0]->next_process_code == 'A101') {
                            $data['assemble_id'] = $this->login_model->generate_uuid();
                        } else {
                            $last_assemble_id = $this->assembling_model->get_last_assemble_id($sn_old);
                            $data['assemble_id'] = $last_assemble_id[0]->id;
                        }
                        $data['sn_main_unit'] = $sn_old;
                    }

                    $_POST['item_id'] = $data['item_id'] = $data['dt_ass']['header'][0]->item_id;

                    $data['data_item'] = $this->assembling_model->get_det_item($_POST);
                    $process = $this->assembling_model->get_process($_POST);

                    foreach ($process as $row) {
                        $data['process'][$row->pcode]['code'] = $row->pcode;
                        $data['process'][$row->pcode]['name'] = $row->pname;
                        $data['process'][$row->pcode]['subprocess'] = array();
                    }
                    foreach ($process as $row) {
                        if ($row->id != '') {
                            $data['process'][$row->pcode]['subprocess'][$row->sub_process_code] = $row;
                        }
                    }
                    $data['selectedStep'] = 0;
                    $no = 0;
                    foreach ($data['process'] as $key1 => $row1) {
                        if ($data['dt_ass']['header'][0]->next_process_code == $key1) {
                            $data['selectedStep'] = $no;
                        }
                        $no++;
                    }
                    $data['count_process'] = (empty($data['process']) ? 0 : count($data['process']));
                    return $this->render('assembling/form_assembling', $data, array('wizard'));
                } else {
                    return $this->display_error("Invalid Page. You don't have access to this menu.");
                }
            }
        } else {
            $this->display_error("Invalid Page. You don't have access to this menu.");
        }
    }

    function get_item()
    {
        if (isset($_POST)) {
            echo json_encode($this->assembling_model->get_item($_POST));
        }
    }

    function save_step()
    {
        if (isset($_POST) && !empty($_POST) && $_POST['code'] != '') {
            echo json_encode($this->assembling_model->save_step($_POST));
        }
    }

    function cek_sn()
    {
        if (isset($_POST)) {
            echo json_encode($this->assembling_model->cek_sn($_POST));
        }
    }

    function view_assembling($id)
    {
        $uri = $this->request->getUri();
        $segment1 = $uri->getSegment(1);
        $segment2 = $uri->getSegment(2);

        if ($this->login_model->check_menu($this->user->role, strtolower($segment1 . '/' . $segment2))) {
            if ($id != '') {
                $dt = $this->login_model->get_data_view($id);

                $process = $this->assembling_model->get_process(array('item_id' => $dt['header'][0]->item_id, 'code' => base64_decode(urldecode($_GET['code']))));
                foreach ($process as $row) {
                    $data['process'][$row->pcode]['process_code'] = $row->pcode;
                    $data['process'][$row->pcode]['process_name'] = $row->pname;
                    $data['process'][$row->pcode]['det'] = array();
                }

                foreach ($dt['process'] as $row) {
                    $data['process'][$row->process_code]['det'][] = $row;
                }
                $data['header'] = $dt['header'];
                $data['flag'] = 'view';
                $data['id'] = $id;
                $data['menu_code'] = $_GET['code'];
                return $this->render('assembling/view_assembling', $data);
            }
        } else {
            return $this->display_error("Invalid Page. You don't have access to this menu.");
        }
    }

    function cek_process()
    {
        if (isset($_POST)) {
            echo json_encode($this->assembling_model->cek_process($_POST));
        }
    }
}
