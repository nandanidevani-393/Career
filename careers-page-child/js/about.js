/* global $ */

/**
 * ==============================================
 * Custom JS for Tabs, Timeline, Vision Slider & Scroll Path
 * ==============================================
 * This script handles the following features:
 * 
 * 1. Tabbing System
 *    - Switches between tabbed sections when a tab button is clicked.
 *    - Updates styles (borders, background, text color).
 *    - Shows/hides the respective tab content dynamically.
 * 
 * 2. Timeline Slider (Vertical)
 *    - Allows navigation through timeline slides using up/down buttons.
 *    - Translates slides vertically on button click.
 *    - Initializes dot and year colors dynamically from data attributes.
 * 
 * 3. Vision Slider (Slick Carousel)
 *    - Uses Slick Slider for a centered carousel effect.
 *    - Supports responsive behavior for desktop and mobile.
 *    - Includes autoplay, dots navigation, and infinite looping.
 * 
 * 4. Scroll Path Animation
 *    - Animates an SVG path stroke based on scroll progress.
 *    - Stroke is revealed progressively as the user scrolls.
 *    - Works inside a scrollable container (#scroll-panel).
 * 
 * Dependencies:
 *    - jQuery (for Slick slider initialization).
 *    - Slick Carousel library.
 * 
 * Usage:
 *    - Add appropriate HTML structure with `tab-button`, `tab-content`, 
 *      `timeline-slide`, `.vision-slider`, and `.vector-path path`.
 *    - Ensure required CSS classes and slick CSS/JS are included.
 */

// Tabbing
(function () {
    const tabButtons = document.querySelectorAll(".tab-button");
    const tabContents = document.querySelectorAll(".tab-content");
  
    tabButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        const target = btn.getAttribute("data-tab");
  
        // Reset all buttons
        tabButtons.forEach(b => {
          b.classList.remove("border-transparent");
          b.classList.add("border-black/20");
  
          const bg = b.querySelector(".tab-bg");
          const title = b.querySelector(".tab-title");
          bg?.classList.add("opacity-0");
  
          // 👇 Reset text color
          title?.classList.remove("text-white");
          title?.classList.add("text-black");
        });
  
        // Activate clicked tab
        btn.classList.remove("border-black/20");
        btn.classList.add("border-transparent");
  
        btn.querySelector(".tab-bg")?.classList.remove("opacity-0");
  
        // 👇 Make text white (persist)
        const activeTitle = btn.querySelector(".tab-title");
        activeTitle?.classList.remove("text-black");
        activeTitle?.classList.add("text-white");
  
        // Show tab content
        tabContents.forEach(c => c.classList.add("hidden"));
        document.querySelector(`[data-content="${target}"]`)?.classList.remove("hidden");
      });
    });
  
    // Default tab
    document.addEventListener("DOMContentLoaded", () => {
      tabButtons[0]?.click();
    });
  })();
  
// Timeline slider

  const scroller = document.getElementById("timelineScroller");
  const slides = document.querySelectorAll(".timeline-slide");
  let currentIndex = 0;

  function updateScroll() {
    const slideHeight = slides[0].offsetHeight;
    scroller.style.transform = `translateY(-${currentIndex * slideHeight}px)`;
  }

  document.getElementById("scrollUp").addEventListener("click", () => {
    currentIndex = Math.max(currentIndex - 1, 0);
    updateScroll();
  });

  document.getElementById("scrollDown").addEventListener("click", () => {
    currentIndex = Math.min(currentIndex + 1, slides.length - 1);
    updateScroll();
  });

  // Optional: Initialize colors if needed
  slides.forEach((slide) => {
    const color = slide.dataset.color;
    const dot = slide.querySelector(".dot");
    const year = slide.querySelector(".year");
    if (dot) dot.style.backgroundColor = color;
    if (year) year.style.color = color;
  });

  updateScroll();

// Vision slider

$(document).ready(function () {
  $('.vision-slider').slick({
    centerMode: true,
    centerPadding: '0px',
    slidesToShow: 3,
    infinite: true,
    arrows: false,
    // autoplay: true,
    autoplaySpeed: 2500,
    dots:true,
    responsive: [
      {
        breakpoint: 768,
        settings: {
          slidesToShow: 1,
          centerPadding: '40px'
        }
      }
    ]
  });
});

// scroll path

document.addEventListener("DOMContentLoaded", () => {
  const path = document.querySelector(".vector-path path");
  const scrollContainer = document.getElementById("scroll-panel");

  const totalLength = path.getTotalLength();

  // Setup: hide the stroke initially
  path.style.strokeDasharray = totalLength;
  path.style.strokeDashoffset = totalLength;

  scrollContainer.addEventListener("scroll", () => {
    const scrollTop = scrollContainer.scrollTop;
    const scrollHeight = scrollContainer.scrollHeight - scrollContainer.clientHeight;
    const scrollProgress = scrollTop / scrollHeight;

    const drawLength = totalLength * scrollProgress;

    // Reveal the stroke progressively
    path.style.strokeDashoffset = totalLength - drawLength;
  });
});
