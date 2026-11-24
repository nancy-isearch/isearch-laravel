<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SectionCategory extends Model
{
    protected $fillable = [
        'name',
        'color',
        'sort_order',
    ];

    // Fallback category for new / orphaned sections
    public const GENERAL = 'General';

    // Sections in this category are listed under every category in the page builder
    public const COMMON = 'Common';

    // Badge colours offered in the admin form (Bootstrap colour names)
    public const COLORS = [
        'primary' => 'Blue',
        'info' => 'Light blue',
        'success' => 'Green',
        'warning' => 'Yellow',
        'danger' => 'Red',
        'dark' => 'Black',
        'secondary' => 'Grey',
    ];

    /** General and Common carry built-in behaviour, so they can't be renamed or deleted */
    public function isProtected(): bool
    {
        return in_array($this->name, [self::GENERAL, self::COMMON], true);
    }

    public function badgeClass(): string
    {
        $color = array_key_exists($this->color, self::COLORS) ? $this->color : 'secondary';

        return 'bg-' . $color . ' ' . ($color === 'warning' ? 'text-dark' : 'text-white');
    }

    /** Every section listed under this category (a section can have several) */
    public function sectionTemplates()
    {
        return $this->belongsToMany(SectionTemplate::class)->withTimestamps();
    }

    /** Sections whose primary category (the `category` column, stored by name) is this one */
    public function primarySectionTemplates()
    {
        return $this->hasMany(SectionTemplate::class, 'category', 'name');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /** [name => label] for dropdowns, in display order */
    public static function options(): array
    {
        return static::ordered()->pluck('name')
            ->mapWithKeys(fn ($name) => [$name => $name === self::COMMON ? 'Common (all categories)' : $name])
            ->all();
    }

    /** [name => badge CSS classes] */
    public static function badgeClasses(): array
    {
        return static::all()->mapWithKeys(fn ($category) => [$category->name => $category->badgeClass()])->all();
    }
}
