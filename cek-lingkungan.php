<?php
header("Content-Type: text/plain; charset=UTF-8");
echo "Versi PHP: " . PHP_VERSION . PHP_EOL;
echo "MySQLi: " . (extension_loaded("mysqli") ? "tersedia" : "belum tersedia") . PHP_EOL;
echo "mbstring: " . (function_exists("mb_strlen") ? "tersedia" : "belum tersedia") . PHP_EOL;
?>
