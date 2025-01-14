const mobileNav = document.querySelector(".hamburger");
const navbar = document.querySelector(".menubar");

const toggleNav = () => {
  navbar.classList.toggle("active");
  mobileNav.classList.toggle("hamburger-active");
};
mobileNav.addEventListener("click", () => toggleNav());
// Typing Text Code

document.addEventListener("DOMContentLoaded", () => {
    const typed = new Typed('.multiple-text', {
        strings: ['Physical Fitness', 'Fat Loss', 'Strength Training', 'Weight Lifting'],
        typeSpeed: 60,
        backSpeed: 60,
        backDelay: 1000,
        loop: true,
    });
});