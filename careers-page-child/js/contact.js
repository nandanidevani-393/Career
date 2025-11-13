/**
 * ==========================================================
 * FAQ Accordion Script
 * ==========================================================
 * Purpose:
 *   - Handles toggle functionality for FAQ items on the page.
 *   - Ensures only one FAQ item is open at a time (accordion style).
 *
 * Features:
 *   1. **Accordion Behavior**
 *      - Clicking a question (`.faq-head`) expands its answer (`.faq-content`).
 *      - Automatically closes any previously open FAQ.
 *
 *   2. **Animations**
 *      - Uses `max-height` for smooth expand/collapse transitions.
 *      - Rotates the `.faq-icon svg` by 180° when open, resets when closed.
 *
 *   3. **Styling**
 *      - Adds/removes `active` and `bg-[#2B2B2B]` classes for open items.
 *      - Toggles `is-active` on the closest `.faq-wrapper` for styling hooks.
 *
 * Dependencies:
 *   - Plain JavaScript (no external libraries required).
 *
 * Default Behavior:
 *   - All FAQ items are collapsed on page load.
 *   - Clicking a question toggles its state while closing others.
 */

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