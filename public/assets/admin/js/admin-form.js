/**
 * iSearch Admin Form — Common Inline Validation Controller
 * Validates [data-af-validate] forms and displays inline errors below each field.
 */
(function () {
    'use strict';

    function getFieldWrapper(el) {
        return el.closest('.af-field') || el.parentElement;
    }

    function clearError(el) {
        el.classList.remove('is-invalid');
        var wrap = getFieldWrapper(el);
        if (!wrap) return;
        var existing = wrap.querySelector('.af-error[data-af-js-error]');
        if (existing) existing.remove();
    }

    function showError(el, message) {
        clearError(el);
        el.classList.add('is-invalid');
        var wrap = getFieldWrapper(el);
        if (!wrap) return;
        var err = document.createElement('div');
        err.className = 'af-error';
        err.setAttribute('data-af-js-error', '1');
        err.textContent = message;
        wrap.appendChild(err);
    }

    function validateField(el) {
        if (el.disabled || el.type === 'hidden') return true;

        var val = (el.value || '').trim();
        var label = el.getAttribute('data-af-label') || 'This field';

        if (el.hasAttribute('required') && !val) {
            showError(el, label + ' is required.');
            return false;
        }

        if (val && el.hasAttribute('minlength')) {
            var min = parseInt(el.getAttribute('minlength'), 10);
            if (!isNaN(min) && val.length < min) {
                showError(el, label + ' must be at least ' + min + ' characters.');
                return false;
            }
        }

        if (val && el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
            showError(el, 'Please enter a valid email address.');
            return false;
        }

        if (val && el.hasAttribute('data-af-json')) {
            // Allow optional <script type="application/ld+json"> wrapper or raw JSON
            var stripped = val.replace(/^\s*<script[^>]*>/i, '').replace(/<\/script>\s*$/i, '').trim();
            try {
                JSON.parse(stripped);
            } catch (e) {
                showError(el, 'Schema must be valid JSON (or JSON inside a <script> tag).');
                return false;
            }
        }

        clearError(el);
        return true;
    }

    document.addEventListener('DOMContentLoaded', function () {
        var forms = document.querySelectorAll('form[data-af-validate]');
        forms.forEach(function (form) {
            form.setAttribute('novalidate', 'novalidate');

            var fields = form.querySelectorAll('input, textarea, select');
            fields.forEach(function (el) {
                el.addEventListener('input', function () {
                    if (el.classList.contains('is-invalid')) {
                        validateField(el);
                    }
                });
                el.addEventListener('blur', function () {
                    if (el.hasAttribute('required') || el.hasAttribute('data-af-json')) {
                        validateField(el);
                    }
                });
            });

            form.addEventListener('submit', function (e) {
                var firstInvalid = null;
                var allFields = form.querySelectorAll('input, textarea, select');

                allFields.forEach(function (el) {
                    if (!validateField(el) && !firstInvalid) {
                        firstInvalid = el;
                    }
                });

                if (firstInvalid) {
                    e.preventDefault();
                    firstInvalid.focus({ preventScroll: true });
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        });

        /* ── Live Image Preview ([data-af-image-input]) ── */
        document.querySelectorAll('[data-af-image-input]').forEach(function (input) {
            var targetId = input.getAttribute('data-af-image-input');
            var preview = document.getElementById(targetId);
            if (!preview) return;

            var img = preview.querySelector('[data-af-preview-img]');
            var nameEl = preview.querySelector('[data-af-preview-name]');
            var subEl = preview.querySelector('[data-af-preview-sub]');
            var clearBtn = preview.querySelector('[data-af-preview-clear]');

            input.addEventListener('change', function () {
                var file = input.files && input.files[0];
                if (!file) return;

                var reader = new FileReader();
                reader.onload = function (ev) {
                    if (img) img.src = ev.target.result;
                    if (nameEl) nameEl.textContent = file.name;
                    if (subEl) subEl.textContent = Math.max(1, Math.round(file.size / 1024)) + ' KB';
                    preview.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            });

            if (clearBtn) {
                clearBtn.addEventListener('click', function () {
                    input.value = '';
                    if (img) img.src = '';
                    preview.classList.add('d-none');
                });
            }
        });

        /* ── Section Checkbox Filter ([data-af-check-search]) ── */
        document.querySelectorAll('[data-af-check-search]').forEach(function (searchInput) {
            var gridId = searchInput.getAttribute('data-af-check-search');
            var grid = document.getElementById(gridId);
            if (!grid) return;

            searchInput.addEventListener('input', function () {
                var q = (searchInput.value || '').toLowerCase().trim();
                grid.querySelectorAll('.af-check-item').forEach(function (item) {
                    var txt = (item.textContent || '').toLowerCase();
                    item.style.display = txt.indexOf(q) !== -1 ? '' : 'none';
                });
            });
        });
    });
})();
