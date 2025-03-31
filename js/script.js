 // Add shadow on scroll
 const navbar = document.querySelector('.navbar');
 window.addEventListener('scroll', () => {
     if (window.scrollY > 50) {
         navbar.classList.add('navbar-scrolled');
     } else {
         navbar.classList.remove('navbar-scrolled');
     }
 });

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

// Get the button
const scrollTopBtn = document.getElementById('scrollTopBtn');

// Show the button when the user scrolls down 300px
window.onscroll = function () {
    if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
        scrollTopBtn.style.display = "flex";
    } else {
        scrollTopBtn.style.display = "none";
    }
};

// Scroll back to the top when the button is clicked
scrollTopBtn.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});