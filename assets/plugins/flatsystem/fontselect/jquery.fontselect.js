/*
 * jQuery.fontselect - A font selector for the Google Web Fonts api
 * Tom Moor, http://tommoor.com
 * Copyright (c) 2011 Tom Moor
 * MIT Licensed
 * @version 0.1
*/

(function($){

  $.fn.fontselect = function(options) {  

     var __bind = function(fn, me){ return function(){ return fn.apply(me, arguments); }; };

     // fonts of Google Fonts. The first item is the font of the system, the ones with # are the titles of the groups
    var fonts = [
      "",
      '#sans',
      "Albert+Sans",
      "Allerta",
      "Archivo",
      "Arimo",
      "Asap",
      "Atkinson+Hyperlegible",
      "Barlow",
      "Barlow+Condensed",
      "Barlow+Semi+Condensed",
      "Be+Vietnam+Pro",
      "Cabin",
      "Cantarell",
      "Catamaran",
      "Comfortaa",
      "Commissioner",
      "Cuprum",
      "Didact+Gothic",
      "DM+Sans",
      "Dosis",
      "Encode+Sans",
      "Exo+2",
      "Figtree",
      "Fira+Sans",
      "Geist",
      "Golos+Text",
      "Hanken+Grotesk",
      "Heebo",
      "Hind",
      "IBM+Plex+Sans",
      "Instrument+Sans",
      "Inter",
      "Istok+Web",
      "Josefin+Sans",
      "Kanit",
      "Karla",
      "Lato",
      "Lexend",
      "Libre+Franklin",
      "Manrope",
      "Maven+Pro",
      "Metrophobic",
      "Montserrat",
      "Mulish",
      "News+Cycle",
      "Nobile",
      "Noto+Sans",
      "Nunito",
      "Nunito+Sans",
      "Onest",
      "Open+Sans",
      "Oswald",
      "Outfit",
      "Overpass",
      "Oxygen",
      "Philosopher",
      "Plus+Jakarta+Sans",
      "Poppins",
      "PT+Sans",
      "PT+Sans+Narrow",
      "Public+Sans",
      "Quattrocento+Sans",
      "Quicksand",
      "Raleway",
      "Red+Hat+Text",
      "Roboto",
      "Roboto+Condensed",
      "Roboto+Flex",
      "Rubik",
      "Schibsted+Grotesk",
      "Signika",
      "Sora",
      "Source+Sans+3",
      "Space+Grotesk",
      "Tenor+Sans",
      "Titillium+Web",
      "Ubuntu",
      "Ubuntu+Sans",
      "Urbanist",
      "Varela",
      "Varela+Round",
      "Work+Sans",
      "Yanone+Kaffeesatz",
      '#tech',
      "Aldrich",
      "Audiowide",
      "Blinker",
      "Chakra+Petch",
      "Electrolize",
      "Exo",
      "Gruppo",
      "Jura",
      "Michroma",
      "Nova+Square",
      "Orbitron",
      "Oxanium",
      "Play",
      "Quantico",
      "Rajdhani",
      "Saira",
      "Saira+Semi+Condensed",
      "Share+Tech",
      "Syncopate",
      "Syne",
      "Tektur",
      "Tomorrow",
      "Turret+Road",
      "Unbounded",
      "Zen+Dots",
      '#serif',
      "Arvo",
      "Bitter",
      "Crimson+Text",
      "EB+Garamond",
      "IBM+Plex+Serif",
      "Josefin+Slab",
      "Kreon",
      "Lora",
      "Merriweather",
      "Noto+Serif",
      "Playfair+Display",
      "PT+Serif",
      "Roboto+Serif",
      "Roboto+Slab",
      "Rokkitt",
      "Source+Serif+4",
      "Tinos",
      "Vollkorn",
      '#mono',
      "Anonymous+Pro",
      "Cousine",
      "Fira+Code",
      "Geist+Mono",
      "IBM+Plex+Mono",
      "Inconsolata",
      "JetBrains+Mono",
      "Roboto+Mono",
      "Share+Tech+Mono",
      "Source+Code+Pro",
      "Space+Mono",
      "Ubuntu+Mono"
    ];

    var settings = {
      style: 'font-select',
      placeholder: 'Default (system font)',
      lookahead: 2,
      groups: {sans: 'Interface', tech: 'Tech', serif: 'Serif', mono: 'Monospace'},
      api: '//fonts.googleapis.com/css?family='
    };
    
    var Fontselect = (function(){
    
      function Fontselect(original, o){
        this.$original = $(original);
        this.options = o;
        this.active = false;
        this.setupHtml();
        this.getVisibleFonts();
        this.bindEvents();

        var font = this.$original.val();
        if (font) {
          this.updateSelected();
          this.addFontLink(font);
        }
      }
      
      Fontselect.prototype.bindEvents = function(){
      
        $('li:not(.fs-group)', this.$results)
        .click(__bind(this.selectFont, this))
        .mouseenter(__bind(this.activateFont, this))
        .mouseleave(__bind(this.deactivateFont, this));
        
        $('span', this.$select).click(__bind(this.toggleDrop, this));
        this.$arrow.click(__bind(this.toggleDrop, this));
      };
      
      Fontselect.prototype.toggleDrop = function(ev){
        
        if(this.active){
          this.$element.removeClass('font-select-active');
          this.$drop.hide();
          clearInterval(this.visibleInterval);
          
        } else {
          this.$element.addClass('font-select-active');
          this.$drop.show();
          this.moveToSelected();
          this.visibleInterval = setInterval(__bind(this.getVisibleFonts, this), 500);
        }
        
        this.active = !this.active;
      };
      
      Fontselect.prototype.selectFont = function(){
        
        var font = $('li.active', this.$results).data('value');
        this.$original.val(font).change();
        this.updateSelected();
        this.toggleDrop();
      };
      
      Fontselect.prototype.moveToSelected = function(){
        
        var $li, font = this.$original.val();
        
        if (font){
          $li = $("li[data-value='"+ font +"']", this.$results);
        } else {
          $li = $("li", this.$results).first();
        }

        if (!$li.length) $li = $("li", this.$results).first();
        this.$results.scrollTop($li.addClass('active').position().top);
      };
      
      Fontselect.prototype.activateFont = function(ev){
        $('li.active', this.$results).removeClass('active');
        $(ev.currentTarget).addClass('active');
      };
      
      Fontselect.prototype.deactivateFont = function(ev){
        
        $(ev.currentTarget).removeClass('active');
      };
      
      Fontselect.prototype.updateSelected = function(){
        
        var font = this.$original.val();
        $('span', this.$element).text(this.toReadable(font)).css(this.toStyle(font));
      };
      
      Fontselect.prototype.setupHtml = function(){
      
        this.$original.empty().hide();
        // a font chosen before, that is no longer in the list
        var current = this.$original.val();
        if (current && $.inArray(current, fonts) < 0) fonts.splice(1, 0, current);
        this.$element = $('<div>', {'class': this.options.style});
        this.$arrow = $('<div><b></b></div>');
        this.$select = $('<a><span>'+ this.options.placeholder +'</span></a>');
        this.$drop = $('<div>', {'class': 'fs-drop'});
        this.$results = $('<ul>', {'class': 'fs-results'});
        this.$original.after(this.$element.append(this.$select.append(this.$arrow)).append(this.$drop));
        this.$drop.append(this.$results.append(this.fontsAsHtml())).hide();
      };
      
      Fontselect.prototype.fontsAsHtml = function(){
        
        var l = fonts.length;
        var r, s, h = '';
        
        for(var i=0; i<l; i++){
          if (fonts[i].charAt(0) === '#') {
            h += '<li class="fs-group">' + (this.options.groups[fonts[i].substr(1)] || '') + '</li>';
            continue;
          }
          r = this.toReadable(fonts[i]);
          s = this.toStyle(fonts[i]);
          h += '<li data-value="'+ fonts[i] +'" style="font-family: '+s['font-family'] +'; font-weight: '+s['font-weight'] +'">'+ r +'</li>';
        }
        
        return h;
      };
      
      Fontselect.prototype.toReadable = function(font){
        // the first item of the list is empty: no google font
        return font === '' ? this.options.placeholder : font.replace(/[\+|:]/g, ' ');
      };
      
      Fontselect.prototype.toStyle = function(font){
        if (font === '') {
          return {'font-family': 'inherit', 'font-weight': 400};
        }
        var t = font.split(':');
        return {'font-family': this.toReadable(t[0]), 'font-weight': (t[1] || 400)};
      };
      
      Fontselect.prototype.getVisibleFonts = function(){
      
        if(this.$results.is(':hidden')) return;
        
        var fs = this;
        var top = this.$results.scrollTop();
        var bottom = top + this.$results.height();
        
        if(this.options.lookahead){
          var li = $('li', this.$results).first().height();
          bottom += li*this.options.lookahead;
        }
       
        $('li:not(.fs-group)', this.$results).each(function(){

          var ft = $(this).position().top+top;
          var fb = ft + $(this).height();

          if ((fb >= top) && (ft <= bottom)){
            var font = $(this).data('value');
            fs.addFontLink(font);
          }
          
        });
      };
      
      Fontselect.prototype.addFontLink = function(font){
      
        if (!font) return;
        // exact name: Roboto is not Roboto Condensed
        this.loaded = this.loaded || {};
        if (this.loaded[font]) return;
        this.loaded[font] = true;
        var link = this.options.api + font;
      
        $('link:last').after('<link href="' + link + '" rel="stylesheet" type="text/css">');
      };
    
      return Fontselect;
    })();

    return this.each(function() {        
      // If options exist, lets merge them
      if (options) $.extend( settings, options );
      
      return new Fontselect(this, settings);
    });

  };
})(jQuery);
