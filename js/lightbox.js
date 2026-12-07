document.addEventListener("DOMContentLoaded", function () {
  var items = Array.prototype.slice.call(document.querySelectorAll(".galeri-item"));
  if (!items.length) return;

  var box = document.createElement("div");
  box.className = "lightbox";
  box.innerHTML =
    '<button type="button" class="lb-tutup" aria-label="Tutup">&times;</button>' +
    '<button type="button" class="lb-nav lb-prev" aria-label="Foto sebelumnya">&#10094;</button>' +
    '<figure><img alt=""><figcaption></figcaption></figure>' +
    '<button type="button" class="lb-nav lb-next" aria-label="Foto berikutnya">&#10095;</button>';
  document.body.appendChild(box);

  var gambar = box.querySelector("img");
  var teks = box.querySelector("figcaption");
  var idx = 0;

  function tampil(i) {
    idx = (i + items.length) % items.length;
    gambar.src = items[idx].getAttribute("data-src");
    gambar.alt = items[idx].getAttribute("data-caption");
    teks.textContent = items[idx].getAttribute("data-caption");
  }
  function buka(i) {
    tampil(i);
    box.classList.add("buka");
    document.body.style.overflow = "hidden";
  }
  function tutup() {
    box.classList.remove("buka");
    document.body.style.overflow = "";
  }

  items.forEach(function (it, i) {
    it.addEventListener("click", function () {
      buka(i);
    });
  });
  box.querySelector(".lb-tutup").addEventListener("click", tutup);
  box.querySelector(".lb-prev").addEventListener("click", function () {
    tampil(idx - 1);
  });
  box.querySelector(".lb-next").addEventListener("click", function () {
    tampil(idx + 1);
  });

  // Klik area gelap di luar foto: tutup
  box.addEventListener("click", function (e) {
    if (e.target === box) tutup();
  });

  // Keyboard: Esc tutup, panah kiri/kanan ganti foto
  document.addEventListener("keydown", function (e) {
    if (!box.classList.contains("buka")) return;
    if (e.key === "Escape") tutup();
    if (e.key === "ArrowLeft") tampil(idx - 1);
    if (e.key === "ArrowRight") tampil(idx + 1);
  });

  // Geser jari di HP
  var x0 = null;
  box.addEventListener(
    "touchstart",
    function (e) {
      x0 = e.touches[0].clientX;
    },
    { passive: true },
  );
  box.addEventListener("touchend", function (e) {
    if (x0 === null) return;
    var dx = e.changedTouches[0].clientX - x0;
    x0 = null;
    if (Math.abs(dx) > 50) tampil(dx < 0 ? idx + 1 : idx - 1);
  });
});
