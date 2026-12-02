/**
 * iSearch Admin Shell — Modern Sidebar, Topbar & Quick-Jump Controller
 */
(function () {
    'use strict';

    /* Preloader */
    var preloader = document.getElementById('preloader');
    if (preloader) {
        var hidePreloader = function () {
            preloader.classList.add('is-hidden');
            setTimeout(function () {
                preloader.style.display = 'none';
            }, 300);
        };
        if (document.readyState === 'complete') {
            hidePreloader();
        } else {
            window.addEventListener('load', hidePreloader);
        }
        setTimeout(hidePreloader, 2500);
    }

    var STORAGE_KEY = 'isearch_admin_sidebar_collapsed';
    var MOBILE_BREAKPOINT = 992;

    var body = document.body;
    var sidebar = document.querySelector('aside.sidebar-nav-wrapper');
    var overlay = document.querySelector('.overlay');
    var toggleBtn = document.getElementById('menu-toggle');
    var closeBtn = document.getElementById('sidebar-close');
    var topbar = document.querySelector('.admin-topbar');

    if (sidebar) {
        var isMobile = function () {
            return window.innerWidth < MOBILE_BREAKPOINT;
        };

        var openMobileSidebar = function () {
            sidebar.classList.add('sidebar-open');
            if (overlay) overlay.classList.add('active');
            body.style.overflow = 'hidden';
            if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
        };

        var closeMobileSidebar = function () {
            sidebar.classList.remove('sidebar-open');
            if (overlay) overlay.classList.remove('active');
            body.style.overflow = '';
            if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
        };

        var applyDesktopState = function () {
            if (isMobile()) {
                body.classList.remove('sidebar-collapsed');
                return;
            }
            try {
                var saved = localStorage.getItem(STORAGE_KEY);
                body.classList.toggle('sidebar-collapsed', saved === '1');
            } catch (e) {}
        };

        var toggleSidebar = function () {
            if (isMobile()) {
                sidebar.classList.contains('sidebar-open') ? closeMobileSidebar() : openMobileSidebar();
                return;
            }
            var collapsed = body.classList.toggle('sidebar-collapsed');
            try {
                localStorage.setItem(STORAGE_KEY, collapsed ? '1' : '0');
            } catch (e) {}
        };

        applyDesktopState();

        if (toggleBtn) {
            toggleBtn.addEventListener('click', function (e) {
                e.preventDefault();
                toggleSidebar();
            });
        }
        if (closeBtn) closeBtn.addEventListener('click', closeMobileSidebar);
        if (overlay) overlay.addEventListener('click', closeMobileSidebar);

        window.addEventListener('resize', function () {
            if (!isMobile()) closeMobileSidebar();
            applyDesktopState();
        });
    }

    /* Sticky Topbar Scroll State */
    if (topbar) {
        window.addEventListener('scroll', function () {
            topbar.classList.toggle('is-scrolled', window.scrollY > 4);
        }, { passive: true });
    }

    /* Quick Jump Command Palette (Ctrl + K) */
    var jumpRoot = document.querySelector('[data-quick-jump]');
    if (jumpRoot) {
        var jumpTrigger = jumpRoot.querySelector('[data-quick-jump-trigger]');
        var jumpDropdown = jumpRoot.querySelector('[data-quick-jump-dropdown]');
        var jumpInput = jumpRoot.querySelector('[data-quick-jump-input]');
        var jumpItems = jumpRoot.querySelectorAll('[data-quick-jump-item]');

        var openJump = function () {
            jumpDropdown.classList.add('is-open');
            if (jumpInput) {
                jumpInput.value = '';
                filterJumpItems('');
                setTimeout(function () { jumpInput.focus(); }, 20);
            }
        };

        var closeJump = function () {
            jumpDropdown.classList.remove('is-open');
        };

        var filterJumpItems = function (term) {
            var q = (term || '').toLowerCase().trim();
            jumpItems.forEach(function (item) {
                var text = (item.textContent || '').toLowerCase();
                item.style.display = text.indexOf(q) !== -1 ? '' : 'none';
            });
        };

        if (jumpTrigger) {
            jumpTrigger.addEventListener('click', function (e) {
                e.stopPropagation();
                jumpDropdown.classList.contains('is-open') ? closeJump() : openJump();
            });
        }

        if (jumpInput) {
            jumpInput.addEventListener('input', function () {
                filterJumpItems(this.value);
            });
        }

        document.addEventListener('click', function (e) {
            if (!jumpRoot.contains(e.target)) {
                closeJump();
            }
        });

        document.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                jumpDropdown.classList.contains('is-open') ? closeJump() : openJump();
            } else if (e.key === 'Escape') {
                closeJump();
                if (sidebar && window.innerWidth < MOBILE_BREAKPOINT && sidebar.classList.contains('sidebar-open')) {
                    sidebar.classList.remove('sidebar-open');
                    if (overlay) overlay.classList.remove('active');
                    body.style.overflow = '';
                }
            }
        });
    }

    /* Auto-dismiss success flash alerts after 4.5s (pauses on hover) */
    document.querySelectorAll('.main-wrapper .alert.alert-success.alert-dismissible').forEach(function (alertEl) {
        var timer = null;
        var closeAlert = function () {
            if (window.bootstrap && window.bootstrap.Alert) {
                window.bootstrap.Alert.getOrCreateInstance(alertEl).close();
            } else {
                alertEl.style.transition = 'opacity 0.25s ease';
                alertEl.style.opacity = '0';
                setTimeout(function () { alertEl.remove(); }, 250);
            }
        };
        var startTimer = function () {
            clearTimeout(timer);
            timer = setTimeout(closeAlert, 4500);
        };
        alertEl.addEventListener('mouseenter', function () { clearTimeout(timer); });
        alertEl.addEventListener('mouseleave', startTimer);
        startTimer();
    });
})();
