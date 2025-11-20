  
document.addEventListener("DOMContentLoaded", function () {
  var navbar = document.querySelector(".navbar");

  function toggleNavbarBackground() {
    if (window.scrollY > 50) {
      navbar.classList.add("bg-dark");
      navbar.classList.remove("transparent-navbar");
    } else {
      navbar.classList.add("transparent-navbar");
      navbar.classList.remove("bg-dark");
    }
  }

  // Initial check on page load
  toggleNavbarBackground();

  // Event listener for scrolling
  window.addEventListener("scroll", toggleNavbarBackground);
});
