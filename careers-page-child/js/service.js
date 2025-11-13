// Tabbing
document.addEventListener("DOMContentLoaded", () => {
  const tabButtons = document.querySelectorAll(".service-tab-button");
  const tabContents = document.querySelectorAll(".service-tab-content");

  tabButtons.forEach(button => {
    button.addEventListener("click", () => {
      const tab = button.getAttribute("data-tab");

      // Remove active classes from all buttons and contents
      tabButtons.forEach(btn => {
        btn.classList.remove("bg-gradient-to-br", "from-[#E72125]", "to-[#8E1D1D]");
        btn.querySelector("div").classList.remove("bg-gradient-to-br", "from-[#E72125]", "to-[#8E1D1D]", "text-white");
        btn.querySelector("span").classList.remove("text-white");
      });
      tabContents.forEach(content => content.classList.add("hidden"));

      // Add active classes to current button and content
      button.classList.add("bg-gradient-to-br", "from-[#E72125]", "to-[#8E1D1D]");
      button.querySelector("div").classList.add("bg-gradient-to-br", "from-[#E72125]", "to-[#8E1D1D]");
      button.querySelector("span").classList.add("text-white");

      document.querySelector(`.service-tab-content[data-content="${tab}"]`).classList.remove("hidden");
    });
  });

  // Optional: Trigger the first tab by default
  if (tabButtons.length > 0) {
    tabButtons[0].click();
  }
});


// Tachnology Tab

  document.addEventListener("DOMContentLoaded", function () {
    const tabButtons = document.querySelectorAll(".tech-btn");
    const tabContents = document.querySelectorAll(".tech-tab-content");

    tabButtons.forEach(button => {
      button.addEventListener("click", function () {
        const selectedTab = this.getAttribute("data-tab");

        // Toggle active class on buttons
        tabButtons.forEach(btn => btn.classList.remove("active"));
        this.classList.add("active");

        // Toggle active class on tab contents
        tabContents.forEach(content => {
          content.classList.remove("active");
          if (content.getAttribute("data-content") === selectedTab) {
            content.classList.add("active");
          }
        });
      });
    });

    // Optional: Trigger the first tab by default
    if (tabButtons.length > 0) {
      tabButtons[0].click();
    }
  });


// Faq

document.addEventListener("DOMContentLoaded", () => {
  const faqItems = document.querySelectorAll('.faq-item');

  faqItems.forEach(item => {
    const head = item.querySelector('.faq-head');
    const content = item.querySelector('.faq-content');
    const icon = item.querySelector('.faq-icon svg');
    const wrapper = item.closest('.faq-wrapper');

    head.addEventListener('click', () => {
      const isOpen = item.classList.contains('active');

      // Close all
      faqItems.forEach(faq => {
        const c = faq.querySelector('.faq-content');
        const i = faq.querySelector('.faq-icon svg');
        const w = faq.closest('.faq-wrapper');

        c.style.maxHeight = null;
        i.style.transform = 'rotate(0deg)';
        faq.classList.remove('active', 'bg-[#2B2B2B]');
        w.classList.remove('is-active');
      });

      // Open current
      if (!isOpen) {
        content.style.maxHeight = content.scrollHeight + "px";
        icon.style.transform = 'rotate(180deg)';
        item.classList.add('active', 'bg-[#2B2B2B]');
        wrapper.classList.add('is-active');
      }
    });
  });
});

$ = jQuery;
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


