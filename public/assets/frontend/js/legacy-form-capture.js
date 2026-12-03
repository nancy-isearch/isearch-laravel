/**
 * Old static HTML site: copies every enquiry form submission into Laravel.
 *
 * The old pages (served by SiteController, which adds this script) still post
 * their forms to the old ASP.NET endpoints (isearchenquiry.aspx, contact.aspx
 * ...), so those leads never reached Admin > Enquiries. This script leaves that
 * submission untouched (the old flow keeps working) and sends a copy to the
 * generic /enquiry endpoint, with the page URL and a form label, so the lead is
 * also saved in the `enquiries` table.
 *
 * - Only enquiry-looking forms: any old .asp/.aspx endpoint or id="enquiryForm"
 *   (/enquiry/static and /enquiry/callback are saved by Laravel itself).
 *   Every filled field is copied (checkbox groups / multi-selects as one
 *   comma-separated value); for file uploads only the file name is copied, the
 *   file itself still goes to the old endpoint only.
 * - A service dropdown without a name attribute is given name="service" on
 *   submit, so the visitor's choice reaches the old endpoint and /enquiry/static too.
 * - A submit the page's own validation cancelled is not copied.
 * - navigator.sendBeacon delivers the copy even though the page navigates away.
 */
(function () {
    "use strict";

    var ENQUIRY_URL = (document.currentScript && document.currentScript.getAttribute("data-endpoint")) || "/enquiry";
    // Any old ASP/ASP.NET handler (isearchenquiry.aspx, enquiry/enquiry.aspx, contact.aspx ...)
    var LEGACY_ACTIONS = /\.aspx?(\?|#|$)/i;
    // Laravel endpoints that save the enquiry themselves - no copy needed
    var LARAVEL_ACTIONS = /\/enquiry\/(static|callback)(\?|#|$)/i;

    // old field name -> /enquiry field name
    var FIELD_MAP = {
        name: "name", full_name: "name", user_name: "name", "audit-full-name": "name",
        mobile: "mobile", phone: "mobile", "audit-phone": "mobile",
        email: "email", user_email: "email", "audit-email": "email",
        url: "url", website_url: "url", companyurl: "url",
        requirement: "requirement", message: "requirement", user_message: "requirement",
        service: "service", "growth-plan": "service",
        companyname: "company", company: "company", "audit-company": "company",
        city: "city", country: "country", budget: "budget", jobtitle: "job_title"
    };
    var SKIP_FIELDS = /^(captchacode|form_time|submit|submit_btn|csubmit|_token|g-recaptcha-response)$/i;

    function csrfToken() {
        var meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute("content") : "";
    }

    function isEnquiryForm(form) {
        if (!form) return false;
        var action = form.getAttribute("action") || "";
        if (LARAVEL_ACTIONS.test(action)) return false;
        return LEGACY_ACTIONS.test(action) || form.id === "enquiryForm";
    }

    // The old service dropdowns often have no name, so the choice was never sent anywhere
    function nameUnnamedService(form) {
        if (!form || !form.elements || form.elements.namedItem("service")) return;
        var select = form.querySelector("select:not([name])");
        if (select) select.name = "service";
    }

    function formLabel(form) {
        if (form.closest("#issPopupOverlay, .iss-overlay, .modal")) return "Old Site - Enquiry Popup";
        if (form.id === "contactForm" || /contact/i.test(form.getAttribute("action") || "")) return "Old Site - Contact Form";
        return "Old Site - Page Enquiry Form";
    }

    function buildCopy(form) {
        var out = new FormData();
        var seen = {};   // key -> the old field name it was taken from
        var values = {}; // key -> every filled value (checkbox groups, multi-selects)
        var order = [];

        Array.prototype.forEach.call(form.elements, function (el) {
            if (!el.name || el.disabled || SKIP_FIELDS.test(el.name)) return;
            if ((el.type === "checkbox" || el.type === "radio") && !el.checked) return;
            if (el.type === "submit" || el.type === "button" || el.type === "image" || el.type === "reset") return;

            var oldName = el.name.replace(/\[\]$/, "");
            var key = FIELD_MAP[oldName] || FIELD_MAP[oldName.toLowerCase()] || oldName;
            var picked;
            if (el.type === "file") {
                // The file itself only goes to the old endpoint; keep its name with the lead
                key = oldName + "_file";
                picked = Array.prototype.map.call(el.files || [], function (file) { return file.name; });
            } else if (el.tagName === "SELECT") {
                // The text the visitor saw, e.g. "Search Engine Optimization (SEO)" rather than "seo"
                picked = Array.prototype.filter.call(el.options, function (o) { return o.selected && (o.value !== "" || el.multiple); })
                    .map(function (o) { return (o.text || o.value).trim(); });
            } else {
                picked = [el.value];
            }
            picked = picked.map(function (v) { return String(v || "").trim(); }).filter(Boolean);
            if (!picked.length) return;

            // Two different old fields mapped to the same key (e.g. name + full_name): the first one wins
            if (seen[key] && seen[key] !== oldName) return;
            if (!seen[key]) {
                seen[key] = oldName;
                values[key] = [];
                order.push(key);
            }
            values[key] = values[key].concat(picked);
        });

        order.forEach(function (key) {
            out.append(key, values[key].join(", "));
        });

        // the old popup's service dropdown has no name attribute
        if (!seen.service) {
            var select = form.querySelector("select:not([name])");
            if (select && select.selectedIndex > 0) {
                out.append("service", select.options[select.selectedIndex].text.trim());
                seen.service = true;
            }
        }

        if (!seen.name || !seen.mobile || !seen.email) return null; // /enquiry needs all three

        out.append("source_form", formLabel(form));
        out.append("source_url", window.location.href);
        out.append("_token", csrfToken());
        return out;
    }

    function sendCopy(form) {
        if (!isEnquiryForm(form)) return;

        // one copy per submission, even if both the submit event and form.submit() fire
        var now = Date.now();
        if (form.__enquiryCopiedAt && now - form.__enquiryCopiedAt < 4000) return;

        var data = buildCopy(form);
        if (!data) return;
        form.__enquiryCopiedAt = now;

        try {
            if (navigator.sendBeacon && navigator.sendBeacon(ENQUIRY_URL, data)) return;
        } catch (e) { /* fall back to fetch */ }

        try {
            fetch(ENQUIRY_URL, {
                method: "POST",
                body: data,
                keepalive: true,
                credentials: "same-origin",
                headers: { "X-Requested-With": "XMLHttpRequest", Accept: "application/json" }
            }).catch(function () {});
        } catch (e) { /* never break the old form */ }
    }

    function rewriteLegacyAction(form) {
        if (!form) return false;
        var action = (form.getAttribute("action") || form.action || "").toString();
        if (/isearchenquiry\.aspx/i.test(action)) {
            form.setAttribute("action", "/enquiry/static");
            form.action = "/enquiry/static";
            return true;
        }
        if (/callback\.aspx/i.test(action)) {
            form.setAttribute("action", "/enquiry/callback");
            form.action = "/enquiry/callback";
            return true;
        }
        return false;
    }

    function injectMultiselectCss() {
        if (document.getElementById("iss-ms-style")) return;
        var st = document.createElement("style");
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

    function upgradePopupSelects() {
        var scope = document.querySelectorAll("#issPopupOverlay select[name='service'], #issPopupOverlay select#service");
        scope.forEach(function (sel) {
            if (sel.dataset.msUpgraded) return;
            sel.dataset.msUpgraded = "1";
            injectMultiselectCss();

            var placeholder = "Choose Services*";
            var options = [];
            Array.prototype.forEach.call(sel.options, function (opt) {
                if (!opt.value) {
                    if (opt.text.trim()) placeholder = opt.text.trim();
                } else {
                    options.push({ value: opt.text.trim() || opt.value, label: opt.text.trim() });
                }
            });

            var wrap = document.createElement("div");
            wrap.className = "iss-ms";
            var hidden = document.createElement("input");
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
            var listEl = wrap.querySelector(".iss-ms__list");
            options.forEach(function (o) {
                var lbl = document.createElement("label");
                lbl.className = "iss-ms__opt";
                lbl.setAttribute("data-label", o.label.toLowerCase());
                var cb = document.createElement("input");
                cb.type = "checkbox";
                cb.value = o.value;
                var sp = document.createElement("span");
                sp.textContent = o.label;
                lbl.appendChild(cb);
                lbl.appendChild(sp);
                listEl.appendChild(lbl);
            });

            sel.parentNode.insertBefore(wrap, sel.nextSibling);

            var btn = wrap.querySelector(".iss-ms__btn");
            var chips = wrap.querySelector(".iss-ms__chips");
            var clr = wrap.querySelector(".iss-ms__clr");
            var search = wrap.querySelector(".iss-ms__search");
            var boxes = wrap.querySelectorAll("input[type='checkbox']");
            var opts = wrap.querySelectorAll(".iss-ms__opt");

            function sync() {
                var chosen = [];
                boxes.forEach(function (cb) {
                    cb.closest(".iss-ms__opt").classList.toggle("is-selected", cb.checked);
                    if (cb.checked) chosen.push(cb);
                });
                hidden.value = chosen.map(function (cb) { return cb.value; }).join(", ");
                clr.classList.toggle("is-visible", chosen.length > 0);
                chips.innerHTML = "";
                if (!chosen.length) {
                    var ph = document.createElement("span");
                    ph.className = "iss-ms__ph";
                    ph.textContent = placeholder;
                    chips.appendChild(ph);
                    return;
                }
                chosen.slice(0, 2).forEach(function (cb) {
                    var chip = document.createElement("span");
                    chip.className = "iss-ms__chip";
                    var t = document.createElement("span");
                    t.className = "iss-ms__chip-lbl";
                    t.textContent = cb.value;
                    var rm = document.createElement("button");
                    rm.type = "button";
                    rm.className = "iss-ms__chip-rm";
                    rm.innerHTML = "&times;";
                    rm.addEventListener("click", function (e) {
                        e.stopPropagation();
                        cb.checked = false;
                        sync();
                    });
                    chip.appendChild(t);
                    chip.appendChild(rm);
                    chips.appendChild(chip);
                });
                if (chosen.length > 2) {
                    var more = document.createElement("span");
                    more.className = "iss-ms__chip iss-ms__chip--more";
                    more.textContent = "+" + (chosen.length - 2) + " more";
                    chips.appendChild(more);
                }
            }
            sync();

            btn.addEventListener("click", function (e) {
                if (e.target.closest(".iss-ms__chip-rm") || e.target.closest(".iss-ms__clr")) return;
                e.stopPropagation();
                var open = wrap.classList.toggle("is-open");
                btn.setAttribute("aria-expanded", open ? "true" : "false");
                if (open) setTimeout(function () { search.focus(); }, 20);
            });
            clr.addEventListener("click", function (e) {
                e.stopPropagation();
                boxes.forEach(function (cb) { cb.checked = false; });
                sync();
            });
            search.addEventListener("click", function (e) { e.stopPropagation(); });
            search.addEventListener("input", function () {
                var q = (search.value || "").toLowerCase().trim();
                opts.forEach(function (o) {
                    o.style.display = (o.getAttribute("data-label") || "").indexOf(q) !== -1 ? "flex" : "none";
                });
            });
            boxes.forEach(function (cb) { cb.addEventListener("change", sync); });
            document.addEventListener("click", function (e) {
                if (!wrap.contains(e.target)) {
                    wrap.classList.remove("is-open");
                    btn.setAttribute("aria-expanded", "false");
                }
            });
        });
    }

    function rewriteAllForms() {
        document.querySelectorAll("form").forEach(rewriteLegacyAction);
        upgradePopupSelects();
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", rewriteAllForms);
    } else {
        rewriteAllForms();
    }

    if (window.MutationObserver && document.documentElement) {
        new MutationObserver(rewriteAllForms).observe(document.documentElement, { childList: true, subtree: true });
    }

    // Capture phase: rewrite action before any inline onsubmit or submit handler runs
    document.addEventListener("submit", function (event) {
        rewriteLegacyAction(event.target);
    }, true);

    // Bubble phase on document: inline onsubmit validation has already run
    document.addEventListener("submit", function (event) {
        if (event.defaultPrevented) return;
        nameUnnamedService(event.target);
        if (!rewriteLegacyAction(event.target)) {
            sendCopy(event.target);
        }
    });

    // Pages that validate first and then call form.submit() themselves
    var nativeSubmit = HTMLFormElement.prototype.submit;
    HTMLFormElement.prototype.submit = function () {
        nameUnnamedService(this);
        if (!rewriteLegacyAction(this)) {
            sendCopy(this);
        }
        return nativeSubmit.apply(this, arguments);
    };
})();
