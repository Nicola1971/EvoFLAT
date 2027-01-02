/**
 * EvoFLAT
 *
 * Control panel and styles of the EvoFLAT manager theme
 *
 * @category plugin
 * @version 2.0.0
 * @author Nicola Lambathakis (www.tattoocms.it)
 * @internal @properties &pname=Settings Tab Title;text;EvoFLAT Theme;
 * @internal @events OnManagerLoginFormPrerender,OnManagerMainFrameHeaderHTMLBlock,OnManagerTopPrerender,OnManagerPageInit,OnMiscSettingsRender
 * @internal @modx_category Admin
 * @internal @legacy_names Flat-SystemSettings,Flat-SystemSettings-Render
 * @internal @installset base, sample
 * @internal    @disabled 0
 * @lastupdate  01-01-2027
 * @documentation Requirements: Evolution CMS 1.4.x CE or 3.1.x CE and PHP 7.4+
 * @documentation https://github.com/Nicola1971/EvoFLAT/
 * @reportissues https://github.com/Nicola1971/EvoFLAT/issues
 */

// deploy.php copies the theme to the manager folder, panel.php is the control panel, variants.php saves the variants,
// render.php prints the chosen styles
$dir = MODX_BASE_PATH . 'assets/plugins/evoflat/';
if (!is_file($dir . 'deploy.php')) {
    return;
}
$event = $modx->event->name;
$inUse = $modx->getConfig('manager_theme') === 'EvoFLAT';
$page = isset($_REQUEST['a']) ? (int)$_REQUEST['a'] : 0;

// the theme is copied in the dashboard and in the system settings, where it is chosen. When it is already in use also
// when the manager is opened: after an update the new files are there before the browser asks for them
if ($event === 'OnMiscSettingsRender' || ($event === 'OnManagerPageInit' && in_array($page, array(2, 17), true)) || ($event === 'OnManagerTopPrerender' && $inUse)) {
    include_once $dir . 'deploy.php';
    $error = evoflat_deploy($modx);
    if ($event === 'OnMiscSettingsRender' && $error !== '') {
        $modx->event->output(evoflat_message($modx, $error));
    }
}
if (!$inUse) {
    return;
}
switch ($event) {
    case 'OnMiscSettingsRender':
        $modx->event->output(include $dir . 'panel.php');
        break;
    case 'OnManagerPageInit':
        include_once $dir . 'deploy.php';
        evoflat_css($modx);
        if (isset($_POST['flt_variant'])) {
            include $dir . 'variants.php';
        }
        break;
    default:
        include $dir . 'render.php';
}
