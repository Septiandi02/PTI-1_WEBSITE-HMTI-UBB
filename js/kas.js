(function () {
  "use strict";

  var pemasukan = document.getElementById("total_pemasukan");
  var pengeluaran = document.getElementById("total_pengeluaran");
  var saldo = document.getElementById("saldoPeriode");
  if (!pemasukan || !pengeluaran || !saldo) return;

  var format = new Intl.NumberFormat("id-ID", { maximumFractionDigits: 0 });
  function perbarui() {
    var hasil = (Number(pemasukan.value) || 0) - (Number(pengeluaran.value) || 0);
    saldo.textContent = (hasil < 0 ? "-Rp " : "Rp ") + format.format(Math.abs(hasil));
    saldo.classList.toggle("negatif", hasil < 0);
  }
  pemasukan.addEventListener("input", perbarui);
  pengeluaran.addEventListener("input", perbarui);
  perbarui();
})();
