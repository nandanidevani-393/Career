/* global Inputmask, Dropzone */

/**
 * ==========================================================
 * WPForms Custom Enhancements & Validations
 * ==========================================================
 * This script extends WPForms functionality with:
 *
 * 1. **Name Field**
 *    - Only allows alphabets and spaces.
 *    - Shows inline error message if invalid.
 *
 * 2. **Email Field**
 *    - Blocks mathematical operators (+, -, *, /, etc.) while typing.
 *    - Validates proper email format on blur.
 *
 * 3. **LinkedIn URL Field**
 *    - Ensures the entered URL contains `linkedin.com`.
 *    - Shows inline error if invalid.
 *
 * 4. **Experience Field**
 *    - Input masked to format as `__ Years __ Months`.
 *    - Validates against `02 Years 09 Months` format.
 *    - Normalizes months ≥ 12 into years.
 *
 * 5. **File Uploads**
 *    - Restricts uploads to **1 file only**.
 *    - Custom error message + alert when exceeding limit.
 *    - Custom drag-drop UI (icon + text replaced).
 *    - Adds error classes on invalid uploads.
 *
 * 6. **Salary Fields**
 *    - Formats numbers in **Indian style with commas**.
 *    - Minimum salary validation (₹50,000).
 *
 * 7. **Contact Numbers (Applicant / Manager / Friend)**
 *    - Only Indian 10-digit numbers (starting 6–9).
 *    - Shows inline error if invalid.
 *
 * 8. **Reference Names (Manager/Friend)**
 *    - Only alphabets and spaces allowed.
 *
 * 9. **Notice Period**
 *    - Text input is shown/hidden based on radio button ("Yes"/"No").
 *    - Required only if "Yes" is selected.
 *
 * 10. **Submit Button Handling**
 *     - Hides WPForms default "submit disabled" text.
 *     - Optional toast notifications when submission is in progress.
 *
 * 11. **UI Enhancements**
 *     - Custom error icons (❗) for validation messages.
 *     - Moves/aligns notice period group fields.
 *     - Removes default WPForms CSS if needed.
 *
 * Dependencies:
 *    - WPForms (WordPress plugin).
 *    - Dropzone.js for file uploads.
 *    - Inputmask.js for experience field masking.
 *
 * Default Behavior:
 *    - All fields validate in real-time + on submit.
 *    - Enhances WPForms without breaking default form flow.
 */

document.addEventListener("DOMContentLoaded", function() {
	const form = document.querySelector("form.wpforms-form");

	// Select all inputs with Name placeholder
	const nameInputs = document.querySelectorAll('input[placeholder*="Name"]');

	nameInputs.forEach((nameInput) => {
		const nameField = nameInput.closest(".wpforms-field");

		// Custom error message
		let errorMsgName = nameField.querySelector(".custom-name-error");
		if (!errorMsgName) {
			errorMsgName = document.createElement("div");
			errorMsgName.className = "wpforms-error custom-name-error";
			errorMsgName.setAttribute("role", "alert");
			errorMsgName.style.color = "rgba(248, 113, 113, 1)";
			errorMsgName.style.fontSize = "14px";
			errorMsgName.style.display = "none";
			errorMsgName.style.paddingLeft = "17px";
			errorMsgName.textContent = "Name must be at least 2 characters long";
			nameInput.insertAdjacentElement("afterend", errorMsgName);
		}

		// Validation function
		function validateName() {
			const value = nameInput.value.trim();

			if (value === "") {
				errorMsgName.style.display = "none";
				nameField.classList.remove("wpforms-custom-error");
				return true;
			}

			// Check letters + spaces only and minimum 2 letters
			if (!/^[A-Za-z\s]+$/.test(value) || value.replace(/\s/g, "").length < 2) {
				errorMsgName.style.display = "block";
				nameField.classList.add("wpforms-custom-error");
				return false;
			} else {
				errorMsgName.style.display = "none";
				nameField.classList.remove("wpforms-custom-error");
				return true;
			}
		}

		// Prevent typing invalid chars + validate on input
		nameInput.addEventListener("input", function() {
			this.value = this.value.replace(/[^a-zA-Z\s]/g, "");
			validateName(); // validate while typing
		});

		// Validate on form submit
		const form = nameField.closest("form");
		form.addEventListener("submit", function(e) {
			if (!validateName()) {
				e.preventDefault();
				nameInput.focus();
			}
		});
	});

	// --- Email Field: Validate email format ---
	// const emailInput = document.querySelector('input[type="email"]');

	// if (emailInput) {
	// 	// Create error message element
	// 	const errorMsg = document.createElement("div");
	// 	errorMsg.className = "wpforms-error"; 
	// 	errorMsg.style.marginTop = "5px";
	// 	errorMsg.style.paddingLeft = "17px";
	// 	errorMsg.style.display = "none"; 
	// 	emailInput.parentNode.appendChild(errorMsg);

	// 	// Helper function for showing error
	// 	function showError(message) {
	// 		errorMsg.innerText = message;
	// 		errorMsg.style.display = "block";
	// 		errorMsg.classList.add("custom-email-error");
	// 	}

	// 	// Helper function for hiding error
	// 	function hideError() {
	// 		errorMsg.style.display = "none";
	// 		errorMsg.classList.remove("custom-email-error");
	// 	}

	// 	// Validate email live on input
	// 	emailInput.addEventListener("input", function() {
	// 		const valueLower = this.value.toLowerCase();

	// 		// Prevent mathematical signs
	// 		this.value = this.value.replace(/[+\-*/=%^]/g, "");

	// 		// 1. Blank field → hide error
	// 		if (valueLower.trim() === "") {
	// 			hideError();
	// 			return;
	// 		}

	// 		// 2. Email format check
	// 		const emailPattern = /^[a-zA-Z0-9._]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
	// 		if (!emailPattern.test(valueLower)) {
	// 			showError("Please enter a valid email address.");
	// 			return;
	// 		}

	// 		// 3. Special Gmail spelling check
	// 		const commonMistakes = [
	// 			"@gmial.com",
	// 			"@gamil.com",
	// 			"@gmai.com",
	// 			"@gmaill.com",
	// 		];

	// 		if (commonMistakes.some((mistake) => valueLower.endsWith(mistake))) {
	// 			showError("It looks like you misspelled 'gmail.com'.");
	// 			return;
	// 		}

	// 		// 4. If everything is fine
	// 		hideError();
	// 	});
	// }

	// Select all inputs with LinkedIn placeholder
	const linkedinInputs = document.querySelectorAll('input[placeholder*="linkedin.com"]');

	linkedinInputs.forEach((linkedinInput) => {
		const linkedinField = linkedinInput.closest(".wpforms-field");

		// Custom error message
		let errorMsgLinkedIn = linkedinField.querySelector(".custom-linkedin-error");
		if (!errorMsgLinkedIn) {
			errorMsgLinkedIn = document.createElement("div");
			errorMsgLinkedIn.className = "wpforms-error custom-linkedin-error";
			errorMsgLinkedIn.setAttribute("role", "alert");
			errorMsgLinkedIn.style.color = "rgba(248, 113, 113, 1)";
			errorMsgLinkedIn.style.fontSize = "14px";
			errorMsgLinkedIn.style.paddingLeft = "17px";
			errorMsgLinkedIn.style.display = "none";
			errorMsgLinkedIn.textContent = "URL must contain linkedin.com";
			linkedinInput.insertAdjacentElement("afterend", errorMsgLinkedIn);
		}

		// Validation function
		function validateLinkedIn() {
			const url = linkedinInput.value.trim();

			if (url === "") {
				errorMsgLinkedIn.style.display = "none";
				linkedinField.classList.remove("wpforms-custom-error");
				return true;
			}
			if (!url.includes("linkedin.com")) {
				errorMsgLinkedIn.style.display = "block";
				linkedinField.classList.add("wpforms-custom-error");
				return false;
			} else {
				errorMsgLinkedIn.style.display = "none";
				linkedinField.classList.remove("wpforms-custom-error");
				return true;
			}
		}

		// Validate live on input
		linkedinInput.addEventListener("input", validateLinkedIn);

		// Validate on form submit
		const form = linkedinField.closest("form");
		form.addEventListener("submit", function(e) {
			if (!validateLinkedIn()) {
				e.preventDefault();
				linkedinInput.focus();
			}
		});
	});

		// --- Experience Field Masking & Validation ---
	const experienceInput = document.querySelector(".experience-field input");

	if (experienceInput && typeof Inputmask !== "undefined") {
		const container = experienceInput.closest(".wpforms-field"); // parent container

		// Create error message element
		let expError = container.querySelector(".wpforms-error.custom-error");
		if (!expError) {
			expError = document.createElement("div");
			expError.className = "wpforms-error custom-error";
			expError.style.color = "rgba(248, 113, 113, 1)";
			expError.style.fontSize = "14px";
			expError.style.paddingLeft = "17px";
			expError.style.marginTop = "5px";
			expError.style.display = "none";
			container.appendChild(expError);
		}

		// Apply input mask
		const mask = new Inputmask({
			mask: "99 \\Y\\e\\a\\r\\s 99 \\M\\o\\n\\t\\h\\s",
			placeholder: "__ Years __ Months",
			showMaskOnHover: false,
			showMaskOnFocus: true,
		});
		mask.mask(experienceInput);

		function setInputValue(years, months) {
			experienceInput.value =
				`${String(years).padStart(2, "0")} Years ` +
				`${String(months).padStart(2, "0")} Months`;
		}

		function validateExperience() {
			let raw = experienceInput.value.trim();

			if (!raw) {
				expError.style.display = "none";
				container.classList.remove("wpforms-custom-error");
				return true;
			}

			let compact = raw.replace(/\s/g, "");
			let parts = compact.match(/^(\d{2})Years(\d{2})Months$/);

			expError.style.display = "none";
			container.classList.remove("wpforms-custom-error");

			if (parts) {
				let years = parseInt(parts[1], 10);
				let months = parseInt(parts[2], 10);

				if (isNaN(years)) years = 0;
				if (isNaN(months)) months = 0;

				// If years exceed 50, reset to 00 Years 00 Months
				if (years > 50) {
					setInputValue(0, 0);
					expError.textContent =
						"Maximum experience allowed is 50 Years 00 Months";
					expError.style.display = "block";
					container.classList.add("wpforms-custom-error");
					return false;
				}

				// If years = 50, months must be 00
				if (years === 50 && months !== 0) {
					setInputValue(50, 0);
					expError.textContent = "For 50 Years, months must be 00";
					expError.style.display = "block";
					container.classList.add("wpforms-custom-error");
					return false;
				}

				// Normalize months if >= 12 and years < 50
				if (months >= 12 && years < 50) {
					years += Math.floor(months / 12);
					months = months % 12;

					if (years > 50) {
						setInputValue(0, 0);
						expError.textContent =
							"Maximum experience allowed is 50 Years 00 Months";
						expError.style.display = "block";
						container.classList.add("wpforms-custom-error");
						return false;
					}
				}

				// Don't allow 00 Years 00 Months
				if (years === 0 && months === 0) {
					expError.textContent = "Experience cannot be 00 Years 00 Months";
					expError.style.display = "block";
					container.classList.add("wpforms-custom-error");
					return false;
				}

				// Everything okay
				setInputValue(years, months);
				return true;
			} else {
				expError.textContent = "Please enter in format __ Years __ Months";
				expError.style.display = "block";
				container.classList.add("wpforms-custom-error");
				return false;
			}
		}

		experienceInput.addEventListener("input", function() {
			validateExperience();
		});

		experienceInput.addEventListener("blur", function() {
			validateExperience();
		});

		experienceInput.addEventListener("change", function() {
			validateExperience();
		});

		// Validate on form submit
		const form = container.closest("form");
		if (form) {
			form.addEventListener("submit", function(e) {
				if (!validateExperience()) {
					e.preventDefault();
					experienceInput.focus();
				}
			});
		}

		// Validate on page load
		window.addEventListener("DOMContentLoaded", function() {
			if (experienceInput.value.trim()) {
				validateExperience();
			}
		});
	}


	// --- Salary Field: Indian number format with commas and max 7 digits ---
	const salaryInputs = document.querySelectorAll(".salary-field input");

	salaryInputs.forEach(function(input) {
		// Create error message element
		const salaryError = document.createElement("div");
		salaryError.className = "wpforms-error";
		salaryError.style.color = "rgba(248, 113, 113, 1)";
		salaryError.style.fontSize = "14px";
		salaryError.style.paddingLeft = "17px";
		salaryError.style.marginTop = "5px";
		salaryError.style.display = "none";

		input.parentNode.appendChild(salaryError);

		// Helper function to format salary with Indian commas
		function formatSalary(el) {
			let rawValue = el.value.replace(/\D/g, "");

			if (rawValue.length > 7) {
				rawValue = rawValue.substring(0, 7);
			}

			if (rawValue) {
				el.value = parseInt(rawValue, 10).toLocaleString("en-IN");
			} else {
				el.value = "";
			}
		}

		// Helper function to validate salary live
		function validateSalary() {
			let val = parseInt(input.value.replace(/,/g, ""), 10);
			if (!isNaN(val) && val < 50000) {
				salaryError.textContent = "Minimum salary is 50,000";
				salaryError.style.display = "block";
				return false;
			} else {
				salaryError.style.display = "none";
				return true;
			}
		}

		// Allow only numbers while typing + live validation
		input.addEventListener("input", function() {
			let rawValue = this.value.replace(/\D/g, "");
			if (rawValue.length > 7) {
				rawValue = rawValue.substring(0, 7);
			}

			if (rawValue) {
				this.value = parseInt(rawValue, 10).toLocaleString("en-IN");
			} else {
				this.value = "";
			}

			validateSalary(); // Live validation
		});

		// Handle paste events and live validation
		input.addEventListener("paste", function(e) {
			e.preventDefault();
			let pasteData = (e.clipboardData || window.clipboardData).getData("text");
			let clean = pasteData.replace(/\D/g, "").substring(0, 7);
			if (clean) {
				this.value = parseInt(clean, 10).toLocaleString("en-IN");
			} else {
				this.value = "";
			}
			validateSalary(); // Live validation
		});

		// On blur and change, just format the value (no separate error handling)
		["blur", "change"].forEach((evt) => {
			input.addEventListener(evt, function() {
				formatSalary(this);
			});
		});

		// Remove old blur validation, live validation handles min salary

		// Catch prefilled/autofilled values on page load
		window.addEventListener("DOMContentLoaded", function() {
			if (input.value) {
				formatSalary(input);
				validateSalary(); // Validate prefilled value
			}
		});
	});

	// ============================================
	// Contact Number: Indian 10-digit only (6-9xxx)
	// ============================================
	const contactField = document.querySelector(".only-numbers");
	if (contactField) {
		const contactInput = contactField.querySelector("input");

		// Create error element (if not already there)
		let contactError = contactField.querySelector(".wpforms-error.custom-error");
		if (!contactError) {
			contactError = document.createElement("div");
			contactError.className = "wpforms-error custom-error";
			contactError.style.color = "rgba(248, 113, 113, 1)";
			contactError.style.fontSize = "14px";
			contactError.style.paddingLeft = "17px";
			contactError.style.marginTop = "5px";
			contactError.style.display = "none";
			contactField.appendChild(contactError);
		}

		const pattern = /^[6-9]\d{9}$/;

		// Validate function (can be called on input, blur, submit)
		function validateContact() {
			const val = contactInput.value.trim();
			if (val && !pattern.test(val)) {
				contactError.textContent = "Please enter a valid Number.";
				contactError.style.display = "block";
				contactField.classList.add("wpforms-custom-error");
				return false;
			} else {
				contactError.style.display = "none";
				contactField.classList.remove("wpforms-custom-error");
				return true;
			}
		}

		// Sanitize input: only digits, max 10 chars
		contactInput.addEventListener("input", function() {
			this.value = this.value.replace(/\D/g, "").slice(0, 10);
			validateContact(); // Live validation
		});

		// Optional: format/cleanup on blur
		contactInput.addEventListener("blur", function() {
			this.value = this.value.trim();
			validateContact(); // Ensure valid on blur
		});

		// Validate again on form submit
		const form = contactField.closest("form");
		if (form) {
			form.addEventListener("submit", function(e) {
				if (!validateContact()) {
					e.preventDefault();
					contactInput.focus();
				}
			});
		}

		// Prefilled/autofilled values
		if (contactInput.value) {
			validateContact();
		}
	}

	// --- Manager's Number & Friend's Number: Indian format only ---
	const referenceNumberInputs = document.querySelectorAll(
		'input[placeholder="Manager\'s Number"], input[placeholder="Friend\'s Number"]'
	);

	referenceNumberInputs.forEach(function(input) {
		const container = input.closest(".wpforms-field-phone"); // Find container
		const numError = document.createElement("div");
		numError.className = "wpforms-error custom-reference-error"; // common class added
		numError.style.color = "rgba(248, 113, 113, 1)";
		numError.style.fontSize = "14px";
		numError.style.paddingLeft = "17px";
		numError.style.display = "none";
		input.parentNode.appendChild(numError);

		let interacted = false; // Track if user has interacted with the input

		// Function to update margin by toggling class
		function updateErrorState() {
			if (numError.style.display === "block") {
				container.classList.add("error-active");
				numError.classList.add("custom-error-margin");
			} else {
				container.classList.remove("error-active");
				numError.classList.remove("custom-error-margin");
			}
		}

		// Allow only digits & limit to 10 + validate while typing
		input.addEventListener("input", function() {
			this.value = this.value.replace(/\D/g, "").slice(0, 10);
			interacted = true; // user has typed
			const pattern = /^[6-9]\d{9}$/;
			const value = this.value.trim();

			if (value !== "" && !pattern.test(value)) {
				numError.textContent = "Please Enter a valid Number.";
				numError.style.display = "block";
			} else {
				numError.style.display = "none";
			}
			updateErrorState();
		});
		// Validate on form submit
		const form = input.closest("form");
		if (form) {
			form.addEventListener("submit", function(e) {
				const pattern = /^[6-9]\d{9}$/;
				const value = input.value.trim();
				if (value !== "" && !pattern.test(value)) {
					e.preventDefault();
					interacted = true; // Force interaction on submit
					numError.textContent = "Please Enter a valid Number.";
					numError.style.display = "block";
					updateErrorState();
					input.focus();
				}
			});
		}
	});

	// --- Manager's Name & Friend's Name: Alphabets only with min 2 chars ---
	const referenceNameInputs = document.querySelectorAll(
		'input[placeholder="Manager\'s Name"], input[placeholder="Friend\'s Name"]'
	);

	referenceNameInputs.forEach(function(input) {
		const referenceField = input.closest(".wpforms-field");

		// Remove WPForms auto errors if any
		const existingDefaultError = referenceField.querySelector(
			".wpforms-error:not(.custom-reference-error)"
		);
		if (existingDefaultError) {
			existingDefaultError.remove();
		}

		// Create error message
		let errorMsgRef = referenceField.querySelector(".custom-reference-error");
		if (!errorMsgRef) {
			errorMsgRef = document.createElement("div");
			errorMsgRef.className = "wpforms-error custom-reference-error";
			errorMsgRef.setAttribute("role", "alert");
			errorMsgRef.style.color = "rgba(248, 113, 113, 1)";
			errorMsgRef.style.fontSize = "14px";
			errorMsgRef.style.paddingLeft = "17px";
			errorMsgRef.style.marginTop = "2px";
			errorMsgRef.style.marginBottom = "5px";
			errorMsgRef.style.display = "none";
			errorMsgRef.textContent = "Name must be at least 2 characters long";
			input.insertAdjacentElement("afterend", errorMsgRef);
		}

		// Validation function
		function validateReferenceName() {
			const value = input.value.trim();

			if (value === "") {
				errorMsgRef.style.display = "none";
				referenceField.classList.remove("wpforms-custom-error");
				return true;
			}

			if (!/^[A-Za-z\s]+$/.test(value) || value.replace(/\s/g, "").length < 2) {
				errorMsgRef.style.display = "block";
				referenceField.classList.add("wpforms-custom-error");
				return false;
			} else {
				errorMsgRef.style.display = "none";
				referenceField.classList.remove("wpforms-custom-error");
				return true;
			}
		}

		// Prevent invalid chars and live validate
		input.addEventListener("input", function() {
			this.value = this.value.replace(/[^a-zA-Z\s]/g, "");
			validateReferenceName(); // Live validation
		});

		// Optional: blur validation to trim spaces
		input.addEventListener("blur", function() {
			this.value = this.value.trim();
			validateReferenceName();
		});

		// Validate on form submit
		const form = referenceField.closest("form");
		form.addEventListener("submit", function(e) {
			if (!validateReferenceName()) {
				e.preventDefault();
				input.focus();
			}
		});

		// Prefilled/autofilled values
		if (input.value) {
			validateReferenceName();
		}
	});

	// --- Show/hide Notice Period input based on radio selection ---
	const noticeRadioWrapper = Array.from(
		document.querySelectorAll(".wpforms-field")
	).find((field) =>
		field.textContent
		.toLowerCase()
		.includes("are you currently serving your notice period")
	);

	const noticeRadios = noticeRadioWrapper ?
		noticeRadioWrapper.querySelectorAll('input[type="radio"]') : [];

	const noticeTextWrapper = Array.from(
		document.querySelectorAll(".wpforms-field")
	).find(
		(field) =>
		field.querySelector("label") &&
		field.querySelector("label").textContent.toLowerCase().trim() ===
		"notice period"
	);

	const noticeInput = noticeTextWrapper ?
		noticeTextWrapper.querySelector("input") :
		null;

	if (noticeTextWrapper && noticeRadios.length > 0) {
		// Hide on load
		noticeTextWrapper.style.display = "none";
		if (noticeInput) noticeInput.removeAttribute("required");

		const toggleNotice = () => {
			const checked = Array.from(noticeRadios).find((r) => r.checked);
			if (checked && checked.value.toLowerCase() === "yes") {
				noticeTextWrapper.style.display = "block";
				if (noticeInput) noticeInput.setAttribute("required", "true");
			} else {
				noticeTextWrapper.style.display = "none";
				if (noticeInput) {
					noticeInput.value = "";
					noticeInput.removeAttribute("required");
				}
			}
		};

		// Run once on page load
		toggleNotice();

		// Attach listeners
		noticeRadios.forEach((radio) => {
			radio.addEventListener("change", toggleNotice);
		});
	}

	// Disable WPForms default CSS if needed
	const wpformsModernCSS = document.getElementById("wpforms-modern-full-css");
	if (wpformsModernCSS) {
		wpformsModernCSS.remove();
	}

	// Upload field container dhundo
	const dzMessage = document.querySelector(".wpforms-container .dz-message");
	if (!dzMessage) return;

	// -------- Replace SVG --------
	const oldSvg = dzMessage.querySelector("svg");
	if (oldSvg) {
		oldSvg.outerHTML = `
      <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36" fill="none">
        <path d="M34.364 19.6362C33.93 19.6362 33.5138 19.8086 33.2069 20.1155C32.9 20.4224 32.7276 20.8386 32.7276 21.2726V28.1667C32.7263 29.3758 32.2454 30.5351 31.3904 31.3901C30.5354 32.2451 29.3762 32.726 28.167 32.7273H7.83335C6.62421 32.726 5.46496 32.2451 4.60996 31.3901C3.75497 30.5351 3.27406 29.3758 3.27276 28.1667V21.2726C3.27276 20.8386 3.10036 20.4224 2.79348 20.1155C2.48659 19.8086 2.07037 19.6362 1.63638 19.6362C1.20239 19.6362 0.786165 19.8086 0.479285 20.1155C0.172404 20.4224 0 20.8386 0 21.2726V28.1667C0.00216589 30.2435 0.828159 32.2347 2.29673 33.7033C3.7653 35.1719 5.75648 35.9979 7.83335 36H28.167C30.2439 35.9979 32.2351 35.1719 33.7036 33.7033C35.1722 32.2347 35.9982 30.2435 36.0004 28.1667V21.2726C36.0004 20.8386 35.828 20.4224 35.5211 20.1155C35.2142 19.8086 34.798 19.6362 34.364 19.6362Z" fill="#9E9E9E"/>
        <path d="M9.33765 12.6112L16.3626 5.58625V26.1817C16.3626 26.6157 16.535 27.0319 16.8419 27.3388C17.1488 27.6457 17.565 27.8181 17.999 27.8181C18.433 27.8181 18.8492 27.6457 19.1561 27.3388C19.463 27.0319 19.6354 26.6157 19.6354 26.1817V5.58625L26.6604 12.6112C26.969 12.9093 27.3823 13.0742 27.8114 13.0705C28.2404 13.0668 28.6509 12.8947 28.9543 12.5913C29.2577 12.2879 29.4298 11.8775 29.4335 11.4484C29.4372 11.0194 29.2723 10.606 28.9742 10.2974L19.1559 0.47911C18.8491 0.172336 18.4329 0 17.999 0C17.5651 0 17.149 0.172336 16.8421 0.47911L7.02381 10.2974C6.72573 10.606 6.56079 11.0194 6.56451 11.4484C6.56824 11.8775 6.74034 12.2879 7.04374 12.5913C7.34714 12.8947 7.75756 13.0668 8.18661 13.0705C8.61567 13.0742 9.02902 12.9093 9.33765 12.6112Z" fill="#9E9E9E"/>
      </svg>
    `;
	}

	// -------- Replace Title Text --------
	const modernTitle = dzMessage.querySelector(".modern-title");
	if (modernTitle) {
		modernTitle.innerHTML =
			"Click or drag a file here to upload.<br>Allowed File Types: pdf, jpeg, jpg, doc and docx. Maximum File Size: 5MB.";
	}

	// upload files js
	document
		.querySelectorAll('.wpforms-field-file-upload input[type="file"]')
		.forEach(function(input) {
			input.removeAttribute("multiple"); // remove "multiple" attribute
			input.addEventListener("change", function() {
				if (this.files.length > 1) {
					alert("Only one file can be uploaded.");
					this.value = ""; // reset file input
				}
			});
		});

	// upload error class js
	document
		.querySelectorAll(".wpforms-field-file-upload")
		.forEach(function(fieldContainer) {
			const inputField = fieldContainer.querySelector("input[type='text']");

			if (!inputField) return;

			// Observe changes in error state
			const observer = new MutationObserver(function(mutations) {
				mutations.forEach(function(mutation) {
					if (
						mutation.type === "attributes" &&
						mutation.attributeName === "aria-invalid"
					) {
						if (inputField.getAttribute("aria-invalid") === "true") {
							fieldContainer.classList.add("wpforms-custom-error");
						} else {
							fieldContainer.classList.remove("wpforms-custom-error");
						}
					}
				});
			});

			observer.observe(inputField, {
				attributes: true
			});
		});

	(function() {
		var container = document.getElementById("wpforms-254-field_1-container");
		if (!container) return;

		function applyIconState() {
			// only <em.wpforms-error> target karo, div error ignore
			var errs = container.querySelectorAll("em.wpforms-error");
			errs.forEach(function(e) {
				if (!e.classList.contains("has-icon")) {
					e.classList.add("has-icon");
				}
			});
		}

		// initial run
		applyIconState();

		// observe changes
		var obs = new MutationObserver(applyIconState);
		obs.observe(container, {
			childList: true,
			subtree: true,
			characterData: true,
		});

		var form =
			container.closest("form") || document.getElementById("wpforms-form-254");
		if (form) {
			form.addEventListener(
				"input",
				function() {
					setTimeout(applyIconState, 10);
				},
				true
			);
			form.addEventListener("submit", function() {
				setTimeout(applyIconState, 10);
			});
		}
	})();
});
// file upload field Override CSS
document.addEventListener("DOMContentLoaded", function() {
	// WPForms file upload Dropzones
	const dzElems = document.querySelectorAll(".wpforms-uploader");

	dzElems.forEach((dzElem) => {
		const dzInstance = Dropzone.forElement(dzElem);

		// Allow only 1 file
		dzInstance.options.maxFiles = 1;

		// Custom error text
		dzInstance.options.dictMaxFilesExceeded =
			"⚠️ Only one file can be uploaded.";

		// Trigger when user tries to upload more than 1 file
		dzInstance.on("maxfilesexceeded", function(file) {
			this.removeFile(file); // New file reject kar do (purana safe rahega)
			alert(
				"⚠️ Only one file is allowed. Please remove the current file before adding another."
			);
		});
	});
});

document.addEventListener("DOMContentLoaded", function() {
	const allFields = document.querySelectorAll(
		".wpforms-field input, .wpforms-field select, .wpforms-field textarea"
	);

	allFields.forEach(function(field) {
		field.addEventListener("input", function() {
			const errorEl = field.closest(".wpforms-field")?.querySelector("em.wpforms-error");
			if (errorEl && field.value.trim() !== "") {
				errorEl.style.display = "none";
			}
		});

		field.addEventListener("change", function() {
			const errorEl = field.closest(".wpforms-field")?.querySelector("em.wpforms-error");
			if (errorEl && field.value.trim() !== "") {
				errorEl.style.display = "none";
			}
		});

		if (field.type === "radio" || field.type === "checkbox") {
			field.addEventListener("click", function() {
				const errorEl = field.closest(".wpforms-field")?.querySelector("em.wpforms-error");
				if (errorEl) {
					errorEl.style.display = "none";
				}
			});
		}
	});

	// WPForms File Upload fix (Dropzone)
	if (typeof wpformsDropzone !== "undefined") {
		for (const key in wpformsDropzone) {
			if (wpformsDropzone.hasOwnProperty(key)) {
				const dz = wpformsDropzone[key];
				dz.on("addedfile", function() {
					const container = dz.element.closest(".wpforms-field");
					const errorEl = container?.querySelector("em.wpforms-error");
					if (errorEl) {
						errorEl.style.display = "none";
					}
				});
			}
		}
	}
});


// Custom error For all Field
// const getCustomMessageFromField = (fieldWrapper, inputEl) => {
// 	if (!fieldWrapper) return "";

// 	const descriptionEl = fieldWrapper.querySelector(
// 		".wpforms-field-description"
// 	);
// 	if (descriptionEl) {
// 		const descText = descriptionEl.textContent.trim();
// 		if (descText) return descText;
// 	}

// 	if (inputEl && inputEl.id) {
// 		const labelEl = document.querySelector('label[for="' + inputEl.id + '"]');
// 		if (labelEl) {
// 			let labelText = labelEl.textContent.trim().replace(/\*/g, "");
// 			return "Please enter " + labelText;
// 		}
// 	}

// 	return "This field is required.";
// };

// const applyErrorMessage = (errorEl, customMessage) => {
// 	if (errorEl.textContent.trim() !== customMessage) {
// 		errorEl.textContent = customMessage;
// 		errorEl.style.display = "block";
// 		errorEl.style.visibility = "visible";
// 	}
// };

// const findInputElement = (errorId) => {
// 	if (!errorId) return null;

// 	let inputEl = document.querySelector('[aria-describedby="' + errorId + '"]');
// 	if (!inputEl) {
// 		inputEl = document.querySelector('[aria-errormessage="' + errorId + '"]');
// 	}

// 	return inputEl;
// };

// const processErrorElement = (errorEl) => {
// 	const errorId = errorEl.getAttribute("id");
// 	if (!errorId) return;

// 	const inputEl = findInputElement(errorId);
// 	if (!inputEl) return;

// 	const fieldWrapper = inputEl.closest(".wpforms-field");
// 	const customMessage = getCustomMessageFromField(fieldWrapper, inputEl);

// 	applyErrorMessage(errorEl, customMessage);
// };

// function updateWpformsErrorMessages() {
// 	const errorElements = document.querySelectorAll("em.wpforms-error");
// 	errorElements.forEach(processErrorElement);
// }

// document.addEventListener("DOMContentLoaded", function() {
// 	updateWpformsErrorMessages();

// 	const formEl = document.querySelector(".wpforms-form");
// 	if (!formEl) return;

// 	let debounceTimer = null;
// 	const debouncedUpdate = () => {
// 		clearTimeout(debounceTimer);
// 		debounceTimer = setTimeout(updateWpformsErrorMessages, 50);
// 	};

// 	const observer = new MutationObserver(debouncedUpdate);

// 	observer.observe(formEl, {
// 		childList: true,
// 		subtree: true,
// 	});
// });


// document.addEventListener("DOMContentLoaded", function() {
//     const wrapper = document.getElementById("subscribe-wrapper");
//     const form = document.getElementById("wpforms-form-254");

//     function updateGap() {
//         const errorVisible = form.querySelector(".wpforms-error")?.style.display === "block";
//         if (errorVisible) {
//             wrapper.style.gap = "20px";
//         } else {
//             wrapper.style.gap = "10px";
//         }
//     }

//     // Initial check
//     updateGap();

//     // Observe form for error changes
//     const observer = new MutationObserver(updateGap);
//     observer.observe(form, { attributes: true, subtree: true, attributeFilter: ["style"] });
// });
