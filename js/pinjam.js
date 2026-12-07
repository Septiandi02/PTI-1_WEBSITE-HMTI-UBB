/* ==========================================================
   FORM PEMINJAMAN — pengurus
   Sinkronkan batas jumlah dengan stok barang yang dipilih.
   ========================================================== */
(function () {
  "use strict";

  var form = document.getElementById("formPinjam");
  if (!form) return;

  var jumlah = document.getElementById("jumlah");
  var info = document.getElementById("stokInfo");
  var opsi = form.querySelectorAll('input[name="inventaris_id"]');
  var tglPinjam = document.getElementById("tanggal_pinjam");
  var tglKembali = document.getElementById("tanggal_kembali");

  function terpilih() {
    for (var i = 0; i < opsi.length; i++) {
      if (opsi[i].checked) return opsi[i];
    }
    return null;
  }

  function perbarui() {
    var el = terpilih();
    if (!el) {
      if (info) info.textContent = "Pilih salah satu barang untuk melihat stok tersedia.";
      return;
    }
    var stok = parseInt(el.getAttribute("data-stok"), 10) || 0;
    if (jumlah) {
      jumlah.max = String(stok);
      if (parseInt(jumlah.value, 10) > stok) jumlah.value = String(stok || 1);
    }
    if (info) {
      info.textContent = "Stok tersedia untuk " + el.getAttribute("data-nama") + ": " + stok + " unit.";
    }
  }

  opsi.forEach(function (el) {
    el.addEventListener("change", perbarui);
  });
  perbarui();

  // Tanggal kembali tidak boleh sebelum tanggal pinjam.
  function selaraskanTanggal() {
    if (!tglPinjam || !tglKembali) return;
    var mulai = tglPinjam.value || tglPinjam.min;
    if (mulai) tglKembali.min = mulai;
    if (tglKembali.value && mulai && tglKembali.value < mulai) {
      tglKembali.value = mulai;
    }
  }
  if (tglPinjam) {
    selaraskanTanggal();
    tglPinjam.addEventListener("change", selaraskanTanggal);
  }
})();
