<?php
require __DIR__ . '/vkljuci/osnova.php';
if (prijavljen()) {
    preusmeri('navijaci.php#komentarji');
}
$napaka = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    preveriCsrf();
    $email = strtolower(trim(vnos('email')));
    $geslo = vnos('geslo');
    // Preprosta omejitev napačnih prijav v trenutni seji (ni zaščita za javni portal).
    $poskusi = $_SESSION['poskusi'] ?? ['stevilo' => 0, 'zacetek' => time()];
    if (time() - $poskusi['zacetek'] >= 900) {
        $poskusi = ['stevilo' => 0, 'zacetek' => time()];
    }
    if ($poskusi['stevilo'] >= 5) {
        $napaka = 'Preveč neuspešnih prijav v tej seji. Poskusi čez 15 minut od prvega poskusa.';
        http_response_code(429);
    } elseif (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL) || $geslo === '' || strlen($geslo) > 72) {
        $napaka = 'Vnesi veljavno e-pošto in geslo.';
        http_response_code(422);
    } else {
        try {
            $ukaz = baza()->prepare('SELECT id, vzdevek, geslo_hash FROM uporabniki WHERE email = ?');
            $ukaz->execute([$email]);
            $uporabnik = $ukaz->fetch();
            if ($uporabnik && password_verify($geslo, $uporabnik['geslo_hash'])) {
                session_regenerate_id(true);
                $_SESSION['uporabnik_id'] = (int) $uporabnik['id'];
                $_SESSION['vzdevek'] = $uporabnik['vzdevek'];
                $_SESSION['csrf'] = bin2hex(random_bytes(32));
                unset($_SESSION['poskusi']);
                obvestilo('Uspešno si se prijavil. Zdaj lahko objaviš komentar.');
                preusmeri('navijaci.php#komentarji');
            }
            $poskusi['stevilo']++;
            $napaka = 'Napačna e-pošta ali geslo.';
            http_response_code(422);
        } catch (PDOException $izjema) {
            napakaBaze($izjema);
        }
    }
    $_SESSION['poskusi'] = $poskusi;
}
$naslov = 'Prijava';
$stran = 'prijava.php';
require __DIR__ . '/vkljuci/glava.php';
?>
<section class="naslov-strani">
    <p class="nadnaslov">DOBRODOŠEL NAZAJ</p>
    <h1>Prijava</h1>
    <p>Prijavi se z e-pošto in geslom.</p>
</section>
<section class="kartica obrazec-racun" aria-label="Prijavni obrazec">
    <?php if ($napaka !== ''): ?><p class="obvestilo napaka" role="alert"><?= izpis($napaka) ?></p><?php endif; ?>
    <form method="post" action="prijava.php">
        <input type="hidden" name="csrf" value="<?= izpis($_SESSION['csrf']) ?>">
        <label for="prijava-email">E-pošta</label>
        <input id="prijava-email" name="email" type="email" maxlength="254" value="<?= izpis($email) ?>" autocomplete="username" required>
        <label for="prijava-geslo">Geslo</label>
        <input id="prijava-geslo" name="geslo" type="password" maxlength="72" autocomplete="current-password" required>
        <button class="gumb" type="submit">Prijavi se</button>
    </form>
    <p class="drobno">Še nimaš računa? <a href="registracija.php">Registriraj se.</a></p>
</section>
<?php require __DIR__ . '/vkljuci/noga.php'; ?>
