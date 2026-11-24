<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Editable header/footer content. Groups, their field schema and default
 * content live in config/site_layout.php; saved values are stored per group
 * in site_settings and override the defaults key by key.
 */
class SiteLayout
{
    private const CACHE_PREFIX = 'site_layout.';
    private const ALLOWED_LINK_SCHEMES = ['http', 'https', 'tel', 'mailto'];
    private const IMAGE_MIMES = ['png', 'jpg', 'jpeg', 'webp', 'svg'];

    public function groups(): array
    {
        return config('site_layout.groups', []);
    }

    public function group(string $group): array
    {
        $config = $this->groups()[$group] ?? null;
        abort_if($config === null, 404);
        return $config;
    }

    /** Content of a group: saved values merged over the defaults. */
    public function get(string $group): array
    {
        $defaults = $this->group($group)['defaults'] ?? [];

        $saved = Cache::rememberForever(self::CACHE_PREFIX . $group, function () use ($group) {
            // Frontend must keep working before the migration has run
            if (!Schema::hasTable('site_settings')) {
                return [];
            }
            return SiteSetting::where('group', $group)->value('value') ?? [];
        });

        return array_replace($defaults, is_array($saved) ? $saved : []);
    }

    /**
     * Clean $input against the group's schema, store any uploaded images
     * ($files is keyed by dot path, e.g. "logo") and save the group.
     *
     * @throws ValidationException
     */
    public function save(string $group, array $input, array $files = []): array
    {
        $schema = $this->group($group)['schema'];
        $current = $this->get($group);
        $errors = [];

        $clean = $this->cleanFields($schema, $input, $current, $files, '', $errors);

        if ($errors) {
            throw ValidationException::withMessages($errors);
        }

        SiteSetting::updateOrCreate(['group' => $group], ['value' => $clean]);
        Cache::forget(self::CACHE_PREFIX . $group);

        return $clean;
    }

    /** Resets a group to its defaults. */
    public function reset(string $group): void
    {
        $this->group($group);
        SiteSetting::where('group', $group)->delete();
        Cache::forget(self::CACHE_PREFIX . $group);
    }

    /** Public URL for an image value (asset path, storage path or absolute URL). */
    public static function imageUrl(?string $value): string
    {
        if (!$value) {
            return '';
        }
        return Str::startsWith($value, ['http://', 'https://']) ? $value : asset(ltrim($value, '/'));
    }

    private function cleanFields(array $fields, array $input, array $current, array $files, string $path, array &$errors): array
    {
        $clean = [];

        foreach ($fields as $field) {
            $name = $field['name'];
            $fieldPath = $path === '' ? $name : "{$path}.{$name}";
            $value = $input[$name] ?? null;
            $label = $field['label'];

            switch ($field['type']) {
                case 'repeater':
                    $items = [];
                    foreach (array_values(is_array($value) ? $value : []) as $i => $item) {
                        if (!is_array($item)) {
                            continue;
                        }
                        $items[] = $this->cleanFields($field['fields'], $item, [], $files, "{$fieldPath}.{$i}", $errors);
                    }
                    $clean[$name] = $items;
                    break;

                case 'image':
                    $clean[$name] = $this->cleanImage($files[$fieldPath] ?? null, $current[$name] ?? null, $fieldPath, $label, $errors);
                    break;

                case 'select':
                    $options = array_keys($field['options'] ?? []);
                    $clean[$name] = in_array($value, $options, true) ? $value : ($options[0] ?? null);
                    break;

                case 'icon':
                    $value = trim((string) $value);
                    if ($value !== '' && !preg_match('/^[A-Za-z0-9_-]+$/', $value)) {
                        $errors[$fieldPath] = "{$label}: use the icon id only, e.g. seo-stroke-rounded.";
                    }
                    $clean[$name] = $value;
                    break;

                case 'link':
                    $value = trim((string) $value);
                    if (!$this->isSafeLink($value)) {
                        $errors[$fieldPath] = "{$label}: use a path (/page), a full http(s) URL, tel:, mailto: or #.";
                    }
                    $clean[$name] = Str::limit($value, 1000, '');
                    break;

                case 'textarea':
                    $clean[$name] = Str::limit(trim((string) $value), 5000, '');
                    break;

                default: // text
                    $clean[$name] = Str::limit(trim((string) $value), 1000, '');
            }
        }

        return $clean;
    }

    private function cleanImage($file, $currentValue, string $fieldPath, string $label, array &$errors): ?string
    {
        if ($file instanceof UploadedFile) {
            $extension = strtolower($file->getClientOriginalExtension());
            if (!$file->isValid() || !in_array($extension, self::IMAGE_MIMES, true) || $file->getSize() > 2 * 1024 * 1024) {
                $errors[$fieldPath] = "{$label}: upload a PNG, JPG, WEBP or SVG image up to 2 MB.";
                return $currentValue;
            }
            return 'storage/' . $file->store('site-layout', 'public');
        }

        // No new upload: keep the saved image (never a path posted by the form)
        return $currentValue;
    }

    private function isSafeLink(string $value): bool
    {
        if ($value === '' || Str::startsWith($value, ['/', '#', '?'])) {
            return !Str::startsWith($value, '//');
        }
        if (preg_match('/^([a-z][a-z0-9+.\-]*):/i', $value, $m)) {
            return in_array(strtolower($m[1]), self::ALLOWED_LINK_SCHEMES, true);
        }
        // Relative path such as "page.html"
        return !preg_match('/[\s<>"]/', $value);
    }
}
