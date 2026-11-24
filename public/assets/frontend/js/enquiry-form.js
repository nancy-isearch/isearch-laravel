/**
 * Generic enquiry-form handler.
 *
 * Every simple lead form on the site (hero forms, the audit-form section,
 * etc.) posts to the same /enquiry endpoint and lands in the same
 * `enquiries` table (see EnquiryService). This script is the ONE place
 * that wires up that submission so every form behaves consistently and
 * every lead automatically records which page and which form it came from.
 *
 * Usage: add `data-enquiry-form="Human readable label"` to any <form>.
 * The form's real <input name="..."> values are sent as-is. name, mobile,
 * email, url, service and requirement have their own columns (see
 * EnquiryRequest); ANY other named field (company, budget, ...) is saved
 * automatically in the enquiry's extra_data — no backend change needed.
 * Optional: `data-success-message="..."` replaces the default thank-you text,
 * `data-redirect="/thankyou.html"` sends the visitor there after a saved lead,
 * and the form fires an `enquiry:success` event once the lead is saved.
 * Two things are added automatically before submit:
 *   - source_form: the form's data-enquiry-form label
 *   - source_url:  the current page URL
 *
 * Forms with `data-enquiry-handler="custom"` (the site-wide popup, which has
 * its own validation/toast flow in new-form-modal.js) are skipped here so
 * they are not submitted twice.
 */
(function () {
    "use strict";

    function getCsrfToken() {
        var meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute("content") : "";
    }

    function getStatusEl(form) {
        var el = form.querySelector(".enquiry-form-status");
        if (!el) {
            el = document.createElement("p");
            el.className = "enquiry-form-status";
            el.setAttribute("role", "status");
            el.setAttribute("aria-live", "polite");
            form.appendChild(el);
        }
        return el;
    }

    function showStatus(el, type, message) {
        el.className = "enquiry-form-status is-" + type;
        el.textContent = message;
    }

    function extractErrorMessage(error) {
        if (error && error.errors) {
            var firstKey = Object.keys(error.errors)[0];
            var detail = error.errors[firstKey];
            return Array.isArray(detail) ? detail[0] : String(detail);
        }
        if (error && error.message) return error.message;
        return "Something went wrong. Please try again.";
    }

    function handleSubmit(form, event) {
        event.preventDefault();

        var label = form.getAttribute("data-enquiry-form") || "Website Form";
        var statusEl = getStatusEl(form);
        var submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
        var originalBtnHtml = submitBtn ? submitBtn.innerHTML : null;

        var data = new FormData(form);
        data.set("source_form", label);
        data.set("source_url", window.location.href);

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = "Submitting...";
        }
        showStatus(statusEl, "pending", "");

        fetch(form.getAttribute("action") || "/enquiry", {
            method: "POST",
            headers: {
                Accept: "application/json",
                "X-Requested-With": "XMLHttpRequest",
                "X-CSRF-TOKEN": getCsrfToken(),
            },
            body: data,
        })
            .then(function (response) {
                return response
                    .json()
                    .catch(function () {
                        return {};
                    })
                    .then(function (body) {
                        if (!response.ok) throw body;
                        return body;
                    });
            })
            .then(function () {
                showStatus(
                    statusEl,
                    "success",
                    form.getAttribute("data-success-message") ||
                        "Thank you! We've received your enquiry and will get back to you shortly."
                );
                form.reset();
                // Lets a section react to a saved lead (e.g. collapse its form)
                form.dispatchEvent(new CustomEvent("enquiry:success", { bubbles: true }));
                // Lead forms (hero, audit) go to the thank-you page like the static site's forms
                var redirectUrl = form.getAttribute("data-redirect");
                if (redirectUrl) {
                    window.location.href = redirectUrl;
                }
            })
            .catch(function (error) {
                showStatus(statusEl, "error", extractErrorMessage(error));
            })
            .finally(function () {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnHtml;
                }
            });
    }

    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll('form[data-enquiry-form]:not([data-enquiry-handler="custom"])').forEach(function (form) {
            form.addEventListener("submit", function (event) {
                handleSubmit(form, event);
            });
        });
    });
})();
