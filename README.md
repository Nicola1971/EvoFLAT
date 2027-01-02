# EvoFLAT

An advanced, customizable Manager Theme for Evolution CMS 1.4.x CE and 3.1.x CE, based on the [MODxFLAT manager theme](https://github.com/Nicola1971/MODxFLAT).

![flat-dark-side](https://user-images.githubusercontent.com/7342798/33321657-bd4d920e-d446-11e7-9221-6d6bd7ae531c.png)

## Requirements

- Evolution CMS 1.4.38 CE or later (1.4.x branch) or 3.1.32 CE or later (3.1.x branch). The package is the same: the plugin installs the files for your version
- PHP 7.4 or later, PHP 8 supported
- The `default` manager theme must stay in `manager/media/style/default`

## Installation

Install the package with **Extras** or **MyExtras**, then open System Settings > Interface & Editor, select **EvoFLAT** as manager theme, save and reload the manager.

By hand: copy the `assets` folder to the root of your site and create the `EvoFLAT` plugin from `install/assets/plugins/EvoFLAT.tpl`.

The theme is in `assets/plugins/evoflat/theme`. The plugin copies it to `manager/media/style/EvoFLAT` when you open the manager or the system settings, after every installation or update: that folder must be writable. If it is not, a message in System Settings > Miscellaneous tells what to copy by hand.

### Updating from 1.4.10 or earlier

- The look has been renewed. To keep the previous one choose the **EvoFLAT classic** variant.
- You can install over the old version: the files of the theme are replaced. Changes made in `manager/media/style/EvoFLAT` are lost, use the CSS tab for your styles.
- The two EvoFLAT-SystemSettings plugins are now a single plugin, **EvoFLAT**. Your saved settings are kept. We recommend deleting the old `Flat-SystemSettings` and `Flat-SystemSettings-Render` plugins and the `assets/plugins/flatsystem` folder, before or after the installation.

## Control panel

System Settings > **EvoFLAT Theme**:

- **General**: ready-made color sets, main color, font with its weight and size, icon set, rounded corners, automatic light/dark mode, preloader
- **Menu**: background, text and hover colors, height, text size and weight, icons, borders, light/dark button, EVO or custom logo
- **Pages**: light and dark background, links, selected tab, title icons, enabled and disabled elements, primary buttons; style of tabs, title icons and action buttons
- **Tree**: light and dark background, resources, toolbar buttons, icons of the ElementsInTree tabs; buttons of the toolbar
- **Dashboard**: widgets (title and content background, corners, title size, weight, case, line), icons of the welcome buttons, dashboard tab
- **Login**: page color or background image, login box color, text, opacity and corners, logo and its size
- **CSS**: custom styles of the manager and of the login page, saved in the database
- **Menu position**: top, left (icons and text, icons only, or wide with icons and text on the same row)
- **Variants**: complete looks in one click, see below

Every color shows its default: leave it empty to use it. Light and dark modes have their own colors.

## Variants

A variant is a small json file with all the settings of the panel. EvoFLAT (default), EvoFLAT classic (the look of the 1.x versions), Modern and Compact are included, with the looks of the default themes of Evolution: **Evo default (1.4, 3.1)** and **Evo default (3.5)**.

- **Create**: set the panel as you like, write a name (author and description are optional) and add it to your variants or download the file
- **Starting mode**: a variant can open the manager in light or dark mode the first time. Then everyone can change it
- **Update**: after a change the list shows *Name (customized)*. **Update** saves the changes in your variant, choosing its name again goes back to the saved one
- **Share**: the file works in any site with EvoFLAT. Logos are left out unless you include them
- **Install**: import the file in the Variants tab, or copy it to `assets/evoflat/`: it appears in the list
- **Distribute as an extra**: a zip with only `assets/plugins/evoflat/styles/your-variant.json` can be installed with Extras and MyExtras, no plugin needed. The name of the file must not start with a number. It appears in the list under *Installed*. An update of the extra replaces the file: if you have changed the variant, save a copy with another name in your personal variants first

Updates of the theme do not change the files in `assets/evoflat/`.

The panel is in English and Italian. To add a language, copy `assets/plugins/evoflat/lang/en.php` (`de`, `es`, `fr`, `nl`, `ru` or `uk`) and translate it.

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
