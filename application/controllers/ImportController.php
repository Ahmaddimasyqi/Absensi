<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ImportController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library(array('excel', 'session'));
    }

    public function index()
    {
        $this->load->model('ImportModel');
        $data = array(
            'list_data'    => $this->ImportModel->getData()
        );
        $this->load->view('import_excel.php',
         $data);
    }

    public function import_excel()
    {
        if (isset($_FILES["fileExcel"]["name"])) {
            $path = $_FILES["fileExcel"]["tmp_name"];
            $object = PHPExcel_IOFactory::load($path);
            foreach ($object->getWorksheetIterator() as $worksheet) {
                $highestRow = $worksheet->getHighestRow();
                $highestColumn = $worksheet->getHighestColumn();
                for ($row = 2; $row <= $highestRow; $row++) {
                    $nama = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                    $jurusan = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
                    $angkatan = $worksheet->getCellByColumnAndRow(3, $row)->getValue();
                    $tanggal = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
                    $temp_data[] = array(
                        'nama'    => $nama,
                        'jurusan'    => $jurusan,
                        'angkatan'    => $angkatan,
                        'tanggal'    => $tanggal
                    );
                }
            }
            $this->load->model('ImportModel');
            $insert = $this->ImportModel->insert($temp_data);
            if ($insert) {
                $this->session->set_flashdata('status', '<span class="glyphicon glyphicon-ok"></span> Data Berhasil di Import ke Database');
                // redirect($_SERVER['HTTP_REFERER']);
                redirect('/index');
            } else {
                $this->session->set_flashdata('status', '<span class="glyphicon glyphicon-remove"></span> Terjadi Kesalahan');
                // redirect($_SERVER['HTTP_REFERER']);
            }
        } else {
            echo "Tidak ada file yang masuk";
        }
    }


    public function ekport_excel()
    {


        $tbl_data2 = $this->db->query("SELECT * FROM tbl_data2 ")->result();
        // require(APPPATH . 'PHPExcel-1.8/Classes/PHPExcel.php');
        // require(APPPATH . 'PHPExcel-1.8/Classes/PHPExcel/Writer/Excel2007.php');

        $object = new PHPExcel();

        $object->getProperties()->setCreator("Muhamad Sholikhudin");
        $object->getProperties()->setLastModifiedBy("Muhamad Sholikhudin");
        $object->getProperties()->setTitle("Muhamad Sholikhudin");


        $object->setActiveSheetIndex(0);

        $object->getActiveSheet()->setCellValue('A1', 'NO');
        $object->getActiveSheet()->setCellValue('C1', 'NO Akun');
        $object->getActiveSheet()->setCellValue('B1', 'Nama Akun');
        $object->getActiveSheet()->setCellValue('B1', 'Tanggal');

        $baris = 2;
        $no = 1;
        foreach ($tbl_data2 as $ak) :

            $object->getActiveSheet()->setCellValue('A' . $baris, $no++);
            $object->getActiveSheet()->setCellValue('C' . $baris, $ak->nama);
            $object->getActiveSheet()->setCellValue('B' . $baris, $ak->jurusan);
            $object->getActiveSheet()->setCellValue('D' . $baris, $ak->angkatan);
            $object->getActiveSheet()->setCellValue('D' . $baris, $ak->tanggal);
            $baris++;
        endforeach;

        $filename = "Data tbl_data2." . "xlsx";

        $object->getActiveSheet()->setTitle("Data Akuun");

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = PHPExcel_IOFactory::createwriter($object, 'Excel2007');
        $writer->save('php://output');
        exit;
    }
}
