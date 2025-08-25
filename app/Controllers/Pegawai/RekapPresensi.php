<?php

namespace App\Controllers\Pegawai;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\PresensiModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class RekapPresensi extends BaseController
{
    public function index()
    {
        $presensiModel = new PresensiModel();
        $filter_tanggal = $this->request->getVar('filter_tanggal');

        if (isset($_GET['export']) && empty($filter_tanggal)) {
            session()->setFlashdata('error', 'Silakan pilih tanggal terlebih dahulu sebelum mengekspor data.');
            return redirect()->to(previous_url());
        }

        if ($filter_tanggal) {

            if (isset($_GET['export'])) {
                $rekap_presensi = $presensiModel->rekap_presensi_pegawai_filter($filter_tanggal);
                $spreadsheet = new Spreadsheet();
                $activeWorksheet = $spreadsheet->getActiveSheet();

                $spreadsheet->getActiveSheet()->mergeCells('A1:H1');
                $spreadsheet->getActiveSheet()->mergeCells('A4:B4');
                $spreadsheet->getActiveSheet()->mergeCells('C4:E4');

                $activeWorksheet->setCellValue('A1', 'Rekap Presensi Harian');
                $activeWorksheet->setCellValue('A4', 'Tanggal : ');
                $activeWorksheet->setCellValue('C4', $filter_tanggal);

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

                foreach ($rekap_presensi as $rekap) {

                    //work hour count

                    $timestamp_jam_masuk = strtotime($rekap['tanggal_masuk'] . $rekap['jam_masuk']);
                    $timestamp_jam_keluar = strtotime($rekap['tanggal_keluar'] . $rekap['jam_keluar']);
                    $selisih = $timestamp_jam_keluar - $timestamp_jam_masuk;
                    $jam = floor($selisih / 3600);
                    $selisih -= $jam * 3600; //$selisih = $selisih - $jam
                    $menit = floor($selisih / 60);

                    //late hour count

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

                // redirect output to client browser : TLDR Print
                header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                header('Content-Disposition: attachment;filename="rekap_presensi_pegawai.xlsx"');
                header('Cache-Control: max-age=0');

                $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
                $writer = new Xlsx($spreadsheet);
                $writer->save('php://output');
            } else {
                $rekap_presensi = $presensiModel->rekap_presensi_pegawai_filter($filter_tanggal);
            }
        } else {
            $rekap_presensi = $presensiModel->rekap_presensi_pegawai();
        }

        $data = [
            'title' => 'Rekap Presensi',
            'rekap_presensi' => $rekap_presensi
        ];
        return view('pegawai/rekap_presensi', $data);
    }
}
