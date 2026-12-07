document.addEventListener("DOMContentLoaded", function () {
  var btnMenu = document.getElementById("btnMenu");
  var menubar = document.getElementById("menubar");

  // Buka-tutup menu hamburger (HP)
  btnMenu.addEventListener("click", function () {
    var terbuka = menubar.classList.toggle("buka");
    btnMenu.setAttribute("aria-expanded", terbuka);
  });

  // Buka-tutup sub-menu (dropdown)
  document.querySelectorAll(".toggle-sub").forEach(function (link) {
    link.addEventListener("click", function (e) {
      e.preventDefault();
      var induk = link.parentElement;
      var sedangBuka = induk.classList.contains("buka");

      // Tutup dropdown lain dulu
      document.querySelectorAll(".punya-sub.buka").forEach(function (li) {
        li.classList.remove("buka");
      });
      if (!sedangBuka) induk.classList.add("buka");
    });
  });

  // Klik di luar menu: tutup semua dropdown
  document.addEventListener("click", function (e) {
    if (!e.target.closest(".punya-sub")) {
      document.querySelectorAll(".punya-sub.buka").forEach(function (li) {
        li.classList.remove("buka");
      });
    }
  });
});
