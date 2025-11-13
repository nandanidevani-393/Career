/* global jQuery, job_ajax_obj */

/**
 * ==========================================================
 * Job Portal Frontend Script
 * ==========================================================
 * Purpose:
 *   This script powers the interactive features of the job portal website,
 *   handling job search, filters, pagination, UI components, and user actions.
 *
 * Features:
 * 
 * 1. Job Listings (AJAX + Filters)
 *    - Search jobs by keywords and filters.
 *    - Auto-submit filters on change.
 *    - Updates URL parameters dynamically.
 *    - "Load More" button for pagination.
 *    - Reset filters or search separately.
 *    - Shows loading spinner and smooth scrolls to results.
 *
 * 2. Scroll To Top Button
 *    - Smoothly scrolls page back to the top.
 *    - Button visibility toggles on scroll position.
 *
 * 3. Accordion (Mobile Filters)
 *    - Expand/collapse filter sections.
 *    - Accessible with `aria-expanded` attributes.
 *    - "View More / View Less" toggle for extra terms.
 *
 * 4. Image Change on Hover (Menu)
 *    - Changes header images on menu hover.
 *    - Default image restores on mouse leave.
 *
 * 5. Resume Delete (User Profile Edit)
 *    - Removes uploaded resume link on delete button click.
 *    - Reveals file upload input for new resume.
 *
 * 6. Preloader
 *    - Hides preloader on window load.
 *    - Removes `preload-hidden` class from body to display content.
 *
 * Dependencies:
 *   - jQuery
 *   - WordPress `ajax_url` (from localized script)
 *
 * Default Behavior:
 *   - Page loads with filters inactive, preloader hidden after load.
 *   - Job results dynamically fetched via AJAX without page reload.
 */

jQuery(document).ready(function ($) {
    const $loadMoreBtn = $("#load-more-jobs");
    const $container = $("#job-listings-container");
    const $spinner = $("#job-loading-spinner");
    const $form = $("#job-filter-form");
    const $searchBtn = $("#search_trigger_btn");
    const $resetWrapper = $("#reset-wrapper");   
    const $resetBtn = $("#reset-filters-btn");   
    const $resetSearchBtn = $("#reset_search_btn");
    const $searchInput = $("#search_keywords");

    let currentPage = 1;
    let maxPages = 1;

    
    const originalBtnText = $loadMoreBtn.find(".btn-primary").text();

    function initFiltersState() {
        const anyChecked = $(".auto-submit-filter:checked").length > 0;
        const hasSearchText = $.trim($searchInput.val()) !== "";

        if (anyChecked || hasSearchText) {
            $resetWrapper.show();
        } else {
            $resetWrapper.hide();
        }

        if (hasSearchText) {
            $resetSearchBtn.show();
        } else {
            $resetSearchBtn.hide();
        }
    }

    // Toggle Reset Button Visibility
    function toggleResetButton() {
        const anyChecked = $(".auto-submit-filter:checked").length > 0;
        const hasSearchText = $.trim($searchInput.val()) !== "";

        if (anyChecked || hasSearchText) {
            $resetWrapper.show();
        } else {
            $resetWrapper.hide();
        }

        if (hasSearchText) {
            $resetSearchBtn.show();
        } else {
            $resetSearchBtn.hide();
        }
    }

    

    function scrollToResults() {
        setTimeout(() => {
            if ($container.length) {
                $("html, body").animate(
                    { scrollTop: $container.offset().top - 300 },
                    400
                );
            }
        }, 100);
    }

    function updateURLParamsFromFilters() {
        let params = new URLSearchParams(window.location.search);

        $(".auto-submit-filter").each(function () {
            let name = $(this).attr("name").replace("[]", "");
            params.delete(name);
        });
        params.delete("search_keywords");

        $(".auto-submit-filter:checked").each(function () {
            let name = $(this).attr("name").replace("[]", "");
            params.append(name, $(this).val());
        });

        let searchVal = $.trim($("#search_keywords").val());
        if (searchVal !== "") {
            params.set("search_keywords", searchVal);
        }

        let newUrl = window.location.pathname + (params.toString() ? "?" + params.toString() : "");
        window.history.replaceState({}, "", newUrl);
    }

    function fetchJobs(formData, isLoadMore = false) {
        if (!isLoadMore) {
            $spinner.removeClass("hidden");
            $container.addClass("opacity-20");
            
            scrollToResults();
        }

        $.ajax({
            url: job_ajax_obj.ajax_url,
            method: "POST",
            dataType: "json",
            data: formData,

            success: function (response) {
                $spinner.addClass("hidden");
                $container.removeClass("opacity-20");
                if (response.success) {
                    if (isLoadMore) {
                        $container.append(response.content);
                    } else {
                        $container.html(response.content);
                        currentPage = 1;
                    }

                    maxPages = response.total_pages;
                    if (currentPage >= maxPages || maxPages <= 1) {
                        $loadMoreBtn.hide();
                    } else {
                        
                        $loadMoreBtn.show().prop("disabled", false);
                        $loadMoreBtn.find(".btn-primary").text(originalBtnText);
                    }
                }
            },
            error: function () {
                $spinner.addClass("hidden");
                $container.removeClass("opacity-50");
                
                $loadMoreBtn.prop("disabled", false);
                $loadMoreBtn.find(".btn-primary").text(originalBtnText);
            },
        });
    }

    // Search click
    $searchBtn.on("click", function (e) {
        e.preventDefault();
        updateURLParamsFromFilters();
        const formData = $form.serializeArray();
        formData.push({ name: "action", value: "filter_and_load_jobs" });
        fetchJobs(formData, false);
    });

    // Search on Enter key
    $searchInput.on("keypress", function (e) {
        if (e.which === 13) {
            e.preventDefault();
            updateURLParamsFromFilters();
            const formData = $form.serializeArray();
            formData.push({ name: "action", value: "filter_and_load_jobs" });
            fetchJobs(formData, false);
        }
    });

    // Live check search input
    $searchInput.on("input", function () {
        toggleResetButton();
    });

    // Auto-submit on checkbox change
    $(document).on("change", ".auto-submit-filter", function () {
        toggleResetButton();
        updateURLParamsFromFilters();
        const formData = $form.serializeArray();
        formData.push({ name: "action", value: "filter_and_load_jobs" });
        fetchJobs(formData, false);
    });

    // Reset filters (all)
    $resetBtn.on("click", function (e) {
        e.preventDefault();
        $searchInput.val("");
        $(".auto-submit-filter").prop("checked", false);
        $form.find("select").each(function () {
            $(this).prop("selectedIndex", 0);
        });
        toggleResetButton();
        window.history.replaceState({}, "", window.location.pathname);

        const formData = [{ name: "action", value: "filter_and_load_jobs" }];
        fetchJobs(formData, false);
    });

    // Reset search only
    $resetSearchBtn.on("click", function () {
        $searchInput.val("");
        toggleResetButton();
        const formData = $form.serializeArray();
        formData.push({ name: "action", value: "filter_and_load_jobs" });
        fetchJobs(formData, false);
    });

    // Load More
    $loadMoreBtn.on("click", function (e) {
        e.preventDefault();
        currentPage++;

        // 👇 change text to "Loading..."
        $loadMoreBtn.prop("disabled", true);
        $loadMoreBtn.find(".btn-primary").text("Loading...");

        const formData = $form.serializeArray();
        formData.push({ name: "action", value: "filter_and_load_jobs" });
        formData.push({ name: "page", value: currentPage });
        fetchJobs(formData, true);
    });

    // Init on page load
    initFiltersState();
    toggleResetButton();
});


(function($) {
    // Accordion logic (mobile)
    document.querySelectorAll('.accordion-item').forEach(item => {
        const header = item.querySelector('.accordion-header');
        const body = item.querySelector('.accordion-body');
        const icon = item.querySelector('.accordion-icon');
        if (!header || !body){
            return;
        }    

        header.addEventListener('click', function () {
            const isExpanded = header.getAttribute('aria-expanded') === 'true';

            document.querySelectorAll('.accordion-item').forEach(other => {
                const h = other.querySelector('.accordion-header');
                const b = other.querySelector('.accordion-body');
                const i = other.querySelector('.accordion-icon');
                if (h && b) {
                    h.setAttribute('aria-expanded', 'false');
                    b.classList.add('hidden');
                }
                if (i) i.classList.remove('rotate-180');
            });

            if (!isExpanded) {
                header.setAttribute('aria-expanded', 'true');
                body.classList.remove('hidden');
                if (icon) icon.classList.add('rotate-180');
            }
        });
    });

    // View More/Less logic
    document.querySelectorAll(".toggle-view-btn").forEach(button => {
        const section = button.closest(".filter-section, .accordion-body");
        const extraItems = section.querySelectorAll(".extra-term");
        button.addEventListener("click", () => {
            const isExpanded = button.getAttribute("data-expanded") === "true";
            extraItems.forEach(item => item.classList.toggle("hidden"));
            button.textContent = isExpanded ? "+ View More" : "– View Less";
            button.setAttribute("data-expanded", !isExpanded);
        });
    });
})(jQuery);

// Image Change on Hover

document.addEventListener("DOMContentLoaded", function () {
  const menuLinks = document.querySelectorAll(".menu-link");
  const images = {
    home: document.querySelector(".home-img"),
    jobs: document.querySelector(".jobs-img"),
    lac: document.querySelector(".LAC-img"),
    contact: document.querySelector(".contact-img"),
    default: document.querySelector(".default-img"),
  };

  // Detect current URL path
  const currentPath = window.location.pathname.toLowerCase();

  menuLinks.forEach(link => {
    const target = link.textContent.trim().toLowerCase();

    // Active page highlight + show image
    if (
      ((currentPath === "/" || currentPath.includes("index")) && target === "home") ||
      ((currentPath.includes("jobs") || currentPath.includes("/job/")) && target === "jobs") || 
      (currentPath.includes("life-at-concatstring") && target === "life at concatstring") ||
      (currentPath.includes("contact-us") && target === "contact us")
    ) {
      link.classList.add("active-link");

      // Hide all images first
      Object.values(images).forEach(img => {
        if (img) {
          img.classList.add("opacity-0");
          img.classList.remove("opacity-100");
        }
      });

      // Show active image
      if (target === "home" && images.home) {
        images.home.classList.add("opacity-100");
        images.home.classList.remove("opacity-0");
      } else if (target === "jobs" && images.jobs) {
        images.jobs.classList.add("opacity-100");
        images.jobs.classList.remove("opacity-0");
      } else if (target === "life at concatstring" && images.lac) {
        images.lac.classList.add("opacity-100");
        images.lac.classList.remove("opacity-0");
      } else if (target === "contact us" && images.contact) {
        images.contact.classList.add("opacity-100");
        images.contact.classList.remove("opacity-0");
      }
    }

    // Hover image change
    link.addEventListener("mouseenter", function () {
      let target = this.textContent.trim().toLowerCase();

      // Hide all images
      Object.values(images).forEach(img => {
        if (img) {
          img.classList.add("opacity-0");
          img.classList.remove("opacity-100");
        }
      });

      // Show based on target
      if (target === "home" && images.home) {
        images.home.classList.add("opacity-100");
        images.home.classList.remove("opacity-0");
      } else if (target === "jobs" && images.jobs) {
        images.jobs.classList.add("opacity-100");
        images.jobs.classList.remove("opacity-0");
      } else if (target === "life at concatstring" && images.lac) {
        images.lac.classList.add("opacity-100");
        images.lac.classList.remove("opacity-0");
      } else if (target === "contact us" && images.contact) {
        images.contact.classList.add("opacity-100");
        images.contact.classList.remove("opacity-0");
      }
    });

    // Reset to active page image on leave
    link.addEventListener("mouseleave", function () {
      // Hide all images
      Object.values(images).forEach(img => {
        if (img) {
          img.classList.add("opacity-0");
          img.classList.remove("opacity-100");
        }
      });

      // Show active page image (instead of default)
      if (document.querySelector(".active-link")) {
        const activeText = document.querySelector(".active-link").textContent.trim().toLowerCase();
        if (activeText === "home" && images.home) {
          images.home.classList.add("opacity-100");
          images.home.classList.remove("opacity-0");
        } else if (activeText === "jobs" && images.jobs) {
          images.jobs.classList.add("opacity-100");
          images.jobs.classList.remove("opacity-0");
        } else if (activeText === "life at concatstring" && images.lac) {
          images.lac.classList.add("opacity-100");
          images.lac.classList.remove("opacity-0");
        } else if (activeText === "contact us" && images.contact) {
          images.contact.classList.add("opacity-100");
          images.contact.classList.remove("opacity-0");
        }
      } else if (images.default) {
        // fallback default
        images.default.classList.add("opacity-100");
        images.default.classList.remove("opacity-0");
      }
    });
  });
});

window.addEventListener("load", function() {

const preloader = document.querySelector("#preloader");
if (preloader) {
    preloader.style.display = "none";
}

document.body.classList.remove("preload-hidden");
});


document.addEventListener("DOMContentLoaded", function () {
    const countdownEl = document.getElementById("countdown");

    if (countdownEl) {
        // Parse integer from inner text
        let countdown = parseInt(countdownEl.textContent, 10);

        const interval = setInterval(() => {
            countdown--;

            if (countdown <= 0) {
                clearInterval(interval);
                countdownEl.textContent = "0";
                window.location.href = countdownEl.dataset.redirect;
            } else {
                countdownEl.textContent = countdown;
            }
        }, 1000);
    }
});

