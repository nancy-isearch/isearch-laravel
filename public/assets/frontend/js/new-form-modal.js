(function () {
  "use strict";

  /*
   * Site-wide contact popup (contact-modal.blade.php).
   * Posts to the same generic /enquiry endpoint as every other form. All
   * element lookups are scoped to the popup, because page sections can have
   * inputs with the same ids (name, mobile, email ...).
   */

  const SUBMIT_BTN_HTML = `
                  <div class="btn-spinner"></div>
                  <span class="submit-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                      <line x1="22" y1="2" x2="11" y2="13" />
                      <polygon points="22 2 15 22 11 13 2 9 22 2" />
                    </svg>
                  </span>
                  Send Message`;

  const spamKeywords = ["porn", "casino", "sex", "xxx", "crypto", "loan", "bet", "free offer"];
  const blockedDomains = ["mailinator.com", "tempmail.com", "yopmail.com"];

  let phoneIti = null;

  function getOverlay() {
    return document.getElementById("issPopupOverlay");
  }

  function getForm() {
    return document.querySelector("#issPopupOverlay form");
  }

  function field(id) {
    const form = getForm();
    return form ? form.querySelector("#" + id) : null;
  }

  /* ─── OPEN / CLOSE ───────────────────────────────────────── */
  function openPopup() {
    requestAnimationFrame(() => {
      const overlay = getOverlay();
      if (!overlay) return;
      overlay.classList.add("active");
      document.body.style.overflow = "hidden";

      const phoneInput = field("mobile");
      if (phoneInput) initPhoneInput(phoneInput);

      // Render reCAPTCHA if the api script is on the page
      if (window.grecaptcha && typeof window.grecaptcha.render === "function") {
        const rcDiv = overlay.querySelector(".g-recaptcha");
        if (rcDiv && !rcDiv.querySelector("iframe")) {
          try {
            grecaptcha.render(rcDiv);
          } catch (e) {}
        }
      }
    });
  }

  function closePopup() {
    const overlay = getOverlay();
    if (!overlay) return;
    overlay.classList.remove("active");
    document.body.style.overflow = "";
    clearErrors();
  }

  /* ─── PHONE LIBRARY (loaded once, initialised once) ──────── */
  function initPhoneInput(el) {
    if (phoneIti || el.dataset.itiLoading) return;

    const init = () => {
      phoneIti = window.intlTelInput(el, {
        separateDialCode: true,
        initialCountry: "in",
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
      });
    };

    if (window.intlTelInput) {
      init();
      return;
    }

    el.dataset.itiLoading = "1";
    const link = document.createElement("link");
    link.rel = "stylesheet";
    link.href = "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css";
    document.head.appendChild(link);

    const script = document.createElement("script");
    script.src = "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js";
    script.onload = init;
    document.body.appendChild(script);
  }

  /* ─── VALIDATION HELPERS ─────────────────────────────────── */
  function showError(fieldId, errId, message) {
    const f = field(fieldId);
    const e = document.getElementById(errId);
    if (f) f.classList.add("input-error");
    if (e) {
      if (message) e.textContent = message;
      e.style.display = "block";
    }
  }

  function clearError(fieldId, errId) {
    const f = field(fieldId);
    const e = document.getElementById(errId);
    if (f) f.classList.remove("input-error");
    if (e) e.style.display = "none";
  }

  function clearErrors() {
    [
      ["name", "err_name"],
      ["mobile", "err_mobile"],
      ["email", "err_email"],
      ["requirement", "err_requirement"],
    ].forEach(([f, e]) => clearError(f, e));
  }

  function validate() {
    let valid = true;
    clearErrors();

    const name = field("name").value.trim();
    const mobile = field("mobile").value.replace(/[\s\-\(\)\+]/g, "");
    const email = field("email").value.trim().toLowerCase();
    const url = field("url") ? field("url").value.trim() : "";
    const req = field("requirement").value.trim();

    if (!name || name.length < 2) {
      showError("name", "err_name");
      valid = false;
    }
    if (!mobile || !/^\d{7,15}$/.test(mobile)) {
      showError("mobile", "err_mobile");
      valid = false;
    }
    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) || blockedDomains.includes(email.split("@")[1])) {
      showError("email", "err_email");
      valid = false;
    }
    if (url && !/^(https?:\/\/)?([a-zA-Z0-9\-]+\.)+[a-zA-Z]{2,}/.test(url)) {
      showToast("Please enter a valid website URL.", "error");
      valid = false;
    }
    if (!req || req.length < 10) {
      showError("requirement", "err_requirement");
      valid = false;
    }

    // Whole words only (like the server check): "bet" must not catch "better", nor "sex" "Essex"
    const text = [name, email, req, url].join(" ").toLowerCase();
    return { valid, spam: spamKeywords.some((k) => new RegExp("(^|[^a-z0-9])" + k + "($|[^a-z0-9])").test(text)) };
  }

  /* ─── TOAST ──────────────────────────────────────────────── */
  function showToast(msg, type = "error") {
    let toast = document.getElementById("issToast");
    if (!toast) {
      toast = document.createElement("div");
      toast.id = "issToast";
      toast.className = "iss-toast";
      document.body.appendChild(toast);
    }
    toast.className = `iss-toast toast-${type}`;
    toast.innerHTML = `
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none"
          viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
          stroke-linecap="round" stroke-linejoin="round">
          ${type === "success" ? '<path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>' : '<circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/>'}
        </svg>
        <span></span>`;
    toast.querySelector("span").textContent = msg;
    requestAnimationFrame(() => toast.classList.add("show"));
    setTimeout(() => toast.classList.remove("show"), 3500);
  }

  function firstServerError(body) {
    if (body && body.errors && typeof body.errors === "object") {
      const first = body.errors[Object.keys(body.errors)[0]];
      if (first) return Array.isArray(first) ? first[0] : String(first);
    }
    return (body && body.message) || "Failed to submit enquiry. Please try again.";
  }

  /* ─── SUBMIT ─────────────────────────────────────────────── */
  function attachEvents() {
    const form = getForm();
    if (!form) return;

    form.addEventListener("submit", function (e) {
      e.preventDefault();

      const { valid, spam } = validate();
      if (spam) return; // silently drop obvious spam

      // reCAPTCHA is only enforced when its api script is loaded on the page
      if (valid && window.grecaptcha && typeof grecaptcha.getResponse === "function") {
        const rcDiv = form.querySelector(".g-recaptcha iframe");
        if (rcDiv && !grecaptcha.getResponse()) {
          showToast("Please verify that you are not a robot.", "error");
          return;
        }
      }
      if (!valid) return;

      const btn = form.querySelector("#submit");
      if (btn) {
        btn.disabled = true;
        btn.innerText = "Submitting...";
      }

      const formData = new FormData(form);
      // Generic lead tracking (same convention as enquiry-form.js)
      formData.set("source_form", form.getAttribute("data-enquiry-form") || "Site-wide Contact Popup");
      formData.set("source_url", window.location.href);
      if (phoneIti) {
        formData.set("dial_code", "+" + phoneIti.getSelectedCountryData().dialCode);
      }

      fetch(form.getAttribute("action") || "/enquiry", {
        method: "POST",
        headers: {
          Accept: "application/json",
          "X-Requested-With": "XMLHttpRequest",
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.getAttribute("content"),
        },
        body: formData,
      })
        .then((response) =>
          response
            .json()
            .catch(() => ({}))
            .then((body) => ({ ok: response.ok, body }))
        )
        .then(({ ok, body }) => {
          if (ok && body.success !== false) {
            showToast("Enquiry submitted successfully!", "success");
            form.reset();
            if (window.grecaptcha && typeof grecaptcha.reset === "function") {
              try { grecaptcha.reset(); } catch (err) {}
            }
            setTimeout(closePopup, 1500);
          } else {
            showToast(firstServerError(body), "error");
          }
        })
        .catch((error) => {
          console.error(error);
          showToast("An error occurred. Please try again later.", "error");
        })
        .finally(() => {
          if (btn) {
            btn.disabled = false;
            btn.innerHTML = SUBMIT_BTN_HTML;
          }
        });
    });

    // Real-time validation
    ["name", "mobile", "email", "requirement"].forEach((id) => {
      const el = field(id);
      if (!el) return;
      el.addEventListener("blur", function () {
        if (this.value.trim() === "") showError(id, "err_" + id);
        else clearError(id, "err_" + id);
      });
    });

    document.getElementById("issCloseBtn")?.addEventListener("click", function (e) {
      e.preventDefault();
      closePopup();
    });
  }

  /* ─── WIRE TRIGGER BUTTONS ───────────────────────────────── */
  document.addEventListener("DOMContentLoaded", function () {
    attachEvents();

    document.querySelectorAll(".openPopupBtn").forEach((triggerBtn) => {
      triggerBtn.addEventListener("click", function (e) {
        e.preventDefault();
        openPopup();
      });
    });
    // Also expose globally so any button/link can call ISS.openPopup()
    window.ISS = { openPopup, closePopup };
  });
})();
