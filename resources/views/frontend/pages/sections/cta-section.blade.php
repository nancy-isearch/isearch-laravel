{{-- "CTA Section" in the page builder (slug cta-section, fields from CitySeoSectionsSeeder) renders the shared CTA design. --}}
@include('frontend.pages.sections.cta', ['content' => $content ?? []])
