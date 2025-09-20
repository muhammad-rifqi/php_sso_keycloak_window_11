<?php
require_once __DIR__ . '/../vendor/autoload.php';

use OneLogin\Saml2\Settings;

$settings = require 'settings.php';
$settings = new Settings($settings, true);

header('Content-Type: text/xml');
echo $settings->getSPMetadata();
