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
|	https://codeigniter.com/user_guide/general/routing.html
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
$route['default_controller'] = 'App';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
$route['api/get_category'] = 'API/get_category';
$route['api/get_menus/(:num)'] = 'API/get_menus/$1';
$route['api/create_qris_charge'] = 'API/create_qris_charge';
$route['api/check_status'] = 'API/check_status';
$route['api/simulate_payment'] = 'API/simulate_payment';
$route['api/save_pesanan'] = 'API/save_pesanan';
$route['api/check_detail_status'] = 'API/check_detail_status';
$route['api/get_cooking_orders'] = 'API/get_cooking_orders';
$route['api/mark_as_finish'] = 'API/mark_as_finish';

$route['menu'] = 'Menu/index';
$route['menu/add_category'] = 'Menu/add_category';
$route['menu/add_menu'] = 'Menu/add_menu';
$route['menu/update_menu/(:num)'] = 'Menu/update_menu/$1';
$route['menu/delete_menu/(:num)'] = 'Menu/delete_menu/$1';
$route['menu/update_category/(:num)'] = 'Menu/update_category/$1';
$route['menu/delete_category/(:num)'] = 'Menu/delete_category/$1';

$route['koki'] = 'Koki/index';
