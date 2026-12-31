/**
 * Flat-SystemSettings
 *
 * Add EvoFLAT theme settings in system settings
 *
 * @category plugin
 * @version 2.0.0
 * @author Nicola Lambathakis (www.tattoocms.it) 
 * @internal @properties &pname=Settings Tab Title;text;EvoFlat Theme;
 * @internal @events OnMiscSettingsRender
 * @internal @modx_category Admin
 * @internal @installset base, sample
 * @internal    @disabled 0
 * @lastupdate  31-12-2026
 * @documentation Requirements: Evolution CMS 1.4.x CE and PHP 7.4+. Included in the EvoFLAT manager theme
 * @documentation https://github.com/Nicola1971/EvoFLAT/
 * @reportissues https://github.com/Nicola1971/EvoFLAT/issues
 */

// get language
global $_lang;
$manager_theme = $modx->getConfig('manager_theme');
if($manager_theme == "EvoFLAT") {
$version = '2.0.0';
// saved value of a setting ('' if it has not been saved yet)
$flt = function ($key) use ($modx) {
    return isset($modx->config[$key]) ? (string)$modx->config[$key] : '';
};
$esc = function ($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
};
// default colors: read from the theme, so they are defined only there
$fltDefaults = array();
$fltVarsFile = MODX_MANAGER_PATH . 'media/style/EvoFLAT/css/variables.css';
if (is_file($fltVarsFile) && preg_match_all('/--([a-z-]+)\s*:\s*([^;]+);/', file_get_contents($fltVarsFile), $fltMatches)) {
    $fltDefaults = array_combine($fltMatches[1], array_map('trim', $fltMatches[2]));
}
if (isset($fltDefaults['main-color'])) {
    $fltDefaults += array('title-icon-color' => $fltDefaults['main-color'], 'menu-hover-color' => $fltDefaults['main-color'], 'loginbox-color' => $fltDefaults['main-color']);
}
$fltNumber = function ($name, $fallback) use (&$fltDefaults) {
    return isset($fltDefaults[$name]) ? (float)$fltDefaults[$name] : $fallback;
};
// these follow the Main Color, when it is saved
$fltFollowMain = array('flt_main-menu-color', 'flt_menu-hover-color', 'flt_loginbox-color', 'flt_selected-tabs-color', 'flt_dark-selected-tabs-color', 'flt_title-icon-color');
$e = &$modx->Event;
// texts of the panel: English, then the language of the manager if it has been translated
$_flt = array();
include MODX_BASE_PATH . 'assets/plugins/flatsystem/lang/en.php';
$fltLangs = array('italian' => 'it', 'german' => 'de', 'spanish' => 'es', 'francais' => 'fr', 'nederlands' => 'nl', 'russian' => 'ru', 'ukrainian' => 'uk');
$fltLang = strtolower(preg_replace('/-utf8$/i', '', (string)$modx->getConfig('manager_language')));
if (isset($fltLangs[$fltLang]) && is_file(MODX_BASE_PATH . 'assets/plugins/flatsystem/lang/' . $fltLangs[$fltLang] . '.php')) {
    include MODX_BASE_PATH . 'assets/plugins/flatsystem/lang/' . $fltLangs[$fltLang] . '.php';
}
$t = function ($key) use ($_flt) {
    return isset($_flt[$key]) ? $_flt[$key] : $key;
};
$js = function ($key) use ($t) {
    return json_encode($t($key), JSON_HEX_TAG | JSON_HEX_AMP);
};
$output = "";
$cssOutput = "";
$settings='col_main~flt_main-color||col_menu~flt_main-menu-color||col_menu_dark~flt_dark-main-menu-color||col_menu_hover~flt_menu-hover-color||col_tree~flt_item-tree-color||col_tree_dark~flt_dark-item-tree-color||col_tabs~flt_selected-tabs-color||col_tabs_dark~flt_dark-selected-tabs-color||col_title~flt_title-icon-color||col_title_dark~flt_dark-title-icon-color||col_links~flt_links-color||col_links_dark~flt_dark-links-color||col_hover~flt_links-hover-color||col_hover_dark~flt_dark-links-hover-color||col_login~flt_loginbox-color';
if ($e->name == 'OnMiscSettingsRender'){
$settingsArr = !empty($settings) ? explode('||',$settings) : array('Example custom setting~custom_st_example');
$tabname = !empty($pname) ? $pname : 'EvoFlat Theme';
$output .= '</td></tr></table></div>';
$output .= '
<style>
.hidden {display:none;}
.flt-default, .flt-reset {display:inline-block; vertical-align:middle; margin-left:12px; font-size:0.75rem;}
.themeSettings td .flt-step {padding:0; width:1.6rem; height:1.6rem; line-height:1.5rem; margin:0 0.35rem; font-size:1rem; vertical-align:middle;}
.themeSettings td .flt-step:first-child {margin-left:0;}
.themeSettings td label {margin-bottom:0;}
.themeSettings .displaytextsize, .themeSettings .displaymenusize {vertical-align:middle; margin-left:0;}
.flt-image {width:20rem!important;}
.flt-preview {display:inline-block; vertical-align:middle; margin-left:10px; padding:4px 8px; border-radius:4px; background-color:#8a93a0;}
.flt-preview img {display:block; max-width:12rem; max-height:2.5rem;}
.themeSettings .flt-value {vertical-align:middle;}
.flt-presets .btn {margin:0 0.15rem 0.3rem;}
.flt-preset i, .flt-default i {display:inline-block; width:16px; height:16px; margin-right:6px; border:1px solid rgba(128,128,128,0.5); border-radius:50%; vertical-align:middle;}
table.themeSettings {width:98%; margin:auto;}
table.themeSettings th{height:20px}
.displaytextsize, .displaymenusize {display:inline-block;vertical-align:top;padding: -4px 0 3px 8px ; margin-left:8px;}
.pull-right {display:block;float:right;}
</style>';
$output .= '<div style="display: block;" class="tab-page" id="tabPage4b"><h2 class="tab"><i class="fa fa-paint-brush" aria-hidden="true"></i> '.$tabname.' </h2><script type="text/javascript">tpSettings.addTabPage( document.getElementById( "tabPage4b" ) );</script>';
if (!is_file($fltVarsFile)) {
    $output .= '<p class="alert alert-danger" style="margin:1rem">'.$t('files_old').'</p>';
}
$output .= '<div class="tab-pane" id="tab-pane-1"><div class="tab-page"><h2 class="tab"><i class="fa fa-paint-brush" aria-hidden="true"></i> '.$t('tab_colors').'</h2>';
// main, tree and links, dark tree and links, links hover, dark links hover. The other colors follow the main color
$fltPresets = array(
    'EvoFLAT'  => array('#0e80cb'),
    'Emerald'  => array('#0f7b5f', '#0f7b5f', '#34d399', '#0a5a45', '#6ee7b7'),
    'Indigo'   => array('#3f51b5', '#3f51b5', '#8fa2ff', '#2c3a8c', '#b3c0ff'),
    'Purple'   => array('#6b3fa0', '#6b3fa0', '#b794f4', '#4d2b78', '#d0b8fa'),
    'Crimson'  => array('#b3263a', '#b3263a', '#ff8a95', '#861a2a', '#ffb0b8'),
    'Orange'   => array('#b8500b', '#b8500b', '#f6a35c', '#8a3b06', '#fac08e'),
    'Slate'    => array('#475569', '#475569', '#94a3b8', '#27313f', '#c3ccd9'),
);
$presetsRow = '<tr><td class="warning">'.$t('presets').'<br><small class="text-muted">'.$t('presets_help').'</small></td><td class="flt-presets">';
foreach ($fltPresets as $name => $c) {
    $colors = isset($c[1]) ? array('flt_main-color' => $c[0], 'flt_item-tree-color' => $c[1], 'flt_links-color' => $c[1], 'flt_dark-item-tree-color' => $c[2], 'flt_dark-links-color' => $c[2], 'flt_links-hover-color' => $c[3], 'flt_dark-links-hover-color' => $c[4]) : array();
    $presetsRow .= '<a href="javascript:;" class="btn btn-secondary flt-preset" data-colors="' . $esc(json_encode((object)$colors)) . '"><i style="background-color:' . $c[0] . '"></i>' . $name . '</a> ';
}
$presetsRow .= '</td></tr><tr><td colspan="2"><div class="split"></div></td></tr>';
$output .= '<table class="themeSettings" border="0" cellpadding="3" cellspacing="0"><thead><th width="25%"></th><th></th></thead><tbody>' . $presetsRow;
foreach($settingsArr as $key => $st_row){
    $st_label_arr = explode('~',$st_row);
    $custom_st_label = trim($st_label_arr[0]);
    $custom_st_name = isset($st_label_arr[1]) ? $st_label_arr[1] : 'custom_st';
    $custom_st_value = $esc(trim($flt($custom_st_name)));
    // flt_dark-item-tree-color -> darkness-item-tree-color
    $default_name = preg_replace('/^dark-/', 'darkness-', substr($custom_st_name, 4));
    $default_color = isset($fltDefaults[$default_name]) ? $fltDefaults[$default_name] : '';
    $default_label = $t('default');
    if (in_array($custom_st_name, $fltFollowMain) && trim($flt('flt_main-color')) !== '') {
        $default_color = trim($flt('flt_main-color'));
        $default_label = $t('default_main');
    }
    if ($custom_st_name === 'flt_dark-main-menu-color') {
        $default_color = trim($flt('flt_main-menu-color')) !== '' ? trim($flt('flt_main-menu-color')) : (trim($flt('flt_main-color')) !== '' ? trim($flt('flt_main-color')) : (isset($fltDefaults['main-menu-color']) ? $fltDefaults['main-menu-color'] : ''));
        $default_label = $t('default_menu');
    }
    if ($custom_st_name === 'flt_dark-links-color' && trim($flt('flt_links-color')) !== '') {
        $default_color = trim($flt('flt_links-color'));
        $default_label = $t('default_links');
    }
    $default_html = $default_color === '' ? '' : ' <a href="javascript:;" class="flt-default" data-target="'.$custom_st_name.'" title="'.$esc($t('use_default_color')).'"><i style="background-color:'.$esc($default_color).'"></i>'.$default_label.': '.$esc($default_color).'</a>';
    $output .= '<tr><td class="warning" nowrap="">'.$esc($t($custom_st_label)).' <br/><small>[('.$custom_st_name.')]  <span class="text-muted">'.$t('saved_color').' '.($custom_st_value !== '' ? $custom_st_value : $t('none')).'</span></small></td>
        <td><input class="setting_color startEmpty" id="'.$custom_st_name.'" type="text" value="'.$custom_st_value.'" name="'.$custom_st_name.'" onchange="documentDirty=true;">'.$default_html.'</td></tr><tr><td colspan="2"><div class="split"></div></td></tr>';
}
$output .= '</tbody></table></div>';
if ($flt('flt_show_login_logo') == '1' or $flt('flt_show_login_logo') == '') {
$yes_show_Loginlogo = 'checked="checked"';
$no_show_Loginlogo = '';
}
else
 {
$yes_show_Loginlogo = '';
$no_show_Loginlogo = 'checked="checked"';
}


if ($flt('flt_show_login_bg') == '1' or $flt('flt_show_login_bg') == '') {
$yes_show_Loginbg = 'checked="checked"';
$no_show_Loginbg = '';
}
else
 {
$yes_show_Loginbg = '';
$no_show_Loginbg = 'checked="checked"';
}
	
if ($flt('flt_show_loader') == '1' or $flt('flt_show_loader') == '') {
$yes_show_loader = 'checked="checked"';
$no_show_loader = '';
}
else
 {
$yes_show_loader = '';
$no_show_loader = 'checked="checked"';
}	
if ($flt('flt_main_font_size') == '') {
$main_font_val = $fltNumber('main-font-size', 0.8125);
}
else
 {
$main_font_val = $esc($flt('flt_main_font_size'));
}
	
if ($flt('flt_menu_font_size') == '') {
$menu_font_val = $fltNumber('main-menu-font-size', 0.9);
}
else
 {
$menu_font_val = $esc($flt('flt_menu_font_size'));
}
if($flt('flt_loginbox_opacity') == '')
{ $loginbox_opacity = '0.85'; }
else { 
$loginbox_opacity = ''.$esc($flt('flt_loginbox_opacity')).''; 
} 
	
// [ Style tab ]
$fltChoices = array(
    'flt_tabs_style' => array($t('tabs'), $t('tabs_help'), array('' => $t('tabs_block'), 'line' => $t('tabs_line'), 'soft' => $t('tabs_soft'), 'bordered' => $t('tabs_bordered'))),
    'flt_buttons_style' => array($t('buttons'), $t('buttons_help'), array('' => $t('buttons_colored'), 'simple' => $t('buttons_simple'))),
    'flt_menu_height' => array($t('menu_height'), $t('menu_height_help'), array('' => $t('menu_comfortable'), 'compact' => $t('menu_compact'))),
    'flt_menu_icons' => array($t('menu_icons'), $t('menu_icons_help'), array('' => $t('menu_text'), 'icons' => $t('menu_icons_text'))),
    'flt_menu_borders' => array($t('menu_borders'), $t('menu_borders_help'), array('' => $t('borders_visible'), 'none' => $t('borders_none'))),
    'flt_title_icon' => array($t('title_icons'), $t('title_icons_help'), array('' => $t('title_circle'), 'filled' => $t('title_filled'), 'soft' => $t('title_soft'), 'plain' => $t('title_plain'), 'grey' => $t('title_grey'))),
    'flt_icon_set' => array($t('icon_set'), $t('icon_set_help'), array('' => $t('icon_fa'), 'tabler' => 'Tabler Icons', 'bootstrap' => 'Bootstrap Icons')),
    'flt_home_tab' => array($t('home_tab'), $t('home_tab_help'), array('' => $t('home_tab_show'), 'hide' => $t('logo_hide'))),
    'flt_theme_button' => array($t('theme_button'), $t('theme_button_help'), array('' => $t('theme_button_tree'), 'menu' => $t('theme_button_menu'))),
    'flt_auto_mode' => array($t('auto_mode'), $t('auto_mode_help'), array('' => $_lang['no'], '1' => $_lang['yes'])),
);
$output .= '<div class="tab-page"><h2 class="tab"><i class="fa fa-adjust" aria-hidden="true"></i> '.$t('tab_style').'</h2>';
$output .= '<table class="themeSettings" border="0" cellpadding="3" cellspacing="0"><thead><th width="25%"></th><th></th></thead><tbody>';
foreach ($fltChoices as $key => $choice) {
    $output .= '<tr><td nowrap class="warning">' . $choice[0] . '<br><small>[(' . $key . ')]</small></td><td><select name="' . $key . '" size="1" class="inputBox" style="width:auto;min-width:16rem" onchange="documentDirty=true;">';
    foreach ($choice[2] as $value => $label) {
        $output .= '<option value="' . $value . '"' . ($flt($key) === (string)$value ? ' selected="selected"' : '') . '>' . $label . '</option>';
    }
    $output .= '</select></td></tr><tr><td width="200">&nbsp;</td><td class="comment">' . $choice[1] . '</td></tr><tr><td colspan="2"><div class="split"></div></td></tr>';
}
$output .= '<tr><td nowrap class="warning">'.$t('tree_buttons').'<br><small>[(flt_tree_images)] [(flt_tree_files)] [(flt_tree_elements)]</small></td><td>';
foreach (array('images' => $_lang['images_management'], 'files' => $_lang['files_management'], 'elements' => $_lang['element_management']) as $key => $label) {
    // the hidden field saves 0 when the box is not checked
    $output .= '<label style="margin-right:1.25rem"><input type="hidden" name="flt_tree_' . $key . '" value="0"><input type="checkbox" name="flt_tree_' . $key . '" value="1"' . ($flt('flt_tree_' . $key) !== '0' ? ' checked="checked"' : '') . ' onchange="documentDirty=true;"> ' . $label . '</label>';
}
$output .= '</td></tr><tr><td width="200">&nbsp;</td><td class="comment">'.$t('tree_buttons_help').'</td></tr><tr><td colspan="2"><div class="split"></div></td></tr>';
$radius_val = is_numeric($flt('flt_radius')) ? (float)$flt('flt_radius') : $fltNumber('radius', 0.25);
$output .= '<tr><td nowrap class="warning">'.$t('radius').'<br><small>[(flt_radius)]</small></td><td><input class="rangeRadius" type="range" min="0" max="0.75" step="0.05" data-step="0.05" data-default="' . $fltNumber('radius', 0.25) . '" value="' . $radius_val . '" name="flt_radius" onchange="documentDirty=true;"> <span class="displayradius">' . $radius_val . 'rem</span></td></tr>
<tr><td width="200">&nbsp;</td><td class="comment">'.$t('radius_help').'</td></tr><tr><td colspan="2"><div class="split"></div></td></tr>';
$output .= '<tr>
            <td nowrap class="warning">'.$t('preloader').'<br>
                <small>[(flt_show_loader)]</small>
            </td>
            <td>
                <label><input type="radio" name="flt_show_loader" value="1" '.$yes_show_loader.' />
                    '.$_lang['yes'].'</label>
                <br />
                <label><input type="radio" name="flt_show_loader" value="0" '.$no_show_loader.' />
                    '.$_lang['no'].'
                </label>
            </td>
        </tr>
        <tr>
            <td width="200">&nbsp;</td>
            <td class="comment">'.$t('preloader_help').'</td>
        </tr>
        <tr><td colspan="2"><div class="split"></div></td></tr>
		';
$output .= '</tbody></table></div>';
$output .= '<div class="tab-page"><h2 class="tab"><i class="fa fa-font" aria-hidden="true"></i> '.$t('tab_fonts').'</h2>';
$output .= '<table class="themeSettings" border="0" cellpadding="3" cellspacing="0"><thead><th width="25%"></th><th></th></thead><tbody>';
$output .= '<tr>
            <td nowrap class="warning">'.$t('font_family').'<br>
                <small>[(flt_main_font)] <span class="text-muted">'.$t('saved_font').' '.($flt('flt_main_font') !== '' ? $esc($flt('flt_main_font')) : $t('none')).'</span></small>
            </td>
            <td>
                <label><input id="flt_main_font" name="flt_main_font" type="text" value="'.$esc($flt('flt_main_font')).'" onchange="documentDirty=true;"></label>
            </td>
        </tr>
        <tr>
            <td width="200">&nbsp;</td>
            <td class="comment gfonttype">'.$t('font_family_help').'</td>
        </tr>
        <tr><td colspan="2"><div class="split"></div></td></tr>
		';
$output .= '<tr>
            <td nowrap class="warning">'.$t('font_size').'<br>
                <small>[(flt_main_font_size)] <span class="text-muted">'.$t('saved_size').' '.$main_font_val.'</span></small>
            </td>
            <td>
                <label><input class="rangeMainFonts" type="range" data-step="0.0125" data-default="'.$fltNumber('main-font-size', 0.8125).'" min="0.7" value="'.$main_font_val.'" max="1.2" step="0.0001" id="flt_main_font_size" name="flt_main_font_size"  onchange="documentDirty=true;"></label><span class="displaytextsize">'.$main_font_val.'rem</span>
            </td>
        </tr>
        <tr>
            <td width="200">&nbsp;</td>
            <td class="comment gfontsize">'.$t('font_size_help').'</td>
        </tr>
        <tr><td colspan="2"><div class="split"></div></td></tr>
		';
$output .= '<tr>
            <td nowrap class="warning">'.$t('menu_font_size').'<br>
                <small>[(flt_menu_font_size)] <span class="text-muted">'.$t('saved_size').' '.$menu_font_val.'</span></small>
            </td>
            <td>
                <label><input class="rangeMenuFonts" type="range" data-step="0.05" data-default="'.$fltNumber('main-menu-font-size', 0.9).'" min="0.7" value="'.$menu_font_val.'" max="2.8" step="0.0001" id="flt_menu_font_size" name="flt_menu_font_size" onchange="documentDirty=true;"></label><span class="displaymenusize">'.$menu_font_val.'rem</span>
            </td>
        </tr>
        <tr>
            <td width="200">&nbsp;</td>
            <td class="comment mfontsize">'.$t('menu_font_size_help').'</td>
        </tr>
        <tr><td colspan="2"><div class="split"></div></td></tr>
		';
$output .= '</tbody></table></div>';	
// [ Logo tab ]
$navLogo = $flt('flt_nav_logo');
if ($navLogo === '' && $flt('flt_show_evo_logo') === '0') {
    $navLogo = 'hide';
}
$navLogos = array('default' => $t('logo_default'), 'hide' => $t('logo_hide'), 'blacktext' => $t('logo_dark'), 'whitetext' => $t('logo_white'), 'smallblack' => $t('logo_small_dark'), 'smallwhite' => $t('logo_small_white'), 'customwide' => $t('logo_wide'), 'customsquare' => $t('logo_square'));
// image field with file browser and preview. $core: setting of Evolution edited from here too
$fltImage = function ($title, $key, $comment, $class = '', $core = '') use ($flt, $esc, $modx) {
    $value = $flt($core !== '' ? $core : $key);
    $src = $value === '' ? '' : (preg_match('#^(https?:)?/|^\.\./#i', $value) ? $value : MODX_SITE_URL . $value);
    return '<tr class="' . $class . '"><td nowrap class="warning">' . $title . '<br><small>[(' . ($core !== '' ? $core : $key) . ')]</small></td><td>
        <input type="text" id="' . $key . '" ' . ($core !== '' ? 'data-core="' . $core . '"' : 'name="' . $key . '"') . ' value="' . $esc($value) . '" class="flt-image" data-site="' . $esc(MODX_SITE_URL) . '" onchange="documentDirty=true;">
        <input type="button" value="' . $GLOBALS['_lang']['insert'] . '" onclick="BrowseServer(\'' . $key . '\')">
        <span class="flt-preview"' . ($src === '' ? ' style="display:none"' : '') . '><img src="' . $esc($src) . '" alt=""></span></td></tr>
        <tr class="' . $class . '"><td width="200">&nbsp;</td><td class="comment">' . $comment . '</td></tr><tr class="' . $class . '"><td colspan="2"><div class="split"></div></td></tr>';
};
$fltRange = function ($title, $key, $min, $max, $step, $default, $unit, $comment, $class = '') use ($flt) {
    $value = is_numeric($flt($key)) ? (float)$flt($key) : $default;
    return '<tr class="' . $class . '"><td nowrap class="warning">' . $title . '<br><small>[(' . $key . ')]</small></td><td><input type="range" class="flt-range" name="' . $key . '" min="' . $min . '" max="' . $max . '" step="' . $step . '" data-step="' . $step . '" data-default="' . $default . '" data-unit="' . $unit . '" value="' . $value . '" onchange="documentDirty=true;"> <span class="flt-value">' . $value . $unit . '</span></td></tr>
        <tr class="' . $class . '"><td width="200">&nbsp;</td><td class="comment">' . $comment . '</td></tr><tr class="' . $class . '"><td colspan="2"><div class="split"></div></td></tr>';
};
$output .= '<div class="tab-page"><h2 class="tab"><i class="fa fa-picture-o" aria-hidden="true"></i> '.$t('tab_logo').'</h2>';
$output .= '<table class="themeSettings" border="0" cellpadding="3" cellspacing="0"><thead><th width="25%"></th><th></th></thead><tbody>';
$output .= '<tr><td nowrap class="warning">'.$t('header_logo').'<br><small>[(flt_nav_logo)]</small></td><td><select name="flt_nav_logo" id="flt_nav_logo" size="1" class="inputBox" style="width:auto;min-width:16rem" onchange="documentDirty=true;">';
foreach ($navLogos as $value => $label) {
    $output .= '<option value="' . $value . '"' . ($navLogo === $value ? ' selected="selected"' : '') . '>' . $label . '</option>';
}
$output .= '</select></td></tr><tr><td width="200">&nbsp;</td><td class="comment">'.$t('header_logo_help').'</td></tr><tr><td colspan="2"><div class="split"></div></td></tr>';
$output .= $fltImage($t('custom_logo'), 'flt_custom_logo', $t('custom_logo_help'), 'flt-custom-logo');
$output .= $fltImage($t('custom_logo_light'), 'flt_custom_logo_light', $t('custom_logo_light_help'), 'flt-custom-logo');
$output .= $fltRange($t('logo_width'), 'flt_nav_logo_width', 3, 16, 0.5, 8, 'rem', $t('logo_width_help'), 'flt-custom-wide');
$output .= $fltImage($t('login_logo'), 'flt_core_login_logo', $t('login_logo_help'), '', 'login_logo');
$output .= $fltRange($t('login_logo_size'), 'flt_login_logo_size', 20, 100, 5, 100, '%', $t('login_logo_size_help'));
$output .= $fltImage($t('login_bg'), 'flt_core_login_bg', $t('login_bg_help'), '', 'login_bg');
$output .= '<tr>
            <td nowrap class="warning">'.$t('show_login_logo').'<br>
                <small>[(flt_show_login_logo)]</small>
            </td>
            <td>
                <label><input type="radio" name="flt_show_login_logo" value="1" '.$yes_show_Loginlogo.' />
                    '.$_lang['yes'].'</label>
                <br />
                <label><input type="radio" name="flt_show_login_logo" value="0" '.$no_show_Loginlogo.' />
                    '.$_lang['no'].'
                </label>
            </td>
        </tr>
        <tr>
            <td width="200">&nbsp;</td>
            <td class="comment">'.$t('show_login_logo_help').'</td>
        </tr>
        <tr><td colspan="2"><div class="split"></div></td></tr>';
	
$output .= '<tr>
            <td nowrap class="warning">'.$t('show_login_bg').'<br>
                <small>[(flt_show_login_bg)]</small>
            </td>
            <td>
                <label><input type="radio" name="flt_show_login_bg" value="1" '.$yes_show_Loginbg.' />
                    '.$_lang['yes'].'</label>
                <br />
                <label><input type="radio" name="flt_show_login_bg" value="0" '.$no_show_Loginbg.' />
                    '.$_lang['no'].'
                </label>
            </td>
        </tr>
        <tr>
            <td width="200">&nbsp;</td>
            <td class="comment">'.$t('show_login_bg_help').'</td>
        </tr>
        <tr><td colspan="2"><div class="split"></div></td></tr>';

$output .= '<tr><td nowrap class="warning">' . $t('login_box') . '<br><small>[(flt_loginbox_style)]</small></td><td><select name="flt_loginbox_style" size="1" class="inputBox" style="width:auto;min-width:16rem" onchange="documentDirty=true;">';
foreach (array('' => $t('login_box_theme'), 'neutral' => $t('login_box_neutral')) as $value => $label) {
    $output .= '<option value="' . $value . '"' . ($flt('flt_loginbox_style') === (string)$value ? ' selected="selected"' : '') . '>' . $label . '</option>';
}
$output .= '</select></td></tr><tr><td width="200">&nbsp;</td><td class="comment">' . $t('login_box_help') . '</td></tr><tr><td colspan="2"><div class="split"></div></td></tr>';
$output .= '<tr>
            <td nowrap class="warning">'.$t('login_opacity').'<br>
                <small>[(flt_loginbox_opacity)] <span class="text-muted">'.$t('saved_opacity').' '.$loginbox_opacity.'</span></small>
            </td>
            <td>
                <label><input class="rangeloginboxopacity" type="range" data-step="0.05" data-default="0.85" min="0.00" value="'.$loginbox_opacity.'" max="1.0" step="0.05" id="flt_loginbox_opacity" name="flt_loginbox_opacity" onchange="documentDirty=true;"></label> '.$t('opacity').' <span class="displayloginboxopacity">'.$loginbox_opacity.'</span>
            </td>
        </tr>
        <tr>
            <td width="200">&nbsp;</td>
            <td class="comment mLoginOpacity">'.$t('login_opacity_help').'</td>
        </tr>
        <tr><td colspan="2"><div class="split"></div></td></tr>
		';
$output .= '</tbody></table></div>';
$output .= '<div class="tab-page"><h2 class="tab"><i class="fa fa-css3" aria-hidden="true"></i> '.$t('tab_custom').'</h2>';
$output .= '<table class="themeSettings" border="0" cellpadding="3" cellspacing="0"><thead><th width="25%"></th><th></th></thead><tbody>';
$output .= '<tr>
            <td nowrap class="warning">'.$t('custom_manager').'<br>
                <small>[(flt_custom_head_styles)]</small>
            </td>
            <td>
                <textarea rows="10" id="flt_custom_head_styles" name="flt_custom_head_styles">'.$esc($flt('flt_custom_head_styles')).'</textarea>
		            </td>
        </tr>
		
        <tr>
            <td width="200">&nbsp;</td>
            <td class="comment">'.$t('custom_manager_help').' h1 { text-transform: uppercase; }</td>
        </tr>
        <tr><td colspan="2"><div class="split"></div></td></tr>';
$output .= '<tr>
            <td nowrap class="warning">'.$t('custom_login').'<br>
                <small>[(flt_custom_login_styles)]</small>
            </td>
            <td>
                <textarea rows="10" id="flt_custom_login_styles" name="flt_custom_login_styles">'.$esc($flt('flt_custom_login_styles')).'</textarea>
		            </td>
        </tr>
		
        <tr>
            <td width="200">&nbsp;</td>
            <td class="comment">'.$t('custom_login_help').'</td>
        </tr>
        <tr><td colspan="2"><div class="split"></div></td></tr>';
$output .= '</tbody></table></div>';
// [ Variants tab ]
// json files in the format of the export. The second folder is for the personal ones: updates do not touch it
$fltStyles = array();
foreach (array($t('included') => 'assets/plugins/flatsystem/styles/', $t('personal') => 'assets/evoflat/') as $group => $dir) {
    foreach (array_slice((array)glob(MODX_BASE_PATH . $dir . '*.json'), 0, 100) as $file) {
        $data = is_file($file) && filesize($file) < 262144 ? json_decode(file_get_contents($file), true) : null;
        if (isset($data['theme'], $data['settings']) && $data['theme'] === 'EvoFLAT' && is_array($data['settings'])) {
            $name = isset($data['name']) && is_string($data['name']) && $data['name'] !== '' ? $data['name'] : basename($file, '.json');
            $fltStyles[$group][] = array('name' => $name, 'settings' => (object)$data['settings']);
        }
    }
}
$output .= '<div class="tab-page"><h2 class="tab"><i class="fa fa-floppy-o" aria-hidden="true"></i> '.$t('tab_config').'</h2>';
$output .= '<div id="fltMessage" class="alert" style="display:none;margin:1rem"><span></span> <span class="flt-after" style="display:inline-block;margin-left:0.75rem"><input type="button" id="fltSave" value="'.$esc($_lang['save']).'"> <input type="button" id="fltUndo" value="'.$esc($t('undo')).'"></span></div>';
$output .= '<table class="themeSettings" border="0" cellpadding="3" cellspacing="0"><thead><th width="25%"></th><th></th></thead><tbody>';
$output .= '<tr><td nowrap class="warning">'.$t('config_load').'</td><td><select id="fltStyle" size="1" class="inputBox" style="width:auto;min-width:16rem"><option value="">'.$t('variant_custom').'</option>';
$fltList = array();
foreach ($fltStyles as $group => $styles) {
    $output .= '<optgroup label="' . $group . '">';
    foreach ($styles as $style) {
        $output .= '<option value="' . count($fltList) . '">' . $esc($style['name']) . '</option>';
        $fltList[] = $style['settings'];
    }
    $output .= '</optgroup>';
}
$output .= '</select></td></tr>
<tr><td width="200">&nbsp;</td><td class="comment">'.$t('config_load_help').' assets/evoflat/</td></tr><tr><td colspan="2"><div class="split"></div></td></tr>
<tr><td nowrap class="warning">'.$t('keep').'</td><td><label style="margin-right:1.25rem"><input type="checkbox" id="fltKeepLogos" checked="checked"> '.$t('keep_logos').'</label><label><input type="checkbox" id="fltKeepStyles" checked="checked"> '.$t('keep_styles').'</label></td></tr>
<tr><td width="200">&nbsp;</td><td class="comment">'.$t('keep_help').'</td></tr><tr><td colspan="2"><div class="split"></div></td></tr>
<tr><td nowrap class="warning">'.$t('import').'</td><td><input type="button" id="fltImport" value="'.$esc($t('choose_file')).'"><input type="file" id="fltFile" accept=".json,application/json" style="display:none"></td></tr>
<tr><td width="200">&nbsp;</td><td class="comment">'.$t('import_help').'</td></tr><tr><td colspan="2"><div class="split"></div></td></tr>
<tr><td nowrap class="warning">'.$t('export').'</td><td><input type="button" id="fltExport" value="'.$esc($t('download')).'"></td></tr>
<tr><td width="200">&nbsp;</td><td class="comment">'.$t('export_help').'</td></tr><tr><td colspan="2"><div class="split"></div></td></tr>';
$output .= '</tbody></table></div>';
$output .= '</div>
<div class="pull-right" style="margin-right:12px;">
<span class="text-muted small"><i class="fa fa-paint-brush"></i> EvoFLAT Settings v.'.$version.'</span>
  </div>';
$cssOutput ='
<link rel="stylesheet" type="text/css" href="../assets/plugins/flatsystem/fontselect/styles/fontselect-alternate.css" />
<link rel="stylesheet" href="media/style/common/spectrum/spectrum.css" />
<link rel="stylesheet" type="text/css" href="media/style/'.$modx->config['manager_theme'].'/css/color.switcher.css" />
<script src="../assets/plugins/flatsystem/fontselect/jquery.fontselect.js"></script>
<script src="media/script/spectrum/spectrum.evo.min.js" type="text/javascript"></script>
<script>
jQuery(document).ready(function($) {
$(\'.setting_color\').spectrum({
 containerClassName: \'bgmPicker\',
 cancelText: '.json_encode(mb_strtoupper($_lang['cancel'], 'UTF-8'), JSON_HEX_TAG).',
 chooseText: '.$js('choose').',
 preferredFormat: "hex3",
 showPalette: true,
 showInitial: true,
 showInput: true,
 showSelectionPalette: true, 
 allowEmpty: true,
 palette: [
        ["#0e80cb", "#0275d8", "#1792fd", "#272c33", "#3c434e", "#383f48", "#404040", "#DFDFDF", "#FAFAFA", "#fff"],
 	    ["#741B47","#134F5C","#16A085","#8E44AD","#34495E","#D35400","#C0392B","#b45f06","#351c75","#007C49"]
    ]
});
$(\'.flt-preset\').on(\'click\', function () {
    var colors = $(this).data(\'colors\');
    $(\'.setting_color\').each(function () { $(this).spectrum(\'set\', colors[this.id] || \'\'); });
    documentDirty = true;
});
$(\'input.rangeRadius\').on(\'input change\', function () {
    $(\'.displayradius\').text($(this).val() + \'rem\');
    document.body.style.setProperty(\'--radius\', $(this).val() + \'rem\');
});
// restore, import and export
var fltConfigs = '.json_encode($fltList, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT).';
var fltLogoKeys = [\'flt_nav_logo\', \'flt_custom_logo\', \'flt_custom_logo_light\', \'flt_nav_logo_width\', \'flt_login_logo_size\'];
function fltFields() {
    var fields = {};
    $(\'#tabPage4b [name^=flt_]\').each(function () {
        if (this.type !== \'hidden\') (fields[this.name] = fields[this.name] || []).push(this);
    });
    return fields;
}
function fltRead(items) {
    if (items[0].type === \'checkbox\') return items[0].checked ? \'1\' : \'0\';
    if (items[0].type === \'radio\') return $(items).filter(\':checked\').val() || \'\';
    return $(items[0]).val() || \'\';
}
// value undefined = default of the theme
function fltWrite(items, value) {
    var el = $(items[0]), type = items[0].type;
    if (type === \'checkbox\') {
        items[0].checked = String(value) !== \'0\';
    } else if (type === \'radio\') {
        value = value === undefined ? \'1\' : String(value);
        $(items).each(function () { this.checked = this.value === value; });
    } else if (type === \'range\') {
        value = parseFloat(value);
        el.val(isNaN(value) ? el.data(\'default\') : value).trigger(\'change\');
    } else if (el.hasClass(\'setting_color\')) {
        value = $.trim(value === undefined ? \'\' : String(value));
        el.spectrum(\'set\', /^(#[0-9a-f]{3,8}|rgba?\([\d\s.,%]+\)|[a-z]+)$/i.test(value) ? value : \'\');
    } else if (items[0].tagName === \'SELECT\') {
        value = value === undefined ? \'\' : String(value);
        var found = $.grep(items[0].options, function (o) { return o.value === value; }).length;
        items[0].value = found ? value : items[0].options[0].value;
        el.trigger(\'change\');
    } else {
        el.val(value === undefined ? \'\' : String(value)).trigger(\'change\');
        if (items[0].id === \'flt_main_font\') fltFontLabel();
    }
}
function fltFontLabel() {
    var font = $(\'#flt_main_font\').val();
    $(\'#flt_main_font\').closest(\'td\').find(\'.font-select > a > span\').text(font ? font.replace(/[+:]/g, \' \') : '.$js('font_default').').css(\'font-family\', font ? font.replace(/\\+/g, \' \').split(\':\')[0] : \'\');
}
function fltMessage(text, type, buttons) {
    $(\'#fltMessage\').attr(\'class\', \'alert alert-\' + type).show().children().first().text(text);
    $(\'.flt-after\').toggle(!!buttons);
}
function fltAll() {
    var settings = {};
    $.each(fltFields(), function (name, items) { settings[name] = fltRead(items); });
    return settings;
}
// logos and custom styles: kept while their box is checked
function fltIsStyle(name) { return /^flt_custom_.*_styles$/.test(name); }
function fltIsLogo(name) { return $.inArray(name, fltLogoKeys) >= 0; }
function fltKeep(name) {
    return fltIsLogo(name) && $(\'#fltKeepLogos\').prop(\'checked\') || fltIsStyle(name) && $(\'#fltKeepStyles\').prop(\'checked\');
}
// is this variant the one shown in the tabs? A missing value is the default of the theme
function fltSame(settings) {
    var same = true;
    $.each(fltFields(), function (name, items) {
        if (fltIsLogo(name) || fltIsStyle(name)) return;
        var type = items[0].type, now = fltRead(items), value = settings[name], none = value === undefined || value === null || value === \'\';
        if (type === \'range\') {
            same = Math.abs(parseFloat(now) - parseFloat(none ? $(items[0]).data(\'default\') : value)) < 0.001;
        } else {
            if (none) value = type === \'checkbox\' || type === \'radio\' ? \'1\' : \'\';
            same = $.trim(String(value)).toLowerCase() === $.trim(now).toLowerCase();
        }
        return same;
    });
    return same;
}
function fltVariant() {
    var found = \'\';
    $.each(fltConfigs, function (i, settings) {
        if (fltSame(settings)) { found = String(i); return false; }
    });
    $(\'#fltStyle\').val(found);
}
function fltSet(settings, everything) {
    $.each(fltFields(), function (name, items) {
        if (everything || !fltKeep(name)) {
            var value = Object.prototype.hasOwnProperty.call(settings, name) ? settings[name] : undefined;
            fltWrite(items, value !== null && typeof value === \'object\' ? undefined : value);
        }
    });
    documentDirty = true;
}
// undo goes back to the settings before the first variant tried, or to the last manual changes
var fltBefore = null, fltLoaded = \'\';
function fltApply(settings, name) {
    var now = fltAll();
    if (!fltBefore || JSON.stringify(now) !== fltLoaded) fltBefore = now;
    fltSet(settings, false);
    fltLoaded = JSON.stringify(fltAll());
    fltMessage(name + '.$js('config_loaded').', \'warning\', true);
}
$(\'#fltUndo\').on(\'click\', function () {
    fltSet(fltBefore, true);
    fltBefore = null;
    fltVariant();
    fltMessage('.$js('config_restored').', \'success\');
});
$(\'#fltSave\').on(\'click\', function () { actions.save(); });
$(\'#fltStyle\').on(\'change\', function () {
    if (this.value !== \'\') fltApply(fltConfigs[this.value], $(this).find(\':selected\').text());
});
$(\'#fltImport\').on(\'click\', function () { $(\'#fltFile\').val(\'\').trigger(\'click\'); });
$(\'#fltFile\').on(\'click change\', function (e) {
    e.stopPropagation();
    if (e.type !== \'change\' || !this.files || !this.files[0]) return;
    var reader = new FileReader();
    var fileName = this.files[0].name;
    reader.onload = function () {
        var data = null;
        try { data = JSON.parse(reader.result); } catch (err) {}
        if (!data || data.theme !== \'EvoFLAT\' || !data.settings || typeof data.settings !== \'object\') {
            fltMessage('.$js('config_wrong').', \'danger\');
            return;
        }
        fltApply(data.settings, fileName);
        fltVariant();
    };
    reader.readAsText(this.files[0]);
});
$(\'#fltExport\').on(\'click\', function () {
    var settings = fltAll(), day = new Date().toISOString().slice(0, 10), host = location.hostname.replace(/[^a-z0-9.-]/gi, \'\');
    var file = new Blob([JSON.stringify({theme: \'EvoFLAT\', version: \''.$version.'\', name: host + \' \' + day, settings: settings}, null, 2)], {type: \'application/json\'});
    var link = document.createElement(\'a\');
    link.href = URL.createObjectURL(file);
    link.download = \'evoflat-\' + host + \'-\' + day + \'.json\';
    document.body.appendChild(link);
    link.click();
    link.parentNode.removeChild(link);
    setTimeout(function () { URL.revokeObjectURL(link.href); }, 1000);
});
$(\'.flt-range\').on(\'input change\', function () {
    $(this).siblings(\'.flt-value\').text($(this).val() + $(this).data(\'unit\'));
});
$(\'#flt_nav_logo\').on(\'change\', function () {
    $(\'.flt-custom-logo\').toggle(this.value.indexOf(\'custom\') === 0);
    $(\'.flt-custom-wide\').toggle(this.value === \'customwide\');
}).each(function () {
    $(\'.flt-custom-logo\').toggle(this.value.indexOf(\'custom\') === 0);
    $(\'.flt-custom-wide\').toggle(this.value === \'customwide\');
});
$(\'.flt-image\').on(\'input change\', function () {
    var value = $.trim(this.value), preview = $(this).siblings(\'.flt-preview\');
    preview.toggle(value !== \'\').find(\'img\').attr(\'src\', value === \'\' ? \'\' : (/^(https?:)?\/|^\.\.\//i.test(value) ? value : $(this).data(\'site\') + value));
    if ($(this).data(\'core\')) {
        $(document.getElementById($(this).data(\'core\'))).val(value);
    }
});
// changes made in the Interface tab
$(\'.flt-image[data-core]\').each(function () {
    var own = $(this);
    $(document.getElementById(own.data(\'core\'))).on(\'change\', function () {
        if (own.val() !== this.value) own.val(this.value).trigger(\'change\');
    });
});
$(\'.themeSettings input[type=range]\').each(function () {
    var range = $(this), min = parseFloat(this.min), max = parseFloat(this.max), step = parseFloat(range.data(\'step\')), def = range.data(\'default\');
    var unit = range.data(\'unit\') || (this.name === \'flt_loginbox_opacity\' ? \'\' : \'rem\');
    function set(value) {
        range.val(Math.round(Math.min(max, Math.max(min, value)) * 10000) / 10000).trigger(\'change\');
        documentDirty = true;
    }
    function button(label, title, sign) {
        return $(\'<button type="button" class="btn btn-secondary flt-step"></button>\').text(label).attr({title: title, \'aria-label\': title}).on(\'click\', function (e) {
            e.preventDefault();
            set(parseFloat(range.val()) + sign * step);
        });
    }
    range.before(button(\'\u2212\', '.$js('decrease').', -1)).after(button(\'+\', '.$js('increase').', 1));
    $(\'<a href="javascript:;" class="flt-reset"></a>\').text('.$js('default_value').' + def + unit).attr(\'title\', '.$js('use_default_value').').on(\'click\', function () { set(parseFloat(def)); }).appendTo(range.closest(\'td\'));
});
$(\'.flt-default\').on(\'click\', function () {
    $(document.getElementById($(this).data(\'target\'))).spectrum(\'set\', \'\');
    documentDirty = true;
});
      $(function(){
        $(\'#flt_main_font\').fontselect({placeholder: '.$js('font_default').'}).change(function(){
         documentDirty=true;
          var font = $(this).val().replace(/\+/g, \' \');
          font = font.split(\':\');
          $(\'.gfonttype\').css(\'font-family\', font[0]);
		  $(\'.gfontsize\').css(\'font-family\', font[0]);
		  $(\'.mfontsize\').css(\'font-family\', font[0]);
        });
      });
	$(\'input.rangeMainFonts\').on(\'input change\', function () {
    var v = $(this).val();
	$(\'.gfontsize\').css(\'font-size\', v + \'rem\');
	$(\'.gfonttype\').css(\'font-size\', v + \'rem\');
    $(\'.displaytextsize\').html(v + \'rem\');
});

	$(\'input.rangeMenuFonts\').on(\'input change\', function () {
    var v = $(this).val();
	$(\'.mfontsize\').css(\'font-size\', v + \'rem\');
    $(\'.displaymenusize\').html(v + \'rem\');
});
	$(\'input.rangeloginboxopacity\').on(\'input change\', function () {
    var v = $(this).val();
    $(\'.displayloginboxopacity\').html(v);
});
fltVariant();
// after a manual change it may be another variant, or none
$(\'#tabPage4b\').on(\'change input\', \'[name^=flt_]\', function () { setTimeout(fltVariant, 0); });
$(\'.flt-preset, .flt-default\').on(\'click\', function () { setTimeout(fltVariant, 0); });
});
</script>';
}
$e->output($cssOutput.$output);
}