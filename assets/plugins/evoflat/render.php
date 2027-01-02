<?php
/**
 * EvoFLAT render - prints the values saved in the control panel as css variables and rules, in the manager and in the login page
 */
if (!defined('MODX_BASE_PATH') || !isset($modx) || !is_object($modx->event)) {
    die();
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

// a dark value that has not been saved follows the light one
$light = function ($dark, $key) use ($css) {
    return $css($dark) !== '' ? $css($dark) : $css($key);
};
// darker or lighter shade of a #rgb or #rrggbb color, '' for the other formats
$shade = function ($color, $factor) {
    if (!preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $color)) {
        return '';
    }
    $hex = strlen($color) === 4 ? preg_replace('/([0-9a-f])/i', '$1$1', substr($color, 1)) : substr($color, 1);
    $out = '#';
    foreach (str_split($hex, 2) as $part) {
        $out .= sprintf('%02x', max(0, min(255, (int)round(hexdec($part) * $factor))));
    }
    return $out;
};

// lists of elements, also in the tabs of the tree: enabled and disabled
$setVar('element-color', $css('flt_element-color'));
$setVar('darkness-element-color', $light('flt_dark-element-color', 'flt_element-color'));
$setVar('element-off-color', $css('flt_element-off-color'));
$off = $light('flt_dark-element-off-color', 'flt_element-off-color');
$setVar('darkness-element-off-color', $off);
$setVar('darkness-unpublished-color', $off);
$setVar('darkness-unpublished-hover-color', $shade($off, 1.2));

$setVar('menu-text-color', $css('flt_menu-text-color'));
$setVar('menu-text-hover-color', $css('flt_menu-text-hover-color') !== '' ? $css('flt_menu-text-hover-color') : $css('flt_menu-text-color'));
$setVar('main-bg-color', $css('flt_main-bg-color'));
// dark background: panels, striped rows and fields are shades of it
$darkBg = $css('flt_dark-main-bg-color');
$setVar('default-grey', $darkBg);
$setVar('medium-grey', $shade($darkBg, 1.1));
$setVar('darkness-grey', $shade($darkBg, 0.8));
// tabs and panels. The dark color is used also by the fields
$setVar('panel-bg-color', $css('flt_panel-bg-color'));
if ($css('flt_dark-panel-bg-color') !== '') {
    $setVar('darkness-grey', $css('flt_dark-panel-bg-color'));
}
$setVar('tab-bg-color', $css('flt_tab-bg-color'));
$setVar('darkness-tab-bg-color', $css('flt_dark-tab-bg-color'));
$setVar('tree-bg-color', $css('flt_tree-bg-color'));
$setVar('tree-menu-bg', $shade($css('flt_tree-bg-color'), 0.94));
$setVar('darkness-sidebar', $css('flt_dark-tree-bg-color'));
$setVar('darkness-tree-buttons-color', $light('flt_dark-tree-buttons-color', 'flt_tree-buttons-color'));
$setVar('button-color', $css('flt_button-color'));
$setVar('button-hover-color', $css('flt_button-hover-color'));
if ($css('flt_button-hover-color') !== '') {
    $setVar('button-hover-shade', 'transparent');
}
$setVar('widget-bg-color', $css('flt_widget-bg-color'));
$setVar('darkness-widget-bg-color', $css('flt_dark-widget-bg-color'));
$setVar('widget-header-color', $css('flt_widget-header-color'));
$setVar('darkness-widget-header-color', $css('flt_dark-widget-header-color'));
$setVar('widget-title-color', $css('flt_widget-title-color'));
$setVar('darkness-widget-title-color', $light('flt_dark-widget-title-color', 'flt_widget-title-color'));
if (in_array($get('flt_widget_title_weight'), array('400', '600', '700', '900'), true)) {
    $setVar('widget-title-weight', $get('flt_widget_title_weight'));
}
if (in_array($get('flt_widget_title_transform'), array('none', 'capitalize', 'lowercase'), true)) {
    $setVar('widget-title-transform', $get('flt_widget_title_transform'));
    $setVar('widget-title-spacing', 'normal');
}
if ($get('flt_widget_title_height') === 'compact') {
    $setVar('widget-title-padding', '0.5rem');
}
if ($get('flt_widget_line') === 'none') {
    $setVar('widget-line', '0');
}

foreach (array('widget-title-size' => 'flt_widget_title_size', 'welcome-icon-size' => 'flt_welcome_icon_size', 'main-font-size' => 'flt_main_font_size', 'main-menu-font-size' => 'flt_menu_font_size') as $name => $key) {
    if (is_numeric($get($key))) {
        $setVar($name, (float)$get($key) . 'rem');
    }
}

// google font, saved as "Open+Sans:400"
$importFont = '';
$weight = function ($key) use ($get) {
    return in_array($get($key), array('300', '400', '500', '600', '700'), true) ? $get($key) : '';
};
$font = preg_replace('/[^a-zA-Z0-9+:,\s]/', '', $get('flt_main_font'));
if ($font !== '') {
    $family = explode(':', $font);
    $setVar('main-font', "'" . str_replace('+', ' ', $family[0]) . "', sans-serif");
    // all the weights of the interface: the browser downloads only the ones in use
    $importFont = '<link href="https://fonts.googleapis.com/css?family=' . str_replace(' ', '+', $family[0]) . ':300,400,500,600,700&amp;display=swap" rel="stylesheet">';
}

// without a choice: the weight saved with the font by the previous versions (Open+Sans:600)
$setVar('main-font-weight', $weight('flt_main_font_weight') !== '' ? $weight('flt_main_font_weight') : (isset($family[1]) && preg_match('/^[3-7]00$/', $family[1]) ? $family[1] : ''));
$setVar('menu-font-weight', $weight('flt_menu_font_weight'));

if (is_numeric($get('flt_radius'))) {
    $setVar('radius', max(0, min(1, (float)$get('flt_radius'))) . 'rem');
}

// own corners of the widgets and of the login page. Empty: the same of the theme
foreach (array('widget-radius' => 'flt_widget_radius', 'login-radius' => 'flt_login_radius') as $name => $key) {
    if (is_numeric($get($key))) {
        $setVar($name, max(0, min(2, (float)$get($key))) . 'rem');
    }
}

if ($get('flt_menu_height') === 'compact') {
    $setVar('menu-height', '2.5rem');
}

$rules = array();

// colors that have no default: without a saved value the theme and the plugins keep their own
$color = function ($selector, $value, $important = '') use (&$rules) {
    if ($value !== '') {
        $rules[] = $selector . ' { color:' . $value . $important . '; }';
    }
};

// styles, css files of the theme. Empty: the one of EvoFLAT. The values without a file (circle, colored) are the look of
// the first versions, in the main css
$links = array();
$frameLinks = array();
$script = '';
$options = array(
    'flt_buttons_style' => array('' => 'css/options/buttons-soft.css', 'simple' => 'css/options/buttons-simple.css', 'default' => 'css/options/buttons-default.css'),
    'flt_tabs_style'    => array('' => 'css/options/tabs-arrow.css', 'block' => 'css/options/tabs-block.css', 'line' => 'css/options/tabs-line.css', 'soft' => 'css/options/tabs-soft.css', 'bordered' => 'css/options/tabs-bordered.css'),
    'flt_menu_position' => array('left-wide' => 'css/options/menu-left-wide.css'),
    'flt_menu_icons'    => array('icons' => 'css/options/menu-icons.css'),
    'flt_title_icon'    => array('' => 'css/options/title-soft.css', 'filled' => 'css/options/title-filled.css', 'soft' => 'css/options/title-soft.css', 'plain' => 'css/options/title-plain.css', 'grey' => 'css/options/title-grey.css'),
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
    return $importFont . implode("\n", $links) . "\n<style id=\"evoflat-render\">\nhtml, body {\n  "
        . implode("\n  ", $vars) . "\n}\n" . implode("\n", array_filter($rules)) . "\n</style>\n";
};

switch ($e->name) {
    case 'OnManagerTopPrerender':
        // changes the class of the body. Evolution 1.4 prints it after this event, in Evolution 3 it is already in the view:
        // there a script changes it as soon as the body exists, before it is painted
        $bodyClass = function ($remove, $add) use (&$script) {
            if (isset($GLOBALS['body_class'])) {
                $GLOBALS['body_class'] = trim(preg_replace('/(?<!\S)(?:' . $remove . ')(?!\S)\s*/', '', $GLOBALS['body_class']) . ' ' . $add);
                return;
            }
            $script .= '<script>
new MutationObserver(function(list, observer) {
  if (!document.body) return;
  observer.disconnect();
  document.body.className = document.body.className.split(/\s+/).filter(function(name) { return !/^(?:' . $remove . ')$/.test(name); }).join(" ") + " ' . $add . '";
}).observe(document.documentElement, {childList: true});
</script>';
        };
        // starting mode of the variant: once for every browser, then the choice of the user stays
        $start = $get('flt_start_mode');
        if ($get('flt_auto_mode') !== '1' && preg_match('/^([1-4])-\d+$/', $start, $found) && (!isset($_COOKIE['flt_start_mode']) || $_COOKIE['flt_start_mode'] !== $start)) {
            $modes = array(1 => 'lightness', 2 => 'light', 3 => 'dark', 4 => 'darkness');
            $bodyClass('lightness|light|dark|darkness', $modes[$found[1]]);
            $script .= '<script>
document.cookie = "MODX_themeMode=' . $found[1] . '";
document.cookie = "flt_start_mode=' . $start . '; max-age=31536000";
try { localStorage.setItem("MODX_themeMode", ' . $found[1] . '); } catch (e) {}
</script>';
        }
        // position of the menu. Empty: the one of the settings of Evolution. The class of the body is printed after this event
        $position = $get('flt_menu_position');
        if (in_array($position, array('top', 'left', 'left-icons', 'left-wide'), true)) {
            $bodyClass('navbar-left\S*', $position === 'top' ? '' : 'navbar-left' . ($position === 'left-icons' ? ' navbar-left-icons' : ' navbar-left-icon-and-text') . ($position === 'left-wide' ? ' navbar-left-wide' : ''));
        }
        if ($position === 'left-icons') {
            // no texts: the name of the item under the mouse
            $script .= '<script>
document.addEventListener("DOMContentLoaded", function() {
  [].forEach.call(document.querySelectorAll("#mainMenu #nav > li > a"), function(a) { if (!a.title) a.title = a.textContent.trim(); });
});
</script>';
        }
        if ($position === 'left-wide') {
            // the tree is next to the menu, not under it: its width starts from the right side of the menu
            $script .= '<script>
(function() {
  function shifted(name) {
    var original = modx.resizer[name];
    modx.resizer[name] = function(e) {
      e = e || window.event;
      var menu = document.getElementById("mainMenu"), wide = menu && window.innerWidth >= 1200 ? menu.offsetWidth : 0;
      return original.call(this, wide ? {clientX: Math.max(0, e.clientX - wide), clientY: e.clientY, button: e.button, buttons: e.buttons, target: e.target} : e);
    };
  }
  if (window.modx && modx.resizer) { shifted("onMouseMove"); shifted("onMouseUp"); }
})();
</script>';
        }
        // updated theme: the manager adds to the css the installation date of Evolution, not the one of the theme, and many
        // modules add nothing. When the files change every browser downloads them again, once
        $dir = MODX_MANAGER_PATH . 'media/style/EvoFLAT/';
        $installed = '?v=' . (isset($GLOBALS['lastInstallTime']) ? $GLOBALS['lastInstallTime'] : (defined('EVO_INSTALL_TIME') ? EVO_INSTALL_TIME : ''));
        $release = '?v=' . $modx->getVersionData('version');
        $cached = array('style.css', 'style.css' . $installed, 'css/page.css' . $installed, 'css/color.switcher.css', 'js/modx.js' . $installed, 'js/color.switcher.js');
        // Evolution 3: css of the pages and script of the manager have the version
        if (is_file($dir . 'css/styles.min.css')) {
            array_push($cached, 'css/styles.min.css' . $release, 'js/modx.js' . $release);
        }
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
  // messages: button to close them, also for the ones added later
  try {
    (function(doc) {
      if (!doc.querySelector("link[href*=\'media/style/EvoFLAT/\']")) return;
      function add(root) {
        [].forEach.call(root.querySelectorAll(".alert"), function(alert) {
          if (alert.matches(".evo-popup, .modx-alert") || alert.querySelector(".close, [data-dismiss], [data-bs-dismiss]")) return;
          var x = doc.createElement("button");
          x.type = "button";
          x.className = "close";
          x.title = ' . json_encode(isset($GLOBALS['_lang']['close']) ? $GLOBALS['_lang']['close'] : 'Close', JSON_HEX_TAG | JSON_HEX_AMP) . ';
          x.setAttribute("aria-label", x.title);
          x.textContent = "\u00d7";
          x.addEventListener("click", function() {
            // the help messages are opened again by their icon
            var help = alert.closest(".element-edit-message.show");
            if (help) help.classList.remove("show"); else alert.style.display = "none";
          });
          alert.appendChild(x);
        });
      }
      add(doc);
      new e.target.contentWindow.MutationObserver(function(list) {
        list.forEach(function(change) {
          [].forEach.call(change.addedNodes, function(node) { if (node.nodeType === 1 && node.parentNode && (node.matches(".alert") || node.querySelector(".alert"))) add(node.parentNode); });
        });
      }).observe(doc.body, {childList: true, subtree: true});
    })(e.target.contentDocument);
  } catch (err) {}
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
            // menu on the left: the icon takes the place of the logo
            $rules[] = '@media (min-width: 768px) { body.navbar-left #mainMenu #nav #site > a > i { display:block; margin:0; } }';
            $margin = '0';
        } elseif ($logo === 'blacktext' || $logo === 'whitetext') {
            $width = 8;
            $file = $misc . ($logo === 'blacktext' ? 'login-logo.png' : 'logo-navbar-white.png');
            $rules[] = $top . ' { background:url("' . $file . '") 0 50% no-repeat; background-size:8rem; }';
            // light grey menu: always the dark text
            $rules[] = 'body.lightness #mainMenu #nav #site::before { background:url("' . $misc . 'login-logo.png") 0 50% no-repeat; background-size:8rem; }';
            // menu on the left: only the symbol, with the text of the same color
            $rules[] = $side . ' { background-image:url("' . $misc . ($logo === 'blacktext' ? 'logo-navbar-left.png' : 'logo-navbar-left-white.png') . '")!important; }';
            $rules[] = 'body.navbar-left.lightness #mainMenu #nav #site a::before { background-image:url("' . $misc . 'logo-navbar-left.png")!important; }';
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
        // icons of the menu, all of the same size. Empty: the sizes of EvoFLAT
        if (is_numeric($get('flt_menu_icon_size'))) {
            $icon = ':is(.fa, .fas, .far, .fab)';
            $rules[] = '#mainMenu#mainMenu#mainMenu#mainMenu .nav > li > a ' . $icon . ', #mainMenu#mainMenu#mainMenu#mainMenu #searchform label ' . $icon . ' { font-size:' . max(0.75, min(1.75, (float)$get('flt_menu_icon_size'))) . 'rem; }';
        }
        if ($get('flt_menu_borders') !== 'visible') {
            $rules[] = '#mainMenu .nav > li > a, #mainMenu .nav .label_searchid { border-right-color:transparent; }';
        } else {
            $rules[] = '@media (min-width: 768px) { .navbar-left #mainMenu .nav > li > a, .navbar-left #mainMenu .nav .label_searchid { border-right:none; } .navbar-left #mainMenu #nav > li { border-bottom:1px solid rgba(0,0,0,.08); } }';
        }
        // global tabs: tab of the dashboard. auto: the bar is there only when other tabs are open
        if (in_array($get('flt_home_tab'), array('hide', 'bar', 'auto'), true)) {
            $rules[] = '#main #evo-tab-home { display:none!important; }';
        }
        // thin lines between tree, toolbar, tabs and pages
        if ($get('flt_frame_lines') !== 'none') {
            $rules[] = 'body #tree .treeframebody { border-right:1px solid #cfd2d6!important; } body #tree #treeMenu:not(.is-intab) { border-bottom:1px solid #cfd2d6!important; } #main .evo-tab-row::after { background-color:#cfd2d6; }';
            $rules[] = 'body:is(.dark, .darkness) #tree .treeframebody, body:is(.dark, .darkness) #tree #treeMenu:not(.is-intab) { border-color:#414449!important; } body.darkness #main .evo-tab-row::after { background-color:#414449; }';
        }
        if ($get('flt_menu_shadow') === 'none') {
            $rules[] = 'body #mainMenu#mainMenu { box-shadow:none!important; }';
        }
        if ($get('flt_home_tab') === 'auto') {
            $rules[] = '#main .evo-tab-row:not(:has(.tab:not(#evo-tab-home))) { display:none; }';
            $rules[] = '#main .evo-tab-row:not(:has(.tab:not(#evo-tab-home))) ~ .evo-tab-page { top:0; }';
        }
        // colors of the tree
        $color('body:not(.dark):not(.darkness) #treeMenu .treeButton', $css('flt_tree-buttons-color'), '!important');
        // background: the ElementsInTree plugin has its own, in the page
        foreach (array('flt_tree-bg-color' => 'body:not(.dark):not(.darkness).ElementsInTree', 'flt_dark-tree-bg-color' => 'html body:is(.dark, .darkness).ElementsInTree') as $key => $body) {
            if ($css($key) !== '') {
                $rules[] = $body . ' #tree .treeframebody, ' . $body . ' #tree #treeHolder .tab-page, ' . $body . ' #tree #treeHolder .tab-row .tab.selected { background-color:' . $css($key) . '!important; }';
            }
        }
        $color('.treeframebody #treeHolder .tab-row h2.tab span i.fa', $css('flt_tree-tabs-color'), '!important');
        $color(':is(.dark, .darkness) .treeframebody #treeHolder .tab-row h2.tab span i.fa', $light('flt_dark-tree-tabs-color', 'flt_tree-tabs-color'), '!important');
        // elements in the tabs of the ElementsInTree plugin, which has its own colors in the page
        $item = ' #tree .eltree > span:not(.disabledPlugin) > a:not(.ext-ico):not(:hover)';
        $color('body:not(.dark):not(.darkness).ElementsInTree' . $item, $css('flt_element-color'), '!important');
        $color('body:is(.dark, .darkness).ElementsInTree' . $item, $light('flt_dark-element-color', 'flt_element-color'), '!important');
        $color('body:not(.dark):not(.darkness).ElementsInTree #tree .disabledPlugin a:not(:hover)', $css('flt_element-off-color'), '!important');
        $color('body:is(.dark, .darkness).ElementsInTree #tree .disabledPlugin a:not(:hover)', $off, '!important');
        // the rows under the mouse stay a shade of the background of the tree
        if ($css('flt_dark-tree-bg-color') !== '' || $darkBg !== '') {
            $base = $css('flt_dark-tree-bg-color') !== '' ? $css('flt_dark-tree-bg-color') : '#202329';
            $over = $shade($base, 1.3);
            $rules[] = '#tree { --default-grey:' . ($over !== '' ? $over : $base) . '; }';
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
  var account = document.querySelector("#mainMenu #account");
  if (!account) return;
  var item = document.createElement("li"), link = document.createElement("a");
  item.id = "theme_mode";
  link.href = "javascript:;";
  link.title = ' . json_encode($title, JSON_HEX_TAG | JSON_HEX_AMP) . ';
  link.innerHTML = "<i class=\'fa fa-adjust\'></i>";
  link.addEventListener("click", function(e) { e.preventDefault(); modx.tree.toggleTheme(e); });
  item.appendChild(link);
  // always right before the user menu, also when another plugin adds its button there later
  var moves = 0;
  function place() { if (account.previousElementSibling !== item && moves++ < 20) account.parentNode.insertBefore(item, account); }
  place();
  var observer = new MutationObserver(place);
  observer.observe(account.parentNode, {childList: true});
  window.addEventListener("load", function() { setTimeout(function() { observer.disconnect(); }, 3000); });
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
        // colors of the welcome buttons
        $icon = '.widgets .card .wm_buttons .wm_button a';
        $color($icon . ' .fa', $css('flt_welcome-icons-color'));
        $color($icon . ':hover .fa', $css('flt_welcome-icons-hover-color'));
        $color('.darkness ' . $icon . ' .fa', $light('flt_dark-welcome-icons-color', 'flt_welcome-icons-color'));
        $color('.darkness ' . $icon . ':hover .fa', $light('flt_dark-welcome-icons-hover-color', 'flt_welcome-icons-hover-color'));
        $rules[] = $custom('flt_custom_head_styles');
        break;

    case 'OnManagerLoginFormPrerender':
        $opacity = $get('flt_loginbox_opacity');
        if (is_numeric($opacity)) {
            $setVar('loginbox-opacity', (string)max(0, min(1, (float)$opacity)));
        }
        $darkLogo = $get('login_form_style') === 'light';
        $loginText = 'body .loginbox label, body .loginbox.loginbox-light label.text-muted, body .loginbox form a, body .loginbox.loginbox-light form a, body .loginbox.loginbox-light label#FMP-email_label, body .loginbox label#FMP-email_label, body .loginbox .FMP-message:not(.error), body a#ForgotManagerPassword-show_form';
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
                $text = $css('flt_login-text-color') !== '' ? '' : $text;
                $rules[] = $text === '' ? '' : $loginText . ' { color:' . $text . '!important; }';
            }
        }
        $color($loginText, $css('flt_login-text-color'), '!important');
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
        $page = $css('flt_login-bg-color');
        if ($page !== '') {
            $rules[] = 'body, body.lightness, body.light, body.dark, body.darkness { background:' . $page . '!important; }';
        } elseif ($get('flt_show_login_bg') === '0') {
            $rules[] = 'body, body.lightness, body.light, body.dark, body.darkness { background-image:none!important; }';
        }
        $rules[] = $custom('flt_custom_login_styles');
        break;

    default:
        return;
}

$e->output("\n<!-- EvoFLAT " . $e->name . " -->\n" . $script . $head($links, $rules));
