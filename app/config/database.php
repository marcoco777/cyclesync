<?php
$local = __DIR__ . '/database.local.php';
if (file_exists($local)) {
    return require $local;
}
return require __DIR__ . '/database.example.php';
