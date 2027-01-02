/**
 * EvoFLAT carica modx.js del tema default, così segue gli aggiornamenti di Evolution CMS.
 * document.write mantiene l'ordine: lo script è pronto prima di quelli successivi della pagina.
 */
(function(d) {
  var src = d.currentScript.src.replace(/\/[^\/]+\/js\/modx\.js/, '/default/js/modx.js');
  d.write('<script src="' + src.replace(/"/g, '&quot;') + '"><\/script>');
})(document);
