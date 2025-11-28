<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$active_group = 'default';
$query_builder = TRUE;

$db['default'] = array(
    'dsn'	=> '',
    'hostname' => 'sql103.infinityfree.com',  // GANTI SESUAI HOSTNAME DATABASE KAMU
    'username' => 'if0_40506706',    // GANTI DENGAN USERNAME DATABASE KAMU
    'password' => '78tiLmoP3255', // GANTI PASSWORD DATABASE KAMU
    'database' => 'if0_40506706_toko_sepatu', // GANTI DENGAN NAMA DATABASE KAMU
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
