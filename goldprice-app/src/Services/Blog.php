<?php

namespace App\Services;

use App\Core\Env;

/**
 * Blog / guides, stored as Markdown files with a small front-matter header in
 * goldprice-app/content/blog/*.md. No database: add a post by adding a file.
 *
 * Front matter keys used: title, meta_title, meta_description, slug, primary_keyword,
 * secondary_keywords, author, author_role, reviewed_by, published, last_updated.
 * Author/reviewer values still in "[ADD ...]" placeholder form are treated as empty,
 * and the post is then attributed to the site's editorial team (the Organization).
 */
class Blog
{
    private static ?array $cache = null;

    /** @return array<int, array<string, mixed>> newest first */
    public static function all(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }
        $posts = [];
        foreach (glob(self::dir() . '/*.md') ?: [] as $file) {
            $post = self::parse($file);
            if ($post) {
                $posts[] = $post;
            }
        }
        usort($posts, static fn (array $a, array $b): int => [$b['published'], $a['order']] <=> [$a['published'], $b['order']]);
        return self::$cache = $posts;
    }

    public static function find(string $slug): ?array
    {
        foreach (self::all() as $post) {
            if ($post['slug'] === $slug) {
                return $post;
            }
        }
        return null;
    }

    /**
     * @param array<int, string> $slugs
     * @return array<int, array<string, mixed>>
     */
    public static function findMany(array $slugs): array
    {
        return array_values(array_filter(array_map([self::class, 'find'], $slugs)));
    }

    /** @return array<int, array<string, mixed>> */
    public static function related(array $post, int $limit = 3): array
    {
        $out = [];
        foreach (self::all() as $p) {
            if ($p['slug'] !== $post['slug']) {
                $out[] = $p;
            }
        }
        // Stable rotation so each post links to different neighbours (spreads internal links).
        $count = count($out);
        if ($count === 0) {
            return [];
        }
        $start = $post['order'] % $count;
        $rotated = array_merge(array_slice($out, $start), array_slice($out, 0, $start));
        return array_slice($rotated, 0, $limit);
    }

    public static function dir(): string
    {
        return APP_DIR . '/content/blog';
    }

    private static function parse(string $file): ?array
    {
        $raw = (string) file_get_contents($file);
        if (!preg_match('/^---\R(.*?)\R---\R(.*)$/s', $raw, $m)) {
            return null;
        }
        $meta = [];
        foreach (preg_split('/\R/', $m[1]) as $line) {
            if (!preg_match('/^([a-z_]+):\s*(.*)$/', $line, $kv)) {
                continue;
            }
            $value = trim($kv[2]);
            if (str_starts_with($value, '[') && str_ends_with($value, ']') && str_contains($value, '"')) {
                preg_match_all('/"([^"]*)"/', $value, $items);
                $value = $items[1];
            } else {
                $value = trim($value, '"');
            }
            $meta[$kv[1]] = $value;
        }

        $body = ltrim($m[2]);
        // The page template renders the H1 itself; drop a leading "# Title" line from the body.
        $body = preg_replace('/^#\s+.*\R+/', '', $body, 1);
        // Drop the trailing disclaimer from the body; the template shows it in a consistent box.
        $disclaimer = '';
        if (preg_match('/\R---\R+\*(.+)\*\s*$/s', $body, $dm)) {
            $disclaimer = trim($dm[1]);
            $body = substr($body, 0, -strlen($dm[0]));
        }

        $slug = (string) ($meta['slug'] ?? '');
        if ($slug === '' || !preg_match('/^[a-z0-9-]+$/', $slug)) {
            return null;
        }
        $clean = static fn ($v): string => (is_string($v) && !str_starts_with(trim($v), '[')) ? trim($v) : '';
        $updated = (string) ($meta['last_updated'] ?? date('Y-m-d', (int) filemtime($file)));
        $host = (string) parse_url((string) Env::get('APP_URL', ''), PHP_URL_HOST);
        $html = Markdown::toHtml($body, $host);
        preg_match('/^(\d+)-/', basename($file), $om);

        // Optional hero image: public_html/assets/images/blog/{slug}.webp|jpg|png (first found wins).
        $image = null;
        foreach (['webp', 'jpg', 'png'] as $ext) {
            $rel = "/assets/images/blog/{$slug}.{$ext}";
            $abs = dirname(APP_DIR) . '/public_html' . $rel;
            if (is_file($abs)) {
                $size = @getimagesize($abs) ?: [1200, 800];
                $image = ['src' => $rel, 'width' => (int) $size[0], 'height' => (int) $size[1]];
                break;
            }
        }

        return [
            'slug' => $slug,
            'image' => $image,
            'image_alt' => (string) ($meta['image_alt'] ?? ''),
            'order' => (int) ($om[1] ?? 99),
            'title' => (string) ($meta['title'] ?? $slug),
            'meta_title' => (string) ($meta['meta_title'] ?? ($meta['title'] ?? $slug)),
            'meta_description' => (string) ($meta['meta_description'] ?? ''),
            'keyword' => (string) ($meta['primary_keyword'] ?? ''),
            'keywords' => array_values(array_filter(array_merge(
                [(string) ($meta['primary_keyword'] ?? '')],
                (array) ($meta['secondary_keywords'] ?? [])
            ))),
            'author' => $clean($meta['author'] ?? ''),
            'author_role' => $clean($meta['author_role'] ?? ''),
            'reviewed_by' => $clean($meta['reviewed_by'] ?? ''),
            'published' => (string) ($meta['published'] ?? $updated),
            'updated' => $updated,
            'html' => $html,
            'toc' => self::toc($html),
            'disclaimer' => $disclaimer,
            'words' => str_word_count(strip_tags($html)),
        ];
    }

    /** @return array<int, array{id: string, text: string}> */
    private static function toc(string $html): array
    {
        preg_match_all('/<h2 id="([^"]+)">(.*?)<\/h2>/', $html, $m, PREG_SET_ORDER);
        return array_map(static fn (array $h): array => ['id' => $h[1], 'text' => strip_tags($h[2])], $m);
    }
}
