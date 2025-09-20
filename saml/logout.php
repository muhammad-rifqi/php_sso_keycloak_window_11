<?php
require_once __DIR__ . '/../vendor/autoload.php';

use OneLogin\Saml2\Auth;

if (!isset($_SESSION)) { session_start(); }

$settings = require 'settings.php';
$auth = new Auth($settings);

try {
    // ini akan handle baik LogoutResponse maupun LogoutRequest
    $auth->processSLO();

    // kalau sampai sini berarti logout sukses
    echo "Logout berhasil";
} catch (Exception $e) {
    echo "Error saat logout: " . $e->getMessage();
}
