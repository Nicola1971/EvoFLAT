/**
 * Flat-SystemSettings
 *
 * Add EvoFLAT theme settings in system settings
 *
 * @category plugin
 * @version 2.0.0
 * @author Nicola Lambathakis (www.tattoocms.it) 
 * @internal @properties &pname=Settings Tab Title;text;EvoFlat Theme;
 * @internal @events OnMiscSettingsRender,OnManagerPageInit
 * @internal @modx_category Admin
 * @internal @installset base, sample
 * @internal    @disabled 0
 * @lastupdate  01-01-2027
 * @documentation Requirements: Evolution CMS 1.4.x CE and PHP 7.4+. Included in the EvoFLAT manager theme
 * @documentation https://github.com/Nicola1971/EvoFLAT/
 * @reportissues https://github.com/Nicola1971/EvoFLAT/issues
 */

// the settings are in panel.php, the variants are saved and deleted by variants.php
if ($modx->getConfig('manager_theme') !== 'EvoFLAT') {
    return;
}
$dir = MODX_BASE_PATH . 'assets/plugins/flatsystem/';
if ($modx->event->name === 'OnMiscSettingsRender') {
    $modx->event->output(include $dir . 'panel.php');
} elseif ($modx->event->name === 'OnManagerPageInit' && isset($_POST['flt_variant'])) {
    include $dir . 'variants.php';
}
