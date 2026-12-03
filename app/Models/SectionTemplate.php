<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Schema;

class SectionTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
    ];

    // Categories are managed in the admin (Sections > Categories), see SectionCategory

    // Field types the page builder knows how to render (admin/pages/create|edit)
    public const FIELD_TYPES = [
        'text' => 'Text',
        'textarea' => 'Textarea',
        'number' => 'Number',
        'file' => 'File (Image)',
        'icon' => 'Icon Picker',
        'editor' => 'WYSIWYG Editor',
        'repeater' => 'Repeater (e.g. FAQ)',
    ];

    // Input types allowed inside a repeater item
    public const SUB_FIELD_TYPES = [
        'text' => 'Text',
        'textarea' => 'Textarea',
        'number' => 'Number',
        'url' => 'URL',
        'email' => 'Email',
        'file' => 'File (Image)',
        'icon' => 'Icon Picker',
    ];

    /** Frontend Blade view that renders this section, see frontend/dynamic-page.blade.php */
    public function viewName(): string
    {
        return 'frontend.pages.sections.' . $this->slug;
    }

    public static function guessCategory(?string $name): string
    {
        if (empty($name)) {
            return 'General';
        }

        $lower = strtolower($name);
        if (str_contains($lower, 'hero') || str_contains($lower, 'banner')) {
            return 'Hero';
        }
        if (str_contains($lower, 'seo') || str_contains($lower, 'ranking') || str_contains($lower, 'technical') || str_contains($lower, 'barrier')) {
            return 'SEO & Technical';
        }
        if (str_contains($lower, 'service') || str_contains($lower, 'orbit')) {
            return 'Services & Solutions';
        }
        if (str_contains($lower, 'testimonial') || str_contains($lower, 'client') || str_contains($lower, 'trust') || str_contains($lower, 'stat') || str_contains($lower, 'presence') || str_contains($lower, 'case stud')) {
            return 'Social Proof & Trust';
        }
        if (str_contains($lower, 'form') || str_contains($lower, 'audit') || str_contains($lower, 'cta') || str_contains($lower, 'enquiry') || str_contains($lower, 'contact')) {
            return 'Forms & CTA';
        }
        if (str_contains($lower, 'pricing') || str_contains($lower, 'table') || str_contains($lower, 'plan')) {
            return 'Pricing & Plans';
        }
        if (str_contains($lower, 'faq') || str_contains($lower, 'blog') || str_contains($lower, 'why choose') || str_contains($lower, 'timeline') || str_contains($lower, 'process') || str_contains($lower, 'digital space')) {
            return 'Content & Process';
        }
        return 'General';
    }

    /** guessCategory(), but only returns a category that still exists in the admin */
    public static function autoCategory(?string $name): string
    {
        $guess = self::guessCategory($name);

        return SectionCategory::where('name', $guess)->exists() ? $guess : SectionCategory::GENERAL;
    }

    /** The primary category (the `category` column) */
    public function sectionCategory()
    {
        return $this->belongsTo(SectionCategory::class, 'category', 'name');
    }

    /** Every category the section is listed under in the page builder */
    public function categories()
    {
        return $this->belongsToMany(SectionCategory::class)
            ->withTimestamps()
            ->orderBy('section_categories.sort_order')
            ->orderBy('section_categories.name');
    }

    /** Category names, primary first; falls back to the primary column when none are linked */
    public function categoryNames(): array
    {
        $names = $this->categories->pluck('name')->all();
        if (! $names) {
            return [$this->category];
        }

        return array_values(array_unique(array_merge(
            in_array($this->category, $names, true) ? [$this->category] : [],
            $names
        )));
    }

    /**
     * Link the section to these categories (by name; unknown names are ignored).
     * None left = guess one from the section name. $primary (the admin's "Main
     * Category") becomes the primary when it is one of them; otherwise the current
     * primary stays while it is still picked, else the first one that isn't
     * "Common", so the badge shows the specific one.
     */
    public function syncCategories(array $names, ?string $primary = null): void
    {
        $categories = SectionCategory::whereIn('name', array_filter($names))->get()->keyBy('name');
        $names = array_values(array_filter(array_unique($names), fn ($name) => $categories->has($name)));

        if (! $names) {
            $names = [self::autoCategory($this->name)];
            $categories = SectionCategory::whereIn('name', $names)->get()->keyBy('name');
        }

        $current = $this->getRawOriginal('category');
        $primary = match (true) {
            in_array($primary, $names, true) => $primary,
            in_array($current, $names, true) && ($current !== SectionCategory::COMMON || count($names) === 1) => $current,
            default => collect($names)->first(fn ($name) => $name !== SectionCategory::COMMON) ?? $names[0],
        };
        if ($this->getRawOriginal('category') !== $primary) {
            $this->forceFill(['category' => $primary])->saveQuietly();
        }

        // (Eloquent's only() filters by model id, so map the names to ids directly)
        $this->categories()->sync(array_map(fn ($name) => $categories[$name]->id, $names));
        $this->unsetRelation('categories');
    }

    /** The pivot table only exists after its migration; older migrations create sections too */
    private static function hasCategoryPivot(): bool
    {
        // Only a "yes" is cached: within one run (migrate --seed, tests) the table can appear later
        static $exists = false;

        return $exists = $exists || Schema::hasTable('section_category_section_template');
    }

    protected static function booted(): void
    {
        // The column defaults to 'General' in the DB, so guess from the name
        // before saving instead of relying on the accessor below.
        static::creating(function (SectionTemplate $template) {
            if (empty($template->attributes['category'])) {
                $template->attributes['category'] = self::autoCategory($template->attributes['name'] ?? null);
            }
        });

        // Seeders and the admin create sections with one category; link it in the pivot too
        static::created(function (SectionTemplate $template) {
            if (self::hasCategoryPivot()) {
                $categoryId = SectionCategory::where('name', $template->attributes['category'] ?? null)->value('id');
                if ($categoryId) {
                    $template->categories()->syncWithoutDetaching([$categoryId]);
                }
            }
        });
    }

    public function getCategoryAttribute($value): string
    {
        if (!empty($value)) {
            return $value;
        }
        return self::guessCategory($this->attributes['name'] ?? null);
    }

    public function pageSections()
    {
        return $this->hasMany(PageSection::class);
    }

    public function sectionFields()
    {
        return $this->hasMany(SectionField::class)->orderBy('sort_order');
    }
}