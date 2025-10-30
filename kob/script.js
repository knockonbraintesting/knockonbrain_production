// function to handle the toggle for mobile menu
function toggleSidebar() {
  var navbarMenu = document.getElementById("navbar-menu");
  navbarMenu.style.display =
    navbarMenu.style.display === "none" || navbarMenu.style.display === ""
      ? "flex"
      : "none";
}

// swiper.js carousel code
var swiper = new Swiper(".mySwiper", {
  spaceBetween: 30,
  centeredSlides: true,
  autoplay: {
    delay: 4500,
    disableOnInteraction: false,
  },
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
});

// redirect to link on button click
let githubLink = document.getElementById("read-btn");

githubLink.onclick = function () {
  window.location.href = "https://knock-on-brain.gitbook.io/knock-on-brain/";
};

let twitterLink = document.getElementById("follow-btn");

twitterLink.onclick = function () {
  window.location.href = "https://twitter.com/KnockOnBrain";
};

let feeltheproduct = document.getElementById("read-btnn");

feeltheproduct.onclick = function ()  {
  window.location.href = "https://knockonbrain.com/instruct.php#customtest";
};