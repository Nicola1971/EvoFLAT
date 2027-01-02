/* EvoFLAT control panel. The data of the page are in fltPanel */
jQuery(document).ready(function ($) {
    var text = fltPanel.text, variants = fltPanel.variants;
    var logoKeys = ['flt_nav_logo', 'flt_custom_logo', 'flt_custom_logo_light', 'flt_nav_logo_width', 'flt_login_logo_size'];

    // the color picker of Evolution writes tags like <span />, which jQuery 3.5 and later (Evolution 3) no longer closes
    var prefilter = $.htmlPrefilter;
    if (prefilter) {
        $.htmlPrefilter = function (html) { return prefilter.call($, html).replace(/<(span|div)\b([^<>]*)\/>/gi, '<$1$2></$1>'); };
    }

    // [ Fields ]
    $('.setting_color').spectrum({
        containerClassName: 'bgmPicker',
        cancelText: text.cancel,
        chooseText: text.choose,
        preferredFormat: 'hex3',
        showPalette: true,
        showInitial: true,
        showInput: true,
        showSelectionPalette: true,
        allowEmpty: true,
        palette: [
            ['#0e80cb', '#0275d8', '#1792fd', '#272c33', '#3c434e', '#383f48', '#404040', '#DFDFDF', '#FAFAFA', '#fff'],
            ['#741B47', '#134F5C', '#16A085', '#8E44AD', '#34495E', '#D35400', '#C0392B', '#b45f06', '#351c75', '#007C49']
        ]
    });
    $('.flt-default').on('click', function () {
        $(document.getElementById($(this).data('target'))).spectrum('set', '');
        documentDirty = true;
    });
    // the presets change only their colors, the other ones follow the main color or stay as they are
    $('.flt-preset').on('click', function () {
        var colors = $(this).data('colors');
        ['flt_main-color', 'flt_item-tree-color', 'flt_dark-item-tree-color', 'flt_links-color', 'flt_dark-links-color', 'flt_links-hover-color', 'flt_dark-links-hover-color',
            'flt_main-menu-color', 'flt_dark-main-menu-color', 'flt_menu-hover-color', 'flt_selected-tabs-color', 'flt_dark-selected-tabs-color', 'flt_title-icon-color', 'flt_dark-title-icon-color',
            'flt_element-color', 'flt_dark-element-color', 'flt_element-off-color', 'flt_dark-element-off-color', 'flt_button-color', 'flt_button-hover-color', 'flt_loginbox-color', 'flt_login-bg-color'].forEach(function (key) {
            $(document.getElementById(key)).spectrum('set', colors[key] || '');
        });
        documentDirty = true;
    });
    $('.flt-range').each(function () {
        var range = $(this), min = parseFloat(this.min), max = parseFloat(this.max), step = parseFloat(range.data('step')), def = range.data('default'), unit = range.data('unit');
        // empty field: it follows the general corners
        var auto = range.data('auto') ? $(document.getElementById(range.data('auto'))) : null, reset;
        function set(value) {
            if (auto) {
                auto.val(Math.round(Math.min(max, Math.max(min, value)) * 1000) / 1000).trigger('change');
                documentDirty = true;
                return;
            }
            range.val(Math.round(Math.min(max, Math.max(min, value)) * 10000) / 10000).trigger('change');
            documentDirty = true;
        }
        function button(label, title, sign) {
            return $('<button type="button" class="btn btn-secondary flt-step"></button>').text(label).attr({title: title, 'aria-label': title}).on('click', function (e) {
                e.preventDefault();
                set(parseFloat(range.val()) + sign * step);
            });
        }
        range.before(button('\u2212', text.decrease, -1)).after(button('+', text.increase, 1));
        if (auto) {
            reset = $('<a href="javascript:;" class="flt-reset"></a>').text(text.radius_follow).on('click', function () { auto.val('').trigger('change'); documentDirty = true; }).appendTo(range.closest('td'));
            auto.on('change', function () {
                var own = $.trim(this.value) !== '' && !isNaN(parseFloat(this.value)), value = own ? parseFloat(this.value) : parseFloat($('[name=flt_radius]').val()) * range.data('factor');
                range.val(value);
                range.siblings('.flt-value').text(Math.round(value * 1000) / 1000 + unit);
                reset.toggleClass('is-on', !own);
            }).trigger('change');
            range.on('input', function () { set(parseFloat(range.val())); });
            return;
        }
        $('<a href="javascript:;" class="flt-reset"></a>').text(text.default_value + def + unit).attr('title', text.use_default_value).on('click', function () { set(parseFloat(def)); }).appendTo(range.closest('td'));
        range.on('input change', function () {
            range.siblings('.flt-value').text(range.val() + unit);
            if (this.name === 'flt_radius') $('.flt-auto').trigger('change');
            if (this.name === 'flt_radius') document.body.style.setProperty('--radius', range.val() + 'rem');
            if (/_font_size$/.test(this.name)) fontSample();
        });
    });
    $('#flt_nav_logo').on('change', logoRows).each(logoRows);
    function logoRows() {
        $('.flt-custom-logo').toggle(this.value.indexOf('custom') === 0);
        $('.flt-custom-wide').toggle(this.value === 'customwide');
    }
    $('.flt-image').on('input change', function () {
        var value = $.trim(this.value), preview = $(this).siblings('.flt-preview');
        preview.toggle(value !== '').find('img').attr('src', value === '' ? '' : (/^(https?:)?\/|^\.\.\//i.test(value) ? value : $(this).data('site') + value));
        if ($(this).data('core')) $(document.getElementById($(this).data('core'))).val(value);
    });
    // changes made in the Interface tab
    $('.flt-image[data-core]').each(function () {
        var own = $(this);
        $(document.getElementById(own.data('core'))).on('change', function () {
            if (own.val() !== this.value) own.val(this.value).trigger('change');
        });
    });
    $('#flt_main_font').fontselect({placeholder: text.font_default, groups: {sans: text.fonts_sans, tech: text.fonts_tech, serif: text.fonts_serif, mono: text.fonts_mono}}).change(function () {
        documentDirty = true;
        fontSample();
    });
    // example with the font, the weights and the sizes chosen, before saving
    var sampleFonts = {};
    function fontSample() {
        var font = $('#flt_main_font').val().split(':'), name = font[0].replace(/\+/g, ' ');
        if (name && !sampleFonts[name]) {
            sampleFonts[name] = true;
            $('<link rel="stylesheet">').attr('href', 'https://fonts.googleapis.com/css?family=' + font[0].replace(/ /g, '+') + ':300,400,500,600,700&display=swap').appendTo('head');
        }
        $('.flt-sample').each(function () {
            this.style.setProperty('--s-font', name ? "'" + name + "', sans-serif" : 'system-ui, -apple-system, "Segoe UI", Roboto, sans-serif');
            this.style.setProperty('--s-size', $('[name=flt_main_font_size]').val() + 'rem');
            this.style.setProperty('--s-weight', $('#flt_main_font_weight').val() || (/^[3-7]00$/.test(font[1]) ? font[1] : '400'));
            this.style.setProperty('--s-menu-size', $('[name=flt_menu_font_size]').val() + 'rem');
            this.style.setProperty('--s-menu-weight', $('#flt_menu_font_weight').val() || '400');
            this.style.setProperty('--s-menu', colorOf(readAll(), 'flt_main-menu-color'));
        });
    }
    $('#flt_main_font_weight, #flt_menu_font_weight').on('change', fontSample);
    function fontLabel() {
        var font = $('#flt_main_font').val();
        $('#flt_main_font').closest('td').find('.font-select > a > span').text(font ? font.replace(/[+:]/g, ' ') : text.font_default).css('font-family', font ? font.replace(/\+/g, ' ').split(':')[0] : '');
    }

    // [ Read and write all the settings ]
    function fields() {
        var list = {};
        $('#tabPage4b [name^=flt_]').each(function () {
            if (this.type !== 'hidden') (list[this.name] = list[this.name] || []).push(this);
        });
        return list;
    }
    function read(items) {
        if (items[0].type === 'checkbox') return items[0].checked ? '1' : '0';
        if (items[0].type === 'radio') return $(items).filter(':checked').val() || '';
        return $(items[0]).val() || '';
    }
    // value undefined = default of the theme
    function write(items, value) {
        var el = $(items[0]), type = items[0].type;
        if (type === 'checkbox') {
            items[0].checked = String(value) !== '0';
        } else if (type === 'radio') {
            value = value === undefined ? '1' : String(value);
            $(items).each(function () { this.checked = this.value === value; });
        } else if (type === 'range') {
            value = parseFloat(value);
            el.val(isNaN(value) ? el.data('default') : value).trigger('change');
        } else if (el.hasClass('setting_color')) {
            value = $.trim(value === undefined ? '' : String(value));
            el.spectrum('set', /^(#[0-9a-f]{3,8}|rgba?\([\d\s.,%]+\)|[a-z]+)$/i.test(value) ? value : '');
        } else if (items[0].tagName === 'SELECT') {
            var values = $.map(items[0].options, function (o) { return o.value; });
            value = value === undefined ? '' : String(value);
            items[0].value = values.indexOf(value) >= 0 ? value : (values.indexOf('') >= 0 ? '' : values[0]);
            el.trigger('change');
        } else {
            el.val(value === undefined ? '' : String(value)).trigger('change');
            if (items[0].id === 'flt_main_font') fontLabel();
        }
    }
    function readAll() {
        var settings = {};
        $.each(fields(), function (name, items) { settings[name] = read(items); });
        return settings;
    }

    // [ Variants ]
    function isStyle(name) { return /^flt_custom_.*_styles$/.test(name); }
    function isLogo(name) { return logoKeys.indexOf(name) >= 0; }
    function isSet(value) { return value !== undefined && value !== null && typeof value !== 'object' && $.trim(String(value)) !== ''; }
    function ownLogo(variant) { return !!variant && before && isSet(variant.settings.flt_nav_logo) && variant.settings.flt_nav_logo === before.flt_nav_logo; }
    function message(content, type, buttons) {
        $('#fltMessage').removeClass('alert-success alert-warning alert-danger').addClass('alert-' + type).show().children().first().text(content);
        $('.flt-after').toggle(!!buttons);
        $('#fltUndo').toggle(!!before);
    }
    // is this variant the one shown in the tabs? A missing value is the default of the theme
    function same(settings) {
        var equal = true;
        $.each(fields(), function (name, items) {
            if (isLogo(name) || isStyle(name)) return;
            var type = items[0].type, now = read(items), value = settings[name], none = !isSet(value);
            if (type === 'range') {
                equal = Math.abs(parseFloat(now) - parseFloat(none ? $(items[0]).data('default') : value)) < 0.001;
            } else {
                // a value no longer in the list is the default
                if (!none && items[0].tagName === 'SELECT' && !$.grep(items[0].options, function (o) { return o.value === String(value); }).length) none = true;
                if (none) value = type === 'checkbox' || type === 'radio' ? '1' : '';
                equal = $.trim(String(value)).toLowerCase() === $.trim(now).toLowerCase();
            }
            return equal;
        });
        return equal;
    }
    function current() { return variants[$('#fltStyle').val()] || null; }
    // the variant the settings started from: it is remembered when the page is saved
    var base = null;
    function setBase(variant) {
        base = variant && variant.id && variants.indexOf(variant) >= 0 ? variant : null;
        $('#flt_current_variant').val(base ? base.id : '');
    }
    // custom styles and logos changed after loading a personal variant that includes them
    function extraChanges(variant, all) {
        return Object.keys(fields()).some(function (name) {
            // own logo kept with an included variant: it is still that variant
            if (isLogo(name) && variant.file === '') return false;
            if (!isLogo(name) && !isStyle(name) || !Object.prototype.hasOwnProperty.call(variant.settings, name)) return false;
            return (all || isSet(variant.settings[name])) && $.trim(String(variant.settings[name] || '')) !== $.trim(read(fields()[name]));
        });
    }
    function findVariant() {
        var found = '';
        // two variants can be equal: the one in use comes first
        if (base && same(base.settings)) {
            found = extraChanges(base, false) ? '' : String(variants.indexOf(base));
        } else {
            $('#fltStyle option').each(function () {
                if (this.value !== '' && same(variants[this.value].settings)) { found = this.value; return false; }
            });
            if (found !== '') setBase(variants[found]);
        }
        $('#fltStyle option').first().text(base ? text.variant_modified.replace('%s', base.name) : text.variant_custom);
        $('#fltStyle').val(found);
        card();
        fontSample();
    }
    // little preview: menu, tree and page, in the light and in the dark mode
    function colorOf(settings, key) {
        var info = fltPanel.colors[key], keys = [key].concat(info.follow);
        for (var i = 0; i < keys.length; i++) {
            if (isSet(settings[keys[i]])) return String(settings[keys[i]]);
        }
        return info.value;
    }
    function bar(parent, color, left, top, width) {
        $('<i></i>').css({backgroundColor: color, left: left + 'rem', top: top + 'rem', width: width + 'rem'}).appendTo(parent);
    }
    function card() {
        var variant = current(), settings = variant ? variant.settings : readAll();
        $('.flt-mock').each(function (dark) {
            function c(name) { return colorOf(settings, 'flt_' + (dark ? 'dark-' : '') + name); }
            var box = $(this).empty(), menu = $('<div class="m-menu"></div>').css('background-color', c('main-menu-color')), tree = $('<div class="m-tree"></div>').css('background-color', c('tree-bg-color')),
                main = $('<div class="m-main"></div>').css('background-color', c('main-bg-color')), page = $('<div class="m-page"></div>').css('background-color', dark ? 'rgba(0,0,0,.2)' : '#fff').appendTo(main), i;
            var position = settings.flt_menu_position || $('input[name=manager_menu_position]:checked').val() || 'top', side = position !== 'top';
            box.toggleClass('is-left', position === 'left' || position === 'left-icons').toggleClass('is-wide', position === 'left-wide');
            for (i = 0; i < 4; i++) bar(menu, colorOf(settings, 'flt_menu-text-color'), side ? 0.35 : 0.6 + i * 1.6, side ? 0.6 + i * 0.9 : 0.38, position === 'left' || position === 'left-icons' ? 0.5 : 1.1 + (side ? [0.9, 0.5, 0.7, 0.4][i] : 0));
            for (i = 0; i < 5; i++) bar(tree, c('item-tree-color'), i === 0 || i === 3 ? 0.5 : 0.9, 0.6 + i * 0.8, [2.2, 1.6, 2, 2.4, 1.5][i]);
            bar(main, c('title-icon-color'), 0.5, 0.55, 0.5);
            bar(main, dark ? '#ddd' : '#555', 1.25, 0.55, 2.6);
            $('<i></i>').css({backgroundColor: c('selected-tabs-color'), left: '0.5rem', top: '1.4rem', width: '1.7rem', height: '0.7rem', borderRadius: 0}).appendTo(main);
            for (i = 0; i < 3; i++) bar(page, i === 1 ? c('links-color') : (dark ? '#8a93a0' : '#bbb'), 0.5, 0.5 + i * 0.65, [4.6, 3, 4][i]);
            box.append(menu, tree, main);
        });
        $('.flt-card-text strong').text(variant ? variant.name : $('#fltStyle option').first().text());
        var info = variant || base;
        $('.flt-card-text span').text(info && info.author ? text.variant_by + ' ' + info.author : '');
        $('.flt-card-text p').text(info ? info.description : '');
        $('#fltUpdate').toggle(!!base && base.file !== '' && (!variant || extraChanges(base, true)));
        $('#fltGet').toggle(!!variant);
        $('#fltDelete').toggle(!!info && info.file !== '');
    }
    function set(settings, keep) {
        $.each(fields(), function (name, items) {
            var value = Object.prototype.hasOwnProperty.call(settings, name) ? settings[name] : undefined;
            if (keep && Object.prototype.hasOwnProperty.call(keep, name)) value = keep[name];
            write(items, value !== null && typeof value === 'object' ? undefined : value);
        });
        documentDirty = true;
    }
    // undo goes back to the settings before the first variant tried, or to the last manual changes
    var before = null, beforeBase = null, beforeMode = '', loaded = '';
    function apply(variant) {
        var now = readAll(), keep = {}, kept = false;
        if (!before || JSON.stringify(now) !== loaded) { before = now; beforeBase = base; beforeMode = $('#flt_start_mode').val(); }
        var again = base === variant;
        setBase(variant);
        // the time makes it a new choice, also for a variant already used in this browser
        $('#flt_start_mode').val(variant.mode > 0 ? variant.mode + '-' + Math.round(Date.now() / 1000) : '');
        $.each(before, function (name, value) {
            // the logo of the site is kept, the one that came with the variant in use is not
            if (isLogo(name) && $('#fltKeepLogos').prop('checked') && !(ownLogo(beforeBase) && name === 'flt_nav_logo') && !(name === 'flt_nav_logo' && (value === '' || value === 'default') && isSet(variant.settings[name]))) keep[name] = value;
            // the styles of the site are kept, the ones that came with another variant are not
            if (isStyle(name) && $('#fltKeepStyles').prop('checked') && isSet(value)) {
                var other = variants.some(function (v) { return isSet(v.settings[name]) && $.trim(String(v.settings[name])) === $.trim(value); });
                // choosing again the variant in use goes back to its own styles
                if (!other && !(again && isSet(variant.settings[name]))) {
                    keep[name] = value;
                    kept = kept || isSet(variant.settings[name]);
                }
            }
        });
        set(variant.settings, keep);
        loaded = JSON.stringify(readAll());
        // ready to be saved again with its name
        if (variant.file !== '') {
            $('#fltName').val(variant.name);
            $('#fltAuthor').val(variant.author);
            $('#fltDescription').val(variant.description);
            $('#fltMode').val(variant.mode || 0);
        }
        message(variant.name + text.config_loaded + (variant.mode > 0 ? ' ' + text.variant_mode + ': ' + text['variant_mode_' + variant.mode].toLowerCase() + '.' : '') + (kept ? ' ' + text.config_styles : ''), 'warning', true);
        findVariant();
    }
    $('#fltStyle').on('change', function () { if (current()) apply(current()); else card(); });
    $('#fltUndo').on('click', function () {
        set(before, null);
        setBase(beforeBase);
        $('#flt_start_mode').val(beforeMode);
        before = null;
        findVariant();
        message(text.config_restored, 'success');
    });
    $('#fltSave').on('click', function () { actions.save(); });

    // one file = one variant, the same for the download, the import and assets/evoflat/
    function pack(variant) {
        var data = {theme: 'EvoFLAT', version: fltPanel.version, name: variant.name, author: variant.author || '', description: variant.description || ''};
        if (variant.mode > 0) data.mode = variant.mode;
        data.settings = variant.settings;
        return data;
    }
    function download(variant) {
        var link = document.createElement('a');
        var name = variant.name.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'variant';
        link.href = URL.createObjectURL(new Blob([JSON.stringify(pack(variant), null, 2)], {type: 'application/json'}));
        link.download = 'evoflat-' + name + '.json';
        document.body.appendChild(link);
        link.click();
        link.parentNode.removeChild(link);
        setTimeout(function () { URL.revokeObjectURL(link.href); }, 1000);
    }
    function post(data, done) {
        data.token = fltPanel.token;
        // Evolution 3 refuses the requests without the token of its forms
        data._token = $('input[name=_token]').first().val() || '';
        $.ajax({url: 'index.php?a=17', type: 'POST', data: data, dataType: 'json'}).done(done).fail(function () { done({ok: false, error: 'write'}); });
    }
    // save in the personal variants. done(variant) after the list has been updated
    function store(variant, done, failed, replace) {
        function send(overwrite) {
            post({flt_variant: 'save', data: JSON.stringify(pack(variant)), overwrite: overwrite ? '1' : ''}, function (answer) {
                if (answer.ok) {
                    var saved = answer.variant, index = -1;
                    saved.file = answer.file;
                    saved.id = 'personal:' + answer.file;
                    if ($.isArray(saved.settings)) saved.settings = {};
                    variants.forEach(function (v, i) { if (v.file === saved.file) index = i; });
                    if (index < 0) {
                        index = variants.push(saved) - 1;
                        $('<option></option>').val(index).appendTo('#fltGroup_personal');
                    }
                    variants[index] = saved;
                    $('#fltStyle option[value=' + index + ']').text(saved.name);
                    $('#fltStyle').val(String(index));
                    done(saved);
                } else if (answer.error === 'exists') {
                    if (confirm(text.variant_exists.replace('%s', answer.name))) send(true);
                } else {
                    failed(answer.error === 'name' ? text.variant_no_name : (answer.error === 'wrong' ? text.config_wrong : text.variant_no_write));
                }
            });
        }
        send(!!replace);
    }
    $('#fltImport').on('click', function () { $('#fltFile').val('').trigger('click'); });
    $('#fltFile').on('click change', function (e) {
        e.stopPropagation();
        if (e.type !== 'change' || !this.files || !this.files[0]) return;
        var reader = new FileReader(), fileName = this.files[0].name.replace(/\.json$/i, '');
        reader.onload = function () {
            var data = null;
            try { data = JSON.parse(reader.result); } catch (err) {}
            if (!data || data.theme !== 'EvoFLAT' || !data.settings || typeof data.settings !== 'object') {
                message(text.config_wrong, 'danger');
                return;
            }
            var variant = {file: '', mode: parseInt(data.mode, 10) || 0, settings: data.settings};
            ['name', 'author', 'description'].forEach(function (key) { variant[key] = typeof data[key] === 'string' ? data[key] : ''; });
            variant.name = variant.name || fileName;
            store(variant, apply, function (error) {
                // the folder cannot be written: it can still be used
                apply(variant);
                findVariant();
                message(variant.name + text.config_loaded + ' ' + error, 'warning', true);
            });
        };
        reader.readAsText(this.files[0]);
    });
    // variant with the settings shown in the tabs, also the ones not saved yet
    function create() {
        var variant = {file: '', name: $.trim($('#fltName').val()), author: $.trim($('#fltAuthor').val()), description: $.trim($('#fltDescription').val()), mode: parseInt($('#fltMode').val(), 10), settings: readAll()};
        if (variant.name === '') {
            message(text.variant_no_name, 'danger');
            $('#fltName').focus();
            return null;
        }
        $.each(variant.settings, function (name) {
            if (isLogo(name) && !$('#fltWithLogos').prop('checked') || isStyle(name) && !$('#fltWithStyles').prop('checked')) delete variant.settings[name];
        });
        return variant;
    }
    $('#fltAdd').on('click', function () {
        var variant = create();
        if (variant) store(variant, function (saved) { setBase(saved); findVariant(); message(text.variant_saved.replace('%s', saved.name), 'success'); }, function (error) { message(error, 'danger'); });
    });
    // the personal variant in use takes the settings shown in the tabs. Logos and custom styles only if it has them
    $('#fltUpdate').on('click', function () {
        if (!base || base.file === '') return;
        var settings = readAll(), logos = false, styles = false;
        $.each(base.settings, function (name) { logos = logos || isLogo(name); styles = styles || isStyle(name); });
        $.each(Object.keys(settings), function (i, name) {
            if (isLogo(name) && !logos || isStyle(name) && !styles) delete settings[name];
        });
        store({name: base.name, author: base.author, description: base.description, mode: parseInt($('#fltMode').val(), 10), settings: settings}, function (saved) {
            setBase(saved);
            findVariant();
            message(text.variant_updated.replace('%s', saved.name) + (documentDirty ? ' ' + text.variant_updated_save : ''), 'success', documentDirty);
        }, function (error) { message(error, 'danger'); }, true);
    });
    $('#fltExport').on('click', function () {
        var variant = create();
        if (variant) download(variant);
    });
    $('#fltGet').on('click', function () { if (current()) download(current()); });
    $('#fltDelete').on('click', function () {
        var variant = current() || base, index = variants.indexOf(variant);
        if (!variant || variant.file === '' || !confirm(text.variant_delete.replace('%s', variant.name))) return;
        post({flt_variant: 'delete', file: variant.file}, function (answer) {
            if (!answer.ok) { message(text.variant_no_write, 'danger'); return; }
            $('#fltStyle option[value=' + index + ']').remove();
            variants[index].file = null;
            if (base === variant) setBase(null);
            $('#fltStyle').val('');
            findVariant();
            message(text.variant_deleted.replace('%s', variant.name), 'success');
        });
    });
    $('#fltAuthor').val(fltPanel.author);
    variants.forEach(function (variant) { if (variant.id === $('#flt_current_variant').val()) base = variant; });
    if (base && base.file !== '') {
        $('#fltName').val(base.name);
        $('#fltAuthor').val(base.author);
        $('#fltDescription').val(base.description);
        $('#fltMode').val(base.mode || 0);
    }
    // the fields of the variant form are not settings: enter must not send the page
    $('#fltName, #fltAuthor, #fltDescription').on('keydown', function (e) { if (e.which === 13) e.preventDefault(); }).on('change input', function (e) { e.stopPropagation(); });
    findVariant();
    // after a manual change it may be another variant, or none
    $('#tabPage4b').on('change input', '[name^=flt_]', function () { setTimeout(findVariant, 0); });
    $('.flt-preset, .flt-default').on('click', function () { setTimeout(findVariant, 0); });
});
