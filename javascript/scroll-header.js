// Header je skrytý nad úvodní obrazovkou a vysune se po sjetí dolů.
(function () {
  var header = document.querySelector("header");
  var menu = document.getElementById("menu");
  if (!header) return;

  var hero = document.getElementById("intro-screen");

  function update() {
    if (!hero) { header.classList.add("visible"); return; }
    var show = window.scrollY > window.innerHeight * 0.6;
    header.classList.toggle("visible", show);
    if (!show && menu) menu.classList.remove("show");
  }

  window.addEventListener("scroll", update, { passive: true });
  update();
})();

// Klik kamkoliv na úvodní obrazovku sjede na další sekci.
(function () {
  var hero = document.getElementById("intro-screen");
  var next = document.getElementById("intro-upoutavka");
  if (!hero || !next) return;
  hero.addEventListener("click", function () {
    next.scrollIntoView({ behavior: "smooth" });
  });
})();
