<?php

namespace App\Libraries;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Mpdf\Mpdf;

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
        $filename = (substr($filename, -4) != '.pdf' ? $filename . '.pdf' : $filename);

        ini_set('memory_limit', '400M');

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => $format,
            'default_font_size' => $default_font_size,
            'default_font' => $default_font,
            'margin_left' => $margin_left,
            'margin_right' => $margin_right,
            'margin_top' => $margin_top,
            'margin_bottom' => $margin_bottom,
            'margin_header' => $margin_header,
            'margin_footer' => $margin_footer,
            'orientation' => $orientation
        ]);

        if (substr($header, 0, 4) == 'html') {
            $mpdf->SetHTMLHeader(substr($header, 4));
        } else if ($header != '') {
            $mpdf->SetHeader($header);
        }

        if (substr($footer, 0, 4) == 'html') {
            $mpdf->SetHTMLFooter(substr($footer, 4));
        } else if ($footer != '') {
            $mpdf->SetFooter($footer);
        }

        $mpdf->WriteHTML($html);
        $mpdf->Output($filename, 'D');
    }

    function to_excel_multi_sheets($filename, $datas = array(), $freezePane = '')
    {
        $filename = (substr($filename, -5) != '.xlsx' ? $filename . '.xlsx' : $filename);

        $spreadsheet = new Spreadsheet();
        $sheet_no = 0;

        foreach ($datas as $sheet_name => $data) {
            if ($sheet_no == 0) {
                $sheet = $spreadsheet->getActiveSheet();
            } else {
                $sheet = $spreadsheet->createSheet($sheet_no);
            }
            
            $sheet->setTitle($sheet_name);

            foreach ($data as $row => $dataRow) {
                foreach ($dataRow as $col => $cell) {
                    $sheet->setCellValue($col . $row, $cell);
                }
            }

            if ($freezePane != '') {
                $sheet->freezePane($freezePane);
            }

            $sheet_no++;
        }

        $spreadsheet->setActiveSheetIndex(0);

        $writer = new Xlsx($spreadsheet);

        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $writer->save('php://output');
        exit;
    }
}
