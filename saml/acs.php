<?php
require_once __DIR__ . '/../vendor/autoload.php';

use OneLogin\Saml2\Auth;

if (!isset($_SESSION)) { session_start(); }

$settings = require 'settings.php';
$auth = new Auth($settings);

// Pastikan ini hanya dipanggil dari Keycloak via POST
if (!isset($_POST['SAMLResponse'])) {
    echo "Akses ACS langsung tidak diperbolehkan.";
    exit;
}

$auth->processResponse();

if ($auth->getErrors()) {
    echo "Login error:<br>";
    var_dump($auth->getErrors());
    exit;
}

if (!$auth->isAuthenticated()) {
    echo "Authentication failed!";
    exit;
}

// Simpan user info ke session
$_SESSION['user'] = [
    'name' => $auth->getNameId(),
    'attributes' => $auth->getAttributes(),
];

header("Location: index.php");
exit;
