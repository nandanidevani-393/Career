document.addEventListener('DOMContentLoaded', () => {
  const toggleButtons = document.querySelectorAll('[data-collapse-toggle="navbar-default"]');
const navbar = document.getElementById('navbar-default');

const logo = document.querySelector('.site-logo-wrapper');
const closeBtn = document.querySelector('.close-btn-wrapper');
const talkLink = document.querySelector('.talk-link-wrapper');
const menuItems = document.querySelectorAll('.test-menu .menu-item');

let isAnimating = false;

// ===== Open Navbar Logic =====
function openNavbar() {
  if ( ! navbar.classList.contains( 'hidden' ) || isAnimating ) {
     return;
  }
  isAnimating = true;

  // Start from hidden state
  navbar.classList.remove('hidden');
  navbar.style.opacity = '0';

  // Trigger transition on next frame
  requestAnimationFrame(() => {
    navbar.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    navbar.style.opacity = '1';

    // Animate logo
    if (logo) {
      setTimeout(() => {
        logo.classList.replace('scale-75', 'scale-100');
        logo.classList.replace('opacity-0', 'opacity-100');
      }, 50);
    }

    // Animate close button
    if (closeBtn) {
      setTimeout(() => {
        closeBtn.classList.replace('-translate-x-32', 'translate-x-0');
        closeBtn.classList.replace('opacity-0', 'opacity-100');
      }, 100);
    }

    // Animate talk link
    if (talkLink) {
      setTimeout(() => {
        talkLink.classList.replace('translate-x-32', 'translate-x-0');
        talkLink.classList.replace('opacity-0', 'opacity-100');
      }, 150);
    }

    // Animate menu items staggered
    menuItems.forEach((item, index) => {
      item.style.opacity = '0';
      item.style.marginLeft = `${80 - index * 10}px`;
      item.style.transform = `translateX(${(8 - index) * 16}px)`;
    });

    menuItems.forEach((item, index) => {
      setTimeout(() => {
        item.style.transition = 'all 0.5s ease-out';
        item.style.opacity = '1';
        item.style.marginLeft = '0px';
        item.style.transform = 'translateX(0)';
      }, 200 + index * 100);
    });
  });

  setTimeout(() => {
    navbar.style.transition = '';
    isAnimating = false;
  }, 800);

  document.body.style.overflow = 'hidden';
}

// ===== Close Navbar Logic (reverse animation with delayed fade-out) =====
function closeNavbar() {
  if ( navbar.classList.contains( 'hidden' ) || isAnimating ) {
      return;
  }
  isAnimating = true;

  // Reverse menu items
  menuItems.forEach((item, index) => {
    setTimeout(() => {
      item.style.transition = 'all 0.4s ease-in';
      item.style.opacity = '0';
      item.style.marginLeft = `${80 - index * 10}px`;
      item.style.transform = `translateX(${(8 - index) * 16}px)`;
    }, index * 40);
  });

  // Reverse logo
  if (logo) {
    logo.classList.replace('scale-100', 'scale-75');
    logo.classList.replace('opacity-100', 'opacity-0');
  }

  // Reverse close button
  if (closeBtn) {
    closeBtn.classList.replace('translate-x-0', '-translate-x-32');
    closeBtn.classList.replace('opacity-100', 'opacity-0');
  }

  // Reverse talk link
  if (talkLink) {
    talkLink.classList.replace('translate-x-0', 'translate-x-32');
    talkLink.classList.replace('opacity-100', 'opacity-0');
  }

  // Delay fade out by 1s AFTER reversing children
  setTimeout(() => {
    navbar.style.transition = 'opacity 0.5s ease';
    navbar.style.opacity = '0';

    setTimeout(() => {
      navbar.classList.add('hidden');
      navbar.style.transition = '';
      isAnimating = false;
    }, 600); // wait for fade-out to finish
  }, 600); // extra 1s delay before fade-out starts

  document.body.style.overflow = '';
}

// ===== Event Listeners =====
toggleButtons.forEach((button) => {
  button.addEventListener('click', openNavbar);
});

if (closeBtn) {
  closeBtn.addEventListener('click', closeNavbar);
}

  
});

// Trusted section scroll activation
function checkPosition() {
  const trustedSection = document.querySelector('.trusted-section');
  if (!trustedSection) {
    return;
  }

  const rect = trustedSection.getBoundingClientRect();
  if (rect.top <= 200 && !trustedSection.classList.contains('active')) {
    trustedSection.classList.add('active');
    window.removeEventListener('scroll', checkPosition);
  }
}

window.addEventListener('scroll', checkPosition);

// Smooth scrolling using ScrollTrigger
const scrollContent = document.querySelector('.scroll-content');
let sections = [];

if (scrollContent) {
  sections = scrollContent.querySelectorAll('.flex');

  ScrollTrigger.create({
    trigger: scrollContent,
    start: "top 200px",
    end: "bottom top",
    onEnter: () => {
      gsap.to(scrollContent, {
        scrollTo: {
          y: sections[0],
          autoKill: false
        },
        duration: 1,
        ease: "power2.out"
      });
    }
  });

  sections.forEach((section, index) => {
    ScrollTrigger.create({
      trigger: section,
      start: "top center",
      onEnter: () => {
        gsap.to(scrollContent, {
          scrollTo: section,
          duration: 1,
          ease: "power2.out"
        });
      },
      onLeaveBack: () => {
        if (index === sections.length - 1) {
          gsap.to(scrollContent, {
            scrollTo: scrollContent.scrollHeight,
            duration: 1,
            ease: "power2.out"
          });
        }
      }
    });
  });
}

// Set scroll-content height on load
window.addEventListener('load', () => {
  const scrollContent = document.querySelector('.scroll-content');
  const firstSection = scrollContent?.querySelector('.flex');
  if (firstSection && scrollContent) {
    scrollContent.style.height = `${firstSection.offsetHeight}px`;
  }
});

// Work Tabs
const tabButtons = document.querySelectorAll('.tab-button');
const tabContents = document.querySelectorAll('.works-tab-content');
let activeIndex = 0;
let timer;

function activateTab(index) {
  const button = tabButtons[index];
  if (!button) {
    return;
  }
  const target = button.getAttribute('data-tab-target');

  tabButtons.forEach(btn => {
    btn.classList.remove('shadow-[0px_14px_44px_0px_#54A3DA33]', 'opacity-100');
    btn.classList.add('opacity-70');
    const img = btn.querySelector('img');
    if (img) {
      img.classList.remove('opacity-100');
      img.classList.add('opacity-50');
    }
    const progress = btn.querySelector('.progress-inner');
    if (progress) {
      progress.style.transition = 'none';
      progress.style.width = '0%';
    }
  });

  tabContents.forEach(content => content.classList.add('hidden'));

  button.classList.add('shadow-[0px_14px_44px_0px_#54A3DA33]', 'opacity-100');
  button.classList.remove('opacity-50');
  const img = button.querySelector('img');
  if (img) {
    img.classList.remove('opacity-50');
    img.classList.add('opacity-100');
  }
  document.querySelector(`[data-tab="${target}"]`)?.classList.remove('hidden');

  const progress = button.querySelector('.progress-inner');
  if (progress) {
    setTimeout(() => {
      progress.style.transition = 'width 5s linear';
      progress.style.width = '100%';
    }, 50);
  }

  clearTimeout(timer);
  timer = setTimeout(() => {
    const nextIndex = (index + 1) % tabButtons.length;
    activateTab(nextIndex);
  }, 5000);
}

tabButtons.forEach((button, index) => {
  button.addEventListener('click', () => {
    clearTimeout(timer);
    activateTab(index);
  });
});

activateTab(activeIndex);

// FAQ toggle
document.addEventListener("DOMContentLoaded", () => {
  const faqItems = document.querySelectorAll('.faq-item');

  faqItems.forEach(item => {
    const head = item.querySelector('.faq-head');
    const content = item.querySelector('.faq-content');
    const icon = item.querySelector('.faq-icon svg');
    const wrapper = item.closest('.faq-wrapper');

    head.addEventListener('click', () => {
      const isOpen = item.classList.contains('active');

      faqItems.forEach(faq => {
        const c = faq.querySelector('.faq-content');
        const i = faq.querySelector('.faq-icon svg');
        const w = faq.closest('.faq-wrapper');

        c.style.maxHeight = null;
        i.style.transform = 'rotate(0deg)';
        faq.classList.remove('active', 'bg-[#2B2B2B]');
        w.classList.remove('is-active');
      });

      if (!isOpen) {
        content.style.maxHeight = content.scrollHeight + "px";
        icon.style.transform = 'rotate(180deg)';
        item.classList.add('active', 'bg-[#2B2B2B]');
        wrapper.classList.add('is-active');
      }
    });
  });
});