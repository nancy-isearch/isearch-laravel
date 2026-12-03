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

  function upgradeServiceMultiselect(form) {
    const sel = form ? form.querySelector('select[name="service"], select#service') : null;
    if (!sel || sel.dataset.msUpgraded) return;
    sel.dataset.msUpgraded = "1";

    if (!document.getElementById("iss-ms-style")) {
      const st = document.createElement("style");
      st.id = "iss-ms-style";
      st.textContent = [
        ".iss-ms{position:relative;width:100%;font-family:inherit;}",
        ".iss-ms__btn{display:flex;align-items:center;justify-content:space-between;gap:8px;width:100%;min-height:42px;padding:6px 12px;border:1px solid #cbd5e1;border-radius:10px;background:#fff;cursor:pointer;text-align:left;transition:border-color .16s,box-shadow .16s;}",
        ".iss-ms.is-open .iss-ms__btn{border-color:#60a5fa;box-shadow:0 0 0 3px rgba(96,165,250,.22);}",
        ".iss-ms__chips{display:flex;align-items:center;flex-wrap:wrap;gap:5px;flex:1;min-width:0;}",
        ".iss-ms__ph{color:#64748b;font-size:14px;}",
        ".iss-ms__chip{display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:999px;background:#eef4ff;border:1px solid #bfdbfe;color:#1e3a8a;font-size:11.5px;font-weight:500;line-height:1.35;max-width:165px;}",
        ".iss-ms__chip-lbl{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}",
        ".iss-ms__chip-rm{border:none;background:transparent;color:#475569;font-size:13px;line-height:1;padding:0 1px;cursor:pointer;}",
        ".iss-ms__chip-rm:hover{color:#dc2626;}",
        ".iss-ms__chip--more{background:#074fae;border-color:#074fae;color:#fff;font-weight:700;}",
        ".iss-ms__ctrl{display:inline-flex;align-items:center;gap:6px;flex-shrink:0;color:#64748b;}",
        ".iss-ms__clr{display:none;align-items:center;justify-content:center;width:20px;height:20px;border:none;border-radius:50%;background:transparent;color:#64748b;cursor:pointer;padding:0;}",
        ".iss-ms__clr.is-visible{display:inline-flex;}",
        ".iss-ms__clr:hover{background:#fee2e2;color:#dc2626;}",
        ".iss-ms__chev{transition:transform .18s;}",
        ".iss-ms.is-open .iss-ms__chev{transform:rotate(180deg);}",
        ".iss-ms__menu{position:absolute;top:calc(100% + 5px);left:0;right:0;z-index:9999;background:#fff;border:1px solid #cbd5e1;border-radius:12px;box-shadow:0 16px 36px rgba(15,23,42,.16);overflow:hidden;display:none;}",
        ".iss-ms.is-open .iss-ms__menu{display:block;}",
        ".iss-ms__swrap{padding:8px 10px;border-bottom:1px solid #e2e8f0;position:relative;background:#fff;}",
        ".iss-ms__sicon{position:absolute;left:20px;top:50%;transform:translateY(-50%);color:#94a3b8;pointer-events:none;}",
        ".iss-ms__search{width:100%;height:34px;padding:0 10px 0 30px;border:1px solid #cbd5e1;border-radius:8px;font-size:13px;color:#0f172a;outline:none;}",
        ".iss-ms__search:focus{border-color:#60a5fa;box-shadow:0 0 0 2px rgba(96,165,250,.18);}",
        ".iss-ms__list{max-height:200px;overflow-y:auto;padding:4px 0 8px;}",
        ".iss-ms__opt{display:flex;align-items:center;gap:10px;padding:8px 14px;font-size:13.5px;color:#1e293b;cursor:pointer;margin:0;user-select:none;}",
        ".iss-ms__opt:hover{background:#f1f5fd;}",
        ".iss-ms__opt.is-selected{background:#eef4ff;color:#1e40af;font-weight:500;}",
        ".iss-ms__opt input[type=checkbox]{width:15px;height:15px;accent-color:#074fae;flex-shrink:0;cursor:pointer;}"
      ].join("");
      document.head.appendChild(st);
    }

    let placeholder = "Choose Services*";
    const options = [];
    Array.from(sel.options).forEach((opt) => {
      if (!opt.value) {
        if (opt.text.trim()) placeholder = opt.text.trim();
      } else {
        options.push({ value: opt.text.trim() || opt.value, label: opt.text.trim() });
      }
    });

    const wrap = document.createElement("div");
    wrap.className = "iss-ms";
    const hidden = document.createElement("input");
    hidden.type = "hidden";
    hidden.name = sel.getAttribute("name") || "service";
    hidden.value = "";
    sel.removeAttribute("name");
    sel.removeAttribute("required");
    sel.style.display = "none";

    wrap.innerHTML =
      '<div class="iss-ms__btn" tabindex="0" role="button" aria-haspopup="listbox" aria-expanded="false">' +
        '<div class="iss-ms__chips"><span class="iss-ms__ph"></span></div>' +
        '<span class="iss-ms__ctrl">' +
          '<button type="button" class="iss-ms__clr" aria-label="Clear"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg></button>' +
          '<svg class="iss-ms__chev" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>' +
        '</span>' +
      '</div>' +
      '<div class="iss-ms__menu" role="listbox" aria-multiselectable="true">' +
        '<div class="iss-ms__swrap">' +
          '<svg class="iss-ms__sicon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>' +
          '<input type="text" class="iss-ms__search" placeholder="Search services..." autocomplete="off" />' +
        '</div>' +
        '<div class="iss-ms__list"></div>' +
      '</div>';

    wrap.insertBefore(hidden, wrap.firstChild);
    const listEl = wrap.querySelector(".iss-ms__list");
    options.forEach((o) => {
      const lbl = document.createElement("label");
      lbl.className = "iss-ms__opt";
      lbl.dataset.label = o.label.toLowerCase();
      const cb = document.createElement("input");
      cb.type = "checkbox";
      cb.value = o.value;
      const sp = document.createElement("span");
      sp.textContent = o.label;
      lbl.append(cb, sp);
      listEl.appendChild(lbl);
    });
    sel.parentNode.insertBefore(wrap, sel.nextSibling);

    const btn = wrap.querySelector(".iss-ms__btn");
    const chips = wrap.querySelector(".iss-ms__chips");
    const clr = wrap.querySelector(".iss-ms__clr");
    const search = wrap.querySelector(".iss-ms__search");
    const boxes = wrap.querySelectorAll("input[type='checkbox']");
    const opts = wrap.querySelectorAll(".iss-ms__opt");

    const sync = () => {
      const chosen = [];
      boxes.forEach((cb) => {
        cb.closest(".iss-ms__opt").classList.toggle("is-selected", cb.checked);
        if (cb.checked) chosen.push(cb);
      });
      hidden.value = chosen.map((cb) => cb.value).join(", ");
      clr.classList.toggle("is-visible", chosen.length > 0);
      chips.innerHTML = "";
      if (!chosen.length) {
        const ph = document.createElement("span");
        ph.className = "iss-ms__ph";
        ph.textContent = placeholder;
        chips.appendChild(ph);
        return;
      }
      chosen.slice(0, 2).forEach((cb) => {
        const chip = document.createElement("span");
        chip.className = "iss-ms__chip";
        const t = document.createElement("span");
        t.className = "iss-ms__chip-lbl";
        t.textContent = cb.value;
        const rm = document.createElement("button");
        rm.type = "button";
        rm.className = "iss-ms__chip-rm";
        rm.innerHTML = "&times;";
        rm.addEventListener("click", (e) => { e.stopPropagation(); cb.checked = false; sync(); });
        chip.append(t, rm);
        chips.appendChild(chip);
      });
      if (chosen.length > 2) {
        const more = document.createElement("span");
        more.className = "iss-ms__chip iss-ms__chip--more";
        more.textContent = "+" + (chosen.length - 2) + " more";
        chips.appendChild(more);
      }
    };
    sync();

    btn.addEventListener("click", (e) => {
      if (e.target.closest(".iss-ms__chip-rm") || e.target.closest(".iss-ms__clr")) return;
      e.stopPropagation();
      const open = wrap.classList.toggle("is-open");
      btn.setAttribute("aria-expanded", open ? "true" : "false");
      if (open) setTimeout(() => search.focus(), 20);
    });
    clr.addEventListener("click", (e) => { e.stopPropagation(); boxes.forEach((cb) => { cb.checked = false; }); sync(); });
    search.addEventListener("click", (e) => e.stopPropagation());
    search.addEventListener("input", () => {
      const q = (search.value || "").toLowerCase().trim();
      opts.forEach((o) => { o.style.display = (o.dataset.label || "").includes(q) ? "flex" : "none"; });
    });
    boxes.forEach((cb) => cb.addEventListener("change", sync));
    document.addEventListener("click", (e) => {
      if (!wrap.contains(e.target)) { wrap.classList.remove("is-open"); btn.setAttribute("aria-expanded", "false"); }
    });
    form.addEventListener("reset", () => { boxes.forEach((cb) => { cb.checked = false; }); sync(); });
  }

  /* ─── SUBMIT ─────────────────────────────────────────────── */
  function attachEvents() {
    const form = getForm();
    if (!form) return;
    upgradeServiceMultiselect(form);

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
