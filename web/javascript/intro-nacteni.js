// Intro se ukáže, až jsou načtené fonty i obrázky, aby neproblikl náhradní font.
(function () {
  const intro = document.getElementById("intro-background");

  Promise.allSettled([
    document.fonts.load('1em "ephesis-regular"'),
    document.fonts.load('1em "yrsa"'),
    ...Array.from(intro.querySelectorAll("img"), (img) => img.decode()),
  ]).then(() => intro.classList.add("nacteno"));
})();
