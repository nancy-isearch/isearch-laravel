<style>
.visually-hidden-toggle {
  position: absolute;
  opacity: 0;
  pointer-events: none;
  width: 0;
  height: 0;
}

.site-topbar {
  background: var(--color-primary);
  color: #94a3b8;
  font-size: 0.8125rem;
  padding: 6px 0;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  position: relative;
  z-index: 1000;
}

.site-topbar .site-topbar__container {
  max-width: var(--container-max-width);
  margin-inline: auto;
  padding-inline: clamp(16px, 2vw, 32px);
}

.site-topbar a {
  color: #cbd5e1;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  text-decoration: none;
  transition: color 0.2s ease;
}

.site-topbar a:hover {
  color: #38bdf8;
}

.site-topbar .topbar-divider {
  width: 1px;
  height: 12px;
  background: rgba(255, 255, 255, 0.2);
  margin: 0 14px;
}

.site-topbar .topbar-social-link {
  color: #ffffff;
}

.site-topbar .topbar-social-link svg {
  color: #ffffff;
  stroke: #ffffff;
  transition: transform 0.2s ease, stroke 0.2s ease, color 0.2s ease;
}

.site-topbar .topbar-social-link:hover {
  color: #38bdf8;
}

.site-topbar .topbar-social-link:hover svg {
  transform: translateY(-1px);
  stroke: #38bdf8;
  color: #38bdf8;
}

.site-header {
  position: sticky;
  top: 0;
  z-index: 9999;
  background: var(--color-white);
  border-bottom: 1px solid rgba(0, 0, 0, 0.06);
  width: 100%;
}

.site-header nav.navbar {
  padding-block: 1rem;
}

.site-header .container-fluid {
  max-width: var(--container-max-width);
  margin-inline: auto;
  padding-inline: clamp(16px, 2vw, 32px);
}

.site-header .navbar-brand-logo {
  font-weight: 600;
  font-size: 20px;
  letter-spacing: -0.3px;
  display: inline-block;
}

.site-header .navbar-brand-logo > img, .site-header .navbar-brand > img {
  width: 220px;
  height: auto;
  display: block;
}

.site-header .navbar-nav-menu .nav-link {
  font-weight: 400;
  padding-inline: 10px;
  color: #000000;
}

.site-header .navbar-nav-menu .nav-link:hover {
  color: var(--color-primary);
}

.site-header .dropdown-caret-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  margin-left: 5px;
  transition: transform 0.25s ease;
  vertical-align: middle;
}

.site-header .dropdown-caret-icon svg {
  display: block;
  stroke: currentColor;
  transition: stroke 0.2s ease, transform 0.25s ease;
}

.site-header .navbar-menu-toggler {
  border: 1px solid rgba(0, 0, 0, 0.15);
  background: #ffffff;
  border-radius: 8px;
  padding: 5px 8px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.2s ease;
}

.site-header .navbar-menu-toggler:hover {
  border-color: var(--color-primary);
  background: var(--gray-50);
}

.site-header .navbar-toggler-icon {
  --icon-size: 24px;
  display: inline-block;
  width: var(--icon-size);
  height: var(--icon-size);
  color: #000;
  fill: currentColor;
}

.site-header .mega-dropdown {
  position: static;
}

@keyframes megaMenuDropdown {
  from {
    opacity: 0;
    transform: translateY(12px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes megaMenuTabFade {
  from {
    opacity: 0;
    transform: translateX(5px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

.site-header .mega-menu-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 14px 24px;
  border-bottom: 1px solid var(--gray-100);
  background: #fff;
  border-radius: 12px 12px 0 0;
}

.site-header .mega-menu-search {
  display: flex;
  align-items: center;
  gap: 8px;
  background: #fff;
  border: 1px solid var(--gray-200);
  border-radius: 8px;
  padding: 6px 12px;
  min-width: 220px;
}

.site-header .mega-menu-search svg, .site-header .mega-menu-search__icon {
  width: 13px;
  height: 13px;
  color: #999;
  stroke: #999;
  fill: none;
  stroke-width: 2;
  stroke-linecap: round;
  stroke-linejoin: round;
  flex-shrink: 0;
}

.site-header .mega-menu-search__input {
  border: none;
  background: transparent;
  font-size: 12px;
  color: #222;
  outline: none;
  width: 100%;
}

.site-header .mega-menu-search__input::placeholder {
  color: #bbb;
}

.site-header .mega-menu-explore-btn {
  font-size: 12px;
  font-weight: 400;
  color: var(--color-primary);
  border: 1px solid var(--color-primary);
  border-radius: 7px;
  padding: 7px 16px;
  text-decoration: none;
  background: transparent;
  transition: background 0.15s, color 0.15s;
  white-space: nowrap;
}

.site-header .mega-menu-explore-btn:hover {
  background: var(--color-primary);
  color: #fff;
}

.site-header .mega-menu-body {
  display: flex;
  min-height: 360px;
}

.site-header .category-tab-radio {
  display: none;
}

.site-header .category-nav-sidebar {
  width: 270px;
  flex-shrink: 0;
  border-right: 1px solid var(--gray-100);
  padding: 12px 8px;
  background: var(--gray-50);
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.site-header .category-nav-btn {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 9px 12px;
  border-radius: 8px;
  cursor: pointer;
  border: 1px solid transparent;
  background: transparent;
  width: 100%;
  text-align: left;
  transition: background 0.12s, border-color 0.12s;
}

.site-header .category-nav-btn:hover {
  background: #fff;
}

.site-header .category-nav-btn.is-active, .site-header #cat-seo:checked ~ .category-nav-sidebar label[for="cat-seo"], .site-header #cat-social:checked ~ .category-nav-sidebar label[for="cat-social"], .site-header #cat-ppc:checked ~ .category-nav-sidebar label[for="cat-ppc"], .site-header #cat-webdev:checked ~ .category-nav-sidebar label[for="cat-webdev"], .site-header #cat-design:checked ~ .category-nav-sidebar label[for="cat-design"] {
  background: #fff;
  border-color: #e5e9f4;
}

.site-header .category-nav-btn.is-active .category-nav-label, .site-header #cat-seo:checked ~ .category-nav-sidebar label[for="cat-seo"] .category-nav-label, .site-header #cat-social:checked ~ .category-nav-sidebar label[for="cat-social"] .category-nav-label, .site-header #cat-ppc:checked ~ .category-nav-sidebar label[for="cat-ppc"] .category-nav-label, .site-header #cat-webdev:checked ~ .category-nav-sidebar label[for="cat-webdev"] .category-nav-label, .site-header #cat-design:checked ~ .category-nav-sidebar label[for="cat-design"] .category-nav-label {
  color: var(--color-primary);
}

.site-header .category-nav-btn.is-active .category-nav-count, .site-header #cat-seo:checked ~ .category-nav-sidebar label[for="cat-seo"] .category-nav-count, .site-header #cat-social:checked ~ .category-nav-sidebar label[for="cat-social"] .category-nav-count, .site-header #cat-ppc:checked ~ .category-nav-sidebar label[for="cat-ppc"] .category-nav-count, .site-header #cat-webdev:checked ~ .category-nav-sidebar label[for="cat-webdev"] .category-nav-count, .site-header #cat-design:checked ~ .category-nav-sidebar label[for="cat-design"] .category-nav-count {
  background: var(--color-primary-light);
  color: var(--color-primary);
}

.site-header .category-nav-icon {
  width: 32px;
  height: 32px;
  border-radius: 7px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.site-header .category-nav-icon svg {
  width: 14px;
  height: 14px;
  stroke-width: 2;
  stroke-linecap: round;
  stroke-linejoin: round;
  fill: none;
}

.site-header .category-nav-btn[data-cat="seo"] .category-nav-icon {
  background: var(--cat-seo-bg);
}

.site-header .category-nav-btn[data-cat="seo"] .category-nav-icon svg {
  color: var(--color-primary);
  stroke: var(--color-primary);
}

.site-header .category-nav-btn[data-cat="social"] .category-nav-icon {
  background: var(--cat-social-bg);
}

.site-header .category-nav-btn[data-cat="social"] .category-nav-icon svg {
  color: var(--cat-social);
  stroke: var(--cat-social);
}

.site-header .category-nav-btn[data-cat="ppc"] .category-nav-icon {
  background: var(--cat-ppc-bg);
}

.site-header .category-nav-btn[data-cat="ppc"] .category-nav-icon svg {
  color: var(--cat-ppc);
  stroke: var(--cat-ppc);
}

.site-header .category-nav-btn[data-cat="webdev"] .category-nav-icon {
  background: var(--cat-webdev-bg);
}

.site-header .category-nav-btn[data-cat="webdev"] .category-nav-icon svg {
  color: var(--cat-webdev);
  stroke: var(--cat-webdev);
}

.site-header .category-nav-btn[data-cat="design"] .category-nav-icon {
  background: var(--cat-design-bg);
}

.site-header .category-nav-btn[data-cat="design"] .category-nav-icon svg {
  color: var(--cat-design);
  stroke: var(--cat-design);
}

.site-header .category-nav-label {
  font-size: 14px;
  font-weight: 400;
  color: #1e1e1e;
  white-space: nowrap;
}

.site-header .category-nav-count {
  margin-left: auto;
  font-size: 10px;
  color: #000;
  background: #efefef;
  border-radius: 10px;
  padding: 1px 6px;
}

.site-header .mega-menu-panels {
  flex: 1;
  overflow: hidden;
}

.site-header .mega-menu-panel {
  display: none;
  max-height: 360px;
  overflow-y: scroll;
  padding: 20px 24px;
  animation: megaMenuTabFade 0.15s ease;
}

.site-header .mega-menu-panel::-webkit-scrollbar, .site-header .mega-menu-search-results::-webkit-scrollbar {
  width: 6px;
}

.site-header .mega-menu-panel::-webkit-scrollbar-thumb, .site-header .mega-menu-search-results::-webkit-scrollbar-thumb {
  background: var(--color-primary);
  border-radius: 10px;
}

.site-header .mega-menu-panel.is-active, .site-header #cat-seo:checked ~ .mega-menu-panels #panel-seo, .site-header #cat-social:checked ~ .mega-menu-panels #panel-social, .site-header #cat-ppc:checked ~ .mega-menu-panels #panel-ppc, .site-header #cat-webdev:checked ~ .mega-menu-panels #panel-webdev, .site-header #cat-design:checked ~ .mega-menu-panels #panel-design {
  display: block;
}

.site-header .mega-menu-body.is-searching .mega-menu-panel {
  display: none !important;
}

.site-header .mega-menu-body.is-searching .mega-menu-search-results {
  display: grid !important;
}

.site-header .mega-panel-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding-bottom: 14px;
  margin-bottom: 16px;
  border-bottom: 1px solid var(--gray-100);
}

.site-header .mega-panel-title {
  font-size: 16px;
  font-weight: 600;
  color: var(--text-dark);
}

.site-header .mega-panel-desc {
  font-size: 14px;
  color: var(--text-muted);
  margin-top: 3px;
  line-height: 1.5;
  max-width: 600px;
}

.site-header .service-subgroup {
  margin-bottom: 16px;
}

.site-header .service-subgroup-title {
  font-size: 11px;
  font-weight: 600;
  color: var(--color-primary);
  text-transform: uppercase;
  letter-spacing: 0.08em;
  margin-bottom: 8px;
}

.site-header .service-link-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 5px;
}

.site-header .service-card-link {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 8px 10px;
  border-radius: 7px;
  border: 1px solid transparent;
  text-decoration: none !important;
  transition: background 0.12s, border-color 0.12s;
}

.site-header .service-card-link:hover {
  background: var(--color-primary-light);
  border-color: rgba(7, 79, 174, 0.12);
}

.site-header .service-card-dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  flex-shrink: 0;
}

.site-header #panel-seo .service-card-dot {
  background: var(--color-primary);
}

.site-header #panel-social .service-card-dot {
  background: var(--cat-social);
}

.site-header #panel-ppc .service-card-dot {
  background: var(--cat-ppc);
}

.site-header #panel-webdev .service-card-dot {
  background: var(--cat-webdev);
}

.site-header #panel-design .service-card-dot {
  background: var(--cat-design);
}

.site-header .service-card-text {
  font-size: 14px;
  color: var(--text-body);
  line-height: 1.3;
}

.site-header .service-card-link:hover .service-card-text {
  color: var(--color-primary);
}

.site-header .service-card-badge {
  font-size: 9px;
  font-weight: 600;
  background: var(--color-primary-light);
  color: var(--color-primary);
  border-radius: 4px;
  padding: 1px 5px;
  margin-left: auto;
  flex-shrink: 0;
}

.site-header .mega-menu-search-results {
  display: none;
  grid-template-columns: repeat(2, 1fr);
  gap: 0 40px;
  padding: 20px 24px;
  max-height: 360px;
  overflow-y: scroll;
}

.site-header .search-result-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 8px 10px;
  border-radius: 7px;
  text-decoration: none !important;
  transition: background 0.1s;
}

.site-header .search-result-item:hover {
  background: #f5f7fc;
}

.site-header .search-result-item__dot {
  width: 7px;
  height: 7px;
  border-radius: 50%;
  flex-shrink: 0;
}

.site-header .search-result-label {
  font-size: 13px;
  color: #222;
}

.site-header .search-result-category {
  font-size: 11px;
  color: #999;
  margin-left: auto;
  white-space: nowrap;
}

.site-header .search-result-empty {
  font-size: 14px;
  color: #aaa;
}

.site-header .mega-menu-footer {
  border-top: 1px solid var(--gray-100);
  padding: 10px 24px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: var(--gray-50);
  border-radius: 0 0 12px 12px;
}

.site-header .mega-menu-tag-list {
  display: flex;
  gap: 6px;
  flex-wrap: wrap;
}

.site-header .mega-menu-tag {
  font-size: 11px;
  color: #000;
  padding: 4px 11px;
  border: 1px solid var(--gray-200);
  border-radius: 20px;
  cursor: pointer;
  background: #fff;
  text-decoration: none;
  transition: all 0.12s;
}

.site-header .mega-menu-tag:hover {
  border-color: var(--color-primary);
  color: var(--color-primary);
  background: var(--color-primary-light);
}

.site-header .mega-menu-footer-note {
  font-size: 11px;
  color: #000;
}

.site-header .ai-solutions-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.site-header .mega-heading-title {
  font-size: 18px;
  font-weight: 600;
}

.site-header .mega-heading-subtitle {
  margin-top: 6px;
  font-size: 14px;
  opacity: 0.75;
  line-height: 1.5;
}

.site-header .ai-service-card {
  display: flex;
  gap: 12px;
  padding: 14px;
  border-radius: 18px;
  text-decoration: none;
  border: 1px solid rgba(0, 0, 0, 0.06);
  transition: 0.25s;
  background: #fff;
  color: #2a2a2a;
}

.site-header .ai-service-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 16px 40px rgba(0, 0, 0, 0.08);
}

.site-header .ai-service-card__icon {
  width: 42px;
  height: 42px;
  border-radius: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(0, 0, 0, 0.04);
  font-size: 18px;
  flex-shrink: 0;
  transition: background 0.2s ease, transform 0.2s ease;
}

.site-header .ai-service-card__icon svg {
  width: 22px;
  height: 22px;
  stroke: var(--color-primary);
  color: var(--color-primary);
  transition: transform 0.2s ease;
}

.site-header .ai-service-card:hover .ai-service-card__icon {
  background: var(--color-primary-light);
}

.site-header .ai-service-card:hover .ai-service-card__icon svg {
  transform: scale(1.08);
}

.site-header .ai-service-card__title {
  font-weight: 600;
  font-size: 14px;
  color: #111;
}

.site-header .ai-service-card__desc {
  font-size: 13px;
  opacity: 0.7;
}

.site-header .mega-promo-card {
  background: rgba(0, 0, 0, 0.03);
  border-radius: 22px;
  padding: 18px;
  border: 1px solid rgba(0, 0, 0, 0.06);
}

.site-header .mega-promo-card__title {
  font-weight: 600;
  font-size: 16px;
}

.site-header .mega-promo-card__desc {
  margin-top: 6px;
  font-size: 14px;
  opacity: 0.75;
  line-height: 1.5;
}

.site-header .mega-promo-card__note {
  font-size: 13px;
  opacity: 0.7;
}

.site-header .promo-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 12px 16px;
  border-radius: 14px;
  font-weight: 600;
  text-decoration: none;
  transition: 0.25s;
}

.site-header .promo-btn--primary {
  background: #111;
  color: #fff;
}

.site-header .promo-btn--primary:hover {
  transform: translateY(-2px);
  color: #fff;
}

.site-header .promo-btn--outline {
  border: 1px solid rgba(0, 0, 0, 0.12);
  color: #111;
  background: transparent;
}

.site-header .promo-btn--outline:hover {
  background: rgba(0, 0, 0, 0.04);
}

.site-header .site-navbar-drawer {
  display: none;
}

.nav-drawer-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background-color: rgba(0, 0, 0, 0.5);
  z-index: 1040;
  opacity: 0;
  visibility: hidden;
  transition: opacity 0.3s ease-in-out, visibility 0.3s ease-in-out;
}

#menu-toggle:checked ~ .nav-drawer-backdrop {
  opacity: 1;
  visibility: visible;
}

body:has(#menu-toggle:checked) {
  overflow: hidden;
}

.site-header label.navbar-menu-toggler, .site-header label.mobile-drawer-close, .site-header label.mobile-accordion-toggle {
  cursor: pointer;
  user-select: none;
}

#menu-toggle:focus-visible ~ .site-header label.navbar-menu-toggler {
  outline: 2px solid var(--color-primary);
  outline-offset: 2px;
}

.site-header .mobile-drawer-socials {
  border-top: 1px solid #f1f5f9;
}

.site-header .mobile-social-link {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: var(--gray-50);
  color: #475569;
  border: 1px solid var(--gray-200);
  transition: all 0.2s ease;
}

.site-header .mobile-social-link:hover {
  background: var(--color-primary-light);
  color: var(--color-primary);
  border-color: var(--color-primary);
}

  @media (min-width: 992px) {
    .site-header .navbar-menu-toggler {
      display: none !important;
    }

    .site-header .site-navbar-drawer {
      display: flex;
      align-items: center;
      justify-content: flex-end;
      flex-grow: 1;
      margin-right: 10px;
    }

    .site-header .mega-dropdown-menu {
      width: 100%;
      left: 0;
      right: 0;
      top: 100%;
      border: none;
      border-radius: 0;
      padding-top: 26px;
      margin-top: -8px;
      background: transparent;
    }

    .site-header .mega-dropdown-card {
      background: #fff;
      border: 1px solid rgba(0, 0, 0, 0.06);
      border-radius: 22px;
      padding: 22px;
      box-shadow: 0 24px 60px rgba(0, 0, 0, 0.12);
      margin-top: 12px;
    }

    .site-header .mega-dropdown:hover .dropdown-caret-icon {
      transform: rotate(180deg);
    }

    .site-header .mega-dropdown:hover .mega-dropdown-menu {
      display: block;
      animation: megaMenuDropdown 0.25s ease forwards;
    }

  }

  @media (max-width: 1024px) {
    .site-header .navbar-brand-logo > img, .site-header .navbar-brand > img{
      width: 200px;
      height: auto;
    }
    .site-header .navbar-nav-menu .nav-link{
      padding-inline: 6px;
    }
  }
  @media (max-width: 991.98px) {
    .site-header nav.navbar {
      padding-block: 0.5rem;
    }

    .site-header .navbar-brand-logo > img {
      width: 180px;
      height: auto;
    }

    .site-header .site-navbar-drawer {
      display: flex;
      position: fixed;
      top: 0;
      right: -100%;
      width: 100%;
      max-width: 460px;
      height: 100vh;
      background: #fff;
      z-index: 1050;
      transition: right 0.3s ease-in-out;
      flex-direction: column;
      padding: 18px;
      overflow-y: auto;
    }

    #menu-toggle:checked ~ .site-header .site-navbar-drawer {
      box-shadow: -4px 0 24px rgba(0, 0, 0, 0.15);
      right: 0;
    }

    .site-header .mobile-drawer-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-bottom: 16px;
      border-bottom: 1px solid #eee;
      margin-bottom: 16px;
    }

    .site-header .mobile-drawer-title {
      font-weight: 600;
      font-size: 18px;
      color: #111;
    }

    .site-header .mobile-drawer-close {
      width: 36px;
      height: 36px;
      background: #ffffff;
      border: 1px solid rgba(0, 0, 0, 0.12);
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      color: #1e293b;
      padding: 0;
      line-height: 1;
      transition: all 0.2s ease;
    }

    .site-header .mobile-drawer-close:hover {
      background: var(--gray-50);
      border-color: var(--color-primary);
      color: var(--color-primary);
    }

    .site-header .mobile-drawer-close svg {
      width: 20px;
      height: 20px;
      stroke: currentColor;
      display: block;
    }

    .site-header .navbar-nav-menu {
      display: flex;
      flex-direction: column;
      width: 100%;
      margin: 0;
      padding: 0;
      list-style: none;
    }

    .site-header .navbar-nav-menu .nav-item {
      width: 100%;
      position: relative;
    }

    .site-header .navbar-nav-menu .nav-link, .site-header .mobile-accordion-toggle {
      display: block;
      padding: 14px 0;
      font-weight: 600;
      text-decoration: none;
      color: rgba(0, 0, 0, 0.8);
      border-bottom: 1px solid rgba(0, 0, 0, 0.06);
      background: transparent;
      border-top: none;
      border-left: none;
      border-right: none;
      width: 100%;
      text-align: left;
      cursor: pointer;
      font-size: 15px;
      transition: color 0.2s;
    }

    .site-header .navbar-nav-menu .nav-link:hover, .site-header .mobile-accordion-toggle:hover {
      color: var(--color-primary);
    }

    .site-header .mobile-accordion-toggle {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .site-header .mobile-accordion-toggle .dropdown-caret-icon {
      font-size: 14px;
      transition: transform 0.3s ease;
      display: inline-block;
    }

    .site-header .mega-dropdown-menu {
      display: none;
      position: static;
      width: 100%;
      max-height: 0;
      overflow: hidden;
      padding: 0;
      margin: 0;
      box-shadow: none;
      background: transparent;
      border: none;
    }

    .site-header .mobile-accordion-checkbox:checked ~ .mega-dropdown-menu {
      display: block;
      max-height: none;
      overflow: visible;
    }

    .site-header .mobile-accordion-checkbox:checked + .mobile-accordion-toggle .dropdown-caret-icon {
      transform: rotate(180deg);
    }

    .site-header .mega-menu-header, .site-header .mega-menu-footer {
      display: none;
    }

    .site-header .mega-menu-body {
      flex-direction: column;
      min-height: auto;
      padding: 10px 0;
    }

    .site-header .category-nav-sidebar {
      width: 100%;
      border-right: none;
      background: transparent;
      padding: 4px 8px 12px 8px;
      display: flex;
      flex-direction: row;
      gap: 8px;
      overflow-x: auto;
      scroll-snap-type: x mandatory;
      scroll-padding: 8px;
      -webkit-overflow-scrolling: touch;
      scrollbar-width: none;
    }

    .site-header .category-nav-sidebar::-webkit-scrollbar {
      display: none;
    }

    .site-header .category-nav-btn {
      flex: 0 0 auto;
      scroll-snap-align: start;
      padding: 10px 14px;
      border-radius: 8px;
      border: 1px solid rgba(0, 0, 0, 0.05);
      background: var(--gray-50);
      transition: all 0.2s;
      width: auto;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .site-header .category-nav-btn:hover {
      background: #fff;
      border-color: var(--gray-200);
    }

    .site-header .mega-menu-panels {
      width: 100%;
      padding: 0;
    }

    .site-header .mega-menu-panel {
      padding: 12px 4px;
      max-height: none;
      overflow-y: visible;
    }

    .site-header .mega-panel-header {
      flex-direction: column;
      align-items: flex-start;
      gap: 6px;
      padding-bottom: 8px;
      margin-bottom: 12px;
      border-bottom: 1px solid #eee;
    }

    .site-header .mega-panel-title {
      font-size: 15px;
      font-weight: 600;
    }

    .site-header .mega-panel-desc {
      font-size: 12px;
      color: #666;
    }

    .site-header .service-subgroup-title {
      font-size: 10px;
      font-weight: 600;
      margin-bottom: 6px;
      color: var(--color-primary);
    }

    .site-header .service-link-grid {
      grid-template-columns: 1fr;
      gap: 2px;
      margin-bottom: 14px;
    }

    .site-header .service-card-link {
      padding: 6px 8px;
      border-radius: 6px;
    }

    .site-header .service-card-text {
      font-size: 13px;
      color: #444;
    }

    .site-header .service-card-badge {
      padding: 1px 4px;
      font-size: 8px;
      border-radius: 3px;
    }

    .site-header .mega-dropdown-card {
      background: transparent;
      border: none;
      border-radius: 0;
      padding: 0;
      box-shadow: none;
      margin-top: 0;
    }

    .site-header .mega-heading-title {
      font-size: 15px;
      font-weight: 600;
      color: #111;
    }

    .site-header .mega-heading-subtitle {
      font-size: 12px;
      margin-top: 4px;
      color: #666;
    }

    .site-header .ai-service-card {
      padding: 10px;
      border-radius: 12px;
      margin-bottom: 8px;
      border: 1px solid rgba(0, 0, 0, 0.05);
      background: #fff;
    }

    .site-header .ai-service-card__title {
      font-size: 13px;
      font-weight: 600;
    }

    .site-header .ai-service-card__desc {
      font-size: 12px;
      color: #666;
    }

    .site-header .mega-promo-card {
      display: none;
    }

    .site-header .ai-solutions-header {
      display: none;
    }

  }

  @media (max-width: 768px) {
    .site-topbar {
      font-size: 0.72rem;
    }

    .site-topbar .site-topbar__container {
      justify-content: center !important;
      padding-inline: 8px;
    }

    .site-topbar .site-topbar__left {
      width: 100%;
      justify-content: center;
      gap: 6px;
      flex-wrap: nowrap;
    }

    .site-topbar .topbar-item {
      font-size: 0.72rem;
      white-space: nowrap;
      gap: 4px;
    }

    .site-topbar .topbar-icon {
      width: 12px;
      height: 12px;
      flex-shrink: 0;
    }

    .site-topbar .topbar-divider {
      margin: 0 8px;
      height: 10px;
      flex-shrink: 0;
    }

    .site-topbar .site-topbar__right {
      display: none !important;
    }

  }

  @media (max-width: 575.98px) {
    .site-header nav.navbar {
      padding-block: 0.35rem;
    }

    .site-header .navbar-brand-logo > img {
      width: 180px;
      height: auto;
    }

  }

  @media (max-width: 380px) {
    .site-topbar {
      font-size: 0.65rem;
      padding: 5px 0;
    }

    .site-topbar .topbar-item {
      font-size: 0.65rem;
      gap: 3px;
    }

    .site-topbar .topbar-icon {
      width: 11px;
      height: 11px;
    }

    .site-topbar .topbar-divider {
      margin: 0 4px;
    }

  }

/* ---- AI Solutions dropdown + simple dropdown (Industries): same as the static site (main-style-v3) ---- */
.site-header .ai-service-card > div:last-child { min-width: 0; flex: 1; }
.site-header .ai-service-card__title, .site-header .ai-service-card__desc { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.site-header .ai-service-card--explore { background: rgba(7, 79, 174, 0.04); border: 1px dashed rgba(7, 79, 174, 0.3); }
.site-header .ai-service-card--explore .ai-service-card__title { color: #074fae; }
.site-header .ai-solutions-scrollable { max-height: 349px; height: 349px; overflow-y: scroll; overflow-x: hidden; padding-right: 8px; scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent; }
.site-header .ai-solutions-scrollable::-webkit-scrollbar { width: 6px; }
.site-header .ai-solutions-scrollable::-webkit-scrollbar-track { background: transparent; }
.site-header .ai-solutions-scrollable::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
.site-header .ai-solutions-scrollable::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
.site-header .ai-solutions-scrollable::-webkit-scrollbar-button { display: none; width: 0; height: 0; }
.site-header .ai-solutions-scrollable > .row { margin-right: 0; margin-left: 0; }
.site-header .ai-promo-card { height: 349px; display: flex; flex-direction: column; justify-content: space-between; padding: 18px; }
.site-header .ai-promo-card .mega-promo-card__title { font-size: 18px; margin-bottom: 4px; }
.site-header .ai-promo-card .mega-promo-card__desc { font-size: 13px; line-height: 1.45; }
.site-header .ai-promo-card .promo-btn { padding: 10px 14px; font-size: 13.5px; }
.site-header .ai-promo-card .mega-promo-card__note { font-size: 12px; }
.site-header .mega-promo-eyebrow { display: inline-flex; align-items: center; gap: 8px; background: rgba(36, 85, 232, 0.08); border: 1.5px solid rgba(36, 85, 232, 0.18); color: var(--color-primary); font-size: 0.7rem; font-weight: 700; letter-spacing: 0.16em; text-transform: uppercase; padding: 2px 8px; border-radius: 50px; margin-bottom: 6px; }
.site-header .mega-promo-eyebrow::before { content: ""; width: 6px; height: 6px; border-radius: 50%; background: var(--color-primary); flex-shrink: 0; animation: megaPromoBlink 2s ease-in-out infinite; }
@keyframes megaPromoBlink { 0%, 100% { opacity: 1; } 50% { opacity: 0.3; } }
.site-header .mega-promo-points { display: flex; flex-direction: column; }
.site-header .mega-promo-points li { display: flex; align-items: center; gap: 8px; font-size: 12.5px; color: #475569; }
.site-header .mega-promo-points svg { stroke: #074fae; flex-shrink: 0; }

.site-header .normal-dropdown { position: relative; }
.site-header .normal-dropdown-menu { border-radius: 20px; border: 1px solid rgba(0, 0, 0, 0.06); background: #fff; box-shadow: 0 24px 60px rgba(0, 0, 0, 0.12); padding: 10px; min-width: 250px; margin: 0; max-height: 349px; overflow-y: auto; overflow-x: hidden; scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent; }
.site-header .normal-dropdown-menu::-webkit-scrollbar { width: 6px; }
.site-header .normal-dropdown-menu::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
.site-header .normal-dropdown-item { display: flex; align-items: center; gap: 12px; padding: 9px 12px; border-radius: 12px; text-decoration: none; color: #1e293b; font-size: 14px; font-weight: 500; transition: background-color 0.18s ease, color 0.18s ease, transform 0.18s ease; }
.site-header .normal-dropdown-item:hover { background: rgba(7, 79, 174, 0.06); color: var(--color-primary, #074fae); transform: translateX(3px); }
.site-header .normal-dropdown-icon { width: 34px; height: 34px; min-width: 34px; border-radius: 9px; background: rgba(7, 79, 174, 0.06); color: var(--color-primary, #074fae); display: flex; align-items: center; justify-content: center; transition: background-color 0.18s ease, color 0.18s ease, transform 0.18s ease; }
.site-header .normal-dropdown-item:hover .normal-dropdown-icon { background: var(--color-primary, #074fae); color: #fff; transform: scale(1.05); }
.site-header .normal-dropdown-icon svg { width: 17px; height: 17px; stroke: currentColor; stroke-width: 1.8; fill: none; display: block; }
.site-header .normal-dropdown-label { font-size: 14px; font-weight: 500; line-height: 1.3; white-space: nowrap; }

@media (min-width: 992px) {
  .site-header .normal-dropdown:hover::after { content: ""; position: absolute; top: 100%; left: 0; width: 100%; min-width: 260px; height: 38px; background: transparent; z-index: 1049; }
  .site-header .normal-dropdown .normal-dropdown-menu { display: none; position: absolute; top: 100%; left: 0; margin-top: 30px; z-index: 1050; }
  .site-header .normal-dropdown:hover .normal-dropdown-menu { display: flex; flex-direction: column; gap: 3px; animation: megaMenuDropdown 0.25s ease forwards; }
  .site-header .normal-dropdown:hover .dropdown-caret-icon { transform: rotate(180deg); }
}

@media (max-width: 991.98px) {
  .site-header .normal-dropdown-menu { display: none; position: static; width: 100%; max-height: 0; overflow: hidden; padding: 0; margin: 0; box-shadow: none; background: transparent; border: none; border-radius: 0; animation: none; }
  .site-header .mobile-accordion-checkbox:checked ~ .normal-dropdown-menu { display: flex; flex-direction: column; gap: 4px; max-height: none; overflow: visible; padding: 8px 0; }
  .site-header .normal-dropdown-item { padding: 8px; }
  .site-header .normal-dropdown-item:hover, .site-header .normal-dropdown-item:active { transform: none; }
  .site-header .ai-solutions-scrollable { max-height: none; height: auto; overflow-y: visible; padding-right: 0; }
  .site-header .ai-promo-card { display: none; }
}
    </style>


    {{-- Content comes from Admin > Header & Footer (config/site_layout.php); markup/classes unchanged --}}
    @php
      $iconSprite = local_asset('assets/frontend/icons.svg');
      $logoUrl = \App\Services\SiteLayout::imageUrl($siteGeneral['logo'] ?? '');
      $socials = collect($siteGeneral['socials'] ?? [])->filter(fn ($s) => !empty($s['url']) && isset($socialPlatforms[$s['platform'] ?? '']));

      // Unique, CSS-safe keys for the services mega menu tabs
      $usedKeys = [];
      $serviceCategories = collect($siteHeader['services_categories'] ?? [])->values()->map(function ($cat, $i) use (&$usedKeys) {
          $key = \Illuminate\Support\Str::slug($cat['key'] ?? '') ?: (\Illuminate\Support\Str::slug($cat['label'] ?? '') ?: 'cat' . $i);
          if (in_array($key, $usedKeys, true)) {
              $key .= '-' . $i;
          }
          $usedKeys[] = $key;
          $cat['key'] = $key;
          $cat['theme'] = in_array($cat['theme'] ?? '', ['seo', 'social', 'ppc', 'webdev', 'design'], true) ? $cat['theme'] : 'seo';
          $cat['groups'] = collect($cat['groups'] ?? [])->filter(fn ($g) => !empty($g['links']))->values()->all();
          $cat['count'] = collect($cat['groups'])->sum(fn ($g) => count($g['links']));
          return $cat;
      });
      $themeDot = ['seo' => 'var(--color-primary)', 'social' => 'var(--cat-social)', 'ppc' => 'var(--cat-ppc)', 'webdev' => 'var(--cat-webdev)', 'design' => 'var(--cat-design)'];
      $dropSeen = [];
      $visibilityClass = ['mobile' => 'd-lg-none', 'desktop' => 'd-none d-lg-block', 'all' => ''];
    @endphp

    {{-- Tab show/hide + dot colours for each services category (CSS below only knows the original 5 ids) --}}
    <style>
      @foreach($serviceCategories as $cat)
      .site-header #cat-{{ $cat['key'] }}:checked ~ .category-nav-sidebar label[for="cat-{{ $cat['key'] }}"] { background: #fff; border-color: #e5e9f4; }
      .site-header #cat-{{ $cat['key'] }}:checked ~ .category-nav-sidebar label[for="cat-{{ $cat['key'] }}"] .category-nav-label { color: var(--color-primary); }
      .site-header #cat-{{ $cat['key'] }}:checked ~ .category-nav-sidebar label[for="cat-{{ $cat['key'] }}"] .category-nav-count { background: var(--color-primary-light); color: var(--color-primary); }
      .site-header #cat-{{ $cat['key'] }}:checked ~ .mega-menu-panels #panel-{{ $cat['key'] }} { display: block; }
      .site-header #panel-{{ $cat['key'] }} .service-card-dot { background: {{ $themeDot[$cat['theme']] }}; }
      @endforeach
    </style>

    <!-- menu toggle checkbox and backdrop -->
    <input type="checkbox" id="menu-toggle" class="visually-hidden-toggle" />
    <label for="menu-toggle" class="nav-drawer-backdrop"></label>

    <!-- Topbar (Non-Sticky) - on/off in Admin > Header & Footer -->
    @if(($siteHeader['topbar_visible'] ?? 'show') === 'show')
    <div id="ss-topbar" class="site-topbar">
      <div class="container-fluid site-topbar__container d-flex justify-content-between align-items-center">
        <div class="site-topbar__left d-flex align-items-center">
          @if(!empty($siteHeader['topbar_phone']))
          <a href="{{ $siteHeader['topbar_phone_link'] ?: '#' }}" class="topbar-item">
            <svg class="topbar-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><use href="{{ $iconSprite }}#call-02-stroke-rounded"></use></svg>
            <span>{{ $siteHeader['topbar_phone'] }}</span>
          </a>
          @endif
          @if(!empty($siteHeader['topbar_phone']) && !empty($siteHeader['topbar_email']))
          <span class="topbar-divider"></span>
          @endif
          @if(!empty($siteHeader['topbar_email']))
          <a href="mailto:{{ $siteHeader['topbar_email'] }}" class="topbar-item">
            <svg class="topbar-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><use href="{{ $iconSprite }}#mail-01-stroke-rounded"></use></svg>
            <span>{{ $siteHeader['topbar_email'] }}</span>
          </a>
          @endif
        </div>
        <div class="site-topbar__right d-flex align-items-center gap-3">
          @foreach($socials as $social)
          <a href="{{ $social['url'] }}" target="_blank" class="topbar-social-link" aria-label="{{ $socialPlatforms[$social['platform']]['label'] }}">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><use href="{{ $iconSprite }}#{{ $socialPlatforms[$social['platform']]['icon'] }}"></use></svg>
          </a>
          @endforeach
        </div>
      </div>
    </div>
    @endif

    <!-- navbar -->
    <header id="ss-navbar" class="site-header">
      <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
          <a class="navbar-brand navbar-brand-logo" href="/" aria-label="Go to Homepage">
            <img src="{{ $logoUrl }}" alt="{{ $siteGeneral['logo_alt'] ?? '' }}" width="220" height="40" />
          </a>
          <label for="menu-toggle" class="navbar-toggler navbar-menu-toggler" aria-label="Open navigation menu">
            <svg class="navbar-toggler-icon"><use href="{{ $iconSprite }}#menu-01-stroke-rounded"></use></svg>
          </label>
          <div class="site-navbar-drawer" id="ssNavbarMenu">
            <!-- Mobile Menu Header -->
            <div class="mobile-drawer-header d-lg-none">
              <span class="mobile-drawer-title">Menu</span>
              <label for="menu-toggle" class="mobile-drawer-close" aria-label="Close menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <use href="{{ $iconSprite }}#cancel-01-stroke-rounded"></use>
                </svg>
              </label>
            </div>

            <!-- Main Menu List -->
            <ul class="navbar-nav navbar-nav-menu">
              @foreach($siteHeader['nav_items'] ?? [] as $navItem)
                @php
                  $navType = $navItem['type'] ?? 'link';
                  $navClass = $visibilityClass[$navItem['visibility'] ?? 'all'] ?? '';
                  $dropId = null;
                  if (in_array($navType, ['services_mega', 'ai_mega'], true)) {
                      $dropBase = 'drop-' . ($navType === 'services_mega' ? 'services' : 'ai');
                      $dropSeen[$dropBase] = ($dropSeen[$dropBase] ?? 0) + 1;
                      $dropId = $dropBase . ($dropSeen[$dropBase] > 1 ? '-' . $dropSeen[$dropBase] : '');
                  }
                @endphp

                @if($navType === 'services_mega')
              <li class="nav-item dropdown mega-dropdown {{ $navClass }}">
                <!-- Checkbox for mobile accordion toggle -->
                <input type="checkbox" id="{{ $dropId }}" class="mobile-accordion-checkbox visually-hidden-toggle d-lg-none" />
                <!-- Label for mobile click toggle -->
                <label for="{{ $dropId }}" class="nav-link mobile-accordion-toggle d-lg-none">
                  {{ $navItem['label'] }} <span class="dropdown-caret-icon"><svg width="10" height="5" viewBox="0 0 10 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 1l4 4 4-4"/></svg></span>
                </label>
                <!-- Anchor link for desktop hover -->
                <a class="nav-link d-none d-lg-inline-block" href="{{ $navItem['url'] ?: '#' }}">
                  {{ $navItem['label'] }} <span class="dropdown-caret-icon"><svg width="10" height="5" viewBox="0 0 10 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 1l4 4 4-4"/></svg></span>
                </a>
                <div class="dropdown-menu mega-dropdown-menu">
                  <div class="container mega-dropdown-card p-0">
                    <!-- Top bar -->
                    <div class="mega-menu-header">
                      <div class="mega-menu-search">
                        <svg class="mega-menu-search__icon" viewBox="0 0 24 24"><use href="{{ $iconSprite }}#search-01-stroke-rounded"></use></svg>
                        <input type="text" id="mm-search" class="mega-menu-search__input" placeholder="{{ $siteHeader['services_search_placeholder'] ?? '' }}" autocomplete="off" />
                      </div>
                      @if(!empty($siteHeader['services_explore_label']))
                      <a class="mega-menu-explore-btn" href="{{ $siteHeader['services_explore_url'] ?: '#' }}">{{ $siteHeader['services_explore_label'] }}</a>
                      @endif
                    </div>

                    <!-- Body -->
                    <div class="mega-menu-body">
                      <!-- Tab Inputs -->
                      @foreach($serviceCategories as $cat)
                      <input type="radio" id="cat-{{ $cat['key'] }}" name="mega-menu-tabs" class="category-tab-radio" {{ $loop->first ? 'checked' : '' }} />
                      @endforeach

                      <!-- Sidebar -->
                      <nav class="category-nav-sidebar" aria-label="Service categories">
                        @foreach($serviceCategories as $cat)
                        <label for="cat-{{ $cat['key'] }}" class="category-nav-btn" data-cat="{{ $cat['theme'] }}">
                          <div class="category-nav-icon">
                            <svg viewBox="0 0 24 24"><use href="{{ $iconSprite }}#{{ icon_id($cat['icon'] ?? '', 'seo-stroke-rounded') }}"></use></svg>
                          </div>
                          <span class="category-nav-label">{{ $cat['label'] ?? '' }}</span><span class="category-nav-count">{{ $cat['count'] }}</span>
                        </label>
                        @endforeach
                      </nav>

                      <!-- Panels -->
                      <div class="mega-menu-panels">
                        <div class="mega-menu-search-results" id="mm-search-results"></div>

                        @foreach($serviceCategories as $cat)
                        <div class="mega-menu-panel" id="panel-{{ $cat['key'] }}">
                          <div class="mega-panel-header">
                            <div>
                              <div class="mega-panel-title">{{ $cat['title'] ?? '' }}</div>
                              <div class="mega-panel-desc">{{ $cat['description'] ?? '' }}</div>
                            </div>
                          </div>
                          @foreach($cat['groups'] as $linkGroup)
                            @if(!empty($linkGroup['title']))
                          <div class="service-subgroup">
                            <div class="service-subgroup-title">{{ $linkGroup['title'] }}</div>
                            @endif
                            <div class="service-link-grid">
                              @foreach($linkGroup['links'] as $serviceLink)
                              <a class="service-card-link" href="{{ $serviceLink['url'] ?: '#' }}"
                                ><div class="service-card-dot"></div>
                                <span class="service-card-text">{{ $serviceLink['label'] ?? '' }}</span>@if(!empty($serviceLink['badge']))<span class="service-card-badge">{{ $serviceLink['badge'] }}</span>@endif</a
                              >
                              @endforeach
                            </div>
                            @if(!empty($linkGroup['title']))
                          </div>
                            @endif
                          @endforeach
                        </div>
                        @endforeach
                      </div>
                      <!-- /mm-panels -->
                    </div>
                    <!-- /mm-body -->

                    <!-- Footer -->
                    <div class="mega-menu-footer">
                      <div class="mega-menu-tag-list">
                        @foreach($siteHeader['services_tags'] ?? [] as $tag)
                        <a class="mega-menu-tag" href="{{ $tag['url'] ?: '#' }}">{{ $tag['label'] ?? '' }}</a>
                        @endforeach
                      </div>
                      <span class="mega-menu-footer-note">{{ $siteHeader['services_footer_note'] ?? '' }}</span>
                    </div>
                  </div>
                </div>
              </li>

                @elseif($navType === 'ai_mega')
              <li class="nav-item dropdown mega-dropdown {{ $navClass }}">
                <!-- Checkbox for mobile accordion toggle -->
                <input type="checkbox" id="{{ $dropId }}" class="mobile-accordion-checkbox visually-hidden-toggle d-lg-none" />
                <!-- Label for mobile click toggle -->
                <label for="{{ $dropId }}" class="nav-link mobile-accordion-toggle d-lg-none">
                  {{ $navItem['label'] }} <span class="dropdown-caret-icon"><svg width="10" height="5" viewBox="0 0 10 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 1l4 4 4-4"/></svg></span>
                </label>
                <!-- Anchor link for desktop hover -->
                <a class="nav-link d-none d-lg-inline-block" href="{{ $navItem['url'] ?: '#' }}">
                  {{ $navItem['label'] }} <span class="dropdown-caret-icon"><svg width="10" height="5" viewBox="0 0 10 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 1l4 4 4-4"/></svg></span>
                </a>
                <div class="dropdown-menu mega-dropdown-menu">
                  <div class="container mega-dropdown-card">
                    <div class="row g-4">
                      <div class="col-12 ai-solutions-header">
                        <div>
                          <div class="mega-heading-title">{{ $siteHeader['ai_title'] ?? '' }}</div>
                          <div class="mega-heading-subtitle">{{ $siteHeader['ai_subtitle'] ?? '' }}</div>
                        </div>
                        @if(!empty($siteHeader['ai_explore_label']))
                        <a href="{{ $siteHeader['ai_explore_url'] ?: '#' }}" class="btn btn-secondary"> {{ $siteHeader['ai_explore_label'] }} </a>
                        @endif
                      </div>
                      <div class="col-12">
                        <div class="row g-4">
                          <div class="col-lg-8">
                            <div class="ai-solutions-scrollable">
                              <div class="row g-2 g-lg-3 mt-1 mt-lg-0">
                              @foreach($siteHeader['ai_cards'] ?? [] as $aiCard)
                              <div class="col-md-6 mt-lg-0">
                                <a class="ai-service-card {{ $loop->last && \Illuminate\Support\Str::startsWith($aiCard['title'] ?? '', 'Explore') ? 'ai-service-card--explore' : '' }}" href="{{ $aiCard['url'] ?: '#' }}">
                                  <div class="ai-service-card__icon">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><use href="{{ $iconSprite }}#{{ icon_id($aiCard['icon'] ?? '', 'artificial-intelligence-04-stroke-rounded') }}"></use></svg>
                                  </div>
                                  <div>
                                    <div class="ai-service-card__title">{{ $aiCard['title'] ?? '' }}</div>
                                    <div class="ai-service-card__desc">{{ $aiCard['description'] ?? '' }}</div>
                                  </div>
                                </a>
                              </div>
                              @endforeach
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-4 ps-lg-0">
                            <div class="mega-promo-card ai-promo-card">
                              <div>
                                @if(!empty($siteHeader['ai_promo_eyebrow']))
                                <span class="mega-promo-eyebrow">{{ $siteHeader['ai_promo_eyebrow'] }}</span>
                                @endif
                                <div class="mega-promo-card__title">{{ $siteHeader['ai_promo_title'] ?? '' }}</div>
                                <div class="mega-promo-card__desc">{{ $siteHeader['ai_promo_description'] ?? '' }}</div>
                                @php $promoPoints = collect($siteHeader['ai_promo_points'] ?? [])->pluck('text')->filter(); @endphp
                                @if($promoPoints->isNotEmpty())
                                <ul class="mega-promo-points list-unstyled my-2 p-0">
                                  @foreach($promoPoints as $point)
                                  <li>
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><use href="{{ $iconSprite }}#tick-01-stroke-rounded"></use></svg>
                                    <span>{{ $point }}</span>
                                  </li>
                                  @endforeach
                                </ul>
                                @endif
                              </div>
                              <div>
                                @if(!empty($siteHeader['ai_promo_primary_label']))
                                <a href="{{ $siteHeader['ai_promo_primary_url'] ?: '#' }}" class="promo-btn promo-btn--primary w-100 mt-2"> {{ $siteHeader['ai_promo_primary_label'] }} </a>
                                @endif
                                @if(!empty($siteHeader['ai_promo_secondary_label']))
                                <a href="{{ $siteHeader['ai_promo_secondary_url'] ?: '#' }}" target="_blank" class="promo-btn promo-btn--outline w-100 mt-2"> {{ $siteHeader['ai_promo_secondary_label'] }} </a>
                                @endif
                                @if(!empty($siteHeader['ai_promo_note']))
                                <div class="mega-promo-card__note mt-2 text-center"> {{ $siteHeader['ai_promo_note'] }}</div>
                                @endif
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </li>

                @elseif($navType === 'dropdown' && !empty($navItem['children']))
                  @php
                    $dropBase = 'drop-' . (\Illuminate\Support\Str::slug($navItem['label'] ?? '') ?: 'menu');
                    $dropSeen[$dropBase] = ($dropSeen[$dropBase] ?? 0) + 1;
                    $dropId = $dropBase . ($dropSeen[$dropBase] > 1 ? '-' . $dropSeen[$dropBase] : '');
                  @endphp
              <li class="nav-item dropdown normal-dropdown {{ $navClass }}">
                <!-- Checkbox for mobile accordion toggle -->
                <input type="checkbox" id="{{ $dropId }}" class="mobile-accordion-checkbox visually-hidden-toggle d-lg-none" />
                <!-- Label for mobile click toggle -->
                <label for="{{ $dropId }}" class="nav-link mobile-accordion-toggle d-lg-none">
                  {{ $navItem['label'] }} <span class="dropdown-caret-icon"><svg width="10" height="5" viewBox="0 0 10 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 1l4 4 4-4"/></svg></span>
                </label>
                <!-- Anchor link for desktop hover -->
                <a class="nav-link d-none d-lg-inline-block" href="{{ $navItem['url'] ?: '#' }}">
                  {{ $navItem['label'] }} <span class="dropdown-caret-icon"><svg width="10" height="5" viewBox="0 0 10 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 1l4 4 4-4"/></svg></span>
                </a>
                <div class="dropdown-menu normal-dropdown-menu">
                  @foreach($navItem['children'] as $child)
                  <a class="normal-dropdown-item" href="{{ $child['url'] ?: '#' }}">
                    @if(!empty($child['icon']))
                    <span class="normal-dropdown-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><use href="{{ $iconSprite }}#{{ icon_id($child['icon']) }}"></use></svg></span>
                    @endif
                    <span class="normal-dropdown-label">{{ $child['label'] ?? '' }}</span>
                  </a>
                  @endforeach
                </div>
              </li>

                @else
              <li class="nav-item {{ $navClass }}">
                <a class="nav-link" href="{{ $navItem['url'] ?: '#' }}">{{ $navItem['label'] ?? '' }}</a>
              </li>
                @endif
              @endforeach
            </ul>
            <!-- Mobile Contact Button & Socials -->
            <div class="d-lg-none mt-4 text-center">
              @if(!empty($siteHeader['mobile_cta_label']))
              <a href="{{ $siteHeader['mobile_cta_url'] ?: '#' }}" class="btn btn-primary text-decoration-none">{{ $siteHeader['mobile_cta_label'] }}</a>
              @endif
              <div class="mobile-drawer-socials d-flex justify-content-center align-items-center gap-3 mt-3 pt-3">
                @foreach($socials as $social)
                <a href="{{ $social['url'] }}" target="_blank" aria-label="{{ $socialPlatforms[$social['platform']]['label'] }}" class="mobile-social-link">
                  <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><use href="{{ $iconSprite }}#{{ $socialPlatforms[$social['platform']]['icon'] }}"></use></svg>
                </a>
                @endforeach
              </div>
            </div>
          </div>
          <!-- Desktop Contact Button -->
          <div class="d-none d-lg-flex align-items-center">
            @if(!empty($siteHeader['cta_label']))
            <a href="{{ $siteHeader['cta_url'] ?: '#' }}" class="btn btn-primary text-decoration-none">{{ $siteHeader['cta_label'] }}</a>
            @endif
          </div>
        </div>
      </nav>
    </header>

    @push('scripts')
<script>
      /* Live Services Search */
      const allServiceLinks = [];
      document.querySelectorAll(".mega-menu-panel .service-card-link").forEach((a) => {
        const panelEl = a.closest(".mega-menu-panel");
        const panelId = panelEl ? panelEl.id.replace("panel-", "") : "";
        const catEl = document.querySelector(`label[for="cat-${panelId}"] .category-nav-label`);
        const dotEl = a.querySelector(".service-card-dot");
        const dotColor = dotEl ? (window.getComputedStyle(dotEl).backgroundColor || "rgb(7, 79, 174)") : "rgb(7, 79, 174)";
        
        allServiceLinks.push({
          text: a.querySelector(".service-card-text").textContent.trim(),
          href: a.getAttribute("href"),
          cat: catEl ? catEl.textContent.trim() : panelId,
          color: dotColor,
        });
      });

      const escapeHtml = (s) =>
        String(s).replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;" })[c]);

      const searchInput = document.getElementById("mm-search");
      const searchResults = document.getElementById("mm-search-results");
      const megaMenuBody = document.querySelector(".mega-menu-body");

      if (searchInput && searchResults && megaMenuBody) {
        searchInput.addEventListener("input", function () {
          const query = this.value.trim().toLowerCase();
          if (!query) {
            searchResults.style.display = "none";
            megaMenuBody.classList.remove("is-searching");
            return;
          }
          searchResults.style.display = "grid";
          megaMenuBody.classList.add("is-searching");
          const matches = allServiceLinks.filter((item) => item.text.toLowerCase().includes(query));
          searchResults.innerHTML = matches.length
            ? matches
                .map(
                  (m) =>
                    `<a class="search-result-item" href="${escapeHtml(m.href)}"><div class="search-result-item__dot" style="background:${escapeHtml(m.color)}"></div><span class="search-result-label">${escapeHtml(m.text)}</span><span class="search-result-category">${escapeHtml(m.cat)}</span></a>`
                )
                .join("")
            : `<div class="search-result-empty">No services found for "${escapeHtml(this.value)}"</div>`;
        });
      }

      /* Keep mega menu dropdown open on clicks inside */
      document.querySelectorAll(".mega-dropdown-menu").forEach((el) => {
        el.addEventListener("click", (e) => e.stopPropagation());
      });
    </script>
@endpush
  


