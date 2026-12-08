<?php
require __DIR__ . '/vkljuci/osnova.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Za brisanje uporabi gumb pri komentarju.');
}
if (!administrator()) {
    http_response_code(403);
    exit('Brisanje komentarjev je dovoljeno samo administratorju.');
}
preveriCsrf();
$id = filter_var(vnos('komentar_id'), FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(422);
    exit('Neveljaven komentar.');
}
try {
    $ukaz = baza()->prepare('DELETE FROM komentarji WHERE id = ?');
    $ukaz->execute([$id]);
    obvestilo($ukaz->rowCount() > 0 ? 'Komentar je izbrisan.' : 'Komentar je bil že odstranjen.');
    preusmeri('navijaci.php#komentarji');
} catch (PDOException $napaka) {
    napakaBaze($napaka);
}
