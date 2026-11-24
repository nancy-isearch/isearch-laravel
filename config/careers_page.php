<?php

/*
|--------------------------------------------------------------------------
| Careers pages - default content
|--------------------------------------------------------------------------
|
| Original copy of the Careers page and the Career Detail page
| (isearch-components). One entry per section slug. Used two ways:
|   - CareersPageSeeder fills the pages' sections with it, so the admin can
|     edit everything in Admin > Pages.
|   - the section blades fall back to it when a field is empty.
|
| Textareas hold one item per line.
|
*/

$img = 'assets/frontend/images/careers/';

return [

    // Hero – Split Content & Image (Careers)
    'hero-v4-section' => [
        'badge'              => 'Careers at iSearch Solution',
        'heading'            => 'Build Your Career. <span class="gradient-text-ai">Create Real Impact.</span>',
        'description'        => 'Join a high-performance team where your ideas matter, your skills compound, and every project gives you the freedom to innovate on enterprise digital growth, AI search, and modern web solutions.',
        'primary_btn_text'   => 'View Open Positions',
        'primary_btn_link'   => '#openings',
        'secondary_btn_text' => 'Why You\'ll Love It Here',
        'secondary_btn_link' => '#why-us',
        'image'              => $img . 'career-hero-img.webp',
        'image_alt'          => 'Careers at iSearch Solution - build your career in SEO, AI search and web solutions',
    ],

    // Careers – Job Openings with Department Filter
    'careers-openings-v1-section' => [
        'badge'        => 'Join iSearch Solution',
        'heading'      => 'Current Open <span class="gradient-text-ai">Positions</span>',
        'description'  => 'Explore our current vacancies across SEO, engineering, design, and performance marketing. Find your next career milestone below.',
        'all_tab_text' => 'All Roles',
        'pill_text'    => 'We\'re Hiring • {count} Roles',
        'image'        => $img . 'career-hiring-specialist.webp',
        'apply_text'   => 'Apply Now',
        'empty_title'  => 'No matching positions found',
        'empty_text'   => 'We couldn\'t find an open role matching this department filter. Send us your resume, and we\'ll reach out as soon as a fitting position opens up!',
        'jobs' => [
            [
                'title'       => 'Senior SEO Strategist &amp; AI Search Specialist',
                'department'  => 'SEO &amp; AI Search',
                'description' => 'Lead enterprise SEO initiatives, Generative Engine Optimization (GEO), and high-impact organic search strategies for global digital brands.',
                'experience'  => '3 – 5 Years Exp',
                'job_type'    => 'Full Time',
                'location'    => 'Mayur Vihar Ph-1, Delhi',
                'link'        => '',
            ],
            [
                'title'       => 'Senior Frontend Web Developer',
                'department'  => 'Web &amp; Engineering',
                'description' => 'Build responsive, high-performance web applications and interactive digital interfaces using modern JavaScript frameworks and clean modular CSS.',
                'experience'  => '3 – 6 Years Exp',
                'job_type'    => 'Full Time',
                'location'    => 'Mayur Vihar Ph-1, Delhi',
                'link'        => '',
            ],
            [
                'title'       => 'Technical SEO Consultant',
                'department'  => 'SEO &amp; AI Search',
                'description' => 'Conduct in-depth technical audits, crawl budget and server log analysis, Core Web Vitals optimization, and advanced structured data schema.',
                'experience'  => '2 – 4 Years Exp',
                'job_type'    => 'Full Time',
                'location'    => 'Mayur Vihar Ph-1, Delhi',
                'link'        => '',
            ],
            [
                'title'       => 'UI/UX Product Designer',
                'department'  => 'UI/UX &amp; Creative',
                'description' => 'Design intuitive user flows, conversion-focused web layouts, and comprehensive multi-platform design systems using Figma.',
                'experience'  => '2 – 5 Years Exp',
                'job_type'    => 'Full Time',
                'location'    => 'Mayur Vihar Ph-1, Delhi',
                'link'        => '',
            ],
            [
                'title'       => 'Performance Marketing Manager — Paid Media',
                'department'  => 'Performance Marketing',
                'description' => 'Plan, execute, and optimize multi-channel paid acquisition campaigns across Google Ads, Meta Ads, and programmatic networks with focus on ROAS.',
                'experience'  => '3 – 5 Years Exp',
                'job_type'    => 'Full Time',
                'location'    => 'Mayur Vihar Ph-1, Delhi',
                'link'        => '',
            ],
            [
                'title'       => 'Generative AI Search &amp; Content Lead',
                'department'  => 'SEO &amp; AI Search',
                'description' => 'Lead brand citations across AI engine ecosystems (ChatGPT, Perplexity, Gemini) and scale automated, quality-first content intelligence.',
                'experience'  => '2 – 4 Years Exp',
                'job_type'    => 'Full Time',
                'location'    => 'Mayur Vihar Ph-1, Delhi',
                'link'        => '',
            ],
        ],
    ],

    // Process – 4 Staggered Cards (How We Work)
    'work-framework-v1-section' => [
        'badge'       => 'Our Work Framework',
        'heading'     => 'How We <span class="gradient-text-ai">Work</span>',
        'description' => 'From strategic discovery to measurable delivery our structured 4-step framework powers every campaign, project, and team milestone.',
        'steps' => [
            ['badge' => '01 • DISCOVER', 'icon' => 'compass-01-stroke-rounded', 'title' => 'Deep<br />Discovery', 'description' => 'Uncovering search intent, competitor gaps, and data patterns to craft clear roadmaps.', 'style' => 'light'],
            ['badge' => '02 • SPRINT', 'icon' => 'sprint-loop-01-stroke-rounded', 'title' => 'Agile<br />Sprints', 'description' => 'Cross-functional squads building bold campaigns in fast, high-impact iterations with full ownership.', 'style' => 'dark'],
            ['badge' => '03 • OPTIMIZE', 'icon' => 'sliders-tuning-01-stroke-rounded', 'title' => 'Precision<br />Tuned', 'description' => 'Continuous A/B testing, Core Web Vitals refinement, and AI engine tracking for compounding growth.', 'style' => 'light'],
            ['badge' => '04 • DELIVER', 'icon' => 'rocket-launch-01-stroke-rounded', 'title' => 'Measurable<br />Impact', 'description' => 'Delivering transparent client ROI while compounding career milestones for every team member.', 'style' => 'blue'],
        ],
    ],

    // Why Choose Us – Image with Overlapping 3 Cards (Careers)
    'why-choose-us-v4-section' => [
        'badge'          => 'Why Choose Us',
        'heading'        => 'Where Talent Finds <br /><span class="gradient-text-ai">Freedom &amp; Growth</span>',
        'description'    => 'We believe high-caliber talent excels when given trust, autonomy, and room to innovate. At iSearch Solution, you spearhead real-world enterprise campaigns with direct client impact.',
        'image'          => $img . 'growth_framework_team.webp',
        'featured_image' => $img . 'team-discussion-card.webp',
        'cards' => [
            ['title' => 'Autonomy &amp; High Ownership', 'description' => 'Own your campaigns end-to-end. We provide complete creative freedom and executive backing to test bold, performance-driven ideas.'],
            ['title' => 'Compounding Career Growth', 'description' => 'Fast-track your mastery across enterprise SEO, AI-driven generative search optimization, and high-impact digital engineering.'],
            ['title' => 'Direct Leadership Mentorship', 'description' => 'Collaborate directly with seasoned industry pioneers and dedicated domain directors daily to sharpen your strategic craft.'],
        ],
    ],

    // Split Banner – About Us & Contact
    'split-banner-v1-section' => [
        'left_title'        => 'About Us',
        'left_description'  => 'Learn about iSearch Solution unique product development culture, values, and how it all started.',
        'left_link'         => '/corporate/who-we-are.html',
        'left_image'        => $img . 'about-banner-team.webp',
        'right_title'       => 'Contact',
        'right_description' => 'Get in touch with our team a community of professionals from all over the world.',
        'right_link'        => '/corporate/contact.html',
        'right_image'       => $img . 'contact-banner-team.webp',
    ],

    // Careers – Job Detail with Apply Form
    'job-detail-v1-section' => [
        'badge'            => 'WE ARE HIRING',
        'job_title'        => 'SEO Executive',
        'experience'       => '2 – 3 Years Experience',
        'location'         => 'Mayur Vihar Phase 1, New Delhi',
        'job_type'         => 'Full Time',
        'openings'         => '2 Openings',
        'overview'         => 'iSearch Solution Pvt. Ltd. is looking for a result-driven SEO Executive with 2–3 years of hands-on experience to plan and execute SEO strategies for our clients. You will work closely with the content, design and development teams to improve organic rankings, increase website traffic and generate quality leads for businesses across different industries.',
        'responsibilities' => implode("\n", [
            'Perform keyword research and competitor analysis to build effective SEO strategies.',
            'Handle on-page SEO: meta tags, headings, internal linking, URL structure and content optimization.',
            'Carry out technical SEO audits — site speed, crawl errors, indexing, schema markup and Core Web Vitals.',
            'Plan and execute quality off-page activities and white-hat link building.',
            'Manage Local SEO and Google Business Profile optimization for clients.',
            'Track and report performance using Google Analytics 4 and Google Search Console.',
            'Coordinate with content writers to create SEO-friendly blogs and landing pages.',
            'Stay updated with Google algorithm updates, AI search and SEO best practices.',
        ]),
        'requirements' => implode("\n", [
            '2–3 years of proven experience in SEO (agency experience preferred).',
            'Strong understanding of on-page, off-page and technical SEO.',
            'Hands-on experience with SEO tools like Ahrefs, SEMrush, Screaming Frog and Moz.',
            'Basic knowledge of HTML and CMS platforms like WordPress.',
            'Good written and verbal communication skills in English.',
            'Ability to manage multiple client projects and meet deadlines.',
            'Graduate in any discipline (Marketing / IT background is a plus).',
        ]),
        'skills' => implode("\n", [
            'Keyword Research', 'On-Page SEO', 'Technical SEO', 'Link Building', 'Local SEO',
            'Google Analytics 4', 'Search Console', 'Ahrefs / SEMrush', 'Schema Markup', 'WordPress',
        ]),
        'why_join' => implode("\n", [
            'Work on diverse national and international client projects.',
            'Friendly and growth-focused work culture.',
            'Learning opportunities with the latest SEO tools and AI technologies.',
            'Performance-based appraisals and accelerated career growth.',
        ]),
        'designation'        => 'SEO Executive',
        'summary_experience' => '2 – 3 Years',
        'summary_job_type'   => 'Full Time (Work from Office)',
        'salary'             => 'As per industry standards',
        'qualification'      => 'Any Graduate',
        'experience_options' => implode("\n", ['Less than 2 Years', '2 Years', '2.5 Years', '3 Years', '3+ Years']),
        'notice_options'     => implode("\n", ['Immediate', '15 Days', '30 Days', '60 Days']),
        'form_title'         => 'Apply for this Job',
        'form_description'   => 'Fill in the details below and upload your resume. Our HR team will get back to you promptly.',
        'success_message'    => 'Thank you! Your application has been submitted successfully. Our HR team will reach out to you soon.',
        'contact_title'      => 'Have Questions?',
        'contact_text'       => 'Reach out directly to our HR team for any queries regarding this position or the hiring process.',
        'contact_email'      => 'info@isearchsolution.com',
        'contact_phone'      => '+91 954 031 0091',
    ],

];
