<?php
/**
 *
 *  Get form nonce
 *
 *  Help to prevent spam. Nonce class will create
 *  hidden input with nonce string, valid for 24hrs.
 *  String will be stored in user session.
 *
 *
 *  @author     Gabriel Castillo <gabriel@gabrielcastillo.net>
 *  @package    SimpleNonceClass
 *  @version    1.01
 */
session_start();

if (empty($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != "xmlhttprequest" ) {
    die('No Direct Script Access Allowed!');
}

if ( !isset( $_GET['sec_nonce'] ) || empty( $_GET['sec_nonce'] ) || !preg_match( '/^[a-zA-Z0-9_-]+$/', $_GET['sec_nonce'] ) ) {
    die('Invalid nonce parameter');
}

$sec_nonce = htmlspecialchars($_GET['sec_nonce'], ENT_QUOTES, 'UTF-8');

require dirname( __FILE__ ) . DIRECTORY_SEPARATOR . 'classes' . DIRECTORY_SEPARATOR .'simplenonceclass.php';

$nonce = new SimpleNonceClass($sec_nonce);

header("Content-Type: application/json");
try {
    echo $nonce->generate_nonce();
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => "Failed to generate nonce", 'error_code' => $e->getCode()]);
}
die();
