<?php

namespace App\Services;

/**
 * Minimal, dependency-free Markdown renderer for the site's own blog posts (shared hosting,
 * no Composer). Supports what the posts use: headings, paragraphs, bullet/numbered lists,
 * tables, blockquotes, horizontal rules, **bold**, *italic*, `code` and [links](url).
 * All text is HTML-escaped first; only the markup below is emitted.
 */
class Markdown
{
    /** Absolute links to this host are rewritten to root-relative so they stay internal on every environment. */
    public static function toHtml(string $md, string $ownHost = ''): string
    {
        $lines = preg_split('/\R/', str_replace("\t", '    ', $md));
        $html = [];
        $para = [];
        $i = 0;
        $n = count($lines);

        $flush = function () use (&$para, &$html, $ownHost): void {
            if ($para) {
                $html[] = '<p>' . self::inline(implode(' ', array_map('trim', $para)), $ownHost) . '</p>';
                $para = [];
            }
        };

        while ($i < $n) {
            $line = $lines[$i];
            $trim = trim($line);

            if ($trim === '') {
                $flush();
                $i++;
                continue;
            }

            if (preg_match('/^(#{1,6})\s+(.*)$/', $trim, $m)) {
                $flush();
                $level = strlen($m[1]);
                $text = self::inline($m[2], $ownHost);
                $id = self::slugify(strip_tags($text));
                $html[] = "<h{$level} id=\"{$id}\">{$text}</h{$level}>";
                $i++;
                continue;
            }

            if (preg_match('/^(-{3,}|\*{3,})$/', $trim)) {
                $flush();
                $html[] = '<hr>';
                $i++;
                continue;
            }

            if (str_starts_with($trim, '>')) {
                $flush();
                $quote = [];
                while ($i < $n && str_starts_with(trim($lines[$i]), '>')) {
                    $quote[] = ltrim(substr(trim($lines[$i]), 1));
                    $i++;
                }
                // Each quoted line is its own paragraph (the posts use stacked formulas, one per line).
                $html[] = '<blockquote>' . self::toHtml(implode("\n\n", $quote), $ownHost) . '</blockquote>';
                continue;
            }

            if (str_starts_with($trim, '|') && $i + 1 < $n && preg_match('/^\|?\s*:?-{3,}/', trim($lines[$i + 1]))) {
                $flush();
                $header = self::cells($trim);
                $i += 2;
                $rows = [];
                while ($i < $n && str_starts_with(trim($lines[$i]), '|')) {
                    $rows[] = self::cells(trim($lines[$i]));
                    $i++;
                }
                $t = '<div class="table-scroll"><table class="price-table"><thead><tr>';
                foreach ($header as $c) {
                    $t .= '<th>' . self::inline($c, $ownHost) . '</th>';
                }
                $t .= '</tr></thead><tbody>';
                foreach ($rows as $r) {
                    $t .= '<tr>';
                    foreach ($r as $c) {
                        $t .= '<td>' . self::inline($c, $ownHost) . '</td>';
                    }
                    $t .= '</tr>';
                }
                $html[] = $t . '</tbody></table></div>';
                continue;
            }

            if (preg_match('/^([-*]|\d+\.)\s+/', $trim, $m)) {
                $flush();
                $ordered = $m[1] !== '-' && $m[1] !== '*';
                $pattern = $ordered ? '/^\d+\.\s+(.*)$/' : '/^[-*]\s+(.*)$/';
                $items = [];
                while ($i < $n && preg_match($pattern, trim($lines[$i]), $im)) {
                    $items[] = $im[1];
                    $i++;
                    // continuation lines (indented, non-empty, not a new item)
                    while ($i < $n && trim($lines[$i]) !== '' && preg_match('/^\s{2,}/', $lines[$i])
                        && !preg_match('/^\s*([-*]|\d+\.)\s+/', $lines[$i])) {
                        $items[count($items) - 1] .= ' ' . trim($lines[$i]);
                        $i++;
                    }
                }
                $tag = $ordered ? 'ol' : 'ul';
                $html[] = "<{$tag}>" . implode('', array_map(
                    fn (string $it): string => '<li>' . self::inline($it, $ownHost) . '</li>',
                    $items
                )) . "</{$tag}>";
                continue;
            }

            $para[] = $line;
            $i++;
        }
        $flush();

        return implode("\n", $html);
    }

    public static function inline(string $text, string $ownHost = ''): string
    {
        $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        $text = preg_replace('/`([^`]+)`/', '<code>$1</code>', $text);
        $text = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $text);
        $text = preg_replace('/(?<![*\w])\*(?!\s)(.+?)(?<!\s)\*(?![*\w])/', '<em>$1</em>', $text);

        return preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/', function (array $m) use ($ownHost): string {
            $href = html_entity_decode($m[2], ENT_QUOTES, 'UTF-8');
            if (!preg_match('#^(https?://|/|\#|mailto:)#i', $href)) {
                return $m[1];
            }
            $external = false;
            if (preg_match('#^https?://([^/]+)(/.*)?$#i', $href, $hm)) {
                $host = strtolower($hm[1]);
                $bare = preg_replace('/^www\./', '', $host);
                if ($ownHost !== '' && $bare === preg_replace('/^www\./', '', strtolower($ownHost))) {
                    $href = $hm[2] ?? '/';
                } else {
                    $external = true;
                }
            }
            $attrs = $external ? ' target="_blank" rel="noopener"' : '';
            return '<a href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '"' . $attrs . '>' . $m[1] . '</a>';
        }, $text);
    }

    public static function slugify(string $text): string
    {
        $text = strtolower(html_entity_decode($text, ENT_QUOTES, 'UTF-8'));
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        return trim((string) $text, '-');
    }

    /** @return array<int, string> */
    private static function cells(string $row): array
    {
        return array_map('trim', explode('|', trim($row, " |")));
    }

    public static function wordCount(string $md): int
    {
        return str_word_count(strip_tags(self::toHtml($md)));
    }
}
