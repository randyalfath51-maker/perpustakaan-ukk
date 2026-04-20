<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'Auth';
$route['404_override'] = 'errors/page_404';
$route['translate_uri_dashes'] = FALSE;

// Auth Routes
$route['login'] = 'Auth/login';
$route['login/process'] = 'Auth/login_process';
$route['logout'] = 'Auth/logout';
$route['register'] = 'Auth/register';
$route['register/process'] = 'Auth/register_process';

// Profile (user complete data)
$route['profile'] = 'Profile/index';
$route['profile/save'] = 'Profile/save';

// Admin Routes
$route['admin'] = 'Admin/dashboard';
$route['admin/dashboard'] = 'Admin/dashboard';

$route['admin/anggota'] = 'Admin/anggota';
$route['admin/anggota/tambah'] = 'Admin/anggota_tambah';
$route['admin/anggota/simpan'] = 'Admin/anggota_simpan';
$route['admin/anggota/edit/(:num)'] = 'Admin/anggota_edit/$1';
$route['admin/anggota/update/(:num)'] = 'Admin/anggota_update/$1';
$route['admin/anggota/hapus/(:num)'] = 'Admin/anggota_hapus/$1';
$route['admin/anggota/detail/(:num)'] = 'Admin/anggota_detail/$1';

$route['admin/kategori'] = 'Admin/kategori';
$route['admin/kategori/tambah'] = 'Admin/kategori_tambah';
$route['admin/kategori/simpan'] = 'Admin/kategori_simpan';
$route['admin/kategori/edit/(:num)'] = 'Admin/kategori_edit/$1';
$route['admin/kategori/update/(:num)'] = 'Admin/kategori_update/$1';
$route['admin/kategori/hapus/(:num)'] = 'Admin/kategori_hapus/$1';

$route['admin/buku'] = 'Admin/buku';
$route['admin/buku/tambah'] = 'Admin/buku_tambah';
$route['admin/buku/simpan'] = 'Admin/buku_simpan';
$route['admin/buku/edit/(:num)'] = 'Admin/buku_edit/$1';
$route['admin/buku/update/(:num)'] = 'Admin/buku_update/$1';
$route['admin/buku/hapus/(:num)'] = 'Admin/buku_hapus/$1';
$route['admin/buku/detail/(:num)'] = 'Admin/buku_detail/$1';

$route['admin/transaksi'] = 'Admin/transaksi';
$route['admin/transaksi/detail/(:num)'] = 'Admin/transaksi_detail/$1';
$route['admin/transaksi/acc/(:num)'] = 'Admin/transaksi_acc/$1';
$route['admin/transaksi/tolak/(:num)'] = 'Admin/transaksi_tolak/$1';
$route['admin/transaksi/kembalikan/(:num)'] = 'Admin/transaksi_kembalikan/$1';
$route['admin/transaksi/bayar_denda/(:num)'] = 'Admin/transaksi_bayar_denda/$1';
$route['admin/transaksi/hitung_denda'] = 'Admin/hitung_denda';

$route['admin/laporan'] = 'Admin/laporan';
$route['admin/laporan/cetak'] = 'Admin/laporan_cetak';
$route['admin/laporan/export_excel'] = 'Admin/laporan_export_excel';

// User Routes
$route['user'] = 'User/katalog';
$route['user/katalog'] = 'User/katalog';
$route['user/buku/(:num)'] = 'User/buku_detail/$1';
$route['user/transaksi'] = 'User/transaksi';
$route['user/transaksi/ajukan'] = 'User/ajukan_pinjam';
$route['user/transaksi/detail/(:num)'] = 'User/transaksi_detail/$1';
