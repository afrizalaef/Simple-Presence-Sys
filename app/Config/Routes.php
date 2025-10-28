<?php

use App\Filters\AdminFilter;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Login::index');
$routes->post('login', 'Login::login_action');

$routes->get('logout', 'Login::logout');

// --- --- Route Admin --- ---

$routes->get('admin/home', 'Admin\Home::index', ['filter' => 'adminFilter']);
$routes->get('admin/jabatan', 'Admin\Jabatan::index', ['filter' => 'adminFilter']);
$routes->get('admin/jabatan/create', 'Admin\Jabatan::create', ['filter' => 'adminFilter']);
$routes->post('admin/jabatan/store', 'Admin\Jabatan::store', ['filter' => 'adminFilter']);
$routes->get('admin/jabatan/edit/(:segment)', 'Admin\Jabatan::edit/$1', ['filter' => 'adminFilter']);
$routes->post('admin/jabatan/update/(:segment)', 'Admin\Jabatan::update/$1', ['filter' => 'adminFilter']);
$routes->get('admin/jabatan/delete/(:segment)', 'Admin\Jabatan::delete/$1', ['filter' => 'adminFilter']);

$routes->get('admin/role', 'Admin\Role::index', ['filter' => 'adminFilter']);
$routes->get('admin/role/create', 'Admin\Role::create', ['filter' => 'adminFilter']);
$routes->post('admin/role/store', 'Admin\Role::store', ['filter' => 'adminFilter']);
$routes->get('admin/role/edit/(:segment)', 'Admin\Role::edit/$1', ['filter' => 'adminFilter']);
$routes->post('admin/role/update/(:segment)', 'Admin\Role::update/$1', ['filter' => 'adminFilter']);
$routes->get('admin/role/delete/(:segment)', 'Admin\Role::delete/$1', ['filter' => 'adminFilter']);

$routes->get('admin/atur_presensi', 'Admin\AturPresensi::index', ['filter' => 'adminFilter']); //
$routes->get('admin/atur_presensi/create', 'Admin\AturPresensi::create', ['filter' => 'adminFilter']);
$routes->post('admin/atur_presensi/store', 'Admin\AturPresensi::store', ['filter' => 'adminFilter']);
$routes->get('admin/atur_presensi/edit/(:num)', 'Admin\AturPresensi::edit/$1', ['filter' => 'adminFilter']);
$routes->post('admin/atur_presensi/update/(:num)', 'Admin\AturPresensi::update/$1', ['filter' => 'adminFilter']);
$routes->get('admin/atur_presensi/delete/(:num)', 'Admin\AturPresensi::delete/$1', ['filter' => 'adminFilter']);

$routes->get('admin/info_presensi', 'Admin\InfoPresensi::index', ['filter' => 'adminFilter']);
$routes->get('admin/info_presensi/create', 'Admin\InfoPresensi::create', ['filter' => 'adminFilter']);
$routes->post('admin/info_presensi/store', 'Admin\InfoPresensi::store', ['filter' => 'adminFilter']);
$routes->get('admin/info_presensi/edit/(:segment)', 'Admin\InfoPresensi::edit/$1', ['filter' => 'adminFilter']);
$routes->post('admin/info_presensi/update/(:segment)', 'Admin\InfoPresensi::update/$1', ['filter' => 'adminFilter']);
$routes->get('admin/info_presensi/delete/(:segment)', 'Admin\InfoPresensi::delete/$1', ['filter' => 'adminFilter']);
$routes->get('admin/info_presensi/detail/(:segment)', 'Admin\InfoPresensi::detail/$1', ['filter' => 'adminFilter']);

$routes->get('admin/data_pegawai', 'Admin\DataPegawai::index', ['filter' => 'adminFilter']);
$routes->get('admin/data_pegawai/create', 'Admin\DataPegawai::create', ['filter' => 'adminFilter']);
$routes->post('admin/data_pegawai/store', 'Admin\DataPegawai::store', ['filter' => 'adminFilter']);
$routes->get('admin/data_pegawai/edit/(:segment)', 'Admin\DataPegawai::edit/$1', ['filter' => 'adminFilter']);
$routes->post('admin/data_pegawai/update/(:segment)', 'Admin\DataPegawai::update/$1', ['filter' => 'adminFilter']);
$routes->get('admin/data_pegawai/delete/(:segment)', 'Admin\DataPegawai::delete/$1', ['filter' => 'adminFilter']);
$routes->get('admin/data_pegawai/detail/(:segment)', 'Admin\DataPegawai::detail/$1', ['filter' => 'adminFilter']);

$routes->get('admin/rekap_harian', 'Admin\RekapPresensi::rekap_harian', ['filter' => 'adminFilter']);
$routes->get('admin/rekap_bulanan', 'Admin\RekapPresensi::rekap_bulanan', ['filter' => 'adminFilter']);
$routes->get('admin/rekap_user', 'Admin\RekapPresensi::rekap_user', ['filter' => 'adminFilter']);

$routes->get('admin/ketidakhadiran', 'Admin\Ketidakhadiran::index', ['filter' => 'adminFilter']);
$routes->get('admin/approval_ketidakhadiran/(:segment)', 'Admin\Ketidakhadiran::approval/$1', ['filter' => 'adminFilter']);

// --- --- Route Pegawai --- ---

$routes->get('pegawai/home', 'Pegawai\Home::index', ['filter' => 'pegawaiFilter']);

$routes->post('pegawai/presensi_masuk', 'Pegawai\Home::presensi_masuk', ['filter' => 'pegawaiFilter']);
$routes->post('pegawai/presensi_masuk_aksi', 'Pegawai\Home::presensi_masuk_aksi', ['filter' => 'pegawaiFilter']);

// $routes->get('admin/data_pegawai/detail/(:segment)', 'Admin\DataPegawai::detail/$1', ['filter' => 'adminFilter']);
$routes->get('pegawai/detail_user', 'Pegawai\DataPegawai::detail', ['filter' => 'pegawaiFilter']);

$routes->get('pegawai/rekap_presensi', 'Pegawai\RekapPresensi::index', ['filter' => 'pegawaiFilter']);

$routes->get('pegawai/ketidakhadiran', 'Pegawai\Ketidakhadiran::index', ['filter' => 'pegawaiFilter']);
$routes->get('pegawai/ketidakhadiran/create', 'Pegawai\Ketidakhadiran::create', ['filter' => 'pegawaiFilter']);
$routes->post('pegawai/ketidakhadiran/store', 'Pegawai\Ketidakhadiran::store', ['filter' => 'pegawaiFilter']);
$routes->get('pegawai/ketidakhadiran/edit/(:segment)', 'Pegawai\Ketidakhadiran::edit/$1', ['filter' => 'pegawaiFilter']);
$routes->post('pegawai/ketidakhadiran/update/(:segment)', 'Pegawai\Ketidakhadiran::update/$1', ['filter' => 'pegawaiFilter']);
$routes->get('pegawai/ketidakhadiran/delete/(:segment)', 'Pegawai\Ketidakhadiran::delete/$1', ['filter' => 'pegawaiFilter']);
$routes->get('pegawai/ketidakhadiran/detail/(:segment)', 'Pegawai\Ketidakhadiran::detail/$1', ['filter' => 'pegawaiFilter']);

$routes->get('pegawai/lembur', 'Pegawai\Lembur::index', ['filter' => 'pegawaiFilter']);
$routes->get('pegawai/lembur/create', 'Pegawai\Lembur::create', ['filter' => 'pegawaiFilter']);
$routes->post('pegawai/lembur/store', 'Pegawai\Lembur::store', ['filter' => 'pegawaiFilter']);
$routes->get('pegawai/lembur/edit/(:segment)', 'Pegawai\Lembur::edit/$1', ['filter' => 'pegawaiFilter']);
$routes->post('pegawai/lembur/update/(:segment)', 'Pegawai\Lembur::update/$1', ['filter' => 'pegawaiFilter']);
$routes->get('pegawai/lembur/delete/(:segment)', 'Pegawai\Lembur::delete/$1', ['filter' => 'pegawaiFilter']);
$routes->get('pegawai/lembur/detail/(:segment)', 'Pegawai\Lembur::detail/$1', ['filter' => 'pegawaiFilter']);

$routes->post('pegawai/presensi_keluar/(:segment)', 'Pegawai\Home::presensi_keluar/$1', ['filter' => 'pegawaiFilter']);
$routes->post('pegawai/presensi_keluar_aksi/(:segment)', 'Pegawai\Home::presensi_keluar_aksi/$1', ['filter' => 'pegawaiFilter']);

// --- --- Route Pejabat --- ---

$routes->get('pejabat/home', 'Pejabat\Home::index', ['filter' => 'pejabatFilter']);

$routes->post('pejabat/presensi_combine', 'Pejabat\Home::presensi_combine', ['filter' => 'pejabatFilter']);
$routes->post('pejabat/presensi_combine_aksi', 'Pejabat\Home::presensi_combine_aksi', ['filter' => 'pejabatFilter']);

$routes->get('pejabat/info_presensi/detail/(:segment)', 'Pejabat\InfoPresensi::detail/$1', ['filter' => 'pejabatFilter']);

// $routes->get('pejabat/data_pejabat/detail/(:segment)', 'Pejabat\DataPejabat::detail/$1', ['filter' => 'pejabatFilter']);
$routes->get('pejabat/detail_user', 'Pejabat\DataPegawai::detail', ['filter' => 'pejabatFilter']);

$routes->get('pejabat/rekap_presensi', 'Pejabat\RekapPresensi::index', ['filter' => 'pejabatFilter']);

$routes->get('pejabat/ketidakhadiran', 'Pejabat\Ketidakhadiran::index', ['filter' => 'pejabatFilter']);
$routes->get('pejabat/ketidakhadiran/create', 'Pejabat\Ketidakhadiran::create', ['filter' => 'pejabatFilter']);
$routes->post('pejabat/ketidakhadiran/store', 'Pejabat\Ketidakhadiran::store', ['filter' => 'pejabatFilter']);
$routes->get('pejabat/ketidakhadiran/edit/(:segment)', 'Pejabat\Ketidakhadiran::edit/$1', ['filter' => 'pejabatFilter']);
$routes->post('pejabat/ketidakhadiran/update/(:segment)', 'Pejabat\Ketidakhadiran::update/$1', ['filter' => 'pejabatFilter']);
$routes->get('pejabat/ketidakhadiran/delete/(:segment)', 'Pejabat\Ketidakhadiran::delete/$1', ['filter' => 'pejabatFilter']);
$routes->get('pejabat/ketidakhadiran/detail/(:segment)', 'Pejabat\Ketidakhadiran::detail/$1', ['filter' => 'pejabatFilter']);

// $routes->post('pejabat/presensi_keluar/(:segment)', 'Pejabat\Home::presensi_keluar/$1', ['filter' => 'pejabatFilter']);
// $routes->post('pejabat/presensi_keluar_aksi/(:segment)', 'Pejabat\Home::presensi_keluar_aksi/$1', ['filter' => 'pejabatFilter']);
