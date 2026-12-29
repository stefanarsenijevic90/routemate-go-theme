<?php
/**
 * Ista strana; prozor za traženu adresu je otvoren (greška pri čuvanju ili direktan link).
 *
 * @version 9.3.0
 */
defined( 'ABSPATH' ) || exit;
$rmg_open = $load_address ? $load_address : '';
include __DIR__ . '/my-address.php';
