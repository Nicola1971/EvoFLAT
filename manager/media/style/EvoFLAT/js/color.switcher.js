/**
 * EvoFLAT carica color.switcher.js del tema default e aggiunge il colore dell'albero.
 */
(function(d) {
  var src = d.currentScript.src.replace(/\/[^\/]+\/js\/color\.switcher\.js/, '/default/js/color.switcher.js');
  d.write('<script src="' + src.replace(/"/g, '&quot;') + '"><\/script>');
})(document);

jQuery(function($) {
  var key = 'my_evo_Tcolor';

  function setTreeColor(color) {
    if (!color) {
      return;
    }
    document.body.style.setProperty('--item-tree-color', color);
    document.body.style.setProperty('--darkness-item-tree-color', color);
  }

  function saveTreeColor(color) {
    localStorage.setItem(key, color);
    setTreeColor(color);
  }

  setTreeColor(localStorage.getItem(key));

  $('.evocp-Tcolor').each(function() {
    $(this).css('backgroundColor', $(this).text());
  }).on('click', function() {
    saveTreeColor($(this).css('backgroundColor'));
    $(this).addClass('colorSelected').siblings().removeClass('colorSelected');
  });

  $('#TcolorPicker').on('move.spectrum change.spectrum', function(e, color) {
    if (color) {
      saveTreeColor(color.toHexString());
    }
  });
});
