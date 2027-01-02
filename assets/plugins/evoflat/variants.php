<?php
/**
 * EvoFLAT control panel - personal variants: save and delete, in assets/evoflat/
 * Called by the panel (POST to the page of the system settings), the answer is json
 */
if (!defined('IN_MANAGER_MODE') || IN_MANAGER_MODE !== true || !isset($modx)) {
    die();
}

$answer = function (array $data) {
    while (ob_get_level()) {
        ob_end_clean();
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
};
$post = function ($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : '';
};

if (!$modx->hasPermission('settings') || empty($_SESSION['flt_token']) || !hash_equals($_SESSION['flt_token'], $post('token'))) {
    $answer(array('ok' => false, 'error' => 'denied'));
}

$dir = MODX_BASE_PATH . 'assets/evoflat/';

if ($post('flt_variant') === 'delete') {
    $file = $post('file');
    // only the files listed in the panel
    if (!in_array($file, array_map('basename', (array)glob($dir . '*.json')), true)) {
        $answer(array('ok' => false, 'error' => 'missing'));
    }
    $answer(array('ok' => @unlink($dir . $file), 'error' => 'write'));
}

// save. The file is written again from the values that are known, nothing else of the received text is kept
$data = strlen($post('data')) < 262144 ? json_decode($post('data'), true) : null;
if (!is_array($data) || !isset($data['theme'], $data['settings']) || $data['theme'] !== 'EvoFLAT' || !is_array($data['settings'])) {
    $answer(array('ok' => false, 'error' => 'wrong'));
}
$text = function ($key, $length) use ($data) {
    return isset($data[$key]) && is_string($data[$key]) ? trim(mb_substr(preg_replace('/\s+/u', ' ', strip_tags($data[$key])), 0, $length, 'UTF-8')) : '';
};
$name = $text('name', 60);
if ($name === '') {
    $answer(array('ok' => false, 'error' => 'name'));
}
$settings = array();
foreach ($data['settings'] as $key => $value) {
    if (preg_match('/^flt_[a-z_-]{1,60}$/', (string)$key) && is_scalar($value)) {
        $settings[$key] = (string)$value;
    }
}
$variant = array('theme' => 'EvoFLAT', 'version' => $text('version', 20), 'name' => $name, 'author' => $text('author', 60), 'description' => $text('description', 200));
// light or dark mode of the first opening
if (isset($data['mode']) && in_array((int)$data['mode'], array(1, 2, 3, 4), true)) {
    $variant['mode'] = (int)$data['mode'];
}
$variant['settings'] = (object)$settings;

$ascii = function_exists('iconv') ? (string)@iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $name) : $name;
$file = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(preg_replace('/[\'`"^~]/', '', $ascii))), '-');
$file = ($file !== '' ? $file : 'variant-' . substr(md5($name), 0, 8)) . '.json';
// the same name keeps its file, also when it was copied by hand with another file name
foreach ((array)glob($dir . '*.json') as $path) {
    $old = json_decode((string)@file_get_contents($path), true);
    if (isset($old['name']) && $old['name'] === $name) {
        $file = basename($path);
        break;
    }
}
if (is_file($dir . $file) && $post('overwrite') !== '1') {
    $answer(array('ok' => false, 'error' => 'exists', 'name' => $name));
}
if (!is_dir($dir)) {
    @mkdir($dir, octdec($modx->getConfig('new_folder_permissions') ?: '0755'), true);
}
if (@file_put_contents($dir . $file, json_encode($variant, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE)) === false) {
    $answer(array('ok' => false, 'error' => 'write'));
}
$answer(array('ok' => true, 'file' => $file, 'variant' => $variant));
