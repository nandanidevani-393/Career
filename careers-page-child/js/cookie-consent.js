window.onload = function () {
  const popup = document.getElementById("cookie-consent-popup");
  const modal = document.getElementById("cookie-settings-modal");
  const openBtn = document.getElementById("open-cookie-modal");
  const closeBtn = document.getElementById("close-settings-btn");

  function lockScroll() { document.body.classList.add("overflow-hidden"); }
  function unlockScroll() { document.body.classList.remove("overflow-hidden"); }

  // Cookie helpers
  function setCookie(name, value, days) {
    let expires = "";
    if (days) {
      const d = new Date();
      d.setTime(d.getTime() + (days * 24 * 60 * 60 * 1000));
      expires = "; expires=" + d.toUTCString();
    }
    document.cookie = name + "=" + encodeURIComponent(value) + expires + "; path=/";
  }
  function getCookie(name) {
    const value = "; " + document.cookie;
    const parts = value.split("; " + name + "=");
    if (parts.length === 2) return decodeURIComponent(parts.pop().split(";").shift());
    return null;
  }

  // Build prefs only with relevant keys
  function buildPreferences(custom = {}) {
    return {
      necessary: true,
      analytics: custom.analytics ?? false,
      marketing: custom.marketing ?? false,
      socialMedia: custom.socialMedia ?? false
    };
  }

  // Restore toggle states
  function applyPreferences(prefs) {
    document.getElementById("analytics-toggle").checked = !!prefs.analytics;
    document.getElementById("marketing-toggle").checked = !!prefs.marketing;
    document.getElementById("social-media-toggle").checked = !!prefs.socialMedia;
  }

  // Load saved preferences
  const savedConsent = getCookie("cookie-consent");
  const savedPrefs = getCookie("cookie-preferences");

  if (!savedConsent) {
    popup.classList.remove("hidden");
    lockScroll();
  } else {
    openBtn.classList.remove("hidden");
    if (savedPrefs) {
      try {
        applyPreferences(JSON.parse(savedPrefs));
      } catch { }
    }
  }

  // Accept All
  document.getElementById("accept-all-btn").onclick =
  document.getElementById("accept-all-modal-btn").onclick = () => {
    const prefs = buildPreferences({ analytics: true, marketing: true, socialMedia: true });
    setCookie("cookie-consent", "accepted", 365);
    setCookie("cookie-preferences", JSON.stringify(prefs), 365);
    applyPreferences(prefs);
    popup.classList.add("hidden");
    modal.classList.add("hidden");
    openBtn.classList.remove("hidden");
    unlockScroll();
  };

  // Reject All
  document.getElementById("decline-btn").onclick =
  document.getElementById("reject-all-btn").onclick = () => {
    const prefs = buildPreferences({ analytics: false, marketing: false, socialMedia: false });
    setCookie("cookie-consent", "declined", 365);
    setCookie("cookie-preferences", JSON.stringify(prefs), 365);
    applyPreferences(prefs);
    popup.classList.add("hidden");
    modal.classList.add("hidden");
    openBtn.classList.remove("hidden");
    unlockScroll();
  };

  // Save Preferences
  document.getElementById("save-preferences-btn").onclick = () => {
    const prefs = buildPreferences({
      analytics: document.getElementById("analytics-toggle").checked,
      marketing: document.getElementById("marketing-toggle").checked,
      socialMedia: document.getElementById("social-media-toggle").checked
    });
    setCookie("cookie-consent", "accepted", 365);
    setCookie("cookie-preferences", JSON.stringify(prefs), 365);
    applyPreferences(prefs);
    modal.classList.add("hidden");
    unlockScroll();
  };

  // Customize button
  document.getElementById("customize-btn").onclick = () => {
    popup.classList.add("hidden");
    modal.classList.remove("hidden");
    lockScroll();
  };

  // Close button
  closeBtn.onclick = () => { modal.classList.add("hidden"); unlockScroll(); };

  // Floating button opens modal
  openBtn.onclick = () => { modal.classList.remove("hidden"); lockScroll(); };
};
