document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".toggle-pw").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var input = btn.parentElement.querySelector("input");
      var tampil = input.type === "password";

      input.type = tampil ? "text" : "password";
      btn.classList.toggle("tampil", tampil);
      btn.setAttribute("aria-pressed", tampil);
      btn.setAttribute("aria-label", tampil ? "Sembunyikan kata sandi" : "Tampilkan kata sandi");
      input.focus();
    });
  });
});
