// Probe sementara: menulis ukuran viewport dan computed style ke halaman.
(function () {
  var el = document.getElementById("probe");
  if (!el) return;
  var nav = document.getElementById("mainNav");
  var tgl = document.getElementById("menuToggle");
  var cs = window.getComputedStyle;
  var sheet = document.styleSheets[0];
  var total = sheet ? sheet.cssRules.length : -1;
  var media600 = 0;
  if (sheet) {
    for (var i = 0; i < sheet.cssRules.length; i++) {
      var r = sheet.cssRules[i];
      if (r.media && String(r.media.mediaText).indexOf("600") > -1) media600 = r.cssRules.length;
    }
  }
  el.textContent = [
    "w=" + innerWidth + " dpr=" + devicePixelRatio,
    "mq600=" + matchMedia("(max-width:600px)").matches,
    "toggle.display=" + (tgl ? cs(tgl).display : "-"),
    "nav.display=" + (nav ? cs(nav).display : "-"),
    "nav.maxH=" + (nav ? cs(nav).maxHeight : "-"),
    "rules=" + total,
    "rules600=" + media600
  ].join(" | ");
})();
