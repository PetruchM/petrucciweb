
const images = [
    "images/fratelli1.webp",
    "images/fratelli2.webp",
    "images/fratelli3.webp",
    "images/fratelli4.webp",
    "images/fratelli5.webp",
    "images/fratelli6.webp",
    "images/fratelli7.webp",
    "images/fratelli8.webp",
    "images/fratelli9.webp",
    "images/fratelli10.webp"
]; // sem dej názvy nebo cesty k obrázkům
let index = 0;

setInterval(() => {
index = (index + 1) % images.length; // přejde zpět na začátek po posledním
document.getElementById("slideshow").src = images[index];
}, 2000); // každou sekundu
// něco cokoli
