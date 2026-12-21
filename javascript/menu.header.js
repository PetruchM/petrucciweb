function toggleMenu() {
  var menu = document.getElementById("menu");
  menu.classList.toggle("show");
  document.getElementById("hamburger").setAttribute("aria-expanded", menu.classList.contains("show"));
}

// Zvýrazní odkaz na aktuální stránku.
(function () {
  var current = location.pathname.split("/").pop() || "index.html";
  document.querySelectorAll(".button-header-a").forEach(function (a) {
    if (a.getAttribute("href").split("#")[0] === current) {
      a.classList.add("aktivni");
      a.setAttribute("aria-current", "page");
    }
  });
})();

// Po kliknutí na odkaz v mobilním menu se menu zavře (důležité u odkazu na stejnou stránku).
document.querySelectorAll("#menu-buttons a").forEach(function (a) {
  a.addEventListener("click", function () {
    document.getElementById("menu").classList.remove("show");
  });
});
