// Automatická slideshow v sekci Fratelli Petrucci (prolínání každé 4 s).
(function () {
  var slides = document.querySelectorAll("#fratelli-slideshow img");
  if (slides.length < 2) return;

  var current = 0;
  setInterval(function () {
    slides[current].classList.remove("active");
    current = (current + 1) % slides.length;
    slides[current].classList.add("active");
  }, 4000);
})();
