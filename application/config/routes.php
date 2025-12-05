<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$route['default_controller'] = 'auth';
$route['artikel-(:num)'] = 'website/menu/$1';
$roude['login'] = 'auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = TRUE;
