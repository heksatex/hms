<?php

defined('BASEPATH') or exit('No Direct Script Acces Allowed');
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Kinerjamesin
 *
 * @author RONI
 */
require_once APPPATH . '/third_party/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class Kinerjamesin extends MY_Controller {

    //put your code here
     protected $dept_lokasi =[
        "TRD"=>"Tricot 1",
        "TRB"=>"Tricot 2"
    ];
     
    public function __construct() {
        parent:: __construct();
        $this->is_loggedin();
        $this->load->model("m_global");
        $this->load->model('_module');
    }

    public function index($id_depth = "KNM", $depth = "WRD") {
        $model = new $this->m_global;
        $data['id_dept'] = $id_depth;
        $data["lokasi"] = $_GET["lokasi"] ?? "";
        $data['dept'] = $depth;
        $data["dept_lokasi"] = $this->dept_lokasi;
        $model->setTables("mesin")->setWheres(["dept_id" => $depth, 'devid_esp > ' => 0])->setSelects(["nama_mesin", "devid_esp"]);
        if($data["lokasi"]!=="") {
            $model->setWheres(["dept_lokasi" => $data["lokasi"]]);
        }
        $data["mesin"] = $model->getData();
        $this->load->view('report/v_kinerja_mesin_' . strtolower($depth), $data);
    }

    public function get_grafiks($depth = "WRD") {
        try {

            $mesin = $this->input->post("mesin");
            $tanggal = $this->input->post("tanggal");
              $lokasi = $this->input->post("lokasi") ?? "";
            $tanggals = explode(" - ", $tanggal);
            $select = ["COUNT(IF(state = '1', 1, NULL)) as running",
                "COUNT(IF(state = '2', 1, NULL)) as noresp",
                "COUNT(IF(state = '3', 1, NULL)) as benang",
                "COUNT(IF(state = '4', 1, NULL)) as problem",
                "COUNT(IF(state = '5', 1, NULL)) as noorder",
                "COUNT(IF(state <> '5', 1, NULL)) as downtime"];
            if (strtolower($depth) === 'tri') {
                $select[] = "COUNT(IF(state = '6', 1, NULL)) as nyucuk";
            }
            $model = new $this->m_global;
            $totalMesinQuery = $model->setTables("mesin mst")
                            ->setJoins("log_mesin log", "mst.devid_esp=log.devid")
                            ->setWheres(["status_aktif" => "t", "date(timelog) >=" => $tanggals[0], "date(timelog) <=" => $tanggals[1], "dept_id" => $depth])
                            ->setSelects(['count(DISTINCT  log.devid) as total_mesin'])->setGroups(["date(timelog)"])->getQuery();
            $totalMesin = $model->setTables("({$totalMesinQuery}) as subs")->setSelects(["SUM(total_mesin) AS totalmesin"])->getDetail();
            $model->setTables("mesin mst")
                    ->setJoins("log_mesin log", "mst.devid_esp=log.devid")->setWheres(["status_aktif" => "t"])
//                ->setSelects(["DATE(DATE_SUB(timelog, INTERVAL 7 HOUR)) AS tanggal_kerja"])
                    ->setSelects([
                        'CASE 
        WHEN TIME(timelog) > "07:00:00" AND TIME(timelog) <= "15:00:00" THEN "pagi"
        WHEN TIME(timelog) > "15:00:00" AND TIME(timelog) <= "23:00:00" THEN "siang"
        ELSE "malam"
    END AS shift_range'
                    ])
                    ->setSelects([
                        "COUNT(*) AS total_log,count(DISTINCT  log.devid) as total_mesin",
                    ])->setSelects($select)
                    ->setWheres([
                        "DATE(DATE_SUB(timelog, INTERVAL 7 HOUR)) >=" => $tanggals[0],
                        "DATE(DATE_SUB(timelog, INTERVAL 7 HOUR)) <=" => $tanggals[1],
                        "dept_id" => $depth
                    ])
                    ->setGroups(["shift_range"]);
            if (!empty($mesin)) {
                $model->setWheres(["devid" => $mesin]);
            }
            if(!$lokasi !== "") {
                 $model->setWheres(["dept_lokasi" => $lokasi]);
            }
            $this->output->set_status_header(200)
                    ->set_content_type('application/json', 'utf-8')
                    ->set_output(json_encode(array('message' => 'Berhasil', 'icon' => 'fa fa-check', 'type' => 'success', 'data' => $model->getData(), 'total_mesin' => $totalMesin->totalmesin ?? 0)));
        } catch (Exception $ex) {
            $this->output->set_status_header($ex->getCode() ?? 500)
                    ->set_content_type('application/json', 'utf-8')
                    ->set_output(json_encode(array('message' => $ex->getMessage(), 'icon' => 'fa fa-warning', 'type' => 'danger')));
        }
    }

    public function export() {
        try {
            $tanggal = $this->input->post("tanggal");
            $imageData = $this->input->post("img");
            $tbl = $this->input->post("tbl");
            $dept = $this->input->post("dept");

            if (preg_match('/^data:image\/(\w+);base64,/', $imageData)) {
                $imageData = substr($imageData, strpos($imageData, ',') + 1);
            }

            $imageData = base64_decode($imageData);
            if ($imageData === false) {
                throw new Exception('Invalid Base64 string provided.');
            }

            $imageResource = imagecreatefromstring($imageData);
            if (!$imageResource) {
                throw new Exception('Failed to create image resource from data.');
            }

            // 5. Initialize the Spreadsheet object
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

// 6. Instantiate and configure the MemoryDrawing object
            $drawing = new MemoryDrawing();
            $drawing->setImageResource($imageResource);
            $drawing->setRenderingFunction(MemoryDrawing::RENDERING_PNG);
            $drawing->setMimeType(MemoryDrawing::MIMETYPE_DEFAULT);
            $drawing->setHeight(200); // Set your desired display height in pixels

            $drawing->setCoordinates('B2');
            $drawing->setWorksheet($sheet);

            $row = 13;
            $sheet->setCellValue("A{$row}", 'Shift Name');
            $sheet->setCellValue("B{$row}", 'Running (Hrs)');
            $sheet->setCellValue("C{$row}", 'No Response (Hrs)');
            $sheet->setCellValue("D{$row}", 'Ganti Lembar (Hrs)');
            $sheet->setCellValue("E{$row}", 'Putus/Problem (Hrs)');
            $sheet->setCellValue("F{$row}", 'Bonkar Pasang (Hrs)');
            $sheet->setCellValue("G{$row}", 'Total Capacity');
            $sheet->setCellValue("H{$row}", 'Prod. Efficiency');
            if (strtolower($dept) === 'tri') {
                $sheet->setCellValue("A{$row}", 'Shift Name');
            $sheet->setCellValue("B{$row}", 'Running (Hrs)');
            $sheet->setCellValue("C{$row}", 'No Response (Hrs)');
            $sheet->setCellValue("D{$row}", 'Ganti Benang (Hrs)');
            $sheet->setCellValue("E{$row}", 'Putus/Problem (Hrs)');
            $sheet->setCellValue("F{$row}", 'Nyucuk (Hrs)');
            $sheet->setCellValue("G{$row}", 'No Order (Hrs)');
            $sheet->setCellValue("H{$row}", 'Total Capacity');
            $sheet->setCellValue("I{$row}", 'Prod. Efficiency');
            }

            foreach ($tbl as $key => $value) {
                $row++;
                if (strtolower($dept) === 'tri') {
                 $sheet->setCellValue("A{$row}", $key);
                $sheet->setCellValue("B{$row}", $value["running"]);
                $sheet->setCellValue("C{$row}", $value["noresp"]);
                $sheet->setCellValue("D{$row}", $value["benang"]);
                $sheet->setCellValue("E{$row}", $value["problem"]);
                $sheet->setCellValue("F{$row}", $value["nyucuk"]);
                $sheet->setCellValue("G{$row}", $value["noorder"]);
                $sheet->setCellValue("H{$row}", $value["total"]);
                $sheet->setCellValue("I{$row}", round($value["efficiency"], 2) . " %");
                }
                else {
                $sheet->setCellValue("A{$row}", $key);
                $sheet->setCellValue("B{$row}", $value["running"]);
                $sheet->setCellValue("C{$row}", $value["noresp"]);
                $sheet->setCellValue("D{$row}", $value["benang"]);
                $sheet->setCellValue("E{$row}", $value["problem"]);
                $sheet->setCellValue("F{$row}", $value["noorder"]);
                $sheet->setCellValue("G{$row}", $value["total"]);
                $sheet->setCellValue("H{$row}", round($value["efficiency"], 2) . " %"); 
                }
                
            }

            $sheet->getStyle("B14:B{$row}")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
            $sheet->getStyle("C14:C{$row}")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
            $sheet->getStyle("D14:D{$row}")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
            $sheet->getStyle("E14:E{$row}")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
            $sheet->getStyle("F14:G{$row}")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
            $sheet->getStyle("G14:G{$row}")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
            $sheet->getStyle("H14:H{$row}")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
            $sheet->getStyle("I14:I{$row}")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);

            $filename = "report kinerja {$tanggal}";
            $url = "dist/storages/report/kinerjamesin";
            if (!is_dir(FCPATH . $url)) {
                mkdir(FCPATH . $url, 0775, TRUE);
            }
            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save(FCPATH . $url . '/' . $filename . '.xlsx');
            $this->output->set_status_header(200)
                    ->set_content_type('application/json', 'utf-8')
                    ->set_output(json_encode(array('message' => 'Berhasil Export', 'icon' => 'fa fa-check', 'text_name' => $filename,
                        'type' => 'success', "data" => base_url($url . '/' . $filename . '.xlsx'))));
        } catch (Exception $ex) {
            
        }
    }

    protected function con_min_days($mins) {

        $hours = str_pad(floor($mins / 60), 2, "0", STR_PAD_LEFT);
        $mins = str_pad($mins % 60, 2, "0", STR_PAD_LEFT);

        if ((int) $hours === 0) {
            return "{$mins} Min";
        }
        return "{$hours} Hours, {$mins} Min";
    }
}
