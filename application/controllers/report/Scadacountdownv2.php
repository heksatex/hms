<?php

defined('BASEPATH') OR exit('No Direct Script Acces Allowed');
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Scadacountdown
 *
 * @author RONI
 */
require_once APPPATH . '/third_party/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;


class Scadacountdownv2 extends MY_Controller {
    //put your code here
    public function __construct() {
        parent::__construct();
        $this->is_loggedin();
        $this->load->model("_module"); //load modul global
        $this->load->model("m_global");
        $this->load->driver('cache', array('adapter' => 'file'));
    }
    protected $state = [
        '1' => [
            "status" => "Running",
            "warna" => "#198754"
        ],
        '2' => [
            "status" => "No Response",
            "warna" => "#dc3545"
        ],
        '3' => [
            "status" => "Ganti Lembar",
            "warna" => "#1B13F5"
        ],
        '4' => [
            "status" => "Putus / Problem",
            "warna" => "#B29E1E"
        ],
        '5' => [
            "status" => "Bongkar Pasang",
            "warna" => "#484858"
        ],
        '6' => [
            "status" => "Nyucuk",
            "warna" => "#B27272"
        ]
    ];
    
    public function index($dept = "TRI") {
        $ip = $_SERVER['REMOTE_ADDR']; // Mengambil IP pengunjung
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            $data["ip_socket"] = "http://157.20.244.218:8889";
        } else {
            $data["ip_socket"] = "ws://10.10.0.17:8889";
        }
        $data["state"] = $this->state;
        $data["dept"] = $dept;
        $model = new $this->m_global;
        $data["departmen"] = $model->setTables("departemen")->setWheres(["kode" => $dept])->getDetail();
        $data["msn"] = $model->setTables("mesin")->setWheres(["status_aktif" => "t", "dept_id" => $dept, "devid_esp >" => 0])->setOrder(["row_order"])->getData();
        $this->load->view("report/v_scada_countdown_timer_v2", $data);
    }
}
