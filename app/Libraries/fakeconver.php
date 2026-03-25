<?php

namespace App\Libraries;

class Convert
{
    function to_pdf(
        $filename,
        $html,
        $header = '',
        $footer = '',
        $format = 'A4',
        $default_font_size = 12,
        $default_font = 'Helvetica',
        $margin_left = 15,
        $margin_right = 15,
        $margin_top = 27,
        $margin_bottom = 16,
        $margin_header = 9,
        $margin_footer = 9,
        $orientation = 'P'
    ) {

        include_once APPPATH . 'ThirdParty/mpdf/mpdf.php';

        $filename = (substr($filename, -4) != '.pdf' ? $filename . '.pdf' : $filename);

        if (!file_exists($filename)) {
            ini_set('memory_limit', '400M');

            $pdf = new \mPDF(
                'en',
                $format,
                $default_font_size,
                $default_font,
                $margin_left,
                $margin_right,
                $margin_top,
                $margin_bottom,
                $margin_header,
                $margin_footer,
                $orientation
            );

            if (substr($header, 0, 4) == 'html') {
                $pdf->SetHTMLHeader(substr($header, 4), '', true);
            } else {
                $pdf->SetHeader($header);
            }

            if (substr($footer, 0, 4) == 'html') {
                $pdf->SetHTMLFooter(substr($footer, 4), '', true);
            } else {
                $pdf->SetFooter($footer);
            }

            $pdf->WriteHTML($html);
            $pdf->Output($filename, 'D');
        }
    }

    function init_excel()
    {
        include APPPATH . "ThirdParty/PHPExcel.php";
        include APPPATH . "ThirdParty/PHPExcel/IOFactory.php";
    }

    function to_excel_multi_sheets($filename, $datas = array(), $freezePane = '')
    {
        $this->init_excel();

        $filename = (substr($filename, -5) != '.xlsx' ? $filename . '.xlsx' : $filename);

        $objPHPExcel = new \PHPExcel();

        $sheet_no = 0;

        foreach ($datas as $sheet_name => $data) {

            $objPHPExcel->createSheet($sheet_no);
            $objPHPExcel->setActiveSheetIndex($sheet_no);
            $objPHPExcel->getActiveSheet()->setTitle($sheet_name);

            foreach ($data as $row => $dataRow) {
                foreach ($dataRow as $col => $cell) {
                    $objPHPExcel->getActiveSheet()->SetCellValue($col . $row, $cell);
                }
            }

            if ($freezePane != '') {
                $objPHPExcel->getActiveSheet()->freezePane($freezePane);
            }

            $sheet_no++;
        }

        $objPHPExcel->setActiveSheetIndex(0);

        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');

        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Content-Type: application/vnd.ms-excel');

        $objWriter->save('php://output');
    }
}
