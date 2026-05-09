<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function extractYouTubeVideoId(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $trimmedUrl = trim($url);
        $parts = parse_url($trimmedUrl);

        if (! is_array($parts)) {
            return null;
        }

        $host = strtolower($parts['host'] ?? '');
        $path = trim($parts['path'] ?? '', '/');

        if (in_array($host, ['youtu.be', 'www.youtu.be'], true) && $path !== '') {
            return $path;
        }

        if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com'], true)) {
            parse_str($parts['query'] ?? '', $query);

            if (! empty($query['v'])) {
                return (string) $query['v'];
            }

            if (str_starts_with($path, 'embed/')) {
                return substr($path, 6);
            }

            if (str_starts_with($path, 'shorts/')) {
                return substr($path, 7);
            }
        }

        return null;
    }

    public static function heroVideoData(?string $url): ?array
    {
        if (! $url) {
            return null;
        }

        $trimmedUrl = trim($url);
        $youtubeId = static::extractYouTubeVideoId($trimmedUrl);

        if ($youtubeId) {
            return [
                'type' => 'youtube',
                'url' => 'https://www.youtube-nocookie.com/embed/'.$youtubeId.'?autoplay=1&mute=1&controls=0&loop=1&playlist='.$youtubeId.'&playsinline=1&rel=0&modestbranding=1&showinfo=0',
                'id' => $youtubeId,
            ];
        }

        return [
            'type' => 'file',
            'url' => $trimmedUrl,
            'id' => null,
        ];
    }

    public static function heroMediaData(array $settings): array
    {
        $source = $settings['hero_media_source'] ?? 'image';

        if ($source === 'video_upload' && ! empty($settings['hero_uploaded_video'])) {
            return [
                'type' => 'file',
                'url' => static::publicStorageUrl($settings['hero_uploaded_video']),
            ];
        }

        if ($source === 'video_url') {
            $video = static::heroVideoData($settings['hero_video_url'] ?? null);

            if ($video) {
                return $video;
            }
        }

        return [
            'type' => 'image',
            'url' => $settings['hero_image'] ?? static::defaults()['hero_image'],
        ];
    }

    public static function publicStorageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return '/storage/'.ltrim($path, '/');
    }

    public static function brandLogoUrl(?string $path): ?string
    {
        return static::publicStorageUrl($path);
    }

    public static function brandLogoPdfPath(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return Storage::disk('public')->path($path);
    }

    public static function socialPlatforms(): array
    {
        return [
            'social_tiktok' => 'TikTok',
            'social_x' => 'X',
            'social_instagram' => 'Instagram',
            'social_youtube' => 'YouTube',
            'social_facebook' => 'Facebook',
            'social_threads' => 'Threads',
            'social_linkedin' => 'LinkedIn',
        ];
    }

    /**
     * Get a setting value by key.
     */
    public static function get(string $key, string $default = ''): string
    {
        $setting = self::where('key', $key)->first();
        return $setting ? ($setting->value ?? $default) : $default;
    }

    /**
     * Set a setting value by key.
     */
    public static function set(string $key, ?string $value): void
    {
        self::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Get all settings as key-value array.
     */
    public static function allAsArray(): array
    {
        return self::pluck('value', 'key')->toArray();
    }

    /**
     * Default settings keys and their defaults.
     */
    public static function defaults(): array
    {
        return [
            'brand_name' => 'LUMIÈRE',
            'brand_logo' => '',
            'hero_title' => 'Capturing Moments,',
            'hero_title_accent' => 'Crafting Masterpieces.',
            'hero_subtitle' => 'Layanan produksi video profesional. Pantau proses karya Anda secara real-time dari meja editing kami.',
            'hero_cta_text' => 'Lacak Pesanan Anda',
            'hero_media_source' => 'video_url',
            'hero_image' => 'https://images.unsplash.com/photo-1601506521937-0121a7fc2a6b?q=80&w=2071&auto=format&fit=crop',
            'hero_video_url' => 'https://www.youtube.com/watch?v=GQL4Bx6mjhA',
            'hero_uploaded_video' => '',
            'portfolio_title' => 'Featured Masterpieces',
            'portfolio_subtitle' => 'Eksplorasi karya visual terbaik kami dari berbagai project.',
            'footer_text' => '© 2026 Lumière Videography. All rights reserved.',
            'social_tiktok' => '',
            'social_x' => '',
            'social_instagram' => '',
            'social_youtube' => '',
            'social_facebook' => '',
            'social_threads' => '',
            'social_linkedin' => '',
            'business_email' => '',
            'business_phone' => '',
            'business_address' => '',
            'bank_name' => '',
            'bank_account_number' => '',
            'bank_account_holder' => '',
            'maps_embed_url' => '',
        ];
    }
}
