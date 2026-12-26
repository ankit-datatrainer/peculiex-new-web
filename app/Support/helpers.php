<?php

use App\Models\Setting;
use Illuminate\Support\Str;

if (! function_exists('setting')) {
    /**
     * Read a site setting saved from the admin panel, with a safe fallback.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('setting_bool')) {
    function setting_bool(string $key, bool $default = false): bool
    {
        $value = Setting::get($key);

        if ($value === null) {
            return $default;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }
}

if (! function_exists('add_heading_anchors')) {
    /**
     * Give every h2/h3 in post content a slug id so the table of contents
     * and deep links actually land on the right section.
     */
    function add_heading_anchors(?string $html): string
    {
        if (blank($html)) {
            return '';
        }

        return preg_replace_callback(
            '/<h([23])([^>]*)>(.*?)<\/h\1>/is',
            function (array $m): string {
                [$full, $level, $attrs, $inner] = $m;

                if (str_contains($attrs, 'id=')) {
                    return $full;
                }

                $id = Str::slug(trim(html_entity_decode(strip_tags($inner))));

                if ($id === '') {
                    return $full;
                }

                return sprintf('<h%s%s id="%s">%s</h%s>', $level, $attrs, $id, $inner, $level);
            },
            $html
        ) ?? $html;
    }
}

if (! function_exists('upload_url')) {
    /**
     * Resolve a stored upload path (or absolute URL) to a browsable URL.
     */
    function upload_url(?string $path, ?string $fallback = null): ?string
    {
        if (blank($path)) {
            return $fallback;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        if (Str::startsWith($path, '/')) {
            return $path;
        }

        return asset('storage/'.$path);
    }
}

if (! function_exists('opt')) {
    /**
     * URL of an optimised image in public/assets/opt.
     */
    function opt(string $path): string
    {
        return asset('assets/opt/'.$path);
    }
}

if (! function_exists('img_dims')) {
    /**
     * width/height attributes for a file in public/, so the browser reserves
     * its space before it loads. Empty when the size can't be read (SVG).
     */
    function img_dims(string $path): string
    {
        static $cache = [];

        return $cache[$path] ??= is_file(public_path($path)) && ($size = @getimagesize(public_path($path)))
            ? sprintf('width="%d" height="%d"', $size[0], $size[1])
            : '';
    }
}
