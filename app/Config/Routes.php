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

$routes->get('admin/positions', 'Admin\Position::index', ['filter' => 'adminFilter']);
$routes->get('admin/positions/create', 'Admin\Position::create', ['filter' => 'adminFilter']);
$routes->post('admin/positions/store', 'Admin\Position::store', ['filter' => 'adminFilter']);
$routes->get('admin/positions/edit/(:segment)', 'Admin\Position::edit/$1', ['filter' => 'adminFilter']);
$routes->post('admin/positions/update/(:segment)', 'Admin\Position::update/$1', ['filter' => 'adminFilter']);
$routes->get('admin/positions/delete/(:segment)', 'Admin\Position::delete/$1', ['filter' => 'adminFilter']);

$routes->get('admin/role', 'Admin\Role::index', ['filter' => 'adminFilter']);
$routes->get('admin/role/create', 'Admin\Role::create', ['filter' => 'adminFilter']);
$routes->post('admin/role/store', 'Admin\Role::store', ['filter' => 'adminFilter']);
$routes->get('admin/role/edit/(:segment)', 'Admin\Role::edit/$1', ['filter' => 'adminFilter']);
$routes->post('admin/role/update/(:segment)', 'Admin\Role::update/$1', ['filter' => 'adminFilter']);
$routes->get('admin/role/delete/(:segment)', 'Admin\Role::delete/$1', ['filter' => 'adminFilter']);

$routes->get('admin/attendance_setup', 'Admin\AttendanceSetup::index', ['filter' => 'adminFilter']);
$routes->get('admin/attendance_setup/create', 'Admin\AttendanceSetup::create', ['filter' => 'adminFilter']);
$routes->post('admin/attendance_setup/store', 'Admin\AttendanceSetup::store', ['filter' => 'adminFilter']);
$routes->get('admin/attendance_setup/edit/(:num)', 'Admin\AttendanceSetup::edit/$1', ['filter' => 'adminFilter']);
$routes->post('admin/attendance_setup/update/(:num)', 'Admin\AttendanceSetup::update/$1', ['filter' => 'adminFilter']);
$routes->get('admin/attendance_setup/delete/(:num)', 'Admin\AttendanceSetup::delete/$1', ['filter' => 'adminFilter']);

$routes->get('admin/attendance_locations', 'Admin\AttendanceLocation::index', ['filter' => 'adminFilter']);
$routes->get('admin/attendance_locations/create', 'Admin\AttendanceLocation::create', ['filter' => 'adminFilter']);
$routes->post('admin/attendance_locations/store', 'Admin\AttendanceLocation::store', ['filter' => 'adminFilter']);
$routes->get('admin/attendance_locations/edit/(:segment)', 'Admin\AttendanceLocation::edit/$1', ['filter' => 'adminFilter']);
$routes->post('admin/attendance_locations/update/(:segment)', 'Admin\AttendanceLocation::update/$1', ['filter' => 'adminFilter']);
$routes->get('admin/attendance_locations/delete/(:segment)', 'Admin\AttendanceLocation::delete/$1', ['filter' => 'adminFilter']);
$routes->get('admin/attendance_locations/detail/(:segment)', 'Admin\AttendanceLocation::detail/$1', ['filter' => 'adminFilter']);

$routes->get('admin/employees', 'Admin\EmployeeData::index', ['filter' => 'adminFilter']);
$routes->get('admin/employees/create', 'Admin\EmployeeData::create', ['filter' => 'adminFilter']);
$routes->post('admin/employees/store', 'Admin\EmployeeData::store', ['filter' => 'adminFilter']);
$routes->get('admin/employees/edit/(:segment)', 'Admin\EmployeeData::edit/$1', ['filter' => 'adminFilter']);
$routes->post('admin/employees/update/(:segment)', 'Admin\EmployeeData::update/$1', ['filter' => 'adminFilter']);
$routes->get('admin/employees/delete/(:segment)', 'Admin\EmployeeData::delete/$1', ['filter' => 'adminFilter']);
$routes->get('admin/employees/detail/(:segment)', 'Admin\EmployeeData::detail/$1', ['filter' => 'adminFilter']);

$routes->get('admin/recap/daily', 'Admin\AttendanceRecap::daily_recap', ['filter' => 'adminFilter']);
$routes->get('admin/recap/monthly', 'Admin\AttendanceRecap::monthly_recap', ['filter' => 'adminFilter']);
$routes->get('admin/recap/user', 'Admin\AttendanceRecap::user_recap', ['filter' => 'adminFilter']);

$routes->get('admin/absence', 'Admin\Absence::index', ['filter' => 'adminFilter']);
$routes->get('admin/absence/approval/(:segment)', 'Admin\Absence::approval/$1', ['filter' => 'adminFilter']);

// --- --- Route Employee --- ---

$routes->get('employee/home', 'Employee\Home::index', ['filter' => 'pegawaiFilter']);

$routes->post('employee/check_in', 'Employee\Home::checkIn', ['filter' => 'pegawaiFilter']);
$routes->post('employee/check_in_action', 'Employee\Home::checkInAction', ['filter' => 'pegawaiFilter']);

$routes->get('employee/profile', 'Employee\EmployeeData::detail', ['filter' => 'pegawaiFilter']);

$routes->get('employee/attendance_recap', 'Employee\AttendanceRecap::index', ['filter' => 'pegawaiFilter']);

$routes->get('employee/absence', 'Employee\Absence::index', ['filter' => 'pegawaiFilter']);
$routes->get('employee/absence/create', 'Employee\Absence::create', ['filter' => 'pegawaiFilter']);
$routes->post('employee/absence/store', 'Employee\Absence::store', ['filter' => 'pegawaiFilter']);
$routes->get('employee/absence/edit/(:segment)', 'Employee\Absence::edit/$1', ['filter' => 'pegawaiFilter']);
$routes->post('employee/absence/update/(:segment)', 'Employee\Absence::update/$1', ['filter' => 'pegawaiFilter']);
$routes->get('employee/absence/delete/(:segment)', 'Employee\Absence::delete/$1', ['filter' => 'pegawaiFilter']);

$routes->get('employee/overtime', 'Employee\Overtime::index', ['filter' => 'pegawaiFilter']);
$routes->get('employee/overtime/create', 'Employee\Overtime::create', ['filter' => 'pegawaiFilter']);
$routes->post('employee/overtime/store', 'Employee\Overtime::store', ['filter' => 'pegawaiFilter']);
$routes->get('employee/overtime/edit/(:segment)', 'Employee\Overtime::edit/$1', ['filter' => 'pegawaiFilter']);
$routes->post('employee/overtime/update/(:segment)', 'Employee\Overtime::update/$1', ['filter' => 'pegawaiFilter']);
$routes->get('employee/overtime/delete/(:segment)', 'Employee\Overtime::delete/$1', ['filter' => 'pegawaiFilter']);

$routes->post('employee/check_out/(:segment)', 'Employee\Home::checkOut/$1', ['filter' => 'pegawaiFilter']);
$routes->post('employee/check_out_action/(:segment)', 'Employee\Home::checkOutAction/$1', ['filter' => 'pegawaiFilter']);

// --- --- Route Pejabat --- ---

$routes->get('pejabat/home', 'Pejabat\Home::index', ['filter' => 'pejabatFilter']);

$routes->post('pejabat/presensi_combine', 'Pejabat\Home::checkIn', ['filter' => 'pejabatFilter']);
$routes->post('pejabat/presensi_combine_aksi', 'Pejabat\Home::checkInAction', ['filter' => 'pejabatFilter']);

$routes->get('pejabat/detail_user', 'Pejabat\DataPegawai::detail', ['filter' => 'pejabatFilter']);

$routes->get('pejabat/rekap_presensi', 'Pejabat\RekapPresensi::index', ['filter' => 'pejabatFilter']);

$routes->get('pejabat/ketidakhadiran', 'Pejabat\Ketidakhadiran::index', ['filter' => 'pejabatFilter']);
$routes->get('pejabat/ketidakhadiran/create', 'Pejabat\Ketidakhadiran::create', ['filter' => 'pejabatFilter']);
$routes->post('pejabat/ketidakhadiran/store', 'Pejabat\Ketidakhadiran::store', ['filter' => 'pejabatFilter']);
$routes->get('pejabat/ketidakhadiran/edit/(:segment)', 'Pejabat\Ketidakhadiran::edit/$1', ['filter' => 'pejabatFilter']);
$routes->post('pejabat/ketidakhadiran/update/(:segment)', 'Pejabat\Ketidakhadiran::update/$1', ['filter' => 'pejabatFilter']);
$routes->get('pejabat/ketidakhadiran/delete/(:segment)', 'Pejabat\Ketidakhadiran::delete/$1', ['filter' => 'pejabatFilter']);
$routes->get('pejabat/ketidakhadiran/detail/(:segment)', 'Pejabat\Ketidakhadiran::detail/$1', ['filter' => 'pejabatFilter']);
