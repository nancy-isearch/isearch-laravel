<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * slug => [old seeded name, new name]. Names read "Type – what it looks like (page)",
     * so the admin can pick a section without knowing its slug, and sections of
     * the same type sort together. A section the admin already renamed is left alone.
     */
    public const NAMES = [
        // Heroes (top of the page)
        'hero-section'                      => ['Hero Section', 'Hero – Banner with Enquiry Form (City SEO)'],
        'hero-stope-chase-section'          => ['Hero Stop Chasing Section', 'Hero – AI Search Banner with Enquiry Form (UK)'],
        'hero-v2-section'                   => ['Hero V2 Section', 'Hero – CMS Dashboard Showcase (CMS)'],
        'coming-soon-v1-section'            => ['Coming Soon V1 Section', 'Hero – Coming Soon with Notify Form'],

        // Services / what we offer
        'services-grid-v1-section'          => ['Services Grid V1 Section', 'Services – AI SEO Services Cards'],
        'industry-solutions-v1-section'     => ['Industry Solutions V1 Section', 'Services – Numbered Cards Grid (Healthcare)'],
        'link-building-services-v1-section' => ['Link Building Services V1 Section', 'Services – Icon Cards (Link Building)'],
        'cms-platforms-v1-section'          => ['CMS Platforms V1 Section', 'Services – Platform Cards with Tags (CMS)'],
        'ai-orbit-v1-section'               => ['AI Orbit V1 Section', 'AI Search – Orbit of AI Platforms'],
        'geo-overview-v1-section'           => ['GEO Overview V1 Section', 'GEO – Intro with Image & Read More'],
        'geo-solutions-v1-section'          => ['GEO Solutions V1 Section', 'GEO – Solutions Checklist Cards'],
        'geo-strategy-v1-section'           => ['GEO Strategy V1 Section', 'GEO – 6-Step Strategy (Dark)'],

        // Industries
        'industries-v1-section'             => ['Industries V1 Section', 'Industries – Image Card Carousel'],
        'expertise-sectors-v1-section'      => ['Expertise Sectors V1 Section', 'Industries – Sector Cards with Tags'],

        // SEO content blocks
        'seo-services-section'              => ['SEO Prominent Techniques Section', 'SEO – Techniques Card Slider'],
        'seo-process-ranking-section'       => ['SEO Process Ranking Section', 'SEO – Services Icon Grid (Higher Rankings)'],
        'seo-dual-section'                  => ['SEO Dual Section', 'SEO – Two Blocks with Illustrations (City SEO)'],
        'technical-seo-details-section'     => ['Technical SEO Details Section', 'SEO – Detail Tabs (Technical SEO)'],
        'ranking-barriers-v1-section'       => ['Ranking Barriers V1 Section', 'SEO – Ranking Problems with Stats'],
        'digital-space-section'             => ['Digital Space Section', 'SEO – Image with Benefits List (City SEO)'],

        // Process
        'process-timeline-v1-section'       => ['Process Timeline V1 Section', 'Process – Step Timeline with Image'],
        'link-building-process-v1-section'  => ['Link Building Process V1 Section', 'Process – Numbered Steps (Link Building)'],

        // Why choose us / why it matters
        'why-choose-isearch-section'        => ['Why Choose iSearch Section', 'Why Choose Us – Icon Cards with Button (City SEO)'],
        'why-choose-us-v1-section'          => ['Why Choose Us V1 Section', 'Why Choose Us – Feature Cards (Real Buyers)'],
        'why-choose-us-v2-section'          => ['Why Choose Us V2 Section', 'Why Choose Us – Image with Feature List (Link Building)'],
        'why-choose-us-v3-section'          => ['Why Choose Us V3 Section', 'Why Choose Us – Numbered Grid (Healthcare)'],
        'why-choose-us-geo-v1-section'      => ['Why Choose Us GEO V1 Section', 'Why Choose Us – Background Image with Pills (GEO)'],
        'why-it-matters-v1-section'         => ['Why It Matters V1 Section', 'Why It Matters – Cards with Button'],
        'why-it-matters-v2-section'         => ['Why It Matters V2 Section', 'Why It Matters – Tagged List (Healthcare)'],

        // Trust / social proof
        'trust-strip-v1-section'            => ['Trust Strip V1 Section', 'Trust – Google Partner & Client Logos Strip'],
        'stats-strip-v1-section'            => ['Stats Strip V1 Section', 'Trust – Numbers Strip'],
        'case-studies-v1-section'           => ['Case Studies V1 Section', 'Trust – Case Studies with Results'],
        'testimonial-section'               => ['Testimonial Section', 'Trust – Client Testimonials Slider'],
        'our-presence-v1-section'           => ['Our Presence V1 Section', 'Locations – Our Presence in Cities'],
        'ticker-v1-section'                 => ['Ticker V1 Section', 'Ticker – Scrolling Keywords Strip'],

        // Pricing, forms, CTA, FAQ, blog
        'pricing-tables-v1-section'         => ['Pricing Tables V1 Section', 'Pricing – Plan Cards'],
        'audit-form-v1-section'             => ['Audit Form V1 Section', 'Form – Free Audit Request'],
        'cta-section'                       => ['CTA Section', 'CTA – Blue Banner with Button'],
        'faq-section'                       => ['FAQ Section', 'FAQ – Modern Accordion'],
        'faq'                               => ['FAQ', 'FAQ – Classic Accordion'],
        'blog-section'                      => ['Blog Section', 'Blog – Latest Posts'],
    ];

    public function up(): void
    {
        foreach (self::NAMES as $slug => [$old, $new]) {
            DB::table('section_templates')->where('slug', $slug)->where('name', $old)->update(['name' => $new]);
        }
    }

    public function down(): void
    {
        foreach (self::NAMES as $slug => [$old, $new]) {
            DB::table('section_templates')->where('slug', $slug)->where('name', $new)->update(['name' => $old]);
        }
    }
};
