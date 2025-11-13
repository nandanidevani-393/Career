/* global Alpine, job_ajax_obj */

document.addEventListener('alpine:init', () => {
  Alpine.data('applicantProfile', (userId) => ({
      userId: userId,
      tab: 'ongoing',
      loadingHistory: false,

      loadHistory(index = 0) {
          this.loadingHistory = true;
          setTimeout(() => {
              fetch(job_ajax_obj.ajax_url, {
                  method: 'POST',
                  headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                  body: new URLSearchParams({
                      action: 'get_status_history',
                      user_id: this.userId,
                      index: index
                  })
              })
              .then(res => res.text())
              .then(html => {
                  document.getElementById('historyContainer').innerHTML = html;
              })
              .finally(() => {
                  this.loadingHistory = false;
              });
          }, 2000);
      }
  }));

  Alpine.data('singleApplication', (initialForm, index) => ({
      editMode: false,
      form: initialForm,

      toggleEdit() {
          if (this.editMode) {
              const form = this.$root; 
              let allValid = true;
              let firstError = null;

              form.querySelectorAll("input[type='text']").forEach(input => {
                  if (!validateField(input)) {
                      allValid = false;
                      if (!firstError) firstError = input;
                  }
              });

              if (!allValid) {
                  showToast("Please fix validation errors before saving!", "error");

                  if (firstError) {
                      firstError.scrollIntoView({ behavior: "smooth", block: "center" });
                      firstError.focus();
                  }
                  return;
              }

              const payload = {
                  action: 'careers_update_single_application',
                  user_id: document.getElementById('applicant-profile').dataset.userId,
                  index: index,
                  ...this.form
              };

              fetch(job_ajax_obj.ajax_url, {
                  method: 'POST',
                  headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                  body: new URLSearchParams(payload)
              })
              .then(r => r.json())
              .then(d => {
                  if (d.success) {
                      showToast("Application updated successfully!", "success");
                  } else {
                      showToast(d.error || "Update failed", "error");
                  }
              })
              .catch(() => {
                  showToast("AJAX request failed", "error");
              });
          }

          this.editMode = !this.editMode;
      }
  }));
});

// ==========================
// Toast utility
// ==========================
function showToast(message, type = "success") {
  const container = document.getElementById("toast-container");
  const toast = document.createElement("div");
  toast.className = `toast ${type === "success" ? "toast-success" : "toast-error"} 
    transform translate-x-[120%] transition-all duration-500 ease-in-out`;
  toast.innerHTML = `<span>${message}</span><div class="toast-progress"></div>`;
  container.appendChild(toast);

  requestAnimationFrame(() => {
      toast.classList.remove("translate-x-[120%]");
      toast.classList.add("translate-x-0");
  });

  setTimeout(() => {
      toast.classList.add("translate-x-[120%]");
      setTimeout(() => toast.remove(), 500);
  }, 3000);
}

// ==========================
// Validation & Masking
// ==========================
document.addEventListener("DOMContentLoaded", () => {
const patterns = {
  "Email Address": /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
  "Contact Number": /^\d{10}$/,
  "LinkedIn Profile": /^https:\/\/(www\.)?linkedin\.com\/.*$/,
  "Serving Notice Period?": /^[A-Za-z\s]+$/,
  "Notice Period": /^[A-Za-z0-9\s]+$/,
  "Current Salary (Annually)": /^[\d,]+$/,
  "Expected Salary (Annually)": /^[\d,]+$/,
  "Manager Name": /^[A-Za-z\s]{2,}$/,
  "Manager's Number": /^\d{10}$/,
  "Friend Name": /^[A-Za-z\s]{2,}$/,
  "Friend Number": /^\d{10}$/,
  "Current Location": /^[A-Z][a-zA-Z\s]{2,}$/,
  "Preferred Location": /^[A-Z][a-zA-Z\s]{2,}$/,
  "Position": /^[A-Za-z\s/]{2,}$/, 
  "Years of Experience": /^\d{1,2} Years \d{1,2} Months$/
};

window.validateField = function (input) {
  const label = input.previousElementSibling.innerText.trim();
  const rule = patterns[label];
  const value = input.value.trim();

  removeError(input);
  if (!rule) return true;

  if (!rule.test(value)) {
    let msg = `${label} is invalid`;

    if (
      (label === "Contact Number" ||
        label === "Manager's Number" ||
        label === "Friend Number") &&
      value.length > 0
    ) {
      msg = `${label} is Invalid`;
    }

    if (
      label === "Current Salary (Annually)" ||
      label === "Expected Salary (Annually)"
    ) {
      msg = `${label} is Invalid`;
    }

    if (
      ["Manager Name", "Friend Name", "Position"].includes(label) &&
      value.length < 2
    ) {
      msg = `${label} must be at least 2 letters`;
    }

    if (
      (label === "Current Location" || label === "Preferred Location") &&
      value.length < 3
    ) {
      msg = `${label} must be a proper city name`;
    }

    if (label === "Years of Experience") {
      msg = `Enter valid experience in Years and Months`;
    }

    showError(input, msg);
    return false;
  }

  if (
    label === "Current Salary (Annually)" ||
    label === "Expected Salary (Annually)"
  ) {
    const digitsOnly = value.replace(/,/g, "");
    if (digitsOnly.length > 7) {
      showError(input, `${label} is Invalid`);
      return false;
    }
    if (!/^\d+$/.test(digitsOnly)) {
      showError(input, `${label} is Invalid`);
      return false;
    }
    if (/^0+$/.test(digitsOnly)) {
      showError(input, `${label} cannot be 0`);
      return false;
    }
    if (parseInt(digitsOnly) < 50000) {
      showError(input, `${label} must be at least 50,000`);
      return false;
    }
  }

  return true;
};

function autoMask(input) {
  const label = input.previousElementSibling.innerText.trim();
  let val = input.value.trim();

  if (
    label === "Contact Number" ||
    label === "Manager's Number" ||
    label === "Friend Number"
  ) {
    input.value = val.replace(/\D/g, "").slice(0, 10);
  }

  if (
    label === "Current Salary (Annually)" ||
    label === "Expected Salary (Annually)"
  ) {
    let digits = val.replace(/\D/g, "");
    if (digits.length > 7) digits = digits.slice(0, 7);

    let lastThree = digits.slice(-3);
    let otherNumbers = digits.slice(0, -3);
    if (otherNumbers !== "") {
      lastThree = "," + lastThree;
      input.value =
        otherNumbers.replace(/\B(?=(\d{2})+(?!\d))/g, ",") + lastThree;
    } else {
      input.value = lastThree;
    }
  }

  if (label === "Years of Experience") {
    let start = input.selectionStart; 
    let end = input.selectionEnd;

    let digits = val.replace(/\D/g, "");
    let years = "";
    let months = "";

    if (digits.length > 0) years = digits.slice(0, 2);
    if (digits.length > 2) months = digits.slice(2, 4);

    if (months !== "" && parseInt(months) > 12) {
      let extraYears = Math.floor(parseInt(months) / 12);
      years = String(parseInt(years || "0") + extraYears);
      months = String(parseInt(months) % 12);
    }

    if (years !== "" && parseInt(years) > 50) {
      years = "";
      months = "";
    }

    input.value = `${years || "__"} Years ${months || "__"} Months`;

    setTimeout(() => {
      try { input.setSelectionRange(start, end); } catch (e) {}
    });
  }
}

function showError(input, message) {
  input.classList.add("border-red-500");
  removeError(input);

  let error = document.createElement("div");
  error.className = "error-msg text-red-500 text-sm mt-2 font-medium";
  error.innerText = message;
  input.insertAdjacentElement("afterend", error);
}

function removeError(input) {
  input.classList.remove("border-red-500");
  const next = input.nextElementSibling;
  if (next && next.classList.contains("error-msg")) {
    next.remove();
  }
}

document.querySelectorAll("#applicant-profile .applicantdetails input[type='text']").forEach(input => {
  input.addEventListener("input", () => {
    autoMask(input);
    validateField(input);
  });
  input.addEventListener("blur", () => validateField(input));
  input.addEventListener("change", () => validateField(input));
});
});
