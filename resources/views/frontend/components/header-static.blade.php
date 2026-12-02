{{--
    Static header copied from the live site, used on the home page for now
    (home.blade.php sets @section('static_header', true)). To switch the home
    page to the dynamic header (Admin > Header & Footer), remove that line.
--}}
<style>
/* Mobile menu rules that exist only in main-style-V2.min.css */
.mobile-drop[aria-expanded="true"] span,#drop-services:checked+.mobile-drop span,#drop-ai:checked+.mobile-drop span{transform:rotate(45deg)}
.menu-backdrop{position:fixed;top:0;left:0;width:100vw;height:100vh;background-color:rgb(0 0 0 / .5);z-index:1040;opacity:0;visibility:hidden;transition:opacity 0.3s ease-in-out,visibility 0.3s ease-in-out}
#menu-toggle:checked~.menu-backdrop{opacity:1;visibility:visible}
#menu-toggle:checked~#ss-mobile-navbar #mobileMenu{transform:none;visibility:visible}
body:has(#menu-toggle:checked){overflow:hidden}
label.navbar-toggler,label.btn-close,label.mobile-drop{cursor:pointer;user-select:none}
#menu-toggle:focus-visible~#ss-navbar label.navbar-toggler{outline:2px solid #0d6efd;outline-offset:2px}
.collapse-css{max-height:0;overflow:hidden;transition:max-height 0.3s ease-in-out}
#drop-services:checked~#mServices,#drop-ai:checked~#mAI{max-height:1000px}
</style>
<!-- menu toggle checkbox and backdrop -->
<input type="checkbox" id="menu-toggle" style="position: absolute; opacity: 0; pointer-events: none; width: 0; height: 0;" />
<label for="menu-toggle" class="menu-backdrop"></label>
<!-- navbar -->
<div id="ss-navbar">
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand is-logo" href="/" aria-label="Go to Homepage">
        <img src="{{ asset('assets/frontend/svg/isearch-solution-logo.svg') }}" alt="iSearch solution logo" width="220" height="40" loading="eager" decoding="async" fetchpriority="high" />
      </a>
      <label for="menu-toggle" class="navbar-toggler is-toggler" aria-label="Open navigation menu">
        <svg class="icon--cc"><use href="{{ local_asset('assets/frontend/icons.svg') }}#menu-01-stroke-rounded"></use></svg>
      </label>
      <div class="collapse navbar-collapse justify-content-end me-4 d-none d-lg-flex">
        <ul class="navbar-nav is-nav">
          <li class="nav-item">
            <a class="nav-link" href="/corporate/who-we-are.html">About Us</a>
          </li>
          <li class="nav-item dropdown is-mega-dropdown">
            <a class="nav-link" href="/our-services.html" role="button">
              Services
              <span class="is-arrow">▾</span>
            </a>
            <div class="dropdown-menu is-mega-menu">
              <div class="mega-ai-menu container p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                  <div>
                    <strong class="mb-1">Our Solutions</strong>
                    <p class="text-muted small mb-0">Full-stack digital growth solutions for brands that want results.</p>
                  </div>
                  <a href="/our-services.html" class="secondary-btn"> Explore All Services </a>
                </div>
                <div class="row g-4">
                  <div class="col-lg-3">
                    <div class="mega-card">
                      <div class="mega-title">
                        <i class="bi bi-graph-up-arrow"></i>
                        SEO Services
                      </div>
                      <a href="/search-engine-optimization/seo-services.html">SEO Services</a>
                      <a href="/search-engine-optimization/seo-consultancy.html">SEO Consultancy</a>
                      <a href="/search-engine-optimization/content-optimization.html">Content Optimization</a>
                      <a href="/search-engine-optimization/link-building.html">Link Building</a>
                      <a href="/search-engine-optimization/seo-packages.html">SEO Packages</a>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="mega-card">
                      <div class="mega-title">
                        <i class="bi bi-megaphone"></i>
                        Social Media Marketing
                      </div>
                      <a href="/social-media/social-media-optimization.html">SMO</a>
                      <a href="/social-media/smo-strategy.html">SMO Strategy</a>
                      <a href="/search-engine-marketing/facebook-ad-campaign.html">Facebook Marketing</a>
                      <a href="/social-media/smo-linkedIn.html">LinkedIn Marketing</a>
                      <a href="/search-engine-marketing/pay-per-click-management.html">PPC Advertising</a>
                      <a href="/search-engine-marketing/email-marketing.html">Email Marketing</a>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="mega-card">
                      <div class="mega-title">
                        <i class="bi bi-code-slash"></i>
                        Web Development
                      </div>
                      <a href="/web-design/website-design.html">Web design</a>
                      <a href="/website-development/ecommerce-website-development.html">eCommerce Development</a>
                      <a href="/website-development/cms-solutions.html">CMS Development</a>
                      <a href="/web-design/psd-to-html.html">PSD to HTML</a>
                      <a href="/website-development/payment-gateway-integration-services.html">Payment Integration</a>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="mega-card">
                      <div class="mega-title">
                        <i class="bi bi-phone"></i>
                        Mobile Apps
                      </div>
                      <a href="/software-solutions/application-software-development.html">Android App Development</a>
                      <a href="/mobile-app-development/iphone-application-development.html">iOS App Development</a>
                      <a href="/mobile-app-development/custom-mobile-application-development.html">Custom Mobile Apps</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </li>
          <li class="nav-item dropdown is-mega-dropdown">
            <a class="nav-link" href="#" role="button">
              AI Solutions
              <span class="is-arrow">▾</span>
            </a>
            <div class="dropdown-menu is-mega-menu">
              <div class="container">
                <div class="row g-4">
                  <div class="col-12 d-flex align-items-center justify-content-between">
                    <div>
                      <div class="is-mega-title">Our AI Solutions</div>
                      <div class="is-mega-subtitle">Full-stack digital growth solutions for brands that want results.</div>
                    </div>
                    <a href="/our-services.html" class="secondary-btn"> Explore all Solutions </a>
                  </div>
                  <div class="col-12">
                    <div class="row">
                      <div class="col-lg-8">
                        <div class="row g-3 mt-0">
                          <div class="col-md-6">
                            <a class="is-mega-service" href="/ai-solutions/ai-seo-services.html">
                              <div class="is-icon">📈</div>
                              <div>
                                <div class="is-s-title">AI SEO Services</div>
                                <div class="is-s-desc">Scale rankings with smart organic growth.</div>
                              </div>
                            </a>
                          </div>
                          <div class="col-md-6">
                            <a class="is-mega-service" href="/ai-solutions/aeo-services.html">
                              <div class="is-icon">💬</div>
                              <div>
                                <div class="is-s-title">AEO Services</div>
                                <div class="is-s-desc">Dominate voice search and conversational answers.</div>
                              </div>
                            </a>
                          </div>
                          <div class="col-md-6">
                            <a class="is-mega-service" href="/ai-solutions/geo-services.html">
                              <div class="is-icon">🤖</div>
                              <div>
                                <div class="is-s-title">GEO Services</div>
                                <div class="is-s-desc">Optimise visibility for generative AI results.</div>
                              </div>
                            </a>
                          </div>
                          <div class="col-md-6">
                            <a class="is-mega-service" href="/ai-solutions/llm-seo-services.html">
                              <div class="is-icon">🧠</div>
                              <div>
                                <div class="is-s-title">LLM SEO Services</div>
                                <div class="is-s-desc">Rank on ChatGPT, Gemini, and AI platforms.</div>
                              </div>
                            </a>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="is-mega-panel mt-3">
                          <div class="is-panel-title">Need a quick plan?</div>
                          <div class="is-panel-desc">Get a free website + SEO audit. We’ll send a clear action plan.</div>
                          <a href="/corporate/contact.html" class="is-btn is-btn-primary w-100 mt-3"> Get In Touch </a>
                          <a href="https://calendly.com/bdm-isearchsolution/30-minute-meeting-clone?month=2026-04" target="_blank" class="is-btn is-btn-outline w-100 mt-2"> Book a Call </a>
                          <div class="is-mini-note mt-3">⚡ Avg. response time: under 2 hours</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/corporate/careers.html">Careers</a>
          </li>
        </ul>
      </div>
      <div class="d-none d-lg-flex align-items-center">
        <a href="/corporate/contact.html" class="primary-btn text-decoration-none">Get a Quote</a>
      </div>
    </div>
  </nav>
</div>
<div id="ss-mobile-navbar">
  <div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu">
    <div class="offcanvas-header">
      <span class="offcanvas-title">Menu</span>
      <label for="menu-toggle" class="btn-close" aria-label="Close menu"></label>
    </div>
    <div class="offcanvas-body">
      <a class="mobile-link" href="/" aria-label="Go to Homepage">Home</a>
      <a class="mobile-link" href="/corporate/who-we-are.html"> About Us </a>
      <div class="mobile-accordion">
        <input type="checkbox" id="drop-services" style="position: absolute; opacity: 0; pointer-events: none; width: 0; height: 0;" />
        <label for="drop-services" class="mobile-drop">Services <span>+</span></label>
        <div class="collapse-css" id="mServices">
          <div class="mobile-heading">SEO Services</div>
          <a class="mobile-sub" href="/search-engine-optimization/seo-services.html">SEO Services</a>
          <a class="mobile-sub" href="/search-engine-optimization/seo-consultancy.html">SEO Consultancy</a>
          <a class="mobile-sub" href="/search-engine-optimization/content-optimization.html">Content Optimization</a>
          <a class="mobile-sub" href="/search-engine-optimization/link-building.html">Link Building</a>
          <a class="mobile-sub" href="/search-engine-optimization/seo-packages.html">SEO Packages</a>
          <div class="mobile-heading mt-3">Social Media Marketing</div>
          <a class="mobile-sub" href="/social-media/social-media-optimization.html">SMO</a>
          <a class="mobile-sub" href="/social-media/smo-strategy.html">SMO Strategy</a>
          <a class="mobile-sub" href="/search-engine-marketing/facebook-ad-campaign.html">Facebook Marketing</a>
          <a class="mobile-sub" href="/social-media/smo-linkedIn.html">LinkedIn Marketing</a>
          <a class="mobile-sub" href="/search-engine-marketing/pay-per-click-management.html">PPC Advertising</a>
          <a class="mobile-sub" href="/search-engine-marketing/email-marketing.html">Email Marketing</a>
          <div class="mobile-heading mt-3">Web Development</div>
          <a href="/web-design/website-design.html">web design</a>
          <a class="mobile-sub" href="/website-development/ecommerce-website-development.html">eCommerce Development</a>
          <a class="mobile-sub" href="/website-development/cms-solutions.html">CMS Development</a>
          <a class="mobile-sub" href="/web-design/psd-to-html.html">PSD to HTML</a>
          <a class="mobile-sub" href="/website-development/payment-gateway-integration-services.html">Payment Integration</a>
          <div class="mobile-heading mt-3">Mobile Apps</div>
          <a class="mobile-sub" href="/software-solutions/application-software-development.html">Android App Development</a>
          <a class="mobile-sub" href="/mobile-app-development/iphone-application-development.html">iOS App Development</a>
          <a class="mobile-sub" href="/mobile-app-development/custom-mobile-application-development.html">Custom Mobile Apps</a>
        </div>
        <input type="checkbox" id="drop-ai" style="position: absolute; opacity: 0; pointer-events: none; width: 0; height: 0;" />
        <label for="drop-ai" class="mobile-drop">AI Solutions <span>+</span></label>
        <div class="collapse-css" id="mAI">
          <div class="mobile-heading">AI Solutions</div>
          <a class="mobile-sub" href="/ai-solutions/ai-seo-services.html">AI SEO Services</a>
          <a class="mobile-sub" href="/ai-solutions/aeo-services.html">AEO Services</a>
          <a class="mobile-sub" href="/ai-solutions/geo-services.html">GEO Services</a>
          <a class="mobile-sub" href="/ai-solutions/llm-seo-services.html">LLM SEO Services</a>
        </div>
      </div>
      <a class="mobile-link" href="/resources/resources.html">Resources</a>
      <a class="mobile-link" href="/corporate/careers.html">Careers</a>
      <a href="/corporate/contact.html" class="secondary-btn d-block mt-3 mx-auto"> Get Proposal </a>
    </div>
  </div>
</div>
