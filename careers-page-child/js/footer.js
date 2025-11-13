(function () {
  var container = document.getElementById('wpforms-254-field_1-container');
  if (!container){ 
    return;
  }

  function applyIconState() {
    var errs = container.querySelectorAll('.wpforms-error');
    errs.forEach(function (e) {
      var text = (e.textContent || '').trim();
      if (text) {
        // ensure class present (CSS above handles display & icon)
        e.classList.add('has-icon');
      } else {
        e.classList.remove('has-icon');
      }
    });
  }

  // initial check
  applyIconState();

  // Observe subtree for text/element changes (handles WPForms inline updates)
  var obs = new MutationObserver(function () {
    applyIconState();
  });
  obs.observe(container, { childList: true, subtree: true, characterData: true });

  // also tie into user input + submit to catch fast changes
  var form = container.closest('form') || document.getElementById('wpforms-form-254');
  if (form) {
    form.addEventListener('input', function () { setTimeout(applyIconState, 10); }, true);
    form.addEventListener('submit', function () { setTimeout(applyIconState, 10); });
  }
})();
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('wpforms-form-254');
    if(form) {
        form.addEventListener('submit', function() {
            const errorMsg = document.getElementById('wpforms-254-field_1-error');
            if(errorMsg) {
                errorMsg.textContent = "Please enter a email address";
            }
        });
    }
});
document.addEventListener("DOMContentLoaded", function () {
  const footerLinks = document.querySelectorAll(".footer-menu a"); // footer menu links
  const currentPath = window.location.pathname.toLowerCase();

  footerLinks.forEach(link => {
    const target = link.textContent.trim().toLowerCase();

    if (
      ((currentPath === "/" || currentPath.includes("index")) && target === "home") ||
      ((currentPath.includes("jobs") || currentPath.includes("/job/")) && target === "jobs") ||
      (currentPath.includes("life-at-concatstring") && target === "life at concatstring") ||
      (currentPath.includes("contact-us") && target === "contact us")
    ) {
      link.classList.add("active-link");
    }
  });
});

// --- Email Field: Validate email format ---
const emailInput = document.querySelector("#wpforms-254-field_1"); // target by id

if (emailInput) {
    // Select the existing error message div inside the container
    const errorMsg = document.querySelector("#wpforms-254-field_1-container .wpforms-error");

    // Helper function for showing error
    function showError(message) {
        errorMsg.innerText = message;
        errorMsg.style.display = "block";
        errorMsg.classList.add("custom-email-error");
    }

    // Helper function for hiding error
    function hideError() {
        errorMsg.style.display = "none";
        errorMsg.classList.remove("custom-email-error");
    }

    // Validate email live on input
    emailInput.addEventListener("input", function() {
        const valueLower = this.value.toLowerCase();

        // Prevent mathematical signs
        this.value = this.value.replace(/[+\-*/=%^]/g, "");

        // 1. Blank field → hide error
        if (valueLower.trim() === "") {
            hideError();
            return;
        }

        // 2. Email format check
        const emailPattern = /^[a-zA-Z0-9._]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        if (!emailPattern.test(valueLower)) {
            showError("Please enter a valid email address.");
            return;
        }

        // 3. Special Gmail spelling check
        const commonMistakes = [
            "@gmial.com",
            "@gamil.com",
            "@gmai.com",
            "@gmaill.com",
        ];

        if (commonMistakes.some((mistake) => valueLower.endsWith(mistake))) {
            showError("It looks like you misspelled 'gmail.com'.");
            return;
        }

        // 4. If everything is fine
        hideError();
    });
}


// document.addEventListener("DOMContentLoaded", function () {
//   const form = document.getElementById("wpforms-form-254");

//   if (form) {
//     // Mutation observer to watch error element
//     const observer = new MutationObserver(() => {
//       const errorEl = document.getElementById("wpforms-254-field_1-error");
//       if (errorEl) {
//         // Remove after 3 sec
//         setTimeout(() => {
//           const stillError = document.getElementById("wpforms-254-field_1-error");
//           if (stillError) {
//             stillError.remove();
//           }
//         }, 3000);
//       }
//     });

//     observer.observe(form, { childList: true, subtree: true });

//     // Prevent WPForms live validation (click/blur par error na ave)
//     form.addEventListener("input", function () {
//       const errorEl = document.getElementById("wpforms-254-field_1-error");
//       if (errorEl) errorEl.remove();
//     });
//   }
// });


