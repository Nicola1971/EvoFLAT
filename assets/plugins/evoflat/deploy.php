<?php
/**
 * EvoFLAT - copies the theme to manager/media/style/EvoFLAT
 *
 * The package is the same for every version of Evolution CMS: here the files of the one in use are chosen. They are copied
 * after the installation, after an update of the theme and when Evolution changes version. Only the files that are
 * different are written, each one in a single step: an interrupted copy is completed by the next page.
 */
if (!defined('IN_MANAGER_MODE') || IN_MANAGER_MODE !== true) {
    die();
}

define('EVOFLAT_STAMP', 'evoflat.json');

/** Folder of the theme for this version of Evolution: 1.4, 3.1 (also 3.2, 3.3...), 3.5 (and later). '' if there is none */
function evoflat_line($modx)
{
    $version = (string)$modx->getVersionData('version');
    foreach (array('3.5' => '3.5', '3.0' => '3.1', '1.4' => '1.4') as $from => $line) {
        if (version_compare($version, $from, '>=')) {
            return is_dir(__DIR__ . '/theme/' . $line) ? $line : '';
        }
    }
    return '';
}

/** Files to copy: path in the theme => file of the package */
function evoflat_files($line)
{
    $files = array();
    // a file is in one of the two folders only. An update does not delete the ones that have been moved to common: if there are
    // two, the one in the folder of the version is an old copy
    foreach (array($line, 'common') as $folder) {
        $root = __DIR__ . '/theme/' . $folder;
        if (!is_dir($root)) {
            continue;
        }
        $all = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
        foreach ($all as $file) {
            if ($file->isFile()) {
                $files[str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1))] = $file->getPathname();
            }
        }
    }
    // templates of Evolution 3 that the theme does not change: always the ones of the installed version
    if ($line === '3.1') {
        $root = MODX_MANAGER_PATH . 'media/style/default/';
        foreach (array('*.tpl', 'chunks/*/*.tpl', 'snippets/*/*.php') as $pattern) {
            foreach ((array)glob($root . $pattern) as $file) {
                $name = substr($file, strlen($root));
                if (!isset($files[$name])) {
                    $files[$name] = $file;
                }
            }
        }
    }
    ksort($files);
    return $files;
}

/**
 * Copies the theme if it is not up to date. Returns '' or the reason why it could not be done:
 * version (no theme for this Evolution), write (folder or file that cannot be written)
 */
function evoflat_deploy($modx)
{
    $line = evoflat_line($modx);
    if ($line === '') {
        return 'version';
    }
    $target = MODX_MANAGER_PATH . 'media/style/EvoFLAT/';
    $stamp = json_decode((string)@file_get_contents($target . EVOFLAT_STAMP), true);
    $files = evoflat_files($line);
    $mark = '';
    foreach ($files as $name => $file) {
        $mark .= $name . filesize($file) . filemtime($file);
    }
    $mark = $line . '-' . md5($mark);
    if (isset($stamp['mark']) && $stamp['mark'] === $mark) {
        return '';
    }
    @set_time_limit(120);
    $folderMode = octdec($modx->getConfig('new_folder_permissions') ?: '0755');
    $fileMode = octdec($modx->getConfig('new_file_permissions') ?: '0644');
    foreach ($files as $name => $file) {
        $to = $target . $name;
        if (is_file($to) && filesize($to) === filesize($file) && md5_file($to) === md5_file($file)) {
            continue;
        }
        if (!is_dir(dirname($to)) && !@mkdir(dirname($to), $folderMode, true) && !is_dir(dirname($to))) {
            return 'write';
        }
        $temp = $to . '.' . uniqid('', true) . '.tmp';
        if (!@copy($file, $temp) || !(@rename($temp, $to) || @copy($temp, $to))) {
            @unlink($temp);
            return 'write';
        }
        if (is_file($temp)) {
            @unlink($temp);
        }
        @chmod($to, $fileMode);
        if (substr($to, -4) === '.php' && function_exists('opcache_invalidate')) {
            @opcache_invalidate($to, true);
        }
    }
    // files of the previous copy that are no longer part of the theme. The ones added by hand are not touched
    foreach (isset($stamp['files']) && is_array($stamp['files']) ? $stamp['files'] : array() as $name) {
        if (is_string($name) && !isset($files[$name]) && strpos($name, '..') === false && is_file($target . $name)) {
            @unlink($target . $name);
            @rmdir(dirname($target . $name));
        }
    }
    $data = json_encode(array('mark' => $mark, 'files' => array_keys($files)), JSON_UNESCAPED_SLASHES);
    return @file_put_contents($target . EVOFLAT_STAMP, $data) === false ? 'write' : '';
}

/** Evolution 3.1 deletes this css when the settings are saved, then writes it again without the files added by the theme */
function evoflat_css($modx)
{
    $name = 'css/styles.min.css';
    $source = __DIR__ . '/theme/' . evoflat_line($modx) . '/' . $name;
    $target = MODX_MANAGER_PATH . 'media/style/EvoFLAT/' . $name;
    if (is_file($source) && is_dir(dirname($target)) && (!is_file($target) || filesize($target) !== filesize($source))) {
        @copy($source, $target);
    }
}

/**
 * Language of the panel: it, de... or en. The page of the system settings puts the settings of the site in $modx->config,
 * so the language chosen by the user is read from the session
 */
function evoflat_lang($modx)
{
    $codes = array('italian' => 'it', 'german' => 'de', 'spanish' => 'es', 'francais' => 'fr', 'nederlands' => 'nl', 'russian' => 'ru', 'ukrainian' => 'uk');
    $lang = empty($_SESSION['mgrUsrConfigSet']['manager_language']) ? $modx->getConfig('manager_language') : $_SESSION['mgrUsrConfigSet']['manager_language'];
    $lang = strtolower(preg_replace('/-utf8$/i', '', (string)$lang));
    return isset($codes[$lang]) && is_file(__DIR__ . '/lang/' . $codes[$lang] . '.php') ? $codes[$lang] : 'en';
}

/** Message for the system settings when the theme could not be copied */
function evoflat_message($modx, $error)
{
    $_flt = array();
    include __DIR__ . '/lang/en.php';
    include __DIR__ . '/lang/' . evoflat_lang($modx) . '.php';
    $line = evoflat_line($modx);
    $text = $error === 'version'
        ? sprintf($_flt['deploy_version'], htmlspecialchars((string)$modx->getVersionData('version'), ENT_QUOTES, 'UTF-8'))
        : sprintf($_flt['deploy_write'], 'manager/media/style/EvoFLAT', 'assets/plugins/evoflat/theme/common', 'assets/plugins/evoflat/theme/' . $line);
    return '<div class="alert alert-danger" style="margin:1rem">' . $text . '</div>';
}
