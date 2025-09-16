// Wait for DOM to load
document.addEventListener("DOMContentLoaded", function () {
    // Get elements
    const menuToggle = document.querySelector(".menu-toggle");
    const navLinks = document.querySelector(".nav-links");

    // Check if elements exist
    if (menuToggle && navLinks) {
        // Toggle the "active" class when menu is clicked
        menuToggle.addEventListener("click", function () {
            navLinks.classList.toggle("active");
        });
    }
});