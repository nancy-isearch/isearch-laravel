<?php

/*
|--------------------------------------------------------------------------
| Sitemap page - default content
|--------------------------------------------------------------------------
|
| Original copy of the Sitemap page (isearch-components template/sitemap.html).
| Used two ways:
|   - SitemapPageSeeder fills the "Sitemap" page's sections with it, so the
|     admin can edit everything in Admin > Pages.
|   - sitemap-v1-section.blade.php falls back to it when a field is empty.
|
| Category links are one per line: "Title | /url" or "Title | /url | Tag".
|
*/

return [

    'badge' => 'iSearch Architecture &amp; Navigation Index',

    'heading' => 'Explore Our Digital Ecosystem &amp; <span class="gradient-text-ai">Sitemap</span>',

    'description' => 'Browse through all 100+ verified pages, AI search optimization frameworks, custom software suites, documented case studies, and enterprise resources.',

    'categories' => [
        [
            'section_id' => 'home-primary',
            'tab_label'  => 'Home & Architecture',
            'title'      => 'Home & Primary Architecture',
            'icon'       => 'globe-02-stroke-rounded',
            'links'      => implode("\n", [
                'Home Page | /',
                'What We Do (Our Services) | /what-we-do.html',
                'SEO Specialist Advisory | /search-engine-optimization-specialist.html',
                'Internet Website Promotion India | /internet-website-promotion-india.html',
                'Website Promotion Company India | /website-promotion-company-india.html',
                'Website Design & Development Company | /website-design-development-company.html',
            ]),
        ],
        [
            'section_id' => 'seo-services',
            'tab_label'  => 'SEO Services',
            'title'      => 'Search Engine Optimization (SEO)',
            'icon'       => 'global-search-stroke-rounded',
            'links'      => implode("\n", [
                'SEO Services Main Hub | /search-engine-optimization/seo-services.html',
                'AI SEO Services & Intelligence | /ai-solutions/ai-seo-services.html | AI Era',
                'SEO Process & Methodology | /search-engine-optimization/seo-process.html',
                'SEO Consultancy Advisory | /search-engine-optimization/seo-consultancy.html',
                'Multilingual Global SEO | /search-engine-optimization/multilingual_seo.html',
                'eCommerce Website SEO | /search-engine-optimization/ecommerce-site-optimization.html',
                'Top 10 Ranking Solution | /search-engine-optimization/top-10-ranking-solution.html | Top Tier',
                'Social Search Optimization | /search-engine-optimization/social-search.html',
                'Technical Content Optimization | /search-engine-optimization/content-optimization.html',
                'High-Authority Link Building | /search-engine-optimization/link-building.html',
                'Hire Dedicated SEO Specialist | /search-engine-optimization/hire-dedicated-seo.html',
                'SEO Penalty Recovery | /search-engine-optimization/seo-penalty-recovery.html',
                'SEO Packages & Pricing Plans | /search-engine-optimization/seo-packages.html',
            ]),
        ],
        [
            'section_id' => 'sem-ppc',
            'tab_label'  => 'SEM & PPC',
            'title'      => 'Search Engine Marketing (SEM & PPC)',
            'icon'       => 'marketing-stroke-rounded',
            'links'      => implode("\n", [
                'SEM Services Overview | /search-engine-marketing/',
                'Pay Per Click (PPC) Management | /search-engine-marketing/pay_per_click_management.html',
                'Facebook Ad Campaign Management | /search-engine-marketing/facebook-ad-campaign.html',
                'PPC Landing Page Optimization | /search-engine-marketing/ppc_landing_page_optimization.html | CRO',
                'Targeted Email Marketing | /search-engine-marketing/email-marketing.html',
                'PPC Packages & Retainers | /search-engine-marketing/ppc-packages.html',
            ]),
        ],
        [
            'section_id' => 'smo-social',
            'tab_label'  => 'Social Media (SMO)',
            'title'      => 'Social Media Optimization (SMO)',
            'icon'       => 'users-group-stroke-rounded',
            'links'      => implode("\n", [
                'Social Media Optimization (SMO) | /social-media/social-media-optimization.html',
                'SMO Strategy & Playbook | /social-media/smo-strategy.html',
                'Facebook Marketing | /social-media/smo-facebook.html',
                'Twitter (X) Corporate Growth | /social-media/smo-twitter.html',
                'YouTube Video Optimization | /social-media/smo-youtube.html',
                'LinkedIn B2B Outreach | /social-media/smo-linkedin.html',
                'SMO Packages & Plans | /social-media/smo-packages.html',
            ]),
        ],
        [
            'section_id' => 'orm-reputation',
            'tab_label'  => 'Reputation (ORM)',
            'title'      => 'Online Reputation Management (ORM)',
            'icon'       => 'shield-check-stroke-rounded',
            'links'      => implode("\n", [
                'ORM Solutions Overview | /online-reputation-management/',
                'Online PR & Sentiment Repair | /online-reputation-management/online-pr.html',
                'Executive Image Management | /online-reputation-management/image-management.html',
                'Social Media Listening | /online-reputation-management/social-media-listening.html',
                'Online Branding & Entity Shielding | /online-reputation-management/online-branding.html',
            ]),
        ],
        [
            'section_id' => 'web-design',
            'tab_label'  => 'Web Design & UX',
            'title'      => 'Web Design & Conversion UX',
            'icon'       => 'web-design-01-stroke-rounded',
            'links'      => implode("\n", [
                'Website Designing Overview | /web-design/website-designing.html',
                'Mobile Website Design | /web-design/mobile-website.html',
                'Logo Design & Visual Identity | /web-design/logo-design-services.html',
                'Infographics & Visual Asset Design | /web-design/infographics-design.html',
                'PSD to HTML Conversion | /web-design/psd-to-html.html',
                'Facebook Page Creative Design | /web-design/facebook-page-design.html',
                'Web Usability Consulting | /web-design/web-usability.html',
                'Usability Testing & Evaluation | /web-design/usability-testing-and-evaluation.html',
                'Website Conversion Audit (CRO) | /web-design/website-conversion-audit.html | Audit',
                'Flash Website Architecture (Legacy) | /web-design/flash-website.html',
            ]),
        ],
        [
            'section_id' => 'web-apps',
            'tab_label'  => 'Web Applications',
            'title'      => 'Web Applications & Development',
            'icon'       => 'code-simple-stroke-rounded',
            'links'      => implode("\n", [
                'Web Applications Overview | /website-development/website-development.html',
                'Travel Portal Design & Development | /website-development/travel-portal-design-development.html',
                'eCommerce Website Development | /website-development/ecommerce-website-development.html',
                'CMS Solutions & Content Portals | /website-development/cms-solutions.html',
                'Payment Gateway Integration | /website-development/payment-gateway-integration-services.html',
            ]),
        ],
        [
            'section_id' => 'mobile-apps',
            'tab_label'  => 'Mobile Apps',
            'title'      => 'Mobile Application Development',
            'icon'       => 'call-phone-stroke-rounded',
            'links'      => implode("\n", [
                'Mobile Application Development Hub | /mobile-app-development/',
                'Mobile Application Strategy | /mobile-app-development/mobile-application-strategy.html',
                'Mobile Application UI/UX Designing | /mobile-app-development/mobile-application-designing.html',
                'Mobile Support & 24/7 Maintenance | /mobile-app-development/mobile-support-and-maintenance.html',
                'iPhone Application Development (iOS) | /mobile-app-development/iPhone-application-development.html',
                'iPad Application Development | /mobile-app-development/iPad-application-development.html',
                'Android Application Development | /mobile-app-development/android-application-development.html',
                'Windows Phone Application Development | /mobile-app-development/windows-phone-application-development.html',
                'WordPress Mobile App Development | /mobile-app-development/wordPress-mobile-application-development.html',
                'Custom Enterprise Mobile Apps | /mobile-app-development/custom-mobile-application-development.html',
            ]),
        ],
        [
            'section_id' => 'software-products',
            'tab_label'  => 'Software & ERP',
            'title'      => 'Proprietary Products & ERP Software',
            'icon'       => 'package-01-stroke-rounded',
            'links'      => implode("\n", [
                'Proprietary Products Overview | /our-products/',
                'TravMax Travel Portal Suite | /our-products/travmax-travel-portal.html | Product',
                'InventoryMax - ERP Solution | /our-products/inventorymax-erp.html | ERP',
                'Software Solutions Master Overview | /software-solutions/',
                'Application Software Development | /software-solutions/application-software-development.html',
                'Enterprise ERP Solutions | /software-solutions/erp-solution.html',
            ]),
        ],
        [
            'section_id' => 'hosting-servers',
            'tab_label'  => 'Hosting & Cloud',
            'title'      => 'Web Hosting & Cloud Servers',
            'icon'       => 'server-stack-01-stroke-rounded',
            'links'      => implode("\n", [
                'Web Hosting India Overview | /web-hosting/web-hosting-India.html',
                'Managed Hosting Packages | /web-hosting/hosting-packages.html',
                'Shared Cloud Web Hosting | /web-hosting/shared-hosting.html',
                'Dedicated Server Infrastructure | /web-hosting/dedicated-hosting.html',
                'Web Hosting Plans & Tier Comparison | /web-hosting/hosting-plans.html',
            ]),
        ],
        [
            'section_id' => 'portfolio-case-studies',
            'tab_label'  => 'Portfolio & Proof',
            'title'      => 'What We Have Done (Portfolio & Proof)',
            'icon'       => 'chart-line-data-01-stroke-rounded',
            'links'      => implode("\n", [
                'What We Have Done Overview | /what-weve-done/what-weve-done.html',
                'Client Portfolio Showcase | /what-weve-done/our-portfolio.html',
                'Client Roster & Partnerships | /what-weve-done/our-clients.html',
                'Documented SEO Case Studies | /what-weve-done/seo-case-studies.html | Proof',
                'Live SEO Ranking Performance Reports | /what-weve-done/seo-ranking-report.html',
                'Facebook Page Design Samples | /what-weve-done/fb-page-design-sample.html',
                'Marketing Banner Design Gallery | /what-weve-done/banner-design.html',
            ]),
        ],
        [
            'section_id' => 'media-resources',
            'tab_label'  => 'Media & Knowledge',
            'title'      => 'Media, Content & Knowledge Vault',
            'icon'       => 'layers-01-stroke-rounded',
            'links'      => implode("\n", [
                'SEO Copywriting (Content for the Web) | /seo-copywriting/content-for-the-web.html',
                'Web Analytics Advisory | /analytics/web-analytics.html',
                'SEO & Digital Intelligence Blog | /blog/',
                'Media Room & Press Headquarters | /media/media-room.html',
                'Company News & Industry Trends | /media/news-updates.html',
                'Press Releases (PR) | /media/press-release.html',
                'Search Intelligence Podcasts | /podcasts.html | Audio',
                'Downloadable Resource Center | /resource.html',
                'Internet Marketing Glossary | /internet-marketing/glossary.html',
            ]),
        ],
        [
            'section_id' => 'corporate-trust',
            'tab_label'  => 'Corporate & Policies',
            'title'      => 'Corporate, Trust & Policies',
            'icon'       => 'briefcase-02-stroke-rounded',
            'links'      => implode("\n", [
                'Who We Are (About Us) | /corporate/who-we-are.html',
                'Why Choose iSearch? | /corporate/why-us.html',
                'Our Quality Promise | /corporate/our-quality-promise.html',
                'iSearch Team Leadership | /corporate/isearchsolution-team.html',
                'Customer Testimonials & Reviews | /clients/testimonials.html',
                'Search Marketing FAQs | /faq/seo-faq.html',
                'Careers at iSearch | /corporate/careers.html | Hiring',
                'Contact Us | /corporate/contact-us.html',
                'Request a Free Quote & Proposal | /corporate/request-a-free-quote.html | Free Audit',
                'Privacy Policy | /privacy-policy.html',
            ]),
        ],
    ],

];
