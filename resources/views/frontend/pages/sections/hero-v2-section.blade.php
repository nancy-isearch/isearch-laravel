{{-- Hero - Diagonal Split CMS Showcase (v2). Converted from hero-v2.html; content comes from the page builder ($content), falling back to the original copy. --}}
<style>
/* ==========================================================================
   Hero Section - Diagonal Split CMS Showcase (v2)
   ========================================================================== */
.hero-cms {
  position: relative;
  min-height: 580px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  overflow: hidden;
  overflow-x: clip;
  background-color: #ffffff;
  padding: 20px 0;
  color: var(--text-main);
}

/* Diagonal Geometric Blue Slab */
.hero-cms .hero-slab {
  position: absolute;
  top: 0;
  left: 0;
  bottom: 0;
  width: 52%;
  background: var(--color-primary, #074fae);
  clip-path: polygon(0 0, 100% 0, 82% 100%, 0 100%);
  z-index: 0;
}

.hero-cms .hero-slab::after {
  content: "";
  position: absolute;
  inset: 0;
  background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
  pointer-events: none;
}

.hero-cms .hero-slab-glow {
  position: absolute;
  top: 0;
  left: 0;
  bottom: 0;
  width: 52%;
  clip-path: polygon(0 0, 100% 0, 82% 100%, 0 100%);
  background: radial-gradient(ellipse 60% 50% at 30% 40%, rgba(74, 144, 226, 0.45) 0%, transparent 70%);
  z-index: 0;
  pointer-events: none;
}

/* Ambient Floating Dots */
.hero-cms .hero-dot {
  position: absolute;
  border-radius: 50%;
  z-index: 0;
  pointer-events: none;
}

.hero-cms .hero-dot.d1 {
  width: 180px;
  height: 180px;
  right: -40px;
  top: -40px;
  background: #d0e2f8;
  opacity: 0.5;
}

.hero-cms .hero-dot.d2 {
  width: 100px;
  height: 100px;
  right: 40px;
  bottom: 60px;
  background: #d0e2f8;
  opacity: 0.35;
}

.hero-cms .hero-dot.d3 {
  width: 60px;
  height: 60px;
  right: 200px;
  top: 80px;
  background: #e8f0fb;
  opacity: 0.3;
}

/* Main Grid Layout */
.hero-cms .hero-inner {
  position: relative;
  z-index: 2;
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
  gap: 0;
  align-items: center;
  min-width: 0;
  width: 100%;
}

/* Left Column Content */
.hero-cms .hero-left {
  padding: 80px 60px 80px 0;
  color: #ffffff;
  min-width: 0;
}

.hero-cms .hero-title {
  font-family: var(--font-headings);
  font-size: var(--font-size-hero, clamp(2rem, 4.5vw, 3.25rem));
  font-weight: 600;
  line-height: 1.14;
  letter-spacing: -0.03em;
  color: #ffffff;
  margin-bottom: 20px;
}

.hero-cms .hero-title-highlight {
  color: rgba(255, 255, 255, 0.82);
  display: block;
}

.hero-cms .hero-desc {
  font-family: var(--font-body);
  font-size: 1.05rem;
  font-weight: 400;
  line-height: 1.65;
  color: rgba(255, 255, 255, 0.88);
  margin-bottom: 32px;
  max-width: 480px;
}

/* Call to Action Buttons */
.hero-cms .hero-btns {
  display: flex;
  gap: 14px;
  flex-wrap: wrap;
  align-items: center;
  margin-bottom: 36px;
}

.hero-cms .btn-hero-white {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  background: #ffffff;
  color: var(--color-primary, #074fae);
  font-family: var(--font-headings);
  font-size: 0.9375rem;
  font-weight: 600;
  line-height: 1.25;
  padding: 10px 28px;
  border-radius: var(--radius-pill, 100px);
  border: 1px solid transparent;
  cursor: pointer;
  text-decoration: none;
  white-space: nowrap;
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
  transition: var(--transition-smooth, all 0.3s cubic-bezier(0.4, 0, 0.2, 1));
}

.hero-cms .btn-hero-white:hover {
  background: #f8fafc;
  color: var(--color-primary-dark, #053d8a);
  transform: translateY(-2px);
  box-shadow: 0 8px 22px rgba(0, 0, 0, 0.18);
}

.hero-cms .btn-hero-glass {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  background: rgba(255, 255, 255, 0.08);
  color: #ffffff;
  font-family: var(--font-headings);
  font-size: 0.9375rem;
  font-weight: 500;
  line-height: 1.25;
  padding: 10px 28px;
  border-radius: var(--radius-pill, 100px);
  border: 1.5px solid rgba(255, 255, 255, 0.45);
  cursor: pointer;
  text-decoration: none;
  white-space: nowrap;
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  transition: var(--transition-smooth, all 0.3s cubic-bezier(0.4, 0, 0.2, 1));
}

.hero-cms .btn-hero-glass:hover {
  background: #ffffff;
  color: var(--color-primary, #074fae);
  border-color: #ffffff;
  transform: translateY(-2px);
  box-shadow: 0 8px 22px rgba(0, 0, 0, 0.2);
}

/* Trust Strip */
.hero-cms .hero-trust {
  display: flex;
  align-items: center;
  gap: 14px;
  flex-wrap: wrap;
}

.hero-cms .hero-trust-avatars {
  display: flex;
  flex-shrink: 0;
}

.hero-cms .hero-trust-avatars img {
  width: 34px;
  height: 34px;
  border-radius: 50%;
  border: 2px solid rgba(255, 255, 255, 0.5);
  object-fit: cover;
  margin-left: -10px;
  background: #cbd5e1;
}

.hero-cms .hero-trust-avatars img:first-child {
  margin-left: 0;
}

.hero-cms .hero-trust-text {
  font-family: var(--font-body);
  font-size: 0.8125rem;
  color: rgba(255, 255, 255, 0.85);
  line-height: 1.4;
}

.hero-cms .hero-trust-text strong {
  color: #ffffff;
  font-weight: 600;
}

/* Right Column Content */
.hero-cms .hero-right {
  padding: 60px 0 60px 70px;
  min-width: 0;
}

/* Platform Switcher Tabs - Sleek Compact Segmented Control with Snap Scroll */
.hero-cms .platform-tabs {
  display: flex;
  align-items: center;
  gap: 3px;
  flex-wrap: nowrap;
  overflow-x: auto;
  scroll-snap-type: x mandatory;
  scroll-behavior: smooth;
  -webkit-overflow-scrolling: touch;
  scrollbar-width: none;
  -ms-overflow-style: none;
  padding: 3px;
  background: #f1f5f9;
  border: 1px solid #e2e8f0;
  border-radius: var(--radius-pill, 100px);
  width: fit-content;
  max-width: 100%;
  margin-bottom: 18px;
}

.hero-cms .platform-tabs::-webkit-scrollbar {
  display: none;
  width: 0;
  height: 0;
}

.hero-cms .ptab {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 5px 13px;
  border-radius: var(--radius-pill, 100px);
  border: 1px solid transparent;
  font-family: var(--font-headings);
  font-size: 0.75rem;
  font-weight: 500;
  line-height: 1.25;
  cursor: pointer;
  background: transparent;
  color: #64748b;
  user-select: none;
  flex-shrink: 0;
  scroll-snap-align: start;
  transition: var(--transition-smooth, all 0.2s ease);
}

.hero-cms .ptab svg {
  width: 13px;
  height: 13px;
  flex-shrink: 0;
  stroke: #64748b;
  transition: stroke 0.2s ease;
}

.hero-cms .ptab:hover {
  color: var(--color-primary, #074fae);
  background: rgba(255, 255, 255, 0.6);
}

.hero-cms .ptab:hover svg {
  stroke: var(--color-primary, #074fae);
}

.hero-cms .ptab.active {
  background: #ffffff;
  color: var(--color-primary, #074fae);
  font-weight: 600;
  border-color: rgba(7, 79, 174, 0.1);
  box-shadow: 0 1px 4px rgba(15, 23, 42, 0.08);
}

.hero-cms .ptab.active svg {
  stroke: var(--color-primary, #074fae);
}

/* CMS Mockup Card */
.hero-cms .cms-card {
  background: #ffffff;
  border: 1px solid var(--border-light, #dde6f5);
  border-radius: var(--radius-2xl, 20px);
  box-shadow: 0 20px 60px rgba(7, 79, 174, 0.18);
  overflow: hidden;
  min-width: 0;
  max-width: 100%;
  width: 100%;
}

/* Mockup Browser Bar */
.hero-cms .cms-bar {
  background: #f1f5f9;
  padding: 10px 16px;
  display: flex;
  align-items: center;
  gap: 10px;
  border-bottom: 1px solid var(--border-light, #dde6f5);
  min-width: 0;
}

.hero-cms .cms-bar-dots {
  display: flex;
  gap: 5px;
  flex-shrink: 0;
}

.hero-cms .cms-bar-dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
}

.hero-cms .cms-bar-dot:nth-child(1) { background: #ef4444; }
.hero-cms .cms-bar-dot:nth-child(2) { background: #f59e0b; }
.hero-cms .cms-bar-dot:nth-child(3) { background: #22c55e; }

.hero-cms .cms-url {
  flex: 1;
  min-width: 0;
  background: #ffffff;
  border: 1px solid var(--border-light, #dde6f5);
  border-radius: 6px;
  padding: 4px 12px;
  font-family: var(--font-body);
  font-size: 0.6875rem;
  color: var(--text-muted, #64748b);
  display: flex;
  align-items: center;
  gap: 6px;
}

.hero-cms .cms-url span {
  min-width: 0;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.hero-cms .cms-url svg {
  flex-shrink: 0;
  stroke: #16a34a;
}

/* Panels */
.hero-cms .cms-panel {
  display: none;
}

.hero-cms .cms-panel.active {
  display: block;
}

/* WordPress Layout */
.hero-cms .wp-layout {
  display: grid;
  grid-template-columns: 180px 1fr;
  min-height: 280px;
}

.hero-cms .wp-sidebar {
  background: #1d2327;
  padding: 14px 0;
}

.hero-cms .wp-menu-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 9px 16px;
  font-family: var(--font-body);
  font-size: 0.6875rem;
  font-weight: 500;
  color: rgba(255, 255, 255, 0.65);
  cursor: default;
  transition: 0.2s ease;
}

.hero-cms .wp-menu-item svg {
  width: 14px;
  height: 14px;
  stroke: rgba(255, 255, 255, 0.5);
  flex-shrink: 0;
  transition: 0.2s ease;
}

.hero-cms .wp-menu-item.active,
.hero-cms .wp-menu-item:hover {
  background: rgba(255, 255, 255, 0.08);
  color: #ffffff;
}

.hero-cms .wp-menu-item.active svg,
.hero-cms .wp-menu-item:hover svg {
  stroke: #ffffff;
}

.hero-cms .wp-content {
  padding: 18px;
  background: #f0f0f1;
}

.hero-cms .wp-topbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 14px;
}

.hero-cms .wp-page-title {
  font-family: var(--font-headings);
  font-size: 1.15rem;
  font-weight: 600;
  color: #1d2327;
}

.hero-cms .wp-btn {
  background: #2271b1;
  color: #ffffff;
  font-size: 0.6875rem;
  font-weight: 600;
  padding: 6px 14px;
  border-radius: 4px;
  cursor: default;
}

.hero-cms .wp-blocks {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 8px;
  margin-bottom: 10px;
}

.hero-cms .wp-block {
  background: #ffffff;
  border-radius: 6px;
  padding: 10px;
  font-size: 0.6875rem;
  color: var(--text-muted, #5a6a85);
  border: 1px solid #dde6f5;
}

.hero-cms .wp-block strong {
  display: block;
  font-size: 1.125rem;
  font-weight: 600;
  color: var(--color-primary, #074fae);
  margin-bottom: 2px;
}

.hero-cms .wp-metric-row {
  display: flex;
  gap: 6px;
}

.hero-cms .wp-metric {
  flex: 1;
  background: #ffffff;
  border-radius: 6px;
  padding: 8px;
  border: 1px solid #dde6f5;
  text-align: center;
}

.hero-cms .wp-metric .v {
  font-size: 0.9375rem;
  font-weight: 600;
  color: var(--color-primary, #074fae);
}

.hero-cms .wp-metric .l {
  font-size: 0.625rem;
  color: var(--text-muted, #5a6a85);
}

/* Generic Panel Layout (Shopify, Drupal, Custom CMS) */
.hero-cms .cms-generic {
  padding: 18px;
}

.hero-cms .cg-header {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 16px;
  padding-bottom: 12px;
  border-bottom: 1px solid var(--border-light, #dde6f5);
}

.hero-cms .cg-logo {
  width: 32px;
  height: 32px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 0.875rem;
  font-weight: 600;
  color: #ffffff;
  flex-shrink: 0;
}

.hero-cms .cg-name {
  font-family: var(--font-headings);
  font-size: 0.875rem;
  font-weight: 600;
  color: var(--text-dark, #0f172a);
}

.hero-cms .cg-version {
  font-size: 0.6875rem;
  color: var(--text-muted, #64748b);
}

.hero-cms .cg-stats {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 8px;
  margin-bottom: 14px;
}

.hero-cms .cg-stat {
  background: var(--bg-surface, #f4f7fc);
  border-radius: 8px;
  padding: 10px;
  text-align: center;
}

.hero-cms .cg-stat .v {
  font-size: 1.05rem;
  font-weight: 600;
  color: var(--color-primary, #074fae);
  line-height: 1;
}

.hero-cms .cg-stat .l {
  font-size: 0.625rem;
  color: var(--text-muted, #64748b);
  margin-top: 3px;
}

.hero-cms .cg-bars {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.hero-cms .cg-bar-row {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 0.6875rem;
  color: var(--text-muted, #64748b);
}

.hero-cms .cg-bar-label {
  width: 80px;
  flex-shrink: 0;
}

.hero-cms .cg-bar-track {
  flex: 1;
  height: 6px;
  background: var(--border-light, #dde6f5);
  border-radius: 3px;
  overflow: hidden;
}

.hero-cms .cg-bar-fill {
  height: 100%;
  border-radius: 3px;
  background: var(--color-primary, #074fae);
  width: var(--w, 100%);
}

.hero-cms .cg-bar-pct {
  width: 34px;
  text-align: right;
  font-weight: 600;
  color: var(--text-dark, #0f172a);
}

/* Responsive Breakpoints */
@media (max-width: 1100px) {
  .hero-cms .hero-slab {
    width: 55%;
  }
  .hero-cms .hero-slab-glow {
    width: 55%;
  }
  .hero-cms .hero-left {
    padding: 70px 30px 70px 0;
  }
  .hero-cms .hero-right {
    padding: 50px 0 50px 30px;
  }
}

@media (max-width: 991px) {
  .hero-cms {
    min-height: auto;
    padding: 40px 0 50px;
  }
  .hero-cms .hero-inner {
    grid-template-columns: minmax(0, 1fr);
    gap: 36px;
  }
  .hero-cms .hero-slab {
    width: 100%;
    clip-path: none;
    height: 100%;
  }
  .hero-cms .hero-slab-glow {
    width: 100%;
    clip-path: none;
    height: 60%;
  }
  .hero-cms .hero-left {
    padding: 20px 0 0;
    max-width: 100%;
    width: 100%;
  }
  .hero-cms .hero-right {
    padding: 0;
    max-width: 100%;
    width: 100%;
  }
  .hero-cms .hero-dot.d1,
  .hero-cms .hero-dot.d2,
  .hero-cms .hero-dot.d3 {
    display: none;
  }
  .hero-cms .platform-tabs {
    background: rgba(255, 255, 255, 0.14);
    border-color: rgba(255, 255, 255, 0.22);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    width: fit-content;
    max-width: 100%;
  }
  .hero-cms .ptab {
    background: transparent;
    color: rgba(255, 255, 255, 0.85);
    border-color: transparent;
  }
  .hero-cms .ptab svg {
    stroke: rgba(255, 255, 255, 0.85);
  }
  .hero-cms .ptab:hover {
    color: #ffffff;
    background: rgba(255, 255, 255, 0.16);
  }
  .hero-cms .ptab:hover svg {
    stroke: #ffffff;
  }
  .hero-cms .ptab.active {
    background: #ffffff;
    color: var(--color-primary, #074fae);
    border-color: #ffffff;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.16);
  }
  .hero-cms .ptab.active svg {
    stroke: var(--color-primary, #074fae);
  }
}

@media (max-width: 768px) {
  .hero-cms .hero-title {
    font-size: clamp(1.85rem, 5.5vw, 2.35rem);
    line-height: 1.18;
    margin-bottom: 16px;
  }
  .hero-cms .hero-desc {
    font-size: 0.95rem;
    line-height: 1.55;
    margin-bottom: 24px;
  }
  .hero-cms .hero-btns {
    gap: 12px;
  }
}

@media (max-width: 576px) {
  .hero-cms {
    padding: 30px 0 40px;
  }
  .hero-cms .hero-title {
    font-size: clamp(1.65rem, 6.5vw, 2rem);
    line-height: 1.2;
    margin-bottom: 14px;
  }
  .hero-cms .hero-desc {
    font-size: 0.9rem;
    line-height: 1.5;
    margin-bottom: 20px;
  }
  .hero-cms .hero-btns {
    flex-direction: column;
    align-items: stretch;
    gap: 10px;
  }
  .hero-cms .hero-btns .btn-hero-white,
  .hero-cms .hero-btns .btn-hero-glass {
    text-align: center;
    width: 100%;
  }
  .hero-cms .wp-layout {
    grid-template-columns: minmax(0, 1fr);
  }
  .hero-cms .wp-sidebar {
    display: flex;
    overflow-x: auto;
    padding: 8px 12px;
    gap: 6px;
    scrollbar-width: none;
    -ms-overflow-style: none;
  }
  .hero-cms .wp-sidebar::-webkit-scrollbar {
    display: none;
  }
  .hero-cms .wp-menu-item {
    padding: 6px 10px;
    white-space: nowrap;
    border-radius: 4px;
    flex-shrink: 0;
  }
  .hero-cms .wp-content {
    padding: 14px 12px;
  }
  .hero-cms .cms-generic {
    padding: 14px 12px;
  }
  .hero-cms .cg-stats {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 420px) {
  .hero-cms .hero-title {
    font-size: 1.55rem;
  }
  .hero-cms .hero-trust {
    gap: 10px;
  }
  .hero-cms .hero-trust-text {
    font-size: 0.76rem;
  }
  .hero-cms .wp-blocks {
    grid-template-columns: 1fr;
    gap: 6px;
  }
  .hero-cms .wp-metric-row {
    gap: 4px;
  }
  .hero-cms .wp-metric {
    padding: 6px 4px;
  }
  .hero-cms .wp-metric .v {
    font-size: 0.85rem;
  }
  .hero-cms .wp-metric .l {
    font-size: 0.58rem;
  }
  .hero-cms .cg-stats {
    grid-template-columns: 1fr 1fr;
    gap: 6px;
  }
  .hero-cms .cg-stat {
    padding: 8px 4px;
  }
  .hero-cms .cg-stat .v {
    font-size: 0.95rem;
  }
}
</style>

@php
    $content = $content ?? [];
    $get = fn ($key, $default) => filled($content[$key] ?? null) ? $content[$key] : $default;
    $iconSprite = local_asset('assets/frontend/icons.svg');
    $uid = 'hcms-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));

    // assets/..., http(s)://... or an admin upload stored under storage/
    $imageUrl = fn ($raw) => \Illuminate\Support\Str::startsWith($raw, ['http://', 'https://', '/assets/', 'assets/', 'storage/', '/storage/'])
        ? asset(ltrim($raw, '/'))
        : asset('storage/' . ltrim($raw, '/'));

    $avatars = collect(!empty($content['trust_avatars']) ? $content['trust_avatars'] : [
            ['image' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=80&q=80'],
            ['image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&q=80'],
            ['image' => 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=80&q=80'],
            ['image' => 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?w=80&q=80'],
        ])
        ->filter(fn ($avatar) => filled($avatar['image'] ?? null))
        ->map(fn ($avatar) => $imageUrl($avatar['image']))
        ->values();

    $primaryText = $get('primary_btn_text', 'Get Free CMS Audit');
    $primaryLink = trim(strip_tags($content['primary_btn_link'] ?? ''));
    $secondaryText = $get('secondary_btn_text', 'Explore Services');
    $secondaryLink = trim(strip_tags($get('secondary_btn_link', '#services')));
    $trustText = $get('trust_text', '<strong>200+ websites</strong> powered by our CMS solutions.');
@endphp

<section class="hero-cms" id="{{ strip_tags($get('section_id', 'hero')) }}" data-hero-cms="{{ $uid }}" aria-labelledby="{{ $uid }}-title">
    <div class="hero-slab" aria-hidden="true"></div>
    <div class="hero-slab-glow" aria-hidden="true"></div>
    <div class="hero-dot d1" aria-hidden="true"></div>
    <div class="hero-dot d2" aria-hidden="true"></div>
    <div class="hero-dot d3" aria-hidden="true"></div>

    <div class="container-fluid">
        <div class="hero-inner">
            <div class="hero-left">
                <div class="badge badge-white">{!! $get('badge', 'CMS Development &amp; Management') !!}</div>
                <h1 class="hero-title" id="{{ $uid }}-title">
                    {!! $get('heading', 'Build. Manage.<br />') !!}
                    @if(filled($content['heading_highlight'] ?? null) || blank($content['heading'] ?? null))
                        <span class="hero-title-highlight">{!! $get('heading_highlight', 'Scale Your Content.') !!}</span>
                    @endif
                </h1>
                <p class="hero-desc">
                    {!! $get('description', 'Your website should move at your pace. New page idea? It should go live in minutes. Product update? Done without calling anyone. Blog post? Up and running the same day.') !!}
                </p>
                <div class="hero-btns">
                    @if($primaryLink !== '')
                        <a href="{{ $primaryLink }}" class="btn-hero-white">{!! $primaryText !!}</a>
                    @else
                        {{-- No link: opens the site-wide enquiry popup like the other heroes --}}
                        <button type="button" class="btn-hero-white openPopupBtn">{!! $primaryText !!}</button>
                    @endif
                    @if(filled(strip_tags($secondaryText)))
                        <a href="{{ $secondaryLink ?: '#' }}" class="btn-hero-glass">{!! $secondaryText !!}</a>
                    @endif
                </div>
                @if($avatars->isNotEmpty() || filled(strip_tags($trustText)))
                <div class="hero-trust">
                    @if($avatars->isNotEmpty())
                    <div class="hero-trust-avatars" aria-hidden="true">
                        @foreach($avatars as $src)
                            <img src="{{ $src }}" alt="" width="34" height="34" loading="lazy" decoding="async" />
                        @endforeach
                    </div>
                    @endif
                    <div class="hero-trust-text">{!! $trustText !!}</div>
                </div>
                @endif
            </div>

          <!-- Right Column: Interactive CMS Mockup & Tab Switcher -->
          <div class="hero-right">
            <!-- Platform tab switcher -->
            <div class="platform-tabs" id="{{ $uid }}-tabs" role="tablist" aria-label="CMS Platforms">
              <button type="button" class="ptab active" role="tab" aria-selected="true" aria-controls="{{ $uid }}-panel-wp" id="{{ $uid }}-tab-wp" data-panel="wp">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <use href="{{ $iconSprite }}#wordpress-stroke-rounded"></use>
                </svg>
                <span>WordPress</span>
              </button>
              <button type="button" class="ptab" role="tab" aria-selected="false" aria-controls="{{ $uid }}-panel-shopify" id="{{ $uid }}-tab-shopify" data-panel="shopify">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <use href="{{ $iconSprite }}#shopify-stroke-rounded"></use>
                </svg>
                <span>Shopify</span>
              </button>
              <button type="button" class="ptab" role="tab" aria-selected="false" aria-controls="{{ $uid }}-panel-drupal" id="{{ $uid }}-tab-drupal" data-panel="drupal">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <use href="{{ $iconSprite }}#drupal-icon"></use>
                </svg>
                <span>Drupal</span>
              </button>
              <button type="button" class="ptab" role="tab" aria-selected="false" aria-controls="{{ $uid }}-panel-custom" id="{{ $uid }}-tab-custom" data-panel="custom">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <use href="{{ $iconSprite }}#code-simple-stroke-rounded"></use>
                </svg>
                <span>Custom CMS</span>
              </button>
            </div>

            <!-- CMS MOCKUP CARD -->
            <div class="cms-card">
              <!-- Browser bar -->
              <div class="cms-bar">
                <div class="cms-bar-dots" aria-hidden="true">
                  <div class="cms-bar-dot"></div>
                  <div class="cms-bar-dot"></div>
                  <div class="cms-bar-dot"></div>
                </div>
                <div class="cms-url">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <use href="{{ $iconSprite }}#square-lock-01-stroke-rounded"></use>
                  </svg>
                  <span id="{{ $uid }}-cmsUrlBar">yourdomain.com/wp-admin</span>
                </div>
              </div>

              <!-- WordPress Panel -->
              <div class="cms-panel active" id="{{ $uid }}-panel-wp" role="tabpanel" aria-labelledby="{{ $uid }}-tab-wp">
                <div class="wp-layout">
                  <div class="wp-sidebar" aria-label="WordPress Navigation">
                    <div class="wp-menu-item active">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <use href="{{ $iconSprite }}#dashboard-square-01-stroke-rounded"></use>
                      </svg>
                      <span>Dashboard</span>
                    </div>
                    <div class="wp-menu-item">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <use href="{{ $iconSprite }}#google-doc-stroke-rounded"></use>
                      </svg>
                      <span>Posts</span>
                    </div>
                    <div class="wp-menu-item">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <use href="{{ $iconSprite }}#web-design-01-stroke-rounded"></use>
                      </svg>
                      <span>Pages</span>
                    </div>
                    <div class="wp-menu-item">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <use href="{{ $iconSprite }}#shopping-bag-03-stroke-rounded"></use>
                      </svg>
                      <span>WooCommerce</span>
                    </div>
                    <div class="wp-menu-item">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <use href="{{ $iconSprite }}#layer-stroke-rounded"></use>
                      </svg>
                      <span>Plugins</span>
                    </div>
                    <div class="wp-menu-item">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <use href="{{ $iconSprite }}#change-screen-mode-stroke-rounded"></use>
                      </svg>
                      <span>Appearance</span>
                    </div>
                    <div class="wp-menu-item">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <use href="{{ $iconSprite }}#settings-01-stroke-rounded"></use>
                      </svg>
                      <span>Settings</span>
                    </div>
                  </div>
                  <div class="wp-content">
                    <div class="wp-topbar">
                      <span class="wp-page-title">Dashboard</span>
                      <span class="wp-btn">+ New Post</span>
                    </div>
                    <div class="wp-blocks">
                      <div class="wp-block"><strong>1,284</strong>Total Posts Published</div>
                      <div class="wp-block"><strong>48.6K</strong>Monthly Visitors</div>
                      <div class="wp-block"><strong>236</strong>Pages Indexed</div>
                      <div class="wp-block"><strong>99.9%</strong>Uptime This Month</div>
                    </div>
                    <div class="wp-metric-row">
                      <div class="wp-metric">
                        <div class="v">94</div>
                        <div class="l">Performance Score</div>
                      </div>
                      <div class="wp-metric">
                        <div class="v">1.2s</div>
                        <div class="l">Load Time</div>
                      </div>
                      <div class="wp-metric">
                        <div class="v">A+</div>
                        <div class="l">SEO Score</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Shopify Panel -->
              <div class="cms-panel" id="{{ $uid }}-panel-shopify" role="tabpanel" aria-labelledby="{{ $uid }}-tab-shopify">
                <div class="cms-generic">
                  <div class="cg-header">
                    <div class="cg-logo" style="background: #96bf48;" aria-hidden="true">
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <use href="{{ $iconSprite }}#shopify-stroke-rounded"></use>
                      </svg>
                    </div>
                    <div>
                      <div class="cg-name">Shopify Admin</div>
                      <div class="cg-version">Store Manager &middot; v2025</div>
                    </div>
                  </div>
                  <div class="cg-stats">
                    <div class="cg-stat">
                      <div class="v">&#8377;8.4L</div>
                      <div class="l">Monthly Revenue</div>
                    </div>
                    <div class="cg-stat">
                      <div class="v">342</div>
                      <div class="l">Orders Today</div>
                    </div>
                    <div class="cg-stat">
                      <div class="v">2,140</div>
                      <div class="l">Active Products</div>
                    </div>
                    <div class="cg-stat">
                      <div class="v">4.1%</div>
                      <div class="l">Conv. Rate</div>
                    </div>
                  </div>
                  <div class="cg-bars">
                    <div class="cg-bar-row">
                      <span class="cg-bar-label">Organic</span>
                      <div class="cg-bar-track"><div class="cg-bar-fill" style="--w: 68%; width: 68%;"></div></div>
                      <span class="cg-bar-pct">68%</span>
                    </div>
                    <div class="cg-bar-row">
                      <span class="cg-bar-label">Direct</span>
                      <div class="cg-bar-track"><div class="cg-bar-fill" style="--w: 44%; width: 44%; background: #ff6b2b;"></div></div>
                      <span class="cg-bar-pct">44%</span>
                    </div>
                    <div class="cg-bar-row">
                      <span class="cg-bar-label">Social</span>
                      <div class="cg-bar-track"><div class="cg-bar-fill" style="--w: 31%; width: 31%; background: #96bf48;"></div></div>
                      <span class="cg-bar-pct">31%</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Drupal Panel -->
              <div class="cms-panel" id="{{ $uid }}-panel-drupal" role="tabpanel" aria-labelledby="{{ $uid }}-tab-drupal">
                <div class="cms-generic">
                  <div class="cg-header">
                    <div class="cg-logo" style="background: #0678be;" aria-hidden="true">
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <use href="{{ $iconSprite }}#drupal-icon"></use>
                      </svg>
                    </div>
                    <div>
                      <div class="cg-name">Drupal Admin</div>
                      <div class="cg-version">Content Manager &middot; v10.3</div>
                    </div>
                  </div>
                  <div class="cg-stats">
                    <div class="cg-stat">
                      <div class="v">640</div>
                      <div class="l">Content Items</div>
                    </div>
                    <div class="cg-stat">
                      <div class="v">18</div>
                      <div class="l">Content Types</div>
                    </div>
                    <div class="cg-stat">
                      <div class="v">4</div>
                      <div class="l">Languages</div>
                    </div>
                    <div class="cg-stat">
                      <div class="v">99.9%</div>
                      <div class="l">Uptime</div>
                    </div>
                  </div>
                  <div class="cg-bars">
                    <div class="cg-bar-row">
                      <span class="cg-bar-label">Articles</span>
                      <div class="cg-bar-track"><div class="cg-bar-fill" style="--w: 74%; width: 74%;"></div></div>
                      <span class="cg-bar-pct">74%</span>
                    </div>
                    <div class="cg-bar-row">
                      <span class="cg-bar-label">Pages</span>
                      <div class="cg-bar-track"><div class="cg-bar-fill" style="--w: 52%; width: 52%; background: #0678be;"></div></div>
                      <span class="cg-bar-pct">52%</span>
                    </div>
                    <div class="cg-bar-row">
                      <span class="cg-bar-label">Media</span>
                      <div class="cg-bar-track"><div class="cg-bar-fill" style="--w: 38%; width: 38%; background: #64748b;"></div></div>
                      <span class="cg-bar-pct">38%</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Custom CMS Panel -->
              <div class="cms-panel" id="{{ $uid }}-panel-custom" role="tabpanel" aria-labelledby="{{ $uid }}-tab-custom">
                <div class="cms-generic">
                  <div class="cg-header">
                    <div class="cg-logo" style="background: var(--color-primary, #074fae);" aria-hidden="true">&#10022;</div>
                    <div>
                      <div class="cg-name">Custom Headless CMS</div>
                      <div class="cg-version">Built by iSearch Solution</div>
                    </div>
                  </div>
                  <div class="cg-stats">
                    <div class="cg-stat">
                      <div class="v">&infin;</div>
                      <div class="l">Content Types</div>
                    </div>
                    <div class="cg-stat">
                      <div class="v">API</div>
                      <div class="l">REST + GraphQL</div>
                    </div>
                    <div class="cg-stat">
                      <div class="v">CDN</div>
                      <div class="l">Edge Delivery</div>
                    </div>
                    <div class="cg-stat">
                      <div class="v">100%</div>
                      <div class="l">Your Brand</div>
                    </div>
                  </div>
                  <div class="cg-bars">
                    <div class="cg-bar-row">
                      <span class="cg-bar-label">Performance</span>
                      <div class="cg-bar-track"><div class="cg-bar-fill" style="--w: 96%; width: 96%;"></div></div>
                      <span class="cg-bar-pct">96%</span>
                    </div>
                    <div class="cg-bar-row">
                      <span class="cg-bar-label">Flexibility</span>
                      <div class="cg-bar-track"><div class="cg-bar-fill" style="--w: 100%; width: 100%; background: #ff6b2b;"></div></div>
                      <span class="cg-bar-pct">100%</span>
                    </div>
                    <div class="cg-bar-row">
                      <span class="cg-bar-label">SEO-Ready</span>
                      <div class="cg-bar-track"><div class="cg-bar-fill" style="--w: 98%; width: 98%; background: #22c55e;"></div></div>
                      <span class="cg-bar-pct">98%</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- /cms-card -->
          </div>
        </div>
    </div>
</section>

<script>
    (function () {
        // Scoped to this section so several heroes/tab widgets on one page don't clash
        var root = document.querySelector('[data-hero-cms="{{ $uid }}"]');
        if (!root) return;

        var urlMap = {
            wp: "yourdomain.com/wp-admin",
            shopify: "yourdomain.myshopify.com/admin",
            drupal: "yourdomain.com/admin/content",
            custom: "cms.yourdomain.com/dashboard"
        };
        var tabs = root.querySelectorAll(".ptab");
        var panels = root.querySelectorAll(".cms-panel");
        var urlBar = document.getElementById("{{ $uid }}-cmsUrlBar");

        tabs.forEach(function (tab) {
            tab.addEventListener("click", function () {
                var panelKey = tab.dataset.panel;

                tabs.forEach(function (t) {
                    t.classList.remove("active");
                    t.setAttribute("aria-selected", "false");
                });
                panels.forEach(function (p) { p.classList.remove("active"); });

                tab.classList.add("active");
                tab.setAttribute("aria-selected", "true");

                var tabsContainer = tab.closest(".platform-tabs");
                if (tabsContainer && tabsContainer.scrollWidth > tabsContainer.clientWidth) {
                    var scrollOffset = tab.offsetLeft - tabsContainer.offsetLeft - (tabsContainer.clientWidth / 2) + (tab.clientWidth / 2);
                    tabsContainer.scrollTo({ left: scrollOffset, behavior: "smooth" });
                }

                var activePanel = document.getElementById("{{ $uid }}-panel-" + panelKey);
                if (activePanel) activePanel.classList.add("active");
                if (urlBar && urlMap[panelKey]) urlBar.textContent = urlMap[panelKey];
            });
        });
    })();
</script>
