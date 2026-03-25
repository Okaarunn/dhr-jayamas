<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

// import login model
use App\Models\Login_model;


/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    protected $session;
    protected $user;
    protected $menu;
    protected $token;
    protected $data = [];

    protected $login_model;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        // $this->helpers = ['form', 'url'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        $this->session = service('session');
        $this->login_model = new Login_model();

        date_default_timezone_set('Asia/Jakarta');

        if ($this->session->get('auth_login')) {

            $this->user  = $this->session->get('auth_login');
            $this->menu  = $this->session->get('menu');
            $this->token = $this->session->get('token');

            $this->data['bulan_indo'] = [
                'January' => 'Januari',
                'February' => 'Februari',
                'March' => 'Maret',
                'April' => 'April',
                'May' => 'Mei',
                'June' => 'Juni',
                'July' => 'Juli',
                'August' => 'Agustus',
                'September' => 'September',
                'October' => 'Oktober',
                'November' => 'November',
                'December' => 'Desember'
            ];

            $this->data['bulan_indo_code'] = [
                'January' => 'Jan',
                'February' => 'Feb',
                'March' => 'Mar',
                'April' => 'Apr',
                'May' => 'May',
                'June' => 'Jun',
                'July' => 'Jul',
                'August' => 'Aug',
                'September' => 'Sep',
                'October' => 'Oct',
                'November' => 'Nov',
                'December' => 'Des'
            ];

            $cek_token = $this->login_model->cek_token($this->user->id, $this->token);

            if (empty($cek_token)) {
                redirect()->to('/login/logout')->send();
                exit;
            }
        } else {
            redirect()->to('/login/logout')->send();
            exit;
        }
    }

    protected function render($view, $dataBody = [], $plugins = [], $isPage = true)
    {

        if ($isPage) {

            $data['plugins'] = $plugins;
            $data['company_name'] = 'PT. JAYAMAS MEDICA INDUSTRI';
            $data['user'] = $this->user;

            $menu = $this->menu;
            $data['menu'] = [];

            if (!empty($menu)) {
                foreach ($menu as $row) {

                    if ($row->parent_code == '') {

                        $data['menu'][$row->code]['name'] = $row->name;
                        $data['menu'][$row->code]['code'] = $row->code;
                        $data['menu'][$row->code]['url']  = $row->url;
                        $data['menu'][$row->code]['submenu'] = [];
                    } else {

                        $data['menu'][$row->parent_code]['submenu'][] = $row;
                    }
                }
            }

            $data['encrypt_code'] =
                $this->request->getGet('code')
                ? urldecode(base64_decode($this->request->getGet('code')))
                : $this->request->getUri()->getSegment(1);

            $data['body'] = view($view, $dataBody);

            $convert = $this->login_model->get_convert();

            $data['convert'] = [];

            foreach ($convert as $row) {
                $data['convert']['type_' . $row->type][$row->code] = $row->convert_code;
            }

            // set header anti cache
            $this->response->setHeader("Cache-Control", "no-store, no-cache, must-revalidate");
            $this->response->setHeader("Pragma", "no-cache");

            return view('skeleton', $data);
        }
    }

    protected function change_format_datetime($raw_datetime)
    {

        $datetime = explode(' ', $raw_datetime);

        $date = str_replace('/', '-', $datetime[0]);

        $new_date = date('j F Y', strtotime($date));

        $exp_date = explode(' ', $new_date);

        return $exp_date[0] . ' ' .
            $this->data['bulan_indo_code'][$exp_date[1]] . ' ' .
            $exp_date[2] . ' ' .
            $datetime[1];
    }

    protected function change_format_date($raw_date)
    {

        $date = str_replace('/', '-', $raw_date);

        $new_date = date('j F Y', strtotime($date));

        $exp_date = explode(' ', $new_date);

        return $exp_date[0] . ' ' .
            $this->data['bulan_indo_code'][$exp_date[1]] . ' ' .
            $exp_date[2];
    }

    protected function change_date_sql($raw_date)
    {
        $date = str_replace('/', '-', $raw_date);

        return date('Y-m-d', strtotime($date));
    }

    protected function get_menu_code()
    {

        $string = $this->request->getUri()->getPath();

        $menu_code = $this->login_model->get_menu_code($string);

        $process = $this->login_model->get_process($menu_code[0]->code);

        return [
            'url' => $string,
            'code' => $menu_code[0]->code,
            'process' => $process
        ];
    }

    protected function cek_valid_process($id, $code)
    {

        $ret = $this->login_model->cek_valid_process($id, $code);

        return !empty($ret);
    }

    protected function display_error($text)
    {
        return $this->render('invalid_page', ['text' => $text]);
    }
}
