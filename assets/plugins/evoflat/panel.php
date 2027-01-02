<?php
/**
 * EvoFLAT control panel - tab of the system settings. Returns the html
 */
if (!defined('IN_MANAGER_MODE') || IN_MANAGER_MODE !== true || !isset($modx)) {
    die();
}
global $_lang;
$version = '2.0.0';
$url = '../assets/plugins/evoflat/';
$path = MODX_BASE_PATH . 'assets/plugins/evoflat/';

// saved value of a setting ('' if it has not been saved yet)
$flt = function ($key) use ($modx) {
    return isset($modx->config[$key]) ? trim((string)$modx->config[$key]) : '';
};
$esc = function ($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
};

// texts of the panel: English, then the language of the manager if it has been translated
$_flt = array();
include $path . 'lang/en.php';
include $path . 'lang/' . evoflat_lang($modx) . '.php';
$t = function ($key) use ($_flt) {
    return isset($_flt[$key]) ? $_flt[$key] : $key;
};

// default values: read from the theme, so they are defined only there
$defaults = array();
$varsFile = MODX_MANAGER_PATH . 'media/style/EvoFLAT/css/variables.css';
if (is_file($varsFile) && preg_match_all('/--([a-z-]+)\s*:\s*([^;]+);/', file_get_contents($varsFile), $found)) {
    $defaults = array_combine($found[1], array_map('trim', $found[2]));
    foreach ($defaults as $name => $value) {
        if (preg_match('/^var\(--([a-z-]+)\)$/', $value, $var) && isset($defaults[$var[1]])) {
            $defaults[$name] = $defaults[$var[1]];
        }
    }
}
// the dark backgrounds have another name in the css
foreach (array('darkness-main-bg-color' => 'default-grey', 'darkness-tree-bg-color' => 'darkness-sidebar', 'darkness-widget-header-color' => 'darkness-grey', 'darkness-widget-bg-color' => 'darkness-grey', 'darkness-panel-bg-color' => 'darkness-grey') as $name => $var) {
    if (isset($defaults[$var])) {
        $defaults[$name] = $defaults[$var];
    }
}
$number = function ($name, $fallback) use ($defaults) {
    return isset($defaults[$name]) ? (float)$defaults[$name] : $fallback;
};
// a color not saved follows these settings, in this order, then the default of the theme
$follow = array(
    'flt_main-menu-color'               => array('flt_main-color'),
    'flt_dark-main-menu-color'          => array('flt_main-menu-color', 'flt_main-color'),
    'flt_menu-hover-color'              => array('flt_main-color'),
    'flt_menu-text-hover-color'         => array('flt_menu-text-color'),
    'flt_selected-tabs-color'           => array('flt_main-color'),
    'flt_dark-selected-tabs-color'      => array('flt_main-color'),
    'flt_title-icon-color'              => array('flt_main-color'),
    'flt_dark-links-color'              => array('flt_links-color'),
    'flt_element-color'                 => array('flt_links-color'),
    'flt_dark-element-color'            => array('flt_element-color', 'flt_dark-links-color', 'flt_links-color'),
    'flt_dark-element-off-color'        => array('flt_element-off-color'),
    'flt_button-color'                  => array('flt_main-color'),
    'flt_button-hover-color'            => array('flt_button-color', 'flt_main-color'),
    'flt_dark-tree-buttons-color'       => array('flt_tree-buttons-color'),
    'flt_dark-tree-tabs-color'          => array('flt_tree-tabs-color'),
    'flt_dark-widget-title-color'       => array('flt_widget-title-color'),
    'flt_dark-welcome-icons-color'      => array('flt_welcome-icons-color'),
    'flt_dark-welcome-icons-hover-color' => array('flt_welcome-icons-hover-color'),
    'flt_login-bg-color'                => array('flt_main-color'),
    'flt_loginbox-color'                => array('flt_main-color'),
);
$followLabel = array('flt_dark-links-color' => 'default_links', 'flt_main-color' => 'default_main', 'flt_main-menu-color' => 'default_menu', 'flt_links-color' => 'default_links');
$colors = array(); // for the previews of the variants: default and followed settings of every color
$colorDefault = function ($key) use ($defaults, $follow) {
    $name = preg_replace('/^dark-/', 'darkness-', substr($key, 4));
    if (isset($defaults[$name])) {
        return $defaults[$name];
    }
    if (substr($key, -14) === '-element-color' || $key === 'flt_element-color') {
        $name = $key === 'flt_element-color' ? 'links-color' : 'darkness-links-color';
        return isset($defaults[$name]) ? $defaults[$name] : '';
    }
    return isset($follow[$key]) && in_array('flt_main-color', $follow[$key]) && isset($defaults['main-color']) ? $defaults['main-color'] : '';
};

// [ Rows ]
$line = '<tr><td colspan="2"><div class="split"></div></td></tr>';
$row = function ($title, $keys, $field, $help = '', $class = '') use ($line) {
    $class = $class === '' ? '' : ' class="' . $class . '"';
    $names = $keys === '' ? '' : '<br><small>[(' . str_replace(' ', ')] [(', $keys) . ')]</small>';
    return '<tr' . $class . '><td class="warning">' . $title . $names . '</td><td>' . $field . '</td></tr>'
        . ($help === '' ? '' : '<tr' . $class . '><td></td><td class="comment">' . $help . '</td></tr>')
        . str_replace('<tr>', '<tr' . $class . '>', $line);
};
$head = function ($title) {
    return '<tr><td colspan="2" class="flt-head">' . $title . '</td></tr>';
};
$color = function ($key, $mode = '') use (&$colors, $flt, $esc, $t, $follow, $followLabel, $colorDefault) {
    $default = $colorDefault($key);
    $label = $t('default') . ($default === '' ? '' : ': ' . $esc($default));
    $colors[$key] = array('value' => $default, 'follow' => isset($follow[$key]) ? $follow[$key] : array());
    foreach ($colors[$key]['follow'] as $other) {
        if ($flt($other) !== '') {
            $default = $flt($other);
            $label = $t(isset($followLabel[$other]) ? $followLabel[$other] : 'default_light');
            break;
        }
    }
    return '<div class="flt-color">' . ($mode === '' ? '' : '<span class="flt-mode"><i class="fa fa-' . ($mode === 'dark' ? 'moon-o' : 'sun-o') . '"></i> ' . $t('mode_' . $mode) . '</span>')
        . '<input class="setting_color startEmpty" id="' . $key . '" type="text" value="' . $esc($flt($key)) . '" name="' . $key . '" onchange="documentDirty=true;">'
        . '<a href="javascript:;" class="flt-default" data-target="' . $key . '" title="' . $esc($t('use_default_color') . ($default === '' ? '' : ': ' . $default)) . '">' . ($default === '' ? '' : '<i style="background-color:' . $esc($default) . '"></i>') . $label . '</a></div>';
};
// light and dark color in the same row
$pair = function ($title, $light, $dark, $help = '') use ($row, $color) {
    return $row($title, $light . ' ' . $dark, '<div class="flt-pair">' . $color($light, 'light') . $color($dark, 'dark') . '</div>', $help);
};
$single = function ($title, $key, $help = '') use ($row, $color) {
    return $row($title, $key, $color($key), $help);
};
$select = function ($title, $key, array $options, $help = '', $value = null) use ($row, $flt) {
    $value = $value === null ? $flt($key) : $value;
    $html = '<select name="' . $key . '" id="' . $key . '" size="1" class="inputBox flt-select" onchange="documentDirty=true;">';
    foreach ($options as $option => $label) {
        $html .= '<option value="' . $option . '"' . ($value === (string)$option ? ' selected="selected"' : '') . '>' . $label . '</option>';
    }
    return $row($title, $key, $html . '</select>', $help);
};
$range = function ($title, $key, $min, $max, $step, $default, $unit, $help, $class = '') use ($row, $flt) {
    $value = is_numeric($flt($key)) ? (float)$flt($key) : $default;
    return $row($title, $key, '<input type="range" class="flt-range" name="' . $key . '" min="' . $min . '" max="' . $max . '" step="' . (strpos($key, 'font_size') ? '0.0001' : $step) . '" data-step="' . $step . '" data-default="' . $default . '" data-unit="' . $unit . '" value="' . $value . '" onchange="documentDirty=true;"> <span class="flt-value">' . $value . $unit . '</span>', $help, $class);
};
// range that can stay empty: it follows the general one, multiplied by $factor
$rangeAuto = function ($title, $key, $max, $step, $factor, $help) use ($row, $flt, $esc) {
    $value = is_numeric($flt($key)) ? (string)(float)$flt($key) : '';
    return $row($title, $key, '<input type="range" class="flt-range" data-auto="' . $key . '" data-factor="' . $factor . '" min="0" max="' . $max . '" step="0.0001" data-step="' . $step . '" data-unit="rem" value="0"> <span class="flt-value"></span>'
        . '<input type="text" class="flt-auto" name="' . $key . '" id="' . $key . '" value="' . $value . '" tabindex="-1" aria-hidden="true">', $help);
};
$yesno = function ($title, $key, $help) use ($row, $flt, $_lang) {
    $no = $flt($key) === '0';
    return $row($title, $key, '<label class="flt-inline"><input type="radio" name="' . $key . '" value="1"' . ($no ? '' : ' checked="checked"') . ' onchange="documentDirty=true;"> ' . $_lang['yes'] . '</label>'
        . '<label class="flt-inline"><input type="radio" name="' . $key . '" value="0"' . ($no ? ' checked="checked"' : '') . ' onchange="documentDirty=true;"> ' . $_lang['no'] . '</label>', $help);
};
// image field with file browser and preview. $core: setting of Evolution edited from here too
$image = function ($title, $key, $help, $class = '', $core = '') use ($row, $flt, $esc, $_lang) {
    $value = $flt($core !== '' ? $core : $key);
    $src = $value === '' ? '' : (preg_match('#^(https?:)?/|^\.\./#i', $value) ? $value : MODX_SITE_URL . $value);
    return $row($title, $core !== '' ? $core : $key, '<input type="text" id="' . $key . '" ' . ($core !== '' ? 'data-core="' . $core . '"' : 'name="' . $key . '"') . ' value="' . $esc($value) . '" class="flt-image" data-site="' . $esc(MODX_SITE_URL) . '" onchange="documentDirty=true;">
        <input type="button" value="' . $_lang['insert'] . '" onclick="BrowseServer(\'' . $key . '\')">
        <span class="flt-preview"' . ($src === '' ? ' style="display:none"' : '') . '><img src="' . $esc($src) . '" alt=""></span>', $help, $class);
};
$area = function ($title, $key, $help) use ($row, $flt, $esc) {
    return $row($title, $key, '<textarea rows="12" id="' . $key . '" name="' . $key . '" onchange="documentDirty=true;">' . $esc($flt($key)) . '</textarea>', $help);
};

$tabs = array();

// [ General ]
// main, tree and links, dark tree and links, links hover, dark links hover, disabled elements (when their default is too close
// to the links), dark disabled elements. The other colors follow the main color
$presets = array(
    'EvoFLAT'  => array('#0e80cb'),
    'Emerald'  => array('#0f7b5f', '#0f7b5f', '#34d399', '#0a5a45', '#6ee7b7'),
    'Indigo'   => array('#3f51b5', '#3f51b5', '#8fa2ff', '#2c3a8c', '#b3c0ff'),
    'Purple'   => array('#6b3fa0', '#6b3fa0', '#b794f4', '#4d2b78', '#d0b8fa'),
    'Crimson'  => array('#b3263a', '#b3263a', '#ff8a95', '#861a2a', '#ffb0b8', '#8c929b', '#7f8894'),
    'Orange'   => array('#b8500b', '#b8500b', '#f6a35c', '#8a3b06', '#fac08e', '#8c929b', '#7f8894'),
    'Slate'    => array('#475569', '#475569', '#94a3b8', '#27313f', '#c3ccd9'),
);
$weights = array('' => $t('weight_default'), '300' => $t('weight_300'), '400' => $t('weight_400'), '500' => $t('weight_500'), '600' => $t('weight_600'), '700' => $t('weight_700'));
// example of menu and page with the fonts of the panel
$preview = function ($id, $page) use ($_lang, $t) {
    $menu = '';
    foreach (array('home', 'elements', 'modules', 'users', 'tools') as $key) {
        $menu .= isset($_lang[$key]) ? '<span>' . $_lang[$key] . '</span>' : '';
    }
    return '<div class="flt-sample" id="' . $id . '"><div class="s-menu">' . $menu . '</div>' . (!$page ? '' : '<div class="s-page"><h3>' . $t('font_sample_title') . '</h3><p>' . $t('font_sample_text') . ' 0123456789</p><p><strong>' . $t('weight_700') . '</strong> &nbsp; <a href="javascript:;">Link</a> &nbsp; <span class="btn btn-secondary">' . $t('font_sample_button') . '</span></p></div>') . '</div>';
};
$html = '<div class="flt-presets">';
foreach ($presets as $name => $c) {
    $set = isset($c[1]) ? array('flt_main-color' => $c[0], 'flt_item-tree-color' => $c[1], 'flt_links-color' => $c[1], 'flt_dark-item-tree-color' => $c[2], 'flt_dark-links-color' => $c[2], 'flt_links-hover-color' => $c[3], 'flt_dark-links-hover-color' => $c[4]) : array();
    $set += isset($c[5]) ? array('flt_element-off-color' => $c[5], 'flt_dark-element-off-color' => $c[6]) : array();
    $html .= '<a href="javascript:;" class="btn btn-secondary flt-preset" data-colors="' . $esc(json_encode((object)$set)) . '"><i style="background-color:' . $c[0] . '"></i>' . $name . '</a> ';
}
$tabs[] = array('fa-sliders', $t('tab_general'),
    $row($t('presets'), '', $html . '</div>', $t('presets_help'))
    . $single($t('col_main'), 'flt_main-color', $t('col_main_help'))
    . $row($t('font_family'), 'flt_main_font', '<input id="flt_main_font" name="flt_main_font" type="text" value="' . $esc($flt('flt_main_font')) . '" onchange="documentDirty=true;">', $t('font_family_help'))
    . $row($t('font_preview'), '', $preview('fltPreview', true))
    . $select($t('font_weight'), 'flt_main_font_weight', $weights, $t('font_weight_help'))
    . $range($t('font_size'), 'flt_main_font_size', 0.7, 1.2, 0.0125, $number('main-font-size', 0.8125), 'rem', $t('font_size_help'))
    . $select($t('icon_set'), 'flt_icon_set', array('' => $t('icon_fa'), 'tabler' => 'Tabler Icons', 'bootstrap' => 'Bootstrap Icons'), $t('icon_set_help'))
    . $range($t('radius'), 'flt_radius', 0, 0.75, 0.05, $number('radius', 0.25), 'rem', $t('radius_help'))
    . $select($t('frame_lines'), 'flt_frame_lines', array('' => $t('borders_visible'), 'none' => $t('borders_none')), $t('frame_lines_help'))
    . $select($t('menu_shadow'), 'flt_menu_shadow', array('' => $t('borders_visible'), 'none' => $t('borders_none')))
    . $select($t('auto_mode'), 'flt_auto_mode', array('' => $_lang['no'], '1' => $_lang['yes']), $t('auto_mode_help'))
    . $yesno($t('preloader'), 'flt_show_loader', $t('preloader_help'))
);

// [ Menu ]
$navLogo = $flt('flt_nav_logo') === '' && $flt('flt_show_evo_logo') === '0' ? 'hide' : $flt('flt_nav_logo');
$tabs[] = array('fa-bars', $t('tab_menu'),
    $head($t('head_colors'))
    . $pair($t('col_menu'), 'flt_main-menu-color', 'flt_dark-main-menu-color')
    . $single($t('col_menu_text'), 'flt_menu-text-color', $t('col_menu_text_help'))
    . $single($t('col_menu_text_hover'), 'flt_menu-text-hover-color')
    . $single($t('col_menu_hover'), 'flt_menu-hover-color', $t('col_menu_hover_help'))
    . $head($t('head_style'))
    . $select($t('menu_position'), 'flt_menu_position', array('' => $t('menu_position_evo'), 'top' => $t('menu_position_top'), 'left' => $t('menu_position_left'), 'left-icons' => $t('menu_position_icons'), 'left-wide' => $t('menu_position_wide')), $t('menu_position_help'))
    . $select($t('menu_height'), 'flt_menu_height', array('' => $t('menu_comfortable'), 'compact' => $t('menu_compact')), $t('menu_height_help'))
    . $row($t('font_preview'), '', $preview('fltMenuPreview', false))
    . $range($t('menu_font_size'), 'flt_menu_font_size', 0.7, 2.8, 0.05, $number('main-menu-font-size', 0.9), 'rem', $t('menu_font_size_help'))
    . $select($t('menu_font_weight'), 'flt_menu_font_weight', $weights)
    . $select($t('menu_icons'), 'flt_menu_icons', array('' => $t('menu_text'), 'icons' => $t('menu_icons_text')), $t('menu_icons_help'))
    . $select($t('menu_icon_size'), 'flt_menu_icon_size', array('' => $t('menu_icon_size_default'), '0.875' => '14 px', '1' => '16 px', '1.125' => '18 px', '1.25' => '20 px', '1.375' => '22 px', '1.5' => '24 px'), $t('menu_icon_size_help'))
    . $select($t('menu_borders'), 'flt_menu_borders', array('' => $t('borders_none'), 'visible' => $t('borders_visible')), $t('menu_borders_help'))
    . $select($t('theme_button'), 'flt_theme_button', array('' => $t('theme_button_tree'), 'menu' => $t('theme_button_menu')), $t('theme_button_help'))
    . $head($t('head_logo'))
    . $select($t('header_logo'), 'flt_nav_logo', array('default' => $t('logo_default'), 'hide' => $t('logo_hide'), 'blacktext' => $t('logo_dark'), 'whitetext' => $t('logo_white'), 'smallblack' => $t('logo_small_dark'), 'smallwhite' => $t('logo_small_white'), 'customwide' => $t('logo_wide'), 'customsquare' => $t('logo_square')), $t('header_logo_help'), $navLogo)
    . $image($t('custom_logo'), 'flt_custom_logo', $t('custom_logo_help'), 'flt-custom-logo')
    . $image($t('custom_logo_light'), 'flt_custom_logo_light', $t('custom_logo_light_help'), 'flt-custom-logo')
    . $range($t('logo_width'), 'flt_nav_logo_width', 3, 16, 0.5, 8, 'rem', $t('logo_width_help'), 'flt-custom-wide')
);

// [ Main area ]
$tabs[] = array('fa-window-maximize', $t('tab_main'),
    $head($t('head_colors'))
    . $pair($t('col_main_bg'), 'flt_main-bg-color', 'flt_dark-main-bg-color', $t('col_bg_help'))
    . $pair($t('col_panel'), 'flt_panel-bg-color', 'flt_dark-panel-bg-color', $t('col_panel_help'))
    . $pair($t('col_links'), 'flt_links-color', 'flt_dark-links-color')
    . $pair($t('col_hover'), 'flt_links-hover-color', 'flt_dark-links-hover-color')
    . $pair($t('col_tabs'), 'flt_selected-tabs-color', 'flt_dark-selected-tabs-color')
    . $pair($t('col_tab_bg'), 'flt_tab-bg-color', 'flt_dark-tab-bg-color', $t('col_tab_bg_help'))
    . $pair($t('col_title'), 'flt_title-icon-color', 'flt_dark-title-icon-color')
    . $head($_lang['element_management'])
    . $pair($t('col_element'), 'flt_element-color', 'flt_dark-element-color', $t('col_element_help'))
    . $pair($t('col_element_off'), 'flt_element-off-color', 'flt_dark-element-off-color', $t('col_element_off_help'))
    . $head($t('col_button'))
    . $single($t('col_button'), 'flt_button-color', $t('col_button_help'))
    . $single($t('col_button_hover'), 'flt_button-hover-color')
    . $head($t('head_style'))
    . $select($t('tabs'), 'flt_tabs_style', array('' => $t('tabs_arrow'), 'block' => $t('tabs_block'), 'line' => $t('tabs_line'), 'soft' => $t('tabs_soft'), 'bordered' => $t('tabs_bordered')), $t('tabs_help'))
    . $select($t('title_icons'), 'flt_title_icon', array('' => $t('title_soft'), 'circle' => $t('title_circle'), 'filled' => $t('title_filled'), 'plain' => $t('title_plain'), 'grey' => $t('title_grey')), $t('title_icons_help'))
    . $select($t('buttons'), 'flt_buttons_style', array('' => $t('buttons_soft'), 'colored' => $t('buttons_colored'), 'simple' => $t('buttons_simple'), 'default' => $t('buttons_default')), $t('buttons_help'))
);

// [ Tree ]
$html = '';
foreach (array('images' => $_lang['images_management'], 'files' => $_lang['files_management'], 'elements' => $_lang['element_management']) as $key => $label) {
    // the hidden field saves 0 when the box is not checked
    $html .= '<label class="flt-inline"><input type="hidden" name="flt_tree_' . $key . '" value="0"><input type="checkbox" name="flt_tree_' . $key . '" value="1"' . ($flt('flt_tree_' . $key) !== '0' ? ' checked="checked"' : '') . ' onchange="documentDirty=true;"> ' . $label . '</label>';
}
$tabs[] = array('fa-sitemap', $t('tab_tree'),
    $head($t('head_colors'))
    . $pair($t('col_bg'), 'flt_tree-bg-color', 'flt_dark-tree-bg-color', $t('col_tree_bg_help'))
    . $pair($t('col_tree'), 'flt_item-tree-color', 'flt_dark-item-tree-color', $t('col_tree_help'))
    . $pair($t('col_tree_buttons'), 'flt_tree-buttons-color', 'flt_dark-tree-buttons-color')
    . $pair($t('col_tree_tabs'), 'flt_tree-tabs-color', 'flt_dark-tree-tabs-color', $t('col_tree_tabs_help'))
    . $head($t('head_style'))
    . $row($t('tree_buttons'), 'flt_tree_images flt_tree_files flt_tree_elements', $html, $t('tree_buttons_help'))
);

// [ Dashboard ]
// order, width and visibility of the widgets are in the WidgetManager plugin, when it is installed
$arrange = '';
if (!empty($modx->pluginEvent['OnManagerWelcomeHome']) && in_array('WidgetManager', $modx->pluginEvent['OnManagerWelcomeHome']) && is_file(MODX_BASE_PATH . 'assets/plugins/widgetmanager/functions.php')) {
    require_once MODX_BASE_PATH . 'assets/plugins/widgetmanager/functions.php';
    $plugin = $modx->getPluginCode('WidgetManager');
    $properties = $modx->parseProperties($plugin['props']);
    $arrange = !function_exists('widgetmanager_allowed') || !widgetmanager_allowed($modx, is_array($properties) ? $properties : array()) ? '' : '<tr><td colspan="2"><a href="index.php?a=2&amp;wm=edit" class="btn btn-secondary">' . $t('widgets_arrange') . '</a> <span class="flt-note">' . $t('widgets_help') . '</span></td></tr>' . $line;
}
$tabs[] = array('fa-tachometer', $t('tab_dashboard'),
    $arrange .
    $head($t('head_widgets'))
    . $pair($t('col_widget_bg'), 'flt_widget-header-color', 'flt_dark-widget-header-color')
    . $pair($t('col_widget_text'), 'flt_widget-title-color', 'flt_dark-widget-title-color')
    . $pair($t('col_widget_body'), 'flt_widget-bg-color', 'flt_dark-widget-bg-color')
    . $rangeAuto($t('widget_radius'), 'flt_widget_radius', 1.5, 0.025, 1.5, $t('widget_radius_help'))
    . $range($t('widget_size'), 'flt_widget_title_size', 0.6, 1.2, 0.025, $number('widget-title-size', 0.675), 'rem', '')
    . $select($t('widget_height'), 'flt_widget_title_height', array('' => $t('menu_comfortable'), 'compact' => $t('menu_compact')))
    . $select($t('widget_weight'), 'flt_widget_title_weight', array('400' => $t('weight_400'), '' => $t('weight_600') . ' (EvoFLAT)', '700' => $t('weight_700'), '900' => $t('weight_900')))
    . $select($t('widget_transform'), 'flt_widget_title_transform', array('' => $t('transform_upper'), 'none' => $t('transform_none'), 'capitalize' => $t('transform_cap'), 'lowercase' => $t('transform_lower')))
    . $select($t('widget_line'), 'flt_widget_line', array('' => $t('line_visible'), 'none' => $t('logo_hide')), $t('widget_line_help'))
    . $head($t('head_welcome'))
    . $pair($t('col_welcome'), 'flt_welcome-icons-color', 'flt_dark-welcome-icons-color')
    . $pair($t('col_welcome_hover'), 'flt_welcome-icons-hover-color', 'flt_dark-welcome-icons-hover-color')
    . $range($t('welcome_size'), 'flt_welcome_icon_size', 1, 3.5, 0.125, $number('welcome-icon-size', 1.625), 'rem', '')
    . $head($t('head_tab'))
    . $select($t('home_tab'), 'flt_home_tab', array('' => $t('home_tab_show'), 'hide' => $t('logo_hide'), 'auto' => $t('home_tab_auto')), $t('home_tab_help'))
);

// [ Login ]
$tabs[] = array('fa-sign-in', $t('tab_login'),
    $head($t('head_page'))
    . $single($t('col_login_bg'), 'flt_login-bg-color', $t('col_login_bg_help'))
    . $yesno($t('show_login_bg'), 'flt_show_login_bg', $t('show_login_bg_help'))
    . $image($t('login_bg'), 'flt_core_login_bg', $t('login_bg_help'), '', 'login_bg')
    . $head($t('head_box'))
    . $select($t('login_box'), 'flt_loginbox_style', array('' => $t('login_box_theme'), 'neutral' => $t('login_box_neutral')), $t('login_box_help'))
    . $single($t('col_login'), 'flt_loginbox-color')
    . $single($t('col_login_text'), 'flt_login-text-color', $t('col_login_text_help'))
    . $rangeAuto($t('login_radius'), 'flt_login_radius', 1.5, 0.05, 1, $t('login_radius_help'))
    . $range($t('login_opacity'), 'flt_loginbox_opacity', 0, 1, 0.05, 0.85, '', $t('login_opacity_help'))
    . $head($t('head_logo'))
    . $yesno($t('show_login_logo'), 'flt_show_login_logo', $t('show_login_logo_help'))
    . $image($t('login_logo'), 'flt_core_login_logo', $t('login_logo_help'), '', 'login_logo')
    . $range($t('login_logo_size'), 'flt_login_logo_size', 20, 100, 5, 100, '%', $t('login_logo_size_help'))
);

// [ Custom styles ]
$tabs[] = array('fa-css3', 'CSS',
    $area($t('custom_manager'), 'flt_custom_head_styles', $t('custom_manager_help') . ' h1 { text-transform: uppercase; }')
    . $area($t('custom_login'), 'flt_custom_login_styles', $t('custom_login_help'))
);

// [ Variants ]
// json files in the format of the export. In the first folder the ones of the theme start with a number, the others have been
// installed by an extra. The second folder is for the personal ones: updates do not touch it
$variants = array();
$options = '';
foreach (array('included' => 'assets/plugins/evoflat/styles/', 'installed' => 'assets/plugins/evoflat/styles/', 'personal' => 'assets/evoflat/') as $group => $dir) {
    $files = array_filter((array)glob(MODX_BASE_PATH . $dir . '*.json'), function ($file) use ($group) {
        return $group === 'personal' || (bool)preg_match('/^\d+-/', basename($file)) === ($group === 'included');
    });
    if ($group === 'installed' && !$files) {
        continue;
    }
    $options .= '<optgroup label="' . $t($group) . '" id="fltGroup_' . $group . '">';
    foreach (array_slice($files, 0, 200) as $file) {
        $data = is_file($file) && filesize($file) < 262144 ? json_decode(file_get_contents($file), true) : null;
        if (!isset($data['theme'], $data['settings']) || $data['theme'] !== 'EvoFLAT' || !is_array($data['settings'])) {
            continue;
        }
        $variant = array('id' => $group . ':' . basename($file), 'file' => $group === 'personal' ? basename($file) : '', 'settings' => (object)$data['settings']);
        foreach (array('name', 'author', 'description') as $key) {
            $variant[$key] = isset($data[$key]) && is_string($data[$key]) ? $data[$key] : '';
        }
        $variant['mode'] = isset($data['mode']) && in_array((int)$data['mode'], array(1, 2, 3, 4), true) ? (int)$data['mode'] : 0;
        if ($variant['name'] === '') {
            $variant['name'] = basename($file, '.json');
        }
        $options .= '<option value="' . count($variants) . '">' . $esc($variant['name']) . '</option>';
        $variants[] = $variant;
    }
    $options .= '</optgroup>';
}
$tabs[] = array('fa-floppy-o', $t('tab_config'),
    '<tr><td colspan="2"><div id="fltMessage" class="alert" style="display:none"><span></span> <span class="flt-after"><input type="button" id="fltSave" value="' . $esc($_lang['save']) . '"> <input type="button" id="fltUndo" value="' . $esc($t('undo')) . '"></span></div></td></tr>'
    . $row($t('config_load'), '', '<select id="fltStyle" size="1" class="inputBox flt-select"><option value="">' . $t('variant_custom') . '</option>' . $options . '</select>
        <input type="hidden" name="flt_current_variant" id="flt_current_variant" value="' . $esc($flt('flt_current_variant')) . '">
        <input type="hidden" name="flt_start_mode" id="flt_start_mode" value="' . $esc($flt('flt_start_mode')) . '">
        <span class="flt-variant-tools"><input type="button" id="fltUpdate" value="' . $esc($t('variant_update')) . '" title="' . $esc($t('variant_update_help')) . '"> <input type="button" id="fltGet" value="' . $esc($t('download')) . '"> <input type="button" id="fltDelete" value="' . $esc($_lang['delete']) . '"></span>
        <div id="fltCard"><div class="flt-mock"></div><div class="flt-mock"></div><div class="flt-card-text"><strong></strong><span></span><p></p></div></div>', $t('config_load_help'))
    . $row($t('keep'), '', '<label class="flt-inline"><input type="checkbox" id="fltKeepLogos" checked="checked"> ' . $t('keep_logos') . '</label><label class="flt-inline"><input type="checkbox" id="fltKeepStyles" checked="checked"> ' . $t('keep_styles') . '</label>', $t('keep_help'))
    . $row($t('import'), '', '<input type="button" id="fltImport" value="' . $esc($t('choose_file')) . '"><input type="file" id="fltFile" accept=".json,application/json" style="display:none">', $t('import_help'))
    . $head($t('head_create'))
    . $row($t('variant_name'), '', '<input type="text" id="fltName" maxlength="60" class="flt-text">')
    . $row($t('variant_author'), '', '<input type="text" id="fltAuthor" maxlength="60" class="flt-text">')
    . $row($t('variant_description'), '', '<input type="text" id="fltDescription" maxlength="200" class="flt-text flt-wide">')
    . $row($t('variant_mode'), '', '<select id="fltMode" size="1" class="inputBox flt-select"><option value="0">' . $t('variant_mode_none') . '</option><option value="1">' . $t('variant_mode_1') . '</option><option value="2">' . $t('variant_mode_2') . '</option><option value="3">' . $t('variant_mode_3') . '</option><option value="4">' . $t('variant_mode_4') . '</option></select>', $t('variant_mode_help'))
    . $row($t('variant_include'), '', '<label class="flt-inline"><input type="checkbox" id="fltWithStyles" checked="checked"> ' . $t('tab_custom') . '</label><label class="flt-inline"><input type="checkbox" id="fltWithLogos"> ' . $t('variant_logos') . '</label>', $t('variant_include_help'))
    . $row('', '', '<input type="button" id="fltAdd" value="' . $esc($t('variant_add')) . '"> <input type="button" id="fltExport" value="' . $esc($t('variant_file')) . '">', $t('export_help'))
);

// [ Page ]
if (empty($_SESSION['flt_token'])) {
    $_SESSION['flt_token'] = bin2hex(random_bytes(16));
}
$texts = array();
foreach (array('choose', 'decrease', 'increase', 'default_value', 'use_default_value', 'font_default', 'radius_follow', 'config_loaded', 'config_restored', 'config_wrong', 'config_styles', 'variant_mode', 'variant_mode_1', 'variant_mode_2', 'variant_mode_3', 'variant_mode_4', 'variant_saved', 'variant_exists', 'variant_no_name', 'variant_deleted', 'variant_delete', 'variant_no_write', 'variant_by', 'variant_custom', 'variant_modified', 'variant_updated', 'variant_updated_save', 'fonts_sans', 'fonts_tech', 'fonts_serif', 'fonts_mono') as $key) {
    $texts[$key] = $t($key);
}
$texts['cancel'] = mb_strtoupper($_lang['cancel'], 'UTF-8');
$data = array('version' => $version, 'token' => $_SESSION['flt_token'], 'variants' => $variants, 'colors' => $colors, 'text' => $texts, 'author' => (string)$modx->getLoginUserName());

$theme = 'media/style/' . $modx->getConfig('manager_theme') . '/css/color.switcher.css';
// the event is at the end of the tab of the file browser: in a table in Evolution 1.4, in two div in Evolution 3. They are
// closed here, and what follows the event closes the tab of the theme
$evo3 = version_compare((string)$modx->getVersionData('version'), '3.0', '>=');
$output = ($evo3 ? '</div></div>' : '</td></tr></table></div>') . '
<link rel="stylesheet" type="text/css" href="' . $url . 'fontselect/styles/fontselect-alternate.css">
<link rel="stylesheet" type="text/css" href="media/style/common/spectrum/spectrum.css">
<link rel="stylesheet" type="text/css" href="' . $theme . '">
<link rel="stylesheet" type="text/css" href="' . $url . 'panel.css?v=' . (int)@filemtime($path . 'panel.css') . '">
<div class="tab-page" id="tabPage4b"><h2 class="tab"><i class="fa fa-paint-brush" aria-hidden="true"></i> ' . (!empty($pname) ? $pname : 'EvoFLAT Theme') . ' </h2>
<script>tpSettings.addTabPage(document.getElementById("tabPage4b"));</script>';
if (!isset($defaults['widget-header-color'])) {
    $output .= '<p class="alert alert-danger" style="margin:1rem">' . $t('files_old') . '</p>';
}
$output .= ($evo3 ? '<div>' : '') . '<div class="tab-pane" id="tab-pane-1">';
foreach ($tabs as $tab) {
    $output .= '<div class="tab-page"><h2 class="tab"><i class="fa ' . $tab[0] . '" aria-hidden="true"></i> ' . $tab[1] . '</h2><table class="themeSettings" border="0" cellpadding="3" cellspacing="0"><tbody>' . $tab[2] . '</tbody></table></div>';
}
return $output . '</div>
<div class="flt-version text-muted small"><i class="fa fa-paint-brush"></i> EvoFLAT Settings v.' . $version . '</div>
<script>var fltPanel = ' . json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_INVALID_UTF8_SUBSTITUTE) . ';</script>
<script src="' . $url . 'fontselect/jquery.fontselect.js"></script>
<script src="media/script/spectrum/spectrum.evo.min.js"></script>
<script src="' . $url . 'panel.js?v=' . (int)@filemtime($path . 'panel.js') . '"></script>';
