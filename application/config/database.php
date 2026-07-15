<?php
defined('BASEPATH') OR exit('No direct script access allowed');


$active_group = 'default';
$query_builder = TRUE;

$db['default'] = array(
	'dsn'	=> '',
	'hostname' => getenv('DB_HOST') ? getenv('DB_HOST') : '192.168.0.2',
	'username' => getenv('DB_USER') ? getenv('DB_USER') : 'teste',
	'password' => getenv('DB_PASSWORD') ? getenv('DB_PASSWORD') : 'teste',
	'database' => getenv('DB_NAME') ? getenv('DB_NAME') : 'mapos',
	'dbdriver' => 'mysqli',
	'dbprefix' => '',
	'pconnect' => FALSE,
	'db_debug' => (ENVIRONMENT !== 'production'),
	'cache_on' => FALSE,
	'cachedir' => '',
	'char_set' => 'utf8',
	'dbcollat' => 'utf8_general_ci',
	'swap_pre' => '',
	'encrypt' => FALSE,
	'compress' => FALSE,
	'stricton' => FALSE,
	'failover' => array(),
	'save_queries' => TRUE
);
