document.addEventListener("DOMContentLoaded", function () {
  var anonim = document.getElementById("anonim");
  var identitas = document.getElementById("identitas");
  if (!anonim || !identitas) return;

  function atur() {
    identitas.style.display = anonim.checked ? "none" : "";
  }

  anonim.addEventListener("change", atur);
  atur();
});
