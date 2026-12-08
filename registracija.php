<?php
require __DIR__ . '/vkljuci/osnova.php';
if (prijavljen()) {
    preusmeri('navijaci.php#komentarji');
}
$napaka = '';
$vzdevek = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    preveriCsrf();
    $vzdevek = trim(vnos('vzdevek'));
    $email = strtolower(trim(vnos('email')));
    $geslo = vnos('geslo');
    $ponovitev = vnos('ponovitev');

    if (!preg_match('//u', $vzdevek) || dolzina($vzdevek) < 2 || dolzina($vzdevek) > 40) {
        $napaka = 'Vzdevek mora imeti od 2 do 40 znakov.';
    } elseif (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $napaka = 'Vnesi veljaven e-poštni naslov.';
    } elseif ($email === 'admin@gmail.com') {
        $napaka = 'Ta e-pošta je rezervirana za šolski administratorski račun.';
    } elseif (!preg_match('//u', $geslo) || dolzina($geslo) < 8 || strlen($geslo) > 72 || strpos($geslo, "\0") !== false) {
        $napaka = 'Geslo mora imeti vsaj 8 znakov in največ 72 bajtov. Pri šumnikih in emoji je bajtov več kot znakov.';
    } elseif ($geslo !== $ponovitev) {
        $napaka = 'Gesli se ne ujemata.';
    } else {
        try {
            $ukaz = baza()->prepare('INSERT INTO uporabniki (vzdevek, email, geslo_hash) VALUES (?, ?, ?)');
            $ukaz->execute([$vzdevek, $email, password_hash($geslo, PASSWORD_DEFAULT)]);
            obvestilo('Registracija je uspela. Zdaj se prijavi z e-pošto in geslom.');
            preusmeri('prijava.php');
        } catch (PDOException $izjema) {
            if ((int) ($izjema->errorInfo[1] ?? 0) === 1062) {
                $napaka = 'Račun s tem e-poštnim naslovom že obstaja.';
            } else {
                napakaBaze($izjema);
            }
        }
    }
    http_response_code(422);
}
$naslov = 'Registracija';
$stran = 'registracija.php';
require __DIR__ . '/vkljuci/glava.php';
?>
<section class="naslov-strani">
    <p class="nadnaslov">PRIDRUŽI SE NAVIJAČEM</p>
    <h1>Registracija</h1>
    <p>Ustvari račun za objavljanje komentarjev.</p>
</section>
<section class="kartica obrazec-racun" aria-label="Registracijski obrazec">
    <?php if ($napaka !== ''): ?><p class="obvestilo napaka" role="alert"><?= izpis($napaka) ?></p><?php endif; ?>
    <form method="post" action="registracija.php">
        <input type="hidden" name="csrf" value="<?= izpis($_SESSION['csrf']) ?>">
        <label for="vzdevek">Javni vzdevek</label>
        <input id="vzdevek" name="vzdevek" type="text" minlength="2" maxlength="40" value="<?= izpis($vzdevek) ?>" autocomplete="nickname" required>
        <label for="registracija-email">E-pošta</label>
        <input id="registracija-email" name="email" type="email" maxlength="254" value="<?= izpis($email) ?>" autocomplete="email" required>
        <label for="registracija-geslo">Geslo (vsaj 8 znakov)</label>
        <input id="registracija-geslo" name="geslo" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
        <label for="ponovitev">Ponovi geslo</label>
        <input id="ponovitev" name="ponovitev" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
        <p class="drobno">Ob komentarju se prikaže vzdevek, ne e-pošta. Za šolski preizkus uporabi izmišljeno e-pošto in geslo, ki ga ne uporabljaš drugje. Potrditev e-pošte ni vključena.</p>
        <button class="gumb" type="submit">Ustvari račun</button>
    </form>
    <p class="drobno">Že imaš račun? <a href="prijava.php">Prijavi se.</a></p>
</section>
<?php require __DIR__ . '/vkljuci/noga.php'; ?>
