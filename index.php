<?php
require __DIR__ . '/vkljuci/osnova.php';
$naslov = 'Domov';
$stran = 'index.php';
require __DIR__ . '/vkljuci/glava.php';
?>
    <section class="uvod">
        <div class="uvod-besedilo">
            <p class="nadnaslov">MANCHESTER · OD LETA 1878</p>
            <h1>En klub.<br>Veliko zgodb.</h1>
            <p>Dobrodošel na strani o Manchester Unitedu. Spoznaj klub, njegove zgodovinske trenutke in igralce, ki so pustili svoj pečat.</p>
            <a class="gumb" href="zgodovina.php">Razišči zgodovino →</a>
            <a class="besedilna-povezava" href="#o-klubu">O klubu ↓</a>
        </div>
        <figure>
            <img src="slike/photo-1649771542579-f29502b6bf20.avif" alt="Slika Old Trafforda" width="800" height="560">
            <figcaption>Old Trafford · Theatre of Dreams</figcaption>
        </figure>
    </section>
    <section class="podatki" aria-label="Pomembna leta">
        <article><strong>1878</strong><p>Ustanovitev kluba</p></article>
        <article><strong>1910</strong><p>Selitev na Old Trafford</p></article>
        <article><strong>1999</strong><p>Znameniti trojček</p></article>
    </section>
    <section id="o-klubu" class="dva-stolpca razmik">
        <article>
            <p class="nadnaslov">RDEČI VRAGI</p>
            <h2>Klub z dolgo tradicijo</h2>
            <p>Manchester United je angleški nogometni klub iz Manchestra. Nastal je pod imenom Newton Heath, leta 1902 pa dobil ime Manchester United.</p>
            <p>Njegov domači stadion je Old Trafford. Klubske barve so rdeča, bela in črna, navijači pa ekipo poznajo tudi kot »Red Devils«.</p>
        </article>
        <aside class="kartica">
            <h2>Na tej strani</h2>
            <ul class="seznam">
                <li>Zgodovinski mejniki kluba</li>
                <li>Pregled izbranih klubskih legend</li>
                <li>Iskanje igralcev in navijaški obrazec</li>
            </ul>
            <a href="navijaci.php">Obišči navijaški kotiček →</a>
        </aside>
    </section>
<?php require __DIR__ . '/vkljuci/noga.php'; ?>

