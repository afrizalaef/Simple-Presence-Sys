<?php

namespace App\Controllers\Employee;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\AttendanceModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class AttendanceRecap extends BaseController
{
    public function index()
    {
        $attendance_model = new AttendanceModel();
        $filter_date = $this->request->getVar('filter_tanggal');

        if (isset($_GET['export']) && empty($filter_date)) {
            session()->setFlashdata('error', 'Please select a date before exporting data.');
            return redirect()->to(previous_url());
        }

        if ($filter_date) {

            // Excel Table Format
            if (isset($_GET['export'])) {
                $attendance_recap = $attendance_model->employee_attendance_recap_filter($filter_date);

                $spreadsheet = new Spreadsheet();
                $activeWorksheet = $spreadsheet->getActiveSheet();

                $spreadsheet->getActiveSheet()->mergeCells('A1:H1');
                $spreadsheet->getActiveSheet()->mergeCells('A3:B3');
                $spreadsheet->getActiveSheet()->mergeCells('C3:E3');

                $activeWorksheet->setCellValue('A1', 'Daily Attendance Recap');
                $activeWorksheet->setCellValue('A3', 'Date : ');
                $activeWorksheet->setCellValue('C3', $filter_date);

                // Set table header bold
                $spreadsheet->getActiveSheet()->getStyle('A5')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('B5')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('C5')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('D5')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('E5')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('F5')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('G5')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('H5')->getFont()->setBold(true);

                // Set table header values
                $activeWorksheet->setCellValue('A5', 'No');
                $activeWorksheet->setCellValue('B5', 'Employee Name');
                $activeWorksheet->setCellValue('C5', 'Check-in Date');
                $activeWorksheet->setCellValue('D5', 'Check-in Time');
                $activeWorksheet->setCellValue('E5', 'Check-out Date');
                $activeWorksheet->setCellValue('F5', 'Check-out Time');
                $activeWorksheet->setCellValue('G5', 'Total Work Hours');
                $activeWorksheet->setCellValue('H5', 'Total Late');

                $spreadsheet->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('A3')->getFont()->setBold(true);


                $rows = 6;
                $no = 1;

                $activeWorksheet->setCellValue('A3', 'Date');

                $activeWorksheet->freezePane('A6');

                foreach ($attendance_recap as $record) {

                    // Calculate Work Hours
                    $timestamp_checkin = strtotime($record['tanggal_masuk'] . $record['jam_masuk']);
                    $timestamp_checkout = strtotime($record['tanggal_keluar'] . $record['jam_keluar']);
                    $diff = $timestamp_checkout - $timestamp_checkin;
                    $hours = floor($diff / 3600);
                    $diff -= $hours * 3600;
                    $minutes = floor($diff / 60);

                    // Calculate Late Hours
                    $checkin_realtime = strtotime($record['jam_masuk']);
                    $checkin_office = strtotime($record['jam_masuk_kantor']);
                    $diff_late = $checkin_realtime - $checkin_office;
                    $late_hours = floor($diff_late / 3600);
                    $diff_late -= $late_hours * 3600;
                    $late_minutes = floor($diff_late / 60);

                    $activeWorksheet->setCellValue('A' . $rows, $no++);
                    $activeWorksheet->setCellValue('B' . $rows, $record['nama']);
                    $activeWorksheet->setCellValue('C' . $rows, $record['tanggal_masuk']);
                    $activeWorksheet->setCellValue('D' . $rows, $record['jam_masuk']);
                    $activeWorksheet->setCellValue('E' . $rows, $record['tanggal_keluar']);
                    $activeWorksheet->setCellValue('F' . $rows, $record['jam_keluar']);
                    $activeWorksheet->setCellValue('G' . $rows, $hours . ' hrs ' . $minutes . ' min ');
                    $activeWorksheet->setCellValue('H' . $rows, $late_hours . ' hrs ' . $late_minutes . ' min ');

                    $rows++;
                }

                $dataEndRow = $rows - 1;

                // Auto size columns
                foreach (range('A', 'H') as $col) {
                    $activeWorksheet->getColumnDimension($col)->setAutoSize(true);
                }

                // Border
                $borderStyle = [
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                        ]
                    ]
                ];

                // Border header
                $activeWorksheet->getStyle('A5:H5')->applyFromArray($borderStyle);

                // Border leftmost
                $activeWorksheet->getStyle('A6:A' . $dataEndRow)->applyFromArray($borderStyle);

                // Entire border
                $activeWorksheet->getStyle('A5:H' . $dataEndRow)->applyFromArray($borderStyle);

                // Output to client browser
                header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                header('Content-Disposition: attachment;filename="employee_attendance_recap.xlsx"');
                header('Cache-Control: max-age=0');

                $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
                $writer = new Xlsx($spreadsheet);
                $writer->save('php://output');
            } else {
                $attendance_recap = $attendance_model->employee_attendance_recap_filter($filter_date);
            }
        } else {
            $attendance_recap = $attendance_model->employee_attendance_recap();
        }

        $data = [
            'title' => 'Attendance Recap',
            'attendance_recap' => $attendance_recap
        ];
        return view('employee/rekap_presensi', $data);
    }
}
