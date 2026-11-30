<?php

/** @var \Framework\Http\HttpException $exception */
/** @var \Framework\Support\LinkGenerator $link */
?>
<h1>Chyba <?= e($exception->getCode()) ?></h1>
<?php if ($exception->getCode() === 403): ?>
    <p>Na túto operáciu nemáte oprávnenie alebo platnosť formulára vypršala.</p>
<?php elseif ($exception->getCode() === 404): ?>
    <p>Požadovaná stránka alebo záznam neexistuje.</p>
<?php elseif ($exception->getCode() === 405): ?>
    <p>Táto operácia nepodporuje použitý spôsob odoslania požiadavky.</p>
<?php else: ?>
    <p>Požiadavku sa nepodarilo spracovať. Skúste to neskôr.</p>
<?php endif; ?>
<a class="button" href="<?= e($link->url('product.index')) ?>">Späť na produkty</a>
