<?php
/**
 * EvoFLAT usa ajax.php del tema default, così segue gli aggiornamenti di Evolution CMS.
 * I percorsi relativi di quel file valgono anche da questa cartella.
 */
if (is_file(__DIR__ . '/../default/ajax.php')) {
    include __DIR__ . '/../default/ajax.php';
}
