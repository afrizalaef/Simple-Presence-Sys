<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EmployeeModel;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\AttendanceModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class RekapPresensi extends BaseController
{
    // Daily Attendance Recap View
    public function daily_recap()
    {
        $attendance_model = new AttendanceModel();
        $filter_date = $this->request->getVar('filter_tanggal');

        if (isset($_GET['export']) && empty($filter_date)) {
            session()->setFlashdata('error', 'Silakan pilih tanggal terlebih dahulu sebelum mengekspor data.');
            return redirect()->to(previous_url());
        }

        if ($filter_date) {
            if (isset($_GET['export'])) {
                $daily_recap = $attendance_model->daily_recap_filter($filter_date);

                $activeWorksheet->setCellValue('A5', 'No');
                $activeWorksheet->setCellValue('B5', 'Nama Pegawai');
                $activeWorksheet->setCellValue('C5', 'Tanggal Masuk');
                $activeWorksheet->setCellValue('D5', 'Jam Masuk');
                $activeWorksheet->setCellValue('E5', 'Tanggal Keluar');
                $activeWorksheet->setCellValue('F5', 'Jam Keluar');
                $activeWorksheet->setCellValue('G5', 'Total Jam Kerja');
                $activeWorksheet->setCellValue('H5', 'Total Terlambat');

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

                $activeWorksheet->setCellValue('A4', 'Tanggal');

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
                    $activeWorksheet->setCellValue('G' . $rows, $hours . ' jam ' . $minutes . ' menit ');
                    $activeWorksheet->setCellValue('H' . $rows, $late_hours . ' jam ' . $late_minutes . ' menit ');

                    $rows++;
                }

                // Pindah Output ke Klien Browser : TLDR Script Print(?)
                header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                header('Content-Disposition: attachment;filename="rekap_presensi_harian.xlsx"');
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
            'title' => 'Rekap Harian',
            'tanggal' => $filter_date,
            'daily_recap' => $daily_recap
        ];

        return view('admin/rekap_presensi/rekap_harian', $data);
    }

    // Monthly Attendance Recap View
    public function monthly_recap()
    {
        $attendance_model = new AttendanceModel();
        $filter_month = $this->request->getVar('filter_bulan');
        $filter_year = $this->request->getVar('filter_tahun');

        if (isset($_GET['export']) && empty($filter_month && $filter_year)) {
            session()->setFlashdata('error', 'Silakan pilih bulan dan tahun terlebih dahulu sebelum mengekspor data.');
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

                $activeWorksheet->setCellValue('A1', 'Rekap Presensi Bulanan');
                $activeWorksheet->setCellValue('A4', 'Bulan : ');
                $activeWorksheet->setCellValue('C4', date('F Y', strtotime($filter_year . '-' . $filter_month)));

                $activeWorksheet->setCellValue('A5', 'No');
                $activeWorksheet->setCellValue('B5', 'Nama Pegawai');
                $activeWorksheet->setCellValue('C5', 'Tanggal Masuk');
                $activeWorksheet->setCellValue('D5', 'Jam Masuk');
                $activeWorksheet->setCellValue('E5', 'Tanggal Keluar');
                $activeWorksheet->setCellValue('F5', 'Jam Keluar');
                $activeWorksheet->setCellValue('G5', 'Total Jam Kerja');
                $activeWorksheet->setCellValue('H5', 'Total Terlambat');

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

                $activeWorksheet->setCellValue('A4', 'Tanggal');

                foreach ($monthly_recap as $rekap) {

                    // Hitung Jam Kerja

                    $timestamp_jam_masuk = strtotime($rekap['tanggal_masuk'] . $rekap['jam_masuk']);
                    $timestamp_jam_keluar = strtotime($rekap['tanggal_keluar'] . $rekap['jam_keluar']);
                    $selisih = $timestamp_jam_keluar - $timestamp_jam_masuk;
                    $jam = floor($selisih / 3600);
                    $selisih -= $jam * 3600; //$selisih = $selisih - $jam
                    $menit = floor($selisih / 60);

                    // Hitung Jam Terlambat

                    $jam_masuk_realtime = strtotime($rekap['jam_masuk']);
                    $jam_masuk_kantor = strtotime($rekap['jam_masuk_kantor']);
                    $selisih_terlambat = $jam_masuk_realtime - $jam_masuk_kantor;
                    $jam_terlambat = floor($selisih_terlambat / 3600);
                    $selisih_terlambat -= $jam_terlambat * 3600; //$selisih = $selisih - $jam
                    $menit_terlambat = floor($selisih_terlambat / 60);

                    $activeWorksheet->setCellValue('A' . $rows, $no++);
                    $activeWorksheet->setCellValue('B' . $rows, $rekap['nama']);
                    $activeWorksheet->setCellValue('C' . $rows, $rekap['tanggal_masuk']);
                    $activeWorksheet->setCellValue('D' . $rows, $rekap['jam_masuk']);
                    $activeWorksheet->setCellValue('E' . $rows, $rekap['tanggal_keluar']);
                    $activeWorksheet->setCellValue('F' . $rows, $rekap['jam_keluar']);
                    $activeWorksheet->setCellValue('G' . $rows, $jam . ' jam ' . $menit . ' menit ');
                    $activeWorksheet->setCellValue('H' . $rows, $jam_terlambat . ' jam ' . $menit_terlambat . ' menit ');

                    $rows++;
                }

                // Pindah Output ke Klien Browser : TLDR Print
                header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                header('Content-Disposition: attachment;filename="rekap_presensi_bulanan.xlsx"');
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
            'title' => 'Rekap bulanan',
            'month' => $filter_month,
            'year' => $filter_year,
            'monthly_recap' => $monthly_recap
        ];

        return view('admin/rekap_presensi/rekap_bulanan', $data);
    }

    // Per-User Attendance Recap View
    public function user_recap()
    {

        $attendance_model = new AttendanceModel();
        $employee_model = new EmployeeModel();

        $filter_month = $this->request->getVar('filter_bulan');
        $filter_year = $this->request->getVar('filter_tahun');
        $filter_user = $this->request->getVar('filter_user');

        //validate
        if (isset($_GET['export']) && (empty($filter_month) || empty($filter_year) || empty($filter_user))) {
            session()->setFlashdata('error', 'Silakan pilih bulan, tahun dan user terlebih dahulu sebelum mengekspor data.');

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

        // Format Export Excel

        if ($filter_user && isset($_GET['export'])) {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->mergeCells('A1:H1');
            $sheet->setCellValue('A1', 'Rekap Presensi User');

            $sheet->setCellValue('A3', 'Nama Pegawai:');
            $sheet->setCellValue('B3', $selected_user ? $selected_user['nama'] : '-');
            $sheet->setCellValue('A4', 'Periode:');
            $sheet->setCellValue('B4', date('F Y', strtotime($filter_year . '-' . $filter_month . '-01')));

            $sheet->fromArray(['No', 'Tanggal Masuk', 'Jam Masuk', 'Tanggal Keluar', 'Jam Keluar', 'Total Jam Kerja', 'Total Terlambat'], null, 'A6');
            $sheet->getStyle('A6:G6')->getFont()->setBold(true);
            $sheet->getStyle('A1')->getFont()->setBold(true);

            $row = 7;
            $no = 1;

            foreach ($user_recap as $rekap) {

                // Hitung Jam Kerja
                $timestamp_jam_masuk = strtotime($rekap['tanggal_masuk'] . ' ' . $rekap['jam_masuk']);
                $timestamp_jam_keluar = strtotime($rekap['tanggal_keluar'] . ' ' . $rekap['jam_keluar']);
                $selisih = $timestamp_jam_keluar - $timestamp_jam_masuk;
                $jam = floor($selisih / 3600);
                $selisih -= $jam * 3600;
                $menit = floor($selisih / 60);

                // Hitung Jam Terlambat
                $jam_masuk_realtime = strtotime($rekap['jam_masuk']);
                $jam_masuk_kantor = strtotime($rekap['jam_masuk_kantor']);
                $selisih_terlambat = $jam_masuk_realtime - $jam_masuk_kantor;
                $jam_terlambat = floor($selisih_terlambat / 3600);
                $selisih_terlambat -= $jam_terlambat * 3600;
                $menit_terlambat = floor($selisih_terlambat / 60);

                $sheet->fromArray([
                    $no++,
                    $rekap['tanggal_masuk'],
                    $rekap['jam_masuk'],
                    $rekap['tanggal_keluar'],
                    $rekap['jam_keluar'],
                    "$jam jam $menit menit",
                    "$jam_terlambat jam $menit_terlambat menit"
                ], null, "A$row");
                $row++;
            }

            // Style
            $sheet->getStyle('A1:H1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('A6:H6')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            //Output Print
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="rekap_presensi_user.xlsx"');
            header('Cache-Control: max-age=0');

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
            exit;
        }

        $data = [
            'title' => 'Rekap User',
            'month' => $filter_month,
            'year' => $filter_year,
            'user_recap' => $user_recap,
            'user' => $employee_model->findAll(),
            'selected_user' => $selected_user
        ];

        // dd($filter_bulan, $filter_tahun, $filter_user);

        return view('admin/rekap_presensi/rekap_user', $data);
    }
}
