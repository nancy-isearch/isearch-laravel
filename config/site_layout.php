<?php

/*
|--------------------------------------------------------------------------
| Editable header / footer content
|--------------------------------------------------------------------------
|
| Each group is edited on Admin > Header & Footer and stored as one JSON row
| in site_settings (see App\Services\SiteLayout). The design stays in the
| Blade components; only the content below is editable.
|
| Field types: text, textarea, link (relative path, http(s), tel:, mailto:, #),
| icon (id from public/assets/frontend/icons.svg), image (upload),
| select (needs 'options'), repeater (needs 'fields', can be nested).
|
| 'defaults' are the site's original content, used until the group is saved.
|
*/

$link = fn (string $label, string $url, string $badge = '') => ['label' => $label, 'url' => $url, 'badge' => $badge];

return [

    'social_platforms' => [
        'linkedin' => ['label' => 'LinkedIn', 'icon' => 'linkedin-02-stroke-rounded', 'class' => 'in'],
        'instagram' => ['label' => 'Instagram', 'icon' => 'instagram-stroke-rounded', 'class' => 'ig'],
        'facebook' => ['label' => 'Facebook', 'icon' => 'facebook-02-stroke-rounded', 'class' => 'fb'],
        'youtube' => ['label' => 'YouTube', 'icon' => 'youtube-stroke-rounded', 'class' => 'yt'],
        'twitter' => ['label' => 'Twitter / X', 'icon' => 'new-twitter-stroke-rounded', 'class' => 'tw'],
    ],

    'groups' => [

        /* ------------------------------------------------------------ */
        'general' => [
            'label' => 'Brand & Social',
            'schema' => [
                ['name' => 'logo', 'label' => 'Logo', 'type' => 'image', 'help' => 'Used in header and footer. SVG/PNG, about 220×40.'],
                ['name' => 'logo_alt', 'label' => 'Logo alt text', 'type' => 'text'],
                ['name' => 'socials', 'label' => 'Social links', 'type' => 'repeater', 'item_label' => 'platform', 'help' => 'Shown in the header topbar, mobile menu and footer.', 'fields' => [
                    ['name' => 'platform', 'label' => 'Platform', 'type' => 'select', 'options' => [
                        'linkedin' => 'LinkedIn', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'youtube' => 'YouTube', 'twitter' => 'Twitter / X',
                    ]],
                    ['name' => 'url', 'label' => 'URL', 'type' => 'link'],
                ]],
            ],
            'defaults' => [
                'logo' => 'assets/frontend/svg/isearch-solution-logo.svg',
                'logo_alt' => 'iSearch solution logo',
                'socials' => [
                    ['platform' => 'linkedin', 'url' => 'https://in.linkedin.com/company/isearch-solution'],
                    ['platform' => 'instagram', 'url' => 'https://www.instagram.com/isearchsolution/'],
                    ['platform' => 'twitter', 'url' => 'https://x.com/isearchsolution'],
                    ['platform' => 'facebook', 'url' => 'https://www.facebook.com/isearchsolution'],
                    ['platform' => 'youtube', 'url' => 'https://www.youtube.com/@isearchsolution'],
                ],
            ],
        ],

        /* ------------------------------------------------------------ */
        'header' => [
            'label' => 'Header',
            'schema' => [
                ['name' => 'topbar_visible', 'label' => 'Topbar (phone / email / social strip)', 'type' => 'select', 'options' => [
                    'hide' => 'Hidden', 'show' => 'Shown',
                ]],
                ['name' => 'topbar_phone', 'label' => 'Topbar phone (display)', 'type' => 'text'],
                ['name' => 'topbar_phone_link', 'label' => 'Topbar phone link', 'type' => 'link', 'help' => 'e.g. tel:+919540310091'],
                ['name' => 'topbar_email', 'label' => 'Topbar email', 'type' => 'text'],

                ['name' => 'nav_items', 'label' => 'Main menu', 'type' => 'repeater', 'item_label' => 'label', 'help' => 'Menu order. "Services mega menu" / "AI Solutions mega menu" place those dropdowns at that position. "Dropdown" shows the sub-links below (e.g. Industries).', 'fields' => [
                    ['name' => 'label', 'label' => 'Label', 'type' => 'text'],
                    ['name' => 'url', 'label' => 'URL', 'type' => 'link'],
                    ['name' => 'type', 'label' => 'Type', 'type' => 'select', 'options' => [
                        'link' => 'Simple link', 'dropdown' => 'Dropdown (sub-links)', 'services_mega' => 'Services mega menu', 'ai_mega' => 'AI Solutions mega menu',
                    ]],
                    ['name' => 'visibility', 'label' => 'Show on', 'type' => 'select', 'options' => [
                        'all' => 'Desktop & mobile', 'mobile' => 'Mobile only', 'desktop' => 'Desktop only',
                    ]],
                    ['name' => 'children', 'label' => 'Dropdown links', 'type' => 'repeater', 'item_label' => 'label', 'help' => 'Only used when Type is "Dropdown".', 'fields' => [
                        ['name' => 'label', 'label' => 'Label', 'type' => 'text'],
                        ['name' => 'url', 'label' => 'URL', 'type' => 'link'],
                        ['name' => 'icon', 'label' => 'Icon', 'type' => 'icon'],
                    ]],
                ]],

                ['name' => 'services_search_placeholder', 'label' => 'Services menu: search placeholder', 'type' => 'text'],
                ['name' => 'services_explore_label', 'label' => 'Services menu: "view all" label', 'type' => 'text'],
                ['name' => 'services_explore_url', 'label' => 'Services menu: "view all" URL', 'type' => 'link'],
                ['name' => 'services_categories', 'label' => 'Services menu: categories', 'type' => 'repeater', 'item_label' => 'label', 'fields' => [
                    ['name' => 'key', 'label' => 'Key (unique, lowercase)', 'type' => 'text', 'help' => 'e.g. seo — used for the tab id'],
                    ['name' => 'label', 'label' => 'Tab label', 'type' => 'text'],
                    ['name' => 'icon', 'label' => 'Icon', 'type' => 'icon'],
                    ['name' => 'theme', 'label' => 'Colour theme', 'type' => 'select', 'options' => [
                        'seo' => 'Blue (SEO)', 'social' => 'Social', 'ppc' => 'PPC', 'webdev' => 'Web Dev', 'design' => 'Design',
                    ]],
                    ['name' => 'title', 'label' => 'Panel title', 'type' => 'text'],
                    ['name' => 'description', 'label' => 'Panel description', 'type' => 'textarea'],
                    ['name' => 'groups', 'label' => 'Link groups', 'type' => 'repeater', 'item_label' => 'title', 'help' => 'Leave a group title empty to show its links without a heading.', 'fields' => [
                        ['name' => 'title', 'label' => 'Group title', 'type' => 'text'],
                        ['name' => 'links', 'label' => 'Links', 'type' => 'repeater', 'item_label' => 'label', 'fields' => [
                            ['name' => 'label', 'label' => 'Label', 'type' => 'text'],
                            ['name' => 'url', 'label' => 'URL', 'type' => 'link'],
                            ['name' => 'badge', 'label' => 'Badge (optional)', 'type' => 'text', 'help' => 'e.g. Popular, Hot, New'],
                        ]],
                    ]],
                ]],
                ['name' => 'services_tags', 'label' => 'Services menu: quick tags', 'type' => 'repeater', 'item_label' => 'label', 'fields' => [
                    ['name' => 'label', 'label' => 'Label', 'type' => 'text'],
                    ['name' => 'url', 'label' => 'URL', 'type' => 'link'],
                ]],
                ['name' => 'services_footer_note', 'label' => 'Services menu: footer note', 'type' => 'text'],

                ['name' => 'ai_title', 'label' => 'AI menu: title', 'type' => 'text'],
                ['name' => 'ai_subtitle', 'label' => 'AI menu: subtitle', 'type' => 'text'],
                ['name' => 'ai_explore_label', 'label' => 'AI menu: button label', 'type' => 'text'],
                ['name' => 'ai_explore_url', 'label' => 'AI menu: button URL', 'type' => 'link'],
                ['name' => 'ai_cards', 'label' => 'AI menu: cards', 'type' => 'repeater', 'item_label' => 'title', 'fields' => [
                    ['name' => 'icon', 'label' => 'Icon', 'type' => 'icon'],
                    ['name' => 'title', 'label' => 'Title', 'type' => 'text'],
                    ['name' => 'description', 'label' => 'Description', 'type' => 'text'],
                    ['name' => 'url', 'label' => 'URL', 'type' => 'link'],
                ]],
                ['name' => 'ai_promo_eyebrow', 'label' => 'AI menu: promo badge', 'type' => 'text', 'help' => 'Small pill above the promo title, e.g. FREE AUDIT. Leave empty to hide.'],
                ['name' => 'ai_promo_title', 'label' => 'AI menu: promo title', 'type' => 'text'],
                ['name' => 'ai_promo_description', 'label' => 'AI menu: promo text', 'type' => 'textarea'],
                ['name' => 'ai_promo_points', 'label' => 'AI menu: promo checklist', 'type' => 'repeater', 'item_label' => 'text', 'fields' => [
                    ['name' => 'text', 'label' => 'Point', 'type' => 'text'],
                ]],
                ['name' => 'ai_promo_primary_label', 'label' => 'AI menu: promo button 1 label', 'type' => 'text'],
                ['name' => 'ai_promo_primary_url', 'label' => 'AI menu: promo button 1 URL', 'type' => 'link'],
                ['name' => 'ai_promo_secondary_label', 'label' => 'AI menu: promo button 2 label', 'type' => 'text'],
                ['name' => 'ai_promo_secondary_url', 'label' => 'AI menu: promo button 2 URL', 'type' => 'link'],
                ['name' => 'ai_promo_note', 'label' => 'AI menu: promo note', 'type' => 'text'],

                ['name' => 'cta_label', 'label' => 'Desktop button label', 'type' => 'text'],
                ['name' => 'cta_url', 'label' => 'Desktop button URL', 'type' => 'link'],
                ['name' => 'mobile_cta_label', 'label' => 'Mobile menu button label', 'type' => 'text'],
                ['name' => 'mobile_cta_url', 'label' => 'Mobile menu button URL', 'type' => 'link'],
            ],
            'defaults' => [
                // Menu, button and topbar match the current live site; change them in Admin > Header & Footer
                'topbar_visible' => 'hide',
                'topbar_phone' => '+91 954-031-0091',
                'topbar_phone_link' => 'tel:+919540310091',
                'topbar_email' => 'sales@isearchsolution.com',

                'nav_items' => [
                    ['label' => 'Home', 'url' => '/', 'type' => 'link', 'visibility' => 'mobile'],
                    ['label' => 'About Us', 'url' => '/corporate/who-we-are.html', 'type' => 'link', 'visibility' => 'all'],
                    ['label' => 'Services', 'url' => '/our-services.html', 'type' => 'services_mega', 'visibility' => 'all'],
                    ['label' => 'AI Solutions', 'url' => '#', 'type' => 'ai_mega', 'visibility' => 'all'],
                    ['label' => 'Industries', 'url' => '/industries/', 'type' => 'dropdown', 'visibility' => 'all', 'children' => [
                        ['label' => 'Ecommerce', 'url' => '/industries/ecommerce-seo', 'icon' => 'industry-ecommerce'],
                        ['label' => 'Real Estate', 'url' => '/industries/real-estate-seo', 'icon' => 'industry-real-estate'],
                        ['label' => 'Travel', 'url' => '/industries/travel-seo', 'icon' => 'industry-travel'],
                        ['label' => 'Healthcare', 'url' => '/industries/healthcare-seo', 'icon' => 'industry-healthcare'],
                        ['label' => 'Startups', 'url' => '/industries/startups-seo', 'icon' => 'industry-startups'],
                        ['label' => 'B2B', 'url' => '/industries/b2b-seo', 'icon' => 'industry-b2b'],
                    ]],
                    ['label' => 'Packages', 'url' => '/search-engine-optimization/seo-packages.html', 'type' => 'link', 'visibility' => 'all'],
                ],

                'services_search_placeholder' => 'Search services...',
                'services_explore_label' => 'View all services →',
                'services_explore_url' => '/our-services.html',
                'services_categories' => [
                    [
                        'key' => 'seo', 'label' => 'SEO', 'icon' => 'seo-stroke-rounded', 'theme' => 'seo',
                        'title' => 'Search Engine Optimization',
                        'description' => 'Improve rankings, drive organic traffic, and dominate search results.',
                        'groups' => [
                            ['title' => 'Core Services', 'links' => [
                                $link('SEO Services', '/search-engine-optimization/seo-services.html'),
                                $link('SEO Consultancy', '/search-engine-optimization/seo-consultancy.html'),
                                $link('Technical SEO', '/search-engine-optimization/technical-seo.html'),
                                $link('On-Page SEO', '/search-engine-optimization/on-page-seo.html'),
                                $link('Off-Page SEO', '/search-engine-optimization/off-page-seo.html'),
                                $link('Local SEO', '/search-engine-optimization/local-seo.html', 'Popular'),
                            ]],
                            ['title' => 'Packages & Research', 'links' => [
                                $link('SEO Packages', '/search-engine-optimization/seo-packages.html'),
                                $link('SEO Audit', '/search-engine-optimization/seo-audit.html'),
                                $link('Keyword Research', '/search-engine-optimization/keyword-research.html'),
                                $link('Link Building', '/search-engine-optimization/link-building.html'),
                            ]],
                        ],
                    ],
                    [
                        'key' => 'social', 'label' => 'Social Media', 'icon' => 'chat-01-stroke-rounded', 'theme' => 'social',
                        'title' => 'Social Media Marketing',
                        'description' => 'Build brand authority and community across every platform.',
                        'groups' => [
                            ['title' => 'Organic Growth', 'links' => [
                                $link('SMO', '/social-media/social-media-optimization.html'),
                                $link('SMO Strategy', '/social-media/smo-strategy.html'),
                                $link('Instagram Marketing', '/social-media/instagram-marketing.html'),
                                $link('LinkedIn Marketing', '/social-media/smo-linkedIn.html'),
                                $link('Twitter/X Marketing', '/social-media/twitter-marketing.html'),
                                $link('YouTube Marketing', '/social-media/youtube-marketing.html'),
                            ]],
                            ['title' => 'Paid Campaigns', 'links' => [
                                $link('Facebook Marketing', '/search-engine-marketing/facebook-ad-campaign.html', 'Hot'),
                                $link('Facebook Ads', '/social-media/facebook-ads.html'),
                                $link('Influencer Marketing', '/social-media/influencer-marketing.html'),
                                $link('Community Management', '/social-media/community-management.html'),
                            ]],
                        ],
                    ],
                    [
                        'key' => 'ppc', 'label' => 'PPC & Ads', 'icon' => 'target-02-stroke-rounded', 'theme' => 'ppc',
                        'title' => 'PPC & Paid Advertising',
                        'description' => 'Performance campaigns with measurable ROI on every rupee spent.',
                        'groups' => [
                            ['title' => '', 'links' => [
                                $link('Google Ads', '/search-engine-marketing/google-ads.html', 'Popular'),
                                $link('PPC Management', '/search-engine-marketing/pay_per_click_management.html'),
                                $link('Remarketing', '/search-engine-marketing/remarketing.html'),
                                $link('Display Advertising', '/search-engine-marketing/display-advertising.html'),
                                $link('Shopping Ads', '/search-engine-marketing/shopping-ads.html'),
                                $link('Video Ads', '/search-engine-marketing/video-ads.html'),
                                $link('Email Marketing', '/search-engine-marketing/email-marketing.html'),
                                $link('Landing Page Design', '/search-engine-marketing/landing-page-design.html'),
                                $link('Conversion Tracking', '/search-engine-marketing/conversion-tracking.html'),
                            ]],
                        ],
                    ],
                    [
                        'key' => 'webdev', 'label' => 'Web Development', 'icon' => 'code-simple-stroke-rounded', 'theme' => 'webdev',
                        'title' => 'Web Development',
                        'description' => 'Scalable, fast, and beautiful websites built to convert visitors.',
                        'groups' => [
                            ['title' => 'Design & Frontend', 'links' => [
                                $link('Website Design', '/web-design/website-design.html'),
                                $link('PSD to HTML', '/web-design/psd-to-html.html'),
                                $link('Responsive Design', '/web-design/responsive-design.html'),
                                $link('Landing Page Dev', '/web-design/landing-page.html'),
                            ]],
                            ['title' => 'Backend & Platforms', 'links' => [
                                $link('CMS Development', '/website-development/cms-solutions.html'),
                                $link('WordPress Dev', '/website-development/wordpress-development.html', 'Popular'),
                                $link('eCommerce Dev', '/website-development/ecommerce-website-development.html'),
                                $link('Payment Integration', '/website-development/payment-gateway-integration-services.html'),
                                $link('Web Maintenance', '/website-development/web-maintenance.html'),
                                $link('Speed Optimization', '/website-development/speed-optimization.html'),
                                $link('API Integration', '/website-development/api-integration.html'),
                                $link('Custom Web Apps', '/website-development/custom-web-apps.html'),
                            ]],
                        ],
                    ],
                    [
                        'key' => 'design', 'label' => 'UI/UX Design', 'icon' => 'web-design-01-stroke-rounded', 'theme' => 'design',
                        'title' => 'UI/UX Design',
                        'description' => 'Interfaces that feel effortless and keep users coming back.',
                        'groups' => [
                            ['title' => '', 'links' => [
                                $link('UI Design', '/web-design/ui-design.html'),
                                $link('UX Design', '/web-design/ux-design.html'),
                                $link('Wireframing', '/web-design/wireframing.html'),
                                $link('Prototyping', '/web-design/prototyping.html'),
                                $link('User Research', '/web-design/user-research.html'),
                                $link('Logo Design', '/web-design/logo-design.html', 'New'),
                                $link('Brand Identity', '/web-design/brand-identity.html'),
                            ]],
                        ],
                    ],
                ],
                'services_tags' => [
                    ['label' => 'SEO Packages', 'url' => '/search-engine-optimization/seo-packages.html'],
                    ['label' => 'Free Audit', 'url' => '/free-audit.html'],
                    ['label' => 'Case Studies', 'url' => '/case-studies.html'],
                    ['label' => 'Get a Quote', 'url' => '/get-quote.html'],
                    ['label' => 'Pricing', 'url' => '/pricing.html'],
                ],
                'services_footer_note' => '80+ services • 10 categories',

                'ai_title' => 'Our AI Solutions',
                'ai_subtitle' => 'Full-stack digital growth solutions for brands that want results.',
                'ai_explore_label' => 'Explore all Solutions',
                'ai_explore_url' => '/our-services.html',
                'ai_cards' => [
                    ['icon' => 'chart-increase-stroke-rounded', 'title' => 'AI SEO Services', 'description' => 'Scale smart organic rankings.', 'url' => '/ai-solutions/ai-seo-services.html'],
                    ['icon' => 'bubble-chat-spark-01-stroke-rounded', 'title' => 'AEO Services', 'description' => 'Optimize for answer engines.', 'url' => '/ai-solutions/aeo-services.html'],
                    ['icon' => 'global-search-stroke-rounded', 'title' => 'GEO Services', 'description' => 'Optimize for generative engines.', 'url' => '/ai-solutions/geo-services.html'],
                    ['icon' => 'ai-brain-01-stroke-rounded', 'title' => 'LLM SEO Services', 'description' => 'Rank across top LLM platforms.', 'url' => '/ai-solutions/llm-seo-services.html'],
                    ['icon' => 'robotic-stroke-rounded', 'title' => 'Agentic AI SEO', 'description' => 'Rank in autonomous AI workflows.', 'url' => '/ai-solutions/agentic-ai-seo-services'],
                    ['icon' => 'chat-01-stroke-rounded', 'title' => 'ChatGPT SEO', 'description' => 'Maximize citations in ChatGPT.', 'url' => '/ai-solutions/chatgpt-seo-services'],
                    ['icon' => 'telescope-01-stroke-rounded', 'title' => 'Perplexity SEO', 'description' => 'Win top citations in Perplexity.', 'url' => '/ai-solutions/perplexity-seo-services'],
                    ['icon' => 'ai-content-generator-01-stroke-rounded', 'title' => 'Claude AI SEO', 'description' => 'Boost visibility in Claude AI.', 'url' => '/ai-solutions/claude-ai-seo-services'],
                    ['icon' => 'sparkles-stroke-rounded', 'title' => 'Gemini SEO', 'description' => 'Rank in Google Gemini answers.', 'url' => '/ai-solutions/gemini-seo-services'],
                    ['icon' => 'computer-activity-stroke-rounded', 'title' => 'Microsoft Copilot SEO', 'description' => 'Rank in Bing & Copilot answers.', 'url' => '/ai-solutions/microsoft-copilot-seo-services'],
                    ['icon' => 'ranking-stroke-rounded', 'title' => 'Google AI Mode SEO', 'description' => 'Dominate Google AI Overviews.', 'url' => '/ai-solutions/ai-mode-optimization-services'],
                    ['icon' => 'arrow-up-right-01-stroke-rounded', 'title' => 'Explore All Services', 'description' => 'Browse all 80+ digital services.', 'url' => '/our-services.html'],
                ],
                'ai_promo_eyebrow' => 'FREE AUDIT',
                'ai_promo_title' => 'Need a custom AI plan?',
                'ai_promo_description' => 'Discover how visible your brand is on top AI platforms. Get a tailored zero-click roadmap.',
                'ai_promo_points' => [
                    ['text' => 'AI Model Citation Audit'],
                    ['text' => 'Brand Sentiment & Share of Voice'],
                    ['text' => 'Actionable 90-Day Growth Plan'],
                ],
                'ai_promo_primary_label' => 'Get In Touch',
                'ai_promo_primary_url' => '/corporate/contact.html',
                'ai_promo_secondary_label' => 'Book a Call',
                'ai_promo_secondary_url' => 'https://calendly.com/bdm-isearchsolution/30-minute-meeting-clone?month=2026-04',
                'ai_promo_note' => 'Avg. response time: under 2 hours',

                'cta_label' => 'Get a Quote',
                'cta_url' => '/corporate/contact.html',
                'mobile_cta_label' => 'Get a Quote',
                'mobile_cta_url' => '/corporate/contact.html',
            ],
        ],

        /* ------------------------------------------------------------ */
        'footer' => [
            'label' => 'Footer',
            'schema' => [
                ['name' => 'phone', 'label' => 'Phone (display)', 'type' => 'text'],
                ['name' => 'phone_link', 'label' => 'Phone link', 'type' => 'link', 'help' => 'e.g. tel:+919540310091'],
                ['name' => 'phone_2', 'label' => 'Second phone (display)', 'type' => 'text', 'help' => 'Leave empty to show only one number.'],
                ['name' => 'phone_2_link', 'label' => 'Second phone link', 'type' => 'link', 'help' => 'e.g. tel:+919871312382'],
                ['name' => 'email', 'label' => 'Email', 'type' => 'text'],
                ['name' => 'company_name', 'label' => 'Company name', 'type' => 'text'],
                ['name' => 'address', 'label' => 'Address', 'type' => 'textarea', 'help' => 'New lines are kept.'],
                ['name' => 'quick_links_title', 'label' => 'Column 2 title', 'type' => 'text'],
                ['name' => 'quick_links', 'label' => 'Column 2 links', 'type' => 'repeater', 'item_label' => 'label', 'fields' => [
                    ['name' => 'label', 'label' => 'Label', 'type' => 'text'],
                    ['name' => 'url', 'label' => 'URL', 'type' => 'link'],
                ]],
                ['name' => 'solutions_title', 'label' => 'Column 3 title', 'type' => 'text'],
                ['name' => 'solutions', 'label' => 'Column 3 links', 'type' => 'repeater', 'item_label' => 'label', 'fields' => [
                    ['name' => 'label', 'label' => 'Label', 'type' => 'text'],
                    ['name' => 'url', 'label' => 'URL', 'type' => 'link'],
                ]],
                ['name' => 'social_title', 'label' => 'Social column title', 'type' => 'text', 'help' => 'Links come from Brand & Social.'],
                ['name' => 'copyright', 'label' => 'Copyright text', 'type' => 'text', 'help' => '{year} is replaced with the current year.'],
            ],
            'defaults' => [
                'phone' => '+91 954-031-0091',
                'phone_link' => 'tel:+919540310091',
                'phone_2' => '+91 987-131-2382',
                'phone_2_link' => 'tel:+919871312382',
                'email' => 'sales@isearchsolution.com',
                'company_name' => 'iSearch Solution Pvt. Ltd',
                'address' => "P11, Mayur Vihar Phase 1,\nNew Delhi - 110091, INDIA",
                'quick_links_title' => 'Quick links',
                'quick_links' => [
                    ['label' => 'Home', 'url' => '/'],
                    ['label' => 'About us', 'url' => '/corporate/who-we-are.html'],
                    ['label' => 'Case Studies', 'url' => '/resources/seo-case-studies.html'],
                    ['label' => 'Blogs', 'url' => '/blog'],
                    ['label' => 'Careers', 'url' => '/corporate/careers.html'],
                    ['label' => 'Contact Us', 'url' => '/corporate/contact.html'],
                ],
                'solutions_title' => 'Our Solutions',
                'solutions' => [
                    ['label' => 'SEO Services', 'url' => '/search-engine-optimization/seo-services.html'],
                    ['label' => 'ORM', 'url' => '/online-reputation-management/'],
                    ['label' => 'AI SEO Services', 'url' => '/ai-solutions/ai-seo-services.html'],
                    ['label' => 'SMO', 'url' => '/social-media/social-media-optimization.html'],
                    ['label' => 'AEO Services', 'url' => '/ai-solutions/aeo-services.html'],
                    ['label' => 'SEM', 'url' => '/search-engine-marketing/'],
                    ['label' => 'GEO Services', 'url' => '/ai-solutions/geo-services.html'],
                    ['label' => 'Software Solutions', 'url' => '/software-solutions/'],
                    ['label' => 'CMS Solutions', 'url' => '/website-development/cms-solutions.html'],
                    ['label' => 'Payment Gateway', 'url' => '/website-development/payment-gateway-integration-services.html'],
                    ['label' => 'Web Analytics', 'url' => '/analytics/web-analytics.html'],
                    ['label' => 'Web Hosting', 'url' => '/web-hosting/web-hosting.html'],
                    ['label' => 'Site Map', 'url' => '/site-map.html'],
                ],
                'social_title' => 'Social Media',
                'copyright' => '© 2010 - {year} iSearch Solution Pvt. Ltd. All rights reserved',
            ],
        ],
    ],
];
