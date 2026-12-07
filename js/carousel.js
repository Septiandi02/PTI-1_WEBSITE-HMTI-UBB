document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".carousel").forEach(function (c) {
    var stage = c.querySelector(".stage");
    var kartu = Array.prototype.slice.call(stage.querySelectorAll(".kartu-orang"));
    var n = kartu.length;
    var cur = 0; // indeks kartu yang sedang di tengah
    var habisGeser = false;

    // Beri posisi ke tiap kartu: 0 = tengah, -1 = kiri, 1 = kanan, jauh = tersembunyi
    function tata() {
      kartu.forEach(function (k, i) {
        var d = (((i - cur) % n) + n) % n; // jarak melingkar
        if (d > n / 2) d -= n;
        var pos = d === 0 ? "0" : d === 1 ? "1" : d === -1 ? "-1" : "jauh";
        k.setAttribute("data-pos", pos);
      });
    }

    // Kartu bersifat absolute, jadi tinggi panggung diatur manual
    function aturTinggi() {
      var t = 0;
      kartu.forEach(function (k) {
        t = Math.max(t, k.offsetHeight);
      });
      stage.style.height = t + 32 + "px";
    }

    function maju() {
      cur = (cur + 1) % n;
      tata();
    }
    function mundur() {
      cur = (cur - 1 + n) % n;
      tata();
    }

    // Tombol panah (PC)
    var prev = c.querySelector(".prev");
    var next = c.querySelector(".next");
    if (n < 2) {
      prev.style.display = "none";
      next.style.display = "none";
    }
    prev.addEventListener("click", mundur);
    next.addEventListener("click", maju);

    // Geser dengan jari (mouse diabaikan, di PC pakai tombol panah)
    var x0 = null;
    stage.addEventListener("pointerdown", function (e) {
      if (e.pointerType === "mouse") return;
      x0 = e.clientX;
      habisGeser = false;
    });
    stage.addEventListener("pointerup", function (e) {
      if (x0 === null) return;
      var dx = e.clientX - x0;
      x0 = null;
      if (Math.abs(dx) > 40) {
        habisGeser = true;
        if (dx < 0) maju();
        else mundur();
      }
    });
    stage.addEventListener("pointercancel", function () {
      x0 = null;
    });

    // Klik kartu samping: pindahkan ke tengah
    kartu.forEach(function (k, i) {
      k.addEventListener("click", function () {
        if (habisGeser) {
          habisGeser = false;
          return;
        }
        cur = i;
        tata();
      });
    });

    tata();
    aturTinggi();
    window.addEventListener("load", aturTinggi);
    window.addEventListener("resize", aturTinggi);
  });
});
