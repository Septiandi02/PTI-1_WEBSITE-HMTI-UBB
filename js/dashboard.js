/* ==========================================================
   DASHBOARD — navigasi mobile
   Drawer menu admin/pengurus: buka dari tombol header atau
   bottom navigation, tutup lewat scrim, tombol silang, Escape.
   ========================================================== */
(function () {
  "use strict";

  var body = document.body;
  var pemicu = [document.getElementById("adMenuBtn"), document.getElementById("adBottomMenu")];
  var scrim = document.getElementById("adScrim");
  var tutup = document.getElementById("adSidebarTutup");

  function setBuka(buka) {
    body.classList.toggle("nav-open", buka);
    pemicu.forEach(function (el) {
      if (el && el.setAttribute) el.setAttribute("aria-expanded", buka ? "true" : "false");
    });
  }

  pemicu.forEach(function (el) {
    if (!el) return;
    el.addEventListener("click", function () {
      setBuka(!body.classList.contains("nav-open"));
    });
  });

  if (scrim)
    scrim.addEventListener("click", function () {
      setBuka(false);
    });
  if (tutup)
    tutup.addEventListener("click", function () {
      setBuka(false);
    });

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") setBuka(false);
  });

  // Tutup drawer saat layar melebar ke desktop.
  window.addEventListener("resize", function () {
    if (window.innerWidth >= 900) setBuka(false);
  });
})();
