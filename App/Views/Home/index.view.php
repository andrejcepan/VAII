<?php

/** @var \Framework\Support\LinkGenerator $link */
?>
<section class="welcome">
    <h1>Všetko pre váš futbal</h1>
    <p>Základné vybavenie pre rekreačných aj aktívnych futbalistov na jednom mieste.</p>
    <a class="button primary" href="<?= e($link->url('product.index')) ?>">Prezrieť produkty</a>
</section>

<section id="ponuka" aria-labelledby="ponuka-title">
    <h2 id="ponuka-title">Ponuka produktov</h2>
    <div class="categories">
        <article class="panel">
            <h3>Kopačky</h3>
            <p>Obuv na tréningy aj zápasy.</p>
        </article>
        <article class="panel">
            <h3>Lopty</h3>
            <p>Futbalové lopty pre každú hru.</p>
        </article>
        <article class="panel">
            <h3>Chrániče a doplnky</h3>
            <p>Vybavenie pre pohodlie a ochranu.</p>
        </article>
    </div>
</section>
<p class="note">Produkty si môžete prezerať aj bez prihlásenia. Ponuku spravuje prihlásený správca. Košík je zatiaľ ukážka bez nákupných funkcií.</p>
