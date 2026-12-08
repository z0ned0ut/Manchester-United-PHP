<?php
require __DIR__ . '/vkljuci/osnova.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Za odjavo uporabi gumb Odjava.');
}
preveriCsrf();
$_SESSION = [];
session_regenerate_id(true);
$_SESSION['csrf'] = bin2hex(random_bytes(32));
obvestilo('Uspešno si se odjavil.');
preusmeri('index.php');
