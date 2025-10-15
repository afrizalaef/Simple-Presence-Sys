<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PegawaiModel;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\PresensiModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class RekapPresensi extends BaseController
{
    public function rekap_harian()
    {
        $presensi_model = new PresensiModel();
        $filter_tanggal = $this->request->getVar('filter_tanggal');

        if (isset($_GET['export']) && empty($filter_tanggal)) {
            session()->setFlashdata('error', 'Silakan pilih tanggal terlebih dahulu sebelum mengekspor data.');
            return redirect()->to(previous_url());
        }

        if ($filter_tanggal) {
            if (isset($_GET['export'])) {
                $rekap_harian = $presensi_model->rekap_harian_filter($filter_tanggal);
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

                foreach ($rekap_harian as $rekap) {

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
                header('Content-Disposition: attachment;filename="rekap_presensi_harian.xlsx"');
                header('Cache-Control: max-age=0');

                $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
                $writer = new Xlsx($spreadsheet);
                $writer->save('php://output');
            } else {
                $rekap_harian = $presensi_model->rekap_harian_filter($filter_tanggal);
            }
        } else {
            $rekap_harian = $presensi_model->rekap_harian();
        }
        $data = [
            'title' => 'Rekap Harian',
            'tanggal' => $filter_tanggal,
            'rekap_harian' => $rekap_harian
        ];

        return view('admin/rekap_presensi/rekap_harian', $data);
    }

    public function rekap_bulanan()
    {
        $presensi_model = new PresensiModel();
        $filter_bulan = $this->request->getVar('filter_bulan');
        $filter_tahun = $this->request->getVar('filter_tahun');

        if (isset($_GET['export']) && empty($filter_bulan && $filter_tahun)) {
            session()->setFlashdata('error', 'Silakan pilih bulan dan tahun terlebih dahulu sebelum mengekspor data.');
            return redirect()->to(previous_url());
        }

        if ($filter_bulan) {

            if (isset($_GET['export'])) {
                $rekap_bulanan = $presensi_model->rekap_bulanan_filter($filter_bulan, $filter_tahun);
                $spreadsheet = new Spreadsheet();
                $activeWorksheet = $spreadsheet->getActiveSheet();

                $spreadsheet->getActiveSheet()->mergeCells('A1:H1');
                $spreadsheet->getActiveSheet()->mergeCells('A4:B4');
                $spreadsheet->getActiveSheet()->mergeCells('C4:E4');

                $activeWorksheet->setCellValue('A1', 'Rekap Presensi Bulanan');
                $activeWorksheet->setCellValue('A4', 'Bulan : ');
                $activeWorksheet->setCellValue('C4', date('F Y', strtotime($filter_tahun . '-' . $filter_bulan)));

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

                foreach ($rekap_bulanan as $rekap) {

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
                header('Content-Disposition: attachment;filename="rekap_presensi_bulanan.xlsx"');
                header('Cache-Control: max-age=0');

                $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
                $writer = new Xlsx($spreadsheet);
                $writer->save('php://output');
            } else {
                $rekap_bulanan = $presensi_model->rekap_bulanan_filter($filter_bulan, $filter_tahun);
            }
        } else {
            $rekap_bulanan = $presensi_model->rekap_bulanan();
        }
        $data = [
            'title' => 'Rekap bulanan',
            'bulan' => $filter_bulan,
            'tahun' => $filter_tahun,
            'rekap_bulanan' => $rekap_bulanan
        ];

        return view('admin/rekap_presensi/rekap_bulanan', $data);
    }

    public function rekap_user()
    {
        $presensi_model = new PresensiModel();
        $pegawai_model = new PegawaiModel();

        $filter_bulan = $this->request->getVar('filter_bulan');
        $filter_tahun = $this->request->getVar('filter_tahun');
        $filter_user = $this->request->getVar('filter_user');

        //validate
        if (isset($_GET['export']) && empty($filter_bulan) && empty($filter_tahun) && empty($filter_user)) {
            session()->setFlashdata('error', 'Silakan pilih bulan, tahun dan user terlebih dahulu sebelum mengekspor data.');
            return redirect()->to(previous_url());
        }

        if ($filter_user) {

            if (isset($_GET['export'])) {
                $rekap_user = $presensi_model->rekap_user_filter($filter_bulan, $filter_tahun, $filter_user);
                $spreadsheet = new Spreadsheet();
                $activeWorksheet = $spreadsheet->getActiveSheet();

                $spreadsheet->getActiveSheet()->mergeCells('A1:H1');
                $spreadsheet->getActiveSheet()->mergeCells('A4:B4');
                $spreadsheet->getActiveSheet()->mergeCells('C4:E4');

                $activeWorksheet->setCellValue('A1', 'Rekap Presensi user');
                $activeWorksheet->setCellValue('A4', 'Bulan : ');
                $activeWorksheet->setCellValue('C4', date('F Y', strtotime($filter_tahun . '-' . $filter_bulan . '-' . $filter_user)));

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

                foreach ($rekap_user as $rekap) {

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

                    //change this to selected user
                    $activeWorksheet->setCellValue('A' . $rows, $no++);
                    $activeWorksheet->setCellValue('B' . $rows, $rekap['nama']); //probbly here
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
                header('Content-Disposition: attachment;filename="rekap_presensi_user.xlsx"');
                header('Cache-Control: max-age=0');

                $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
                $writer = new Xlsx($spreadsheet);
                $writer->save('php://output');
            } else {
                $rekap_user = $presensi_model->rekap_user_filter($filter_bulan, $filter_tahun, $filter_user);
            }
        } else {
            $rekap_user = $presensi_model->rekap_user();
        }
        $data = [
            'title' => 'Rekap user',
            'bulan' => $filter_bulan,
            'tahun' => $filter_tahun,
            'rekap_user' => $rekap_user,
            'user' => $pegawai_model->findAll()
        ];

        return view('admin/rekap_presensi/rekap_user', $data);
    }

    // public function rekap_user() //AI Made
    // {
    //     $presensi_model = new PresensiModel();
    //     $pegawai_model = new PegawaiModel();

    //     $filter_bulan = $this->request->getVar('filter_bulan');
    //     $filter_tahun = $this->request->getVar('filter_tahun');
    //     $id_pegawai = $this->request->getVar('id_pegawai');

    //     if (isset($_GET['export']) && empty($filter_bulan) && empty($filter_tahun) && empty($id_pegawai)) {
    //         session()->setFlashdata('error', 'Silakan isi bulan, tahun dan user terlebih dahulu sebelum mengekspor data.');
    //         return redirect()->to(previous_url());
    //     }

    //     if ($filter_bulan) {

    //         if (isset($_GET['export'])) {

    //             if (!empty($id_pegawai)) {
    //                 $rekap_user = $presensi_model->rekap_user_filter($filter_bulan, $filter_tahun, $id_pegawai);
    //             } else {
    //                 $rekap_user = $presensi_model->rekap_user_filter($filter_bulan, $filter_tahun);
    //             }

    //             $rekap_user = $presensi_model->rekap_user_filter($filter_bulan, $filter_tahun);
    //             $spreadsheet = new Spreadsheet();
    //             $activeWorksheet = $spreadsheet->getActiveSheet();

    //             $spreadsheet->getActiveSheet()->mergeCells('A1:H1');
    //             $spreadsheet->getActiveSheet()->mergeCells('A4:B4');
    //             $spreadsheet->getActiveSheet()->mergeCells('C4:E4');

    //             $activeWorksheet->setCellValue('A1', 'Rekap Presensi user');
    //             $activeWorksheet->setCellValue('A4', 'Bulan : ');
    //             $activeWorksheet->setCellValue('C4', date('F Y', strtotime($filter_tahun . '-' . $filter_bulan)));

    //             $activeWorksheet->setCellValue('A5', 'No');
    //             $activeWorksheet->setCellValue('B5', 'Nama Pegawai');
    //             $activeWorksheet->setCellValue('C5', 'Tanggal Masuk');
    //             $activeWorksheet->setCellValue('D5', 'Jam Masuk');
    //             $activeWorksheet->setCellValue('E5', 'Tanggal Keluar');
    //             $activeWorksheet->setCellValue('F5', 'Jam Keluar');
    //             $activeWorksheet->setCellValue('G5', 'Total Jam Kerja');
    //             $activeWorksheet->setCellValue('H5', 'Total Terlambat');

    //             //Bold + Center alignment styling
    //             $style_center = [
    //                 'alignment' => [
    //                     'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
    //                     'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
    //                 ],
    //                 'font' => ['bold' => true]
    //             ];

    //             //Center + Bold
    //             $activeWorksheet->getStyle('A1:H1')->applyFromArray($style_center);
    //             $activeWorksheet->getStyle('A1:H1')->applyFromArray($style_center);

    //             //Row height and col auto-size
    //             $activeWorksheet->getRowDimension('1')->setRowHeight(25);
    //             foreach (range('A', 'H') as $col) {
    //                 $activeWorksheet->getColumnDimension($col)->setAutoSize(true);
    //             }

    //             // $spreadsheet->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
    //             // $spreadsheet->getActiveSheet()->getStyle('A4')->getFont()->setBold(true);
    //             // $spreadsheet->getActiveSheet()->getStyle('A5')->getFont()->setBold(true);
    //             // $spreadsheet->getActiveSheet()->getStyle('B5')->getFont()->setBold(true);
    //             // $spreadsheet->getActiveSheet()->getStyle('C5')->getFont()->setBold(true);
    //             // $spreadsheet->getActiveSheet()->getStyle('D5')->getFont()->setBold(true);
    //             // $spreadsheet->getActiveSheet()->getStyle('E5')->getFont()->setBold(true);
    //             // $spreadsheet->getActiveSheet()->getStyle('F5')->getFont()->setBold(true);
    //             // $spreadsheet->getActiveSheet()->getStyle('G5')->getFont()->setBold(true);
    //             // $spreadsheet->getActiveSheet()->getStyle('H5')->getFont()->setBold(true);

    //             $rows = 6;
    //             $no = 1;

    //             // $activeWorksheet->setCellValue('A4', 'Tanggal');

    //             foreach ($rekap_user as $rekap) {

    //                 //work hour count

    //                 $timestamp_jam_masuk = strtotime($rekap['tanggal_masuk'] . $rekap['jam_masuk']);
    //                 $timestamp_jam_keluar = strtotime($rekap['tanggal_keluar'] . $rekap['jam_keluar']);
    //                 $selisih = $timestamp_jam_keluar - $timestamp_jam_masuk;
    //                 $jam = floor($selisih / 3600);
    //                 $selisih -= $jam * 3600; //$selisih = $selisih - $jam
    //                 $menit = floor($selisih / 60);

    //                 //late hour count

    //                 $jam_masuk_realtime = strtotime($rekap['jam_masuk']);
    //                 $jam_masuk_kantor = strtotime($rekap['jam_masuk_kantor']);
    //                 $selisih_terlambat = $jam_masuk_realtime - $jam_masuk_kantor;
    //                 $jam_terlambat = floor($selisih_terlambat / 3600);
    //                 $selisih_terlambat -= $jam_terlambat * 3600; //$selisih = $selisih - $jam
    //                 $menit_terlambat = floor($selisih_terlambat / 60);

    //                 $activeWorksheet->setCellValue('A' . $rows, $no++);
    //                 $activeWorksheet->setCellValue('B' . $rows, $rekap['nama']);
    //                 $activeWorksheet->setCellValue('C' . $rows, $rekap['tanggal_masuk']);
    //                 $activeWorksheet->setCellValue('D' . $rows, $rekap['jam_masuk']);
    //                 $activeWorksheet->setCellValue('E' . $rows, $rekap['tanggal_keluar']);
    //                 $activeWorksheet->setCellValue('F' . $rows, $rekap['jam_keluar']);
    //                 $activeWorksheet->setCellValue('G' . $rows, $jam . ' jam ' . $menit . ' menit ');
    //                 $activeWorksheet->setCellValue('H' . $rows, $jam_terlambat . ' jam ' . $menit_terlambat . ' menit ');

    //                 $rows++;
    //             }

    //             // redirect output to client browser : TLDR Print
    //             header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    //             header('Content-Disposition: attachment;filename="rekap_presensi_user.xlsx"');
    //             header('Cache-Control: max-age=0');

    //             $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
    //             $writer = new Xlsx($spreadsheet);
    //             $writer->save('php://output');
    //         } else {
    //             if (!empty($id_pegawai)) {
    //                 $rekap_user = $presensi_model->rekap_user_filter($filter_bulan, $filter_tahun, $id_pegawai);
    //             } else {
    //                 $rekap_user = $presensi_model->rekap_user_filter($filter_bulan, $filter_tahun);
    //             }
    //         }
    //     } else {
    //         if (!empty($id_pegawai)) {
    //             $rekap_user = $presensi_model->rekap_user($id_pegawai);
    //         } else {
    //             $rekap_user = $presensi_model->rekap_user();
    //         }
    //     }

    //     $data = [
    //         'title' => 'Rekap User',
    //         'bulan' => $filter_bulan,
    //         'tahun' => $filter_tahun,
    //         'id_pegawai' => $id_pegawai,
    //         'rekap_user' => $rekap_user
    //     ];

    //     return view('admin/rekap_presensi/rekap_user', $data);
    // }
}
