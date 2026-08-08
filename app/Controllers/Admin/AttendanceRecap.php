<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EmployeeModel;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\AttendanceModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class AttendanceRecap extends BaseController
{
    // Daily Attendance Recap View
    public function daily_recap()
    {
        $attendance_model = new AttendanceModel();
        $filter_date = $this->request->getVar('filter_tanggal');

        if (isset($_GET['export']) && empty($filter_date)) {
            session()->setFlashdata('error', 'Please select a date before exporting data.');
            return redirect()->to(previous_url());
        }

        if ($filter_date) {
            if (isset($_GET['export'])) {
                $daily_recap = $attendance_model->daily_recap_filter($filter_date);

                $spreadsheet = new Spreadsheet();
                $activeWorksheet = $spreadsheet->getActiveSheet();

                $spreadsheet->getActiveSheet()->mergeCells('A1:H1');
                $spreadsheet->getActiveSheet()->mergeCells('A4:B4');
                $spreadsheet->getActiveSheet()->mergeCells('C4:E4');

                $activeWorksheet->setCellValue('A1', 'Daily Attendance Recap');

                $activeWorksheet->setCellValue('A5', 'No');
                $activeWorksheet->setCellValue('B5', 'Employee Name');
                $activeWorksheet->setCellValue('C5', 'Check-in Date');
                $activeWorksheet->setCellValue('D5', 'Check-in Time');
                $activeWorksheet->setCellValue('E5', 'Check-out Date');
                $activeWorksheet->setCellValue('F5', 'Check-out Time');
                $activeWorksheet->setCellValue('G5', 'Total Work Hours');
                $activeWorksheet->setCellValue('H5', 'Total Late');

                $spreadsheet->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('A4')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('A5')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('B5')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('C5')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('D5')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('E5')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('F5')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('G5')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('H5')->getFont()->setBold(true);

                $rows = 6;
                $no = 1;

                $activeWorksheet->setCellValue('A4', 'Date');

                foreach ($daily_recap as $record) {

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

                // Output to client browser
                header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                header('Content-Disposition: attachment;filename="daily_attendance_recap.xlsx"');
                header('Cache-Control: max-age=0');

                $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
                $writer = new Xlsx($spreadsheet);
                $writer->save('php://output');
            } else {
                $daily_recap = $attendance_model->daily_recap_filter($filter_date);
            }
        } else {
            $daily_recap = $attendance_model->daily_recap();
        }
        $data = [
            'title' => 'Daily Recap',
            'tanggal' => $filter_date,
            'daily_recap' => $daily_recap
        ];

        return view('admin/attendance_recap/daily', $data);
    }

    // Monthly Attendance Recap View
    public function monthly_recap()
    {
        $attendance_model = new AttendanceModel();
        $filter_month = $this->request->getVar('filter_bulan');
        $filter_year = $this->request->getVar('filter_tahun');

        if (isset($_GET['export']) && empty($filter_month && $filter_year)) {
            session()->setFlashdata('error', 'Please select a month and year before exporting data.');
            return redirect()->to(previous_url());
        }

        if ($filter_month) {

            if (isset($_GET['export'])) {
                $monthly_recap = $attendance_model->monthly_recap_filter($filter_month, $filter_year);
                $spreadsheet = new Spreadsheet();
                $activeWorksheet = $spreadsheet->getActiveSheet();

                $spreadsheet->getActiveSheet()->mergeCells('A1:H1');
                $spreadsheet->getActiveSheet()->mergeCells('A4:B4');
                $spreadsheet->getActiveSheet()->mergeCells('C4:E4');

                $activeWorksheet->setCellValue('A1', 'Monthly Attendance Recap');
                $activeWorksheet->setCellValue('A4', 'Month : ');
                $activeWorksheet->setCellValue('C4', date('F Y', strtotime($filter_year . '-' . $filter_month)));

                $activeWorksheet->setCellValue('A5', 'No');
                $activeWorksheet->setCellValue('B5', 'Employee Name');
                $activeWorksheet->setCellValue('C5', 'Check-in Date');
                $activeWorksheet->setCellValue('D5', 'Check-in Time');
                $activeWorksheet->setCellValue('E5', 'Check-out Date');
                $activeWorksheet->setCellValue('F5', 'Check-out Time');
                $activeWorksheet->setCellValue('G5', 'Total Work Hours');
                $activeWorksheet->setCellValue('H5', 'Total Late');

                $spreadsheet->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('A4')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('A5')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('B5')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('C5')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('D5')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('E5')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('F5')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('G5')->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('H5')->getFont()->setBold(true);

                $rows = 6;
                $no = 1;

                $activeWorksheet->setCellValue('A4', 'Date');

                foreach ($monthly_recap as $record) {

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

                // Output to client browser
                header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                header('Content-Disposition: attachment;filename="monthly_attendance_recap.xlsx"');
                header('Cache-Control: max-age=0');

                $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
                $writer = new Xlsx($spreadsheet);
                $writer->save('php://output');
            } else {
                $monthly_recap = $attendance_model->monthly_recap_filter($filter_month, $filter_year);
            }
        } else {
            $monthly_recap = $attendance_model->monthly_recap();
        }
        $data = [
            'title' => 'Monthly Recap',
            'month' => $filter_month,
            'year' => $filter_year,
            'monthly_recap' => $monthly_recap
        ];

        return view('admin/attendance_recap/monthly', $data);
    }

    // Per-User Attendance Recap View
    public function user_recap()
    {

        $attendance_model = new AttendanceModel();
        $employee_model = new EmployeeModel();

        $filter_month = $this->request->getVar('filter_bulan');
        $filter_year = $this->request->getVar('filter_tahun');
        $filter_user = $this->request->getVar('filter_user');

        // Validate
        if (isset($_GET['export']) && (empty($filter_month) || empty($filter_year) || empty($filter_user))) {
            session()->setFlashdata('error', 'Please select a month, year and user before exporting data.');

            return redirect()->to(previous_url());
        }

        $selected_user = null;

        if ($filter_user) {
            $selected_user = $employee_model->where('nama', $filter_user)->first();
        }

        if ($filter_user) {
            $user_recap = $attendance_model->user_recap_filter($filter_month, $filter_year, $filter_user);
        } else {
            $user_recap = $attendance_model->user_recap();
        }

        // Excel Export Format
        if ($filter_user && isset($_GET['export'])) {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->mergeCells('A1:H1');
            $sheet->setCellValue('A1', 'User Attendance Recap');

            $sheet->setCellValue('A3', 'Employee Name:');
            $sheet->setCellValue('B3', $selected_user ? $selected_user['nama'] : '-');
            $sheet->setCellValue('A4', 'Period:');
            $sheet->setCellValue('B4', date('F Y', strtotime($filter_year . '-' . $filter_month . '-01')));

            $sheet->fromArray(['No', 'Check-in Date', 'Check-in Time', 'Check-out Date', 'Check-out Time', 'Total Work Hours', 'Total Late'], null, 'A6');
            $sheet->getStyle('A6:G6')->getFont()->setBold(true);
            $sheet->getStyle('A1')->getFont()->setBold(true);

            $row = 7;
            $no = 1;

            foreach ($user_recap as $record) {

                // Calculate Work Hours
                $timestamp_checkin = strtotime($record['tanggal_masuk'] . ' ' . $record['jam_masuk']);
                $timestamp_checkout = strtotime($record['tanggal_keluar'] . ' ' . $record['jam_keluar']);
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

                $sheet->fromArray([
                    $no++,
                    $record['tanggal_masuk'],
                    $record['jam_masuk'],
                    $record['tanggal_keluar'],
                    $record['jam_keluar'],
                    "$hours hrs $minutes min",
                    "$late_hours hrs $late_minutes min"
                ], null, "A$row");
                $row++;
            }

            // Style
            $sheet->getStyle('A1:H1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('A6:H6')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            // Output
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="user_attendance_recap.xlsx"');
            header('Cache-Control: max-age=0');

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
            exit;
        }

        $data = [
            'title' => 'User Recap',
            'month' => $filter_month,
            'year' => $filter_year,
            'user_recap' => $user_recap,
            'user' => $employee_model->findAll(),
            'selected_user' => $selected_user
        ];

        return view('admin/attendance_recap/user', $data);
    }
}
