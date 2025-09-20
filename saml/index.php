<?php
require_once __DIR__ . '/../vendor/autoload.php';

use OneLogin\Saml2\Auth;

if (!isset($_SESSION)) { session_start(); }

$settings = require 'settings.php';
$auth = new Auth($settings);

if (!isset($_SESSION['user'])) {
    // Belum login → arahkan ke Keycloak
    $auth->login('http://localhost/php-saml-app/saml/acs.php');
    exit;
} else {
    echo "Hello, " . htmlspecialchars($_SESSION['user']['name']);
    echo " | <a href='logout.php'>[Logout]</a>";
}
