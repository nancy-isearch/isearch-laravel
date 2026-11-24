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

    // Bubble phase on document: inline onsubmit validation has already run
    document.addEventListener("submit", function (event) {
        if (event.defaultPrevented) return;
        nameUnnamedService(event.target);
        sendCopy(event.target);
    });

    // Pages that validate first and then call form.submit() themselves
    var nativeSubmit = HTMLFormElement.prototype.submit;
    HTMLFormElement.prototype.submit = function () {
        nameUnnamedService(this);
        sendCopy(this);
        return nativeSubmit.apply(this, arguments);
    };
})();
