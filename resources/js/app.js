import './bootstrap';
// import 'bootstrap';

document.addEventListener("DOMContentLoaded", function () {
      const slideDuration = 5000; // Time per slide in milliseconds (5 seconds)
      const progressBar = document.getElementById("progressBar");
      const carouselEl = document.getElementById("timedCarousel");
      
      // Initialize the Bootstrap Carousel manually without auto-ride attributes
      const carousel = new bootstrap.Carousel(carouselEl, {
        ride: false,
        wrap: true
      });

      let slideTimer;

      function startProgressBar() {
        // 1. Instantly reset the bar back to 0% width without transition lag
        progressBar.style.transition = "none";
        progressBar.style.width = "0%";
        
        // 2. Force a quick browser reflow so it recognizes the 0% reset
        progressBar.offsetHeight; 

        // 3. Re-apply the linear transition and push width to 100%
        progressBar.style.transition = `width ${slideDuration}ms linear`;
        progressBar.style.width = "100%";

        // 4. Set the timer to trigger the next slide once the duration ends
        clearTimeout(slideTimer);
        slideTimer = setTimeout(() => {
          carousel.next();
        }, slideDuration);
      }

      // Listen for Bootstrap's built-in event when a slide transition begins
      carouselEl.addEventListener('slide.bs.carousel', function () {
        startProgressBar();
      });

      // Start the loop for the very first slide load
      startProgressBar();
    });