<?php

$temperature = $_GET['temperature'] ?? 0;
$ph = $_GET['ph'] ?? 0;

echo "OK";
echo "\nTemp: " . $temperature;
echo "\nPH: " . $ph;

?>