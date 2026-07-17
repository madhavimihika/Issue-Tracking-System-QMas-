<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('db')->statement('DROP TABLE IF EXISTS complaints');
echo "Table dropped successfully!";
?>
