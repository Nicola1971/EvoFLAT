# EvoFLAT

An advanced, customizable Manager Theme for Evolution CMS 1.4.x CE, based on the [MODxFLAT manager theme](https://github.com/Nicola1971/MODxFLAT).

![flat-dark-side](https://user-images.githubusercontent.com/7342798/33321657-bd4d920e-d446-11e7-9221-6d6bd7ae531c.png)

## Requirements

- Evolution CMS 1.4.38 CE or later (1.4.x branch, not 3.x)
- PHP 7.4 or later, PHP 8 supported
- The `default` manager theme must stay in `manager/media/style/default`

## Installation

With **MyExtras**, check that *Allow packages to install outside the allowed folders* is set to **yes** in the module configuration (it is the default for new installations from version 1.7.7): the theme is in the `manager` folder, which is skipped otherwise. **Extras** copies it without any setting.

Or unzip the package and copy the `manager` and `assets` folders to the root of your site, then create the two plugins from `install/assets/plugins`.

Then select **EvoFLAT** as manager theme in System Settings > Interface & Editor, save and reload the manager.

### Updating from 1.4.10 or earlier

- You can install over the old version. To remove the files no longer used, delete the `manager/media/style/EvoFLAT` folder first (with the `default` theme active).
- The EvoFLAT-SystemSettings plugins are now part of this package: they are updated by the installation and your saved settings are kept.

## Control panel

System Settings > **EvoFlat Theme**:

- **Colors**: Change FLAT theme colors (main color, menu, tabs, title icons, tree links..). The panel shows the theme default next to each color: leave a color empty to use it
- **Presets**: ready-made color sets (EvoFLAT, Emerald, Indigo, Purple, Crimson, Orange, Slate)
- **Variants**: ready-made looks (EvoFLAT classic, Modern, Compact, Default style) and your own (json files in `assets/evoflat/`), with export and import of all the settings
- **Style**: selected tab (colored block, line, soft, bordered), menu height, icons and borders, title icons, colored or simple action buttons, rounded corners, dashboard tab, buttons of the tree toolbar, theme mode button in the tree or in the main menu, automatic light/dark mode following the operating system
- **Icon set**: Font Awesome, [Tabler Icons](https://tabler.io/icons) or [Bootstrap Icons](https://icons.getbootstrap.com), included in the theme
- **Fonts**: Change default font to google fonts and change font size
- **Logo & Login**: EVO or custom header logo (wide, square, with a version for the light menu), login logo and its size, login background, login box color and opacity
- **Custom Styles**: 	Add your custom styles to change EvoFlat Manager appearance

The panel is in English and Italian. To add a language, copy `assets/plugins/flatsystem/lang/en.php` (`de`, `es`, `fr`, `nl`, `ru` or `uk`) and translate it.

## Modules

The theme gives all the modules the same title icons (size, style and icon set), its colors and the current light or dark mode, also when the module does not support them. If the title has no icon, the icon set in the properties of the module is used.

## Accent color for the extras

The theme exposes its main color to modules and widgets, which can use it with their own color as a fallback for the other themes:

```css
border-color: var(--evo-accent, #0e80cb);    /* borders and backgrounds */
color: var(--evo-accent-text, #0e80cb);      /* text and icons, lighter in dark mode */
background: var(--evo-accent-soft, #e8f3fb); /* light backgrounds */
```

The page of the module must call the `OnManagerMainFrameHeaderHTMLBlock` event in its `<head>`. MyExtras (1.7.6), MyRepo (1.3.1) and MakeExtras (1.0.2) already use these colors.

## How it follows Evolution updates

`ajax.php`, `style.php`, `js/modx.js` and `js/color.switcher.js` load the same files of the `default` theme. New icons and manager functions are available without updating EvoFLAT, which only contains its own styles and templates.

## Default colors and sizes

All the default values are CSS variables in `manager/media/style/EvoFLAT/css/variables.css`. Values saved in the control panel override them.

## Icon packs

The `icons` folder contains two optional packs, enabled from the control panel. They redraw the Font Awesome classes used by the manager; other Font Awesome icons stay as they are.

- [Tabler Icons](https://tabler.io/icons), MIT License
- [Bootstrap Icons](https://icons.getbootstrap.com), MIT License
