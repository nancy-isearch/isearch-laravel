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

        /* ── Global Lucide Icon Picker ([data-icon-picker]) ── */
        if (window.initLucideIconPickers) {
            window.initLucideIconPickers(document);
        }
        if (window.lucide) {
            window.lucide.createIcons();
        }
    });

    function toPascalCase(name) {
        return String(name || '')
            .split('-')
            .filter(Boolean)
            .map(function (part) { return part.charAt(0).toUpperCase() + part.slice(1); })
            .join('');
    }

    function toKebabCase(name) {
        return String(name || '')
            .replace(/([a-z0-9])([A-Z])/g, '$1-$2')
            .replace(/([A-Za-z])([0-9])/g, '$1-$2')
            .replace(/([0-9])([A-Za-z])/g, '$1-$2')
            .toLowerCase();
    }

    var _allLucideIconsCache = null;
    function getAllLucideIcons() {
        if (_allLucideIconsCache) return _allLucideIconsCache;
        var merged = {};
        var curated = window.ADMIN_ICONS || {};
        Object.keys(curated).forEach(function (k) {
            merged[k] = curated[k] + ' (' + k + ')';
        });
        if (window.lucide && window.lucide.icons) {
            Object.keys(window.lucide.icons).forEach(function (pascalKey) {
                var kebab = toKebabCase(pascalKey);
                if (!merged[kebab]) {
                    var nice = kebab.replace(/-/g, ' ').replace(/\b\w/g, function (c) { return c.toUpperCase(); });
                    merged[kebab] = nice + ' (' + kebab + ')';
                }
            });
        }
        _allLucideIconsCache = merged;
        return merged;
    }

    window.lucideSvgHtml = function (iconName, size) {
        size = size || 16;
        var name = String(iconName || '').trim();
        if (!name) return '';
        if (window.lucide && window.lucide.icons) {
            var def = window.lucide.icons[toPascalCase(name)] || window.lucide.icons[name];
            if (def && window.lucide.createElement) {
                var svgEl = window.lucide.createElement(def);
                svgEl.setAttribute('width', size);
                svgEl.setAttribute('height', size);
                svgEl.setAttribute('stroke-width', '2');
                return svgEl.outerHTML;
            }
        }
        return '<span class="d-inline-block rounded-circle" style="width:' + size + 'px;height:' + size + 'px;background:#E2E8F0;"></span>';
    };

    window.initLucideIconPickers = function (root) {
        if (!window.jQuery || !window.jQuery.fn || !window.jQuery.fn.select2) return;
        var $ = window.jQuery;
        var container = root || document;
        var allIcons = getAllLucideIcons();

        container.querySelectorAll('select[data-icon-picker]').forEach(function (selectEl) {
            var $sel = $(selectEl);
            if ($sel.hasClass('select2-hidden-accessible')) return;

            var currentVal = selectEl.getAttribute('data-value') || $sel.val() || '';
            var existing = {};
            Array.prototype.forEach.call(selectEl.options, function (opt) {
                if (opt.value) existing[opt.value] = true;
            });

            if (!selectEl.querySelector('option[value=""]')) {
                selectEl.add(new Option('-- Select Icon --', ''), 0);
            }
            Object.keys(allIcons).forEach(function (key) {
                if (!existing[key]) {
                    selectEl.add(new Option(allIcons[key], key, false, key === currentVal));
                    existing[key] = true;
                }
            });
            if (currentVal && !existing[currentVal]) {
                selectEl.add(new Option(currentVal + ' (custom)', currentVal, true, true));
            }

            if (currentVal) {
                $sel.val(currentVal);
            }

            var renderOption = function (state) {
                if (!state.id) return state.text;
                var iconHtml = window.lucideSvgHtml(state.id, 16);
                var $wrap = $('<span class="d-inline-flex align-items-center gap-2"></span>');
                $wrap.append($('<span class="d-inline-flex align-items-center justify-content-center rounded-2 flex-shrink-0" style="width:24px;height:24px;background:#EFF6FF;color:#2563EB;"></span>').html(iconHtml));
                $wrap.append($('<span></span>').text(state.text));
                return $wrap;
            };

            $sel.select2({
                width: '100%',
                allowClear: true,
                tags: true,
                placeholder: '-- Select Icon --',
                templateResult: renderOption,
                templateSelection: renderOption,
                dropdownCssClass: 'at-select2-dropdown'
            });
        });
    };
})();
