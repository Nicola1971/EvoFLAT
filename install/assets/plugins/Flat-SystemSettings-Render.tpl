/**
 * Flat-SystemSettings-Render
 *
 * Render EvoFLAT customizations and css variables
 *
 * @category plugin
 * @version 2.0.0
 * @author Nicola Lambathakis (www.tattoocms.it)
 * @internal @properties
 * @internal @events OnManagerLoginFormPrerender,OnManagerMainFrameHeaderHTMLBlock,OnManagerTopPrerender
 * @internal @modx_category Admin
 * @internal @installset base, sample
 * @internal    @disabled 0
 * @lastupdate  31-12-2026
 * @documentation Requirements: Evolution CMS 1.4.x CE and PHP 7.4+. Included in the EvoFLAT manager theme
 * @documentation https://github.com/Nicola1971/EvoFLAT/
 * @reportissues https://github.com/Nicola1971/EvoFLAT/issues
 */

if ($modx->getConfig('manager_theme') !== 'EvoFLAT') {
    return;
}

$e = &$modx->event;

$get = function ($key) use ($modx) {
    return isset($modx->config[$key]) ? trim((string)$modx->config[$key]) : '';
};
// a css value cannot close the declaration, the rule or the <style> tag
$css = function ($key) use ($get) {
    return preg_replace('/[^a-zA-Z0-9#(),.%\s-]/', '', $get($key));
};
// custom styles: only the closing tag is neutralized
$custom = function ($key) use ($get) {
    return str_ireplace('</style', '<\/style', $get($key));
};

// image path as saved by the file browser (assets/images/...) or a full url
$image = function ($key) use ($get) {
    $url = str_replace(' ', '%20', preg_replace('/["\'()\\\\<>;{}\x00-\x1f]/', '', $get($key)));
    if ($url === '') {
        return '';
    }
    return preg_match('#^(https?:)?/#i', $url) || strpos($url, '../') === 0 ? $url : MODX_SITE_URL . $url;
};

$vars = array();
$setVar = function ($name, $value) use (&$vars) {
    if ($value !== '') {
        $vars[$name] = '--' . $name . ':' . $value . ';';
    }
};

$mainColor = $css('flt_main-color');

$setVar('main-color', $mainColor);
$setVar('main-menu-color', $css('flt_main-menu-color') !== '' ? $css('flt_main-menu-color') : $mainColor);
$setVar('menu-hover-color', $css('flt_menu-hover-color'));
$setVar('darkness-main-menu-color', $css('flt_dark-main-menu-color'));
$setVar('selected-tabs-color', $css('flt_selected-tabs-color') !== '' ? $css('flt_selected-tabs-color') : $mainColor);
$setVar('darkness-selected-tabs-color', $css('flt_dark-selected-tabs-color') !== '' ? $css('flt_dark-selected-tabs-color') : $mainColor);
$setVar('item-tree-color', $css('flt_item-tree-color'));
$setVar('darkness-item-tree-color', $css('flt_dark-item-tree-color'));
$setVar('title-icon-color', $css('flt_title-icon-color'));
$setVar('darkness-title-icon-color', $css('flt_dark-title-icon-color'));
$setVar('links-color', $css('flt_links-color'));
$setVar('darkness-links-color', $css('flt_dark-links-color') !== '' ? $css('flt_dark-links-color') : $css('flt_links-color'));
$setVar('links-hover-color', $css('flt_links-hover-color'));
$setVar('darkness-links-hover-color', $css('flt_dark-links-hover-color'));

foreach (array('main-font-size' => 'flt_main_font_size', 'main-menu-font-size' => 'flt_menu_font_size') as $name => $key) {
    if (is_numeric($get($key))) {
        $setVar($name, (float)$get($key) . 'rem');
    }
}

// google font, saved as "Open+Sans:400"
$importFont = '';
$font = preg_replace('/[^a-zA-Z0-9+:,\s]/', '', $get('flt_main_font'));
if ($font !== '') {
    $family = explode(':', $font);
    $setVar('main-font', "'" . str_replace('+', ' ', $family[0]) . "', sans-serif");
    $importFont = '<link href="https://fonts.googleapis.com/css?family=' . str_replace(' ', '+', $font) . '" rel="stylesheet">';
}

if (is_numeric($get('flt_radius'))) {
    $setVar('radius', max(0, min(1, (float)$get('flt_radius'))) . 'rem');
}

if ($get('flt_menu_height') === 'compact') {
    $setVar('menu-height', '2.5rem');
}

$rules = array();

// optional styles, css files of the theme
$links = array();
$frameLinks = array();
$script = '';
$options = array(
    'flt_buttons_style' => array('simple' => 'css/options/buttons-simple.css'),
    'flt_tabs_style'    => array('line' => 'css/options/tabs-line.css', 'soft' => 'css/options/tabs-soft.css', 'bordered' => 'css/options/tabs-bordered.css'),
    'flt_menu_icons'    => array('icons' => 'css/options/menu-icons.css'),
    'flt_title_icon'    => array('filled' => 'css/options/title-filled.css', 'soft' => 'css/options/title-soft.css', 'plain' => 'css/options/title-plain.css', 'grey' => 'css/options/title-grey.css'),
    'flt_icon_set'      => array('tabler' => 'icons/tabler.css', 'bootstrap' => 'icons/bootstrap.css'),
);
if ($e->name !== 'OnManagerLoginFormPrerender') {
    foreach ($options as $key => $files) {
        $value = $get($key);
        if (isset($files[$value])) {
            $link = '<link rel="stylesheet" type="text/css" href="media/style/EvoFLAT/' . $files[$value] . '?v=' . (int)@filemtime(MODX_MANAGER_PATH . 'media/style/EvoFLAT/' . $files[$value]) . '">';
            $frameLinks[] = $link;
            // the tabs of the tree keep their style
            if ($key !== 'flt_tabs_style' || $e->name !== 'OnManagerTopPrerender') {
                $links[] = $link;
            }
        }
    }
}

$head = function (array $links, array $rules) use (&$vars, $importFont) {
    return $importFont . implode("\n", $links) . "\n<style id=\"evoflat-render\">\nbody {\n  "
        . implode("\n  ", $vars) . "\n}\n" . implode("\n", array_filter($rules)) . "\n</style>\n";
};

switch ($e->name) {
    case 'OnManagerTopPrerender':
        // updated theme: the manager adds to the css the installation date of Evolution, not the one of the theme, and many
        // modules add nothing. When the files change every browser downloads them again, once
        $dir = MODX_MANAGER_PATH . 'media/style/EvoFLAT/';
        $installed = '?v=' . (isset($GLOBALS['lastInstallTime']) ? $GLOBALS['lastInstallTime'] : '');
        $cached = array('style.css', 'style.css' . $installed, 'css/page.css' . $installed, 'css/color.switcher.css', 'js/modx.js' . $installed, 'js/color.switcher.js');
        foreach (array('style.css' => '', 'css/page.css' => 'css/', 'icons/tabler.css' => 'icons/', 'icons/bootstrap.css' => 'icons/') as $file => $folder) {
            preg_match_all('/(?:@import\s+|url\()["\']([\w\/.-]+\?v=[\w.]+)["\']/', (string)@file_get_contents($dir . $file), $found);
            foreach ($found[1] as $name) {
                if (strpos($name, '..') === false) {
                    $cached[] = $folder . $name;
                }
            }
        }
        $stamp = '';
        foreach (array('style.css', 'css/*.css', 'js/*.js', 'icons/*') as $pattern) {
            foreach ((array)glob($dir . $pattern) as $file) {
                $stamp .= basename($file) . filemtime($file) . filesize($file);
            }
        }
        $script .= '<script>
(function() {
  var stamp = "' . md5($stamp) . '", files = ' . json_encode(array_values(array_unique($cached)), JSON_HEX_TAG | JSON_HEX_AMP) . ';
  try {
    if (!window.fetch || localStorage.getItem("evoflat_files") === stamp) return;
    localStorage.setItem("evoflat_files", stamp);
    if (localStorage.getItem("evoflat_files") !== stamp) return;
    Promise.all(files.map(function(file) {
      return fetch("media/style/EvoFLAT/" + file, {cache: "reload", credentials: "same-origin"}).then(function(r) { return r.blob(); }).catch(function() {});
    })).then(function() {
      // not while the manager is still loading
      function reload() { setTimeout(function() { location.reload(); }, 50); }
      if (document.readyState === "complete") reload(); else window.addEventListener("load", reload);
    });
  } catch (err) {}
})();
</script>';
        // modules that cannot be changed: the ones that do not call OnManagerMainFrameHeaderHTMLBlock get the styles
        // of the theme here, the titles without an icon get the one of the module (the same of the menu)
        $icons = array();
        $rs = $modx->db->select('id, icon', $modx->getFullTableName('site_modules'), "icon != ''");
        while ($row = $modx->db->getRow($rs)) {
            $icons['m' . $row['id']] = $row['icon'];
        }
        $script .= '<script>
document.addEventListener("load", function(e) {
  if (!e.target || e.target.tagName !== "IFRAME") return;
  try {
    var flt = ' . json_encode(array('head' => $head($frameLinks, array($custom('flt_custom_head_styles'))), 'icons' => (object)$icons), JSON_HEX_TAG | JSON_HEX_AMP | JSON_INVALID_UTF8_SUBSTITUTE) . ',
        doc = e.target.contentDocument, query = e.target.contentWindow.location.search, id = /[?&]id=(\d+)/.exec(query);
    if (!/[?&]a=112(&|$)/.test(query) || !doc.querySelector("link[href*=\'media/style/EvoFLAT/\']")) return;
    if (!doc.getElementById("evoflat-render")) doc.head.insertAdjacentHTML("beforeend", flt.head);
    // same light or dark mode of the manager, for the modules that read only the system setting
    ["lightness", "light", "dark", "darkness"].forEach(function(mode) {
      doc.body.classList.toggle(mode, document.body.classList.contains(mode));
    });
    var title = doc.querySelector("h1");
    if (title && !title.querySelector("i, img, svg, [class*=icon]")) {
      var icon = doc.createElement("i");
      icon.className = id && flt.icons["m" + id[1]] || "fa fa-cube";
      title.insertBefore(icon, title.firstChild);
    }
  } catch (err) {}
}, true);
</script>';
        // header logo. flt_show_evo_logo is the setting of the versions before 2.0.0
        $logo = $get('flt_nav_logo');
        if ($logo === '' && $get('flt_show_evo_logo') === '0') {
            $logo = 'hide';
        }
        $misc = 'media/style/EvoFLAT/images/misc/';
        $top = 'body #mainMenu #nav #site::before';
        $side = 'body.navbar-left #mainMenu #nav #site a::before';
        $width = is_numeric($get('flt_nav_logo_width')) ? max(2, min(20, (float)$get('flt_nav_logo_width'))) : 8;
        $wide = function ($url, $prefix = 'body') use ($width) {
            return $prefix . ' #mainMenu #nav #site::before { width:' . $width . 'rem; left:0.5rem; background:url("' . $url . '") 0 50% no-repeat; background-size:contain; top:calc((var(--menu-height) - 2rem) / 2); height:2rem; }';
        };
        $square = function ($url, $prefix = 'body') {
            return $prefix . ' #mainMenu #nav #site::before { width:2rem; left:0.5rem; background:url("' . $url . '") 50% 50% no-repeat; background-size:contain; top:calc((var(--menu-height) - 2rem) / 2); height:2rem; }'
                . $prefix . '.navbar-left #mainMenu #nav #site a::before { background-image:url("' . $url . '")!important; background-size:contain; }';
        };
        $margin = '';
        $custom_logo = $image('flt_custom_logo');
        $custom_light = $image('flt_custom_logo_light');
        if ($logo === 'hide') {
            $rules[] = $top . ', ' . $side . ' { display:none!important; }';
            $margin = '0';
        } elseif ($logo === 'blacktext' || $logo === 'whitetext') {
            $width = 8;
            $file = $misc . ($logo === 'blacktext' ? 'login-logo.png' : 'logo-navbar-white.png');
            $rules[] = $top . ' { background:url("' . $file . '") 0 50% no-repeat; background-size:8rem; }';
            // light grey menu: always the dark text
            $rules[] = 'body.lightness #mainMenu #nav #site::before { background:url("' . $misc . 'login-logo.png") 0 50% no-repeat; background-size:8rem; }';
        } elseif ($logo === 'smallblack' || $logo === 'smallwhite') {
            $file = $misc . ($logo === 'smallblack' ? 'logo-navbar-left.png' : 'logo-navbar-left-white.png');
            $rules[] = $square($file);
            $rules[] = $square($misc . 'logo-navbar-left.png', 'body.lightness');
            $margin = '3rem';
        } elseif ($custom_logo !== '' && ($logo === 'customwide' || $logo === 'customsquare')) {
            $rule = $logo === 'customwide' ? $wide : $square;
            $rules[] = $rule($custom_logo);
            $rules[] = $rule($custom_light !== '' ? $custom_light : $custom_logo, 'body.lightness');
            if ($logo === 'customwide') {
                $rules[] = $side . ' { background-image:url("' . $custom_logo . '")!important; background-size:contain; width:auto; margin:0 0.25rem; }';
            }
            $margin = $logo === 'customwide' ? ($width + 1) . 'rem' : '3rem';
        }
        // the small logo takes the place of the dashboard icon
        if (in_array($logo, array('smallblack', 'smallwhite')) || ($logo === 'customsquare' && $custom_logo !== '')) {
            $rules[] = '@media (min-width: 1200px) { body:not(.navbar-left) #mainMenu #nav #site > a > i { display:none!important; } }';
        }
        if ($margin !== '') {
            $rules[] = '@media (min-width: 1200px) { body:not(.navbar-left) #mainMenu #nav #site a { margin-left:' . $margin . '; } }';
        }
        if ($get('flt_menu_borders') === 'none') {
            $rules[] = '#mainMenu .nav > li > a, #mainMenu .nav .label_searchid { border-right-color:transparent; }';
        }
        // global tabs: tab of the dashboard. Without it the bar is there only when other tabs are open
        if ($get('flt_home_tab') === 'hide') {
            $rules[] = '#main #evo-tab-home { display:none!important; }';
            $rules[] = '#main .evo-tab-row:not(:has(.tab:not(#evo-tab-home))) { display:none; }';
            $rules[] = '#main .evo-tab-row:not(:has(.tab:not(#evo-tab-home))) ~ .evo-tab-page { top:0; }';
        }
        // buttons of the tree toolbar
        foreach (array('images' => 'openimages', 'files' => 'openfiles', 'elements' => 'openelements') as $button => $id) {
            if ($get('flt_tree_' . $button) === '0') {
                $rules[] = '#treeMenu #treeMenu_' . $id . ' { display:none!important; }';
            }
        }
        // theme mode button in the right menu. Small screens have no room for it: there it stays in the tree
        if ($get('flt_theme_button') === 'menu') {
            $title = isset($GLOBALS['_lang']['manager_theme_mode_title']) ? $GLOBALS['_lang']['manager_theme_mode_title'] : 'Theme mode';
            $rules[] = '@media (min-width: 841px) { #treeMenu #treeMenu_theme_dark { display:none!important; } }';
            $rules[] = '@media (max-width: 840px) { #mainMenu #theme_mode { display:none!important; } }';
            $script .= '<script>
document.addEventListener("DOMContentLoaded", function() {
  var preview = document.querySelector("#mainMenu #preview");
  if (!preview) return;
  var item = document.createElement("li"), link = document.createElement("a");
  item.id = "theme_mode";
  link.href = "javascript:;";
  link.title = ' . json_encode($title, JSON_HEX_TAG | JSON_HEX_AMP) . ';
  link.innerHTML = "<i class=\'fa fa-adjust\'></i>";
  link.addEventListener("click", function(e) { e.preventDefault(); modx.tree.toggleTheme(e); });
  item.appendChild(link);
  preview.parentNode.insertBefore(item, preview.nextSibling);
});
</script>';
        }
        if ($get('flt_show_loader') === '0') {
            $rules[] = '#mainloader { display:none!important; }';
        }
        $rules[] = $custom('flt_custom_head_styles');
        // light or dark following the operating system; a manual change stays until the system changes
        if ($get('flt_auto_mode') === '1') {
            $light = (int)$get('manager_theme_mode');
            $light = $light >= 1 && $light <= 3 ? $light : 2;
            $script .= '<script>
(function(d, w) {
  var query = w.matchMedia("(prefers-color-scheme: dark)"), names = ["", "lightness", "light", "dark", "darkness"];
  function swap(doc, mode) {
    if (!doc || !doc.body) return;
    names.forEach(function(name) { if (name) doc.body.classList.remove(name); });
    doc.body.classList.add(names[mode]);
  }
  function apply() {
    var scheme = query.matches ? "dark" : "light", mode = query.matches ? 4 : ' . $light . ';
    try {
      if (localStorage.getItem("flt_os_scheme") === scheme) return;
      localStorage.setItem("flt_os_scheme", scheme);
      localStorage.setItem("MODX_themeMode", mode);
    } catch (e) {}
    d.cookie = "MODX_themeMode=" + mode;
    if (d.body) {
      swap(d, mode);
      Array.prototype.forEach.call(d.querySelectorAll("#main iframe"), function(frame) { swap(frame.contentDocument, mode); });
    } else {
      d.addEventListener("DOMContentLoaded", function() { swap(d, mode); });
    }
  }
  apply();
  if (query.addEventListener) query.addEventListener("change", apply);
})(document, window);
</script>';
        }
        break;

    case 'OnManagerMainFrameHeaderHTMLBlock':
        $rules[] = $custom('flt_custom_head_styles');
        break;

    case 'OnManagerLoginFormPrerender':
        $opacity = $get('flt_loginbox_opacity');
        if (is_numeric($opacity)) {
            $setVar('loginbox-opacity', (string)max(0, min(1, (float)$opacity)));
        }
        $darkLogo = $get('login_form_style') === 'light';
        // login box in the color of the theme. Neutral: black or white, as chosen in the settings of Evolution
        if ($get('flt_loginbox_style') !== 'neutral') {
            $box = $css('flt_loginbox-color') !== '' ? $css('flt_loginbox-color') : $mainColor;
            if ($box === '' && preg_match('/--main-color\s*:\s*([^;]+);/', (string)@file_get_contents(MODX_MANAGER_PATH . 'media/style/EvoFLAT/css/variables.css'), $found)) {
                $box = trim($found[1]);
            }
            $text = '#fff';
            if (preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $box)) {
                $hex = strlen($box) === 4 ? preg_replace('/([0-9a-f])/i', '$1$1', substr($box, 1)) : substr($box, 1);
                $rgb = array_map('hexdec', str_split($hex, 2));
                $box = 'rgba(' . implode(',', $rgb) . ',' . (is_numeric($opacity) ? max(0, min(1, (float)$opacity)) : 0.85) . ')';
                $text = 0.299 * $rgb[0] + 0.587 * $rgb[1] + 0.114 * $rgb[2] > 170 ? '#222' : '#fff';
            }
            if ($box !== '') {
                $rules[] = 'body .loginbox.loginbox-light, body .loginbox.loginbox-dark { background-color:' . $box . '; }';
                $darkLogo = $text !== '#fff';
                $rules[] = 'body .loginbox label, body .loginbox.loginbox-light label.text-muted, body .loginbox form a, body .loginbox.loginbox-light form a, body .loginbox.loginbox-light label#FMP-email_label, body .loginbox label#FMP-email_label, body .loginbox .FMP-message:not(.error), body a#ForgotManagerPassword-show_form { color:' . $text . '!important; }';
            }
        }
        // the EVO logo has a white text: on a light box the one with the dark text. A custom logo is not touched
        if ($darkLogo && $get('login_logo') === '') {
            $rules[] = 'body .loginbox #logo { content:url("media/style/EvoFLAT/images/misc/login-logo.png"); }';
        }
        if ($get('flt_show_login_logo') === '0') {
            $rules[] = 'div.form-group--logo { display:none!important; }';
        }
        if (is_numeric($get('flt_login_logo_size'))) {
            $rules[] = '.form-group--logo #logo { max-width:' . max(10, min(100, (int)$get('flt_login_logo_size'))) . '%; }';
        }
        if ($get('flt_show_login_bg') === '0') {
            $rules[] = 'body, body.lightness, body.light, body.dark, body.darkness { background-image:none!important; }';
        }
        $rules[] = $custom('flt_custom_login_styles');
        break;

    default:
        return;
}

$e->output("\n<!-- EvoFLAT " . $e->name . " -->\n" . $script . $head($links, $rules));
