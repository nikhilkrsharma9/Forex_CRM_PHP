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
$route['default_controller'] = 'AuthController';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;


$route['login'] = 'AuthController';
$route['register'] = 'AuthController/register';
$route['register/(:any)'] = 'AuthController/registerWithReferral/$1';
$route['logout'] = 'AuthController/logout';
$route['resend-activation-email/(:any)'] = 'AuthController/resendActivationEmail/$1';
$route['activate-account/(:any)'] = 'AuthController/activateUserAccount/$1';

$route['dashboard'] = 'UserController/index';
$route['open-new-account'] = 'UserController/openNewAccountPage';
$route['deposit'] = 'UserController/depositPage';
$route['deposit/(:any)'] = 'UserController/depositPageWithId/$1';
$route['profile'] = 'UserController/profilePage';
$route['setting/(:any)'] = 'UserController/mt5PasswordChangePage/$1';
$route['withdraw'] = 'UserController/withdrawPage';
$route['withdraw/(:any)'] = 'UserController/withdrawPageWithId/$1';
$route['transfer'] = 'UserController/transferPage';
$route['transfer/(:any)'] = 'UserController/transferPageWithId/$1';


$route['open-new-ib-account'] = 'UserController/openIBNewAccountPage';
$route['partner-dashboard'] = 'UserController/ibZoneDashboard';
$route['master-ib-config'] = 'UserController/masterIbConfig';
$route['update-user-master-commission'] = 'UserController/updateUUserMasterCommission';




$route['admin/login'] = 'admin/AuthController';
$route['admin'] = 'admin/AuthController';
$route['admin/dashboard'] = 'admin/AdminController/index';


$route['admin/leaverage-list'] = 'admin/LeaverageController/index';
$route['admin/group-list'] = 'admin/GroupController/index';
$route['admin/payment-method-list'] = 'admin/PaymentController/index';
$route['admin/deposit-list'] = 'admin/DepositController/index';
$route['admin/pending-deposit-list'] = 'admin/DepositController/pendingDeposits';
$route['admin/withdraw-list'] = 'admin/WithdrawController/index';
$route['admin/pending-withdraw-list'] = 'admin/WithdrawController/pendingWithdrwal';
$route['admin/transfer-list'] = 'admin/TransferController/index';
$route['admin/client-list'] = 'admin/AdminController/clientList';
$route['admin/do-client-login/(:any)'] = 'admin/AdminController/doClientLogin/$1';
$route['admin/transaction-list'] = 'admin/AdminController/getAllTransactions';

$route['admin/ib-configuration'] = 'admin/IBZoneController/index';
$route['admin/update-commission'] = 'admin/IBZoneController/updateCommission';

$route['admin/master-ib-configuration'] = 'admin/IBZoneController/masterIbConfigurationPage';
$route['admin/update-master-commission'] = 'admin/IBZoneController/updateMasterCommission';
$route['admin/change-password'] = 'admin/AuthController/updateMasterCommission';
