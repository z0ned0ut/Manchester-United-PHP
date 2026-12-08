<?php
$nastavitve = [
    'host' => '127.0.0.1',
    'port' => 3306,
    'baza' => 'rso_manchester_united',
    'uporabnik' => 'root',
    'geslo' => ''
];

// Zasebne nastavitve za drug računalnik niso vključene v Git.
if (is_file(__DIR__ . '/config.local.php')) {
    $nastavitve = array_replace($nastavitve, require __DIR__ . '/config.local.php');
}
