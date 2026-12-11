<?php

namespace App\Services;

/**
 * The Colombo jewellers' trade rate (the per-pound / sovereign rate published daily by the jewellers'
 * association and quoted in the news), entered by an admin from a cited public source, so the homepage
 * can show it beside the verified market value and explain the gap.
 *
 * This is deliberately separate from the site's own price: the market value is always calculated
 * automatically and never typed in; this is a *reported third-party figure*, shown with its source and
 * date, and hidden once it is more than MAX_AGE_DAYS old so a stale comparison is never displayed.
 * Stored as a small JSON file in storage/ (survives deploys, needs no migration).
 */
class TradeRate
{
    public const MAX_AGE_DAYS = 3;

    private static function file(): string
    {
        return APP_DIR . '/storage/trade-rate.json';
    }

    /** @return array{rate_22k_8g: float, rate_24k_8g: float, date: string, source: string, source_url: string, entered_at: string}|null */
    public static function get(): ?array
    {
        $raw = @file_get_contents(self::file());
        $data = $raw ? json_decode($raw, true) : null;
        if (!is_array($data) || empty($data['date']) || empty($data['rate_22k_8g'])) {
            return null;
        }
        return [
            'rate_22k_8g' => (float) $data['rate_22k_8g'],
            'rate_24k_8g' => (float) ($data['rate_24k_8g'] ?? 0),
            'date' => (string) $data['date'],
            'source' => (string) ($data['source'] ?? ''),
            'source_url' => (string) ($data['source_url'] ?? ''),
            'entered_at' => (string) ($data['entered_at'] ?? ''),
        ];
    }

    /** The stored rate, only if it is recent enough to compare against today's market value. */
    public static function fresh(): ?array
    {
        $rate = self::get();
        if (!$rate) {
            return null;
        }
        $age = (time() - (int) strtotime($rate['date'])) / 86400;
        return $age <= self::MAX_AGE_DAYS + 1 ? $rate : null;
    }

    /**
     * Validate and save. Returns an error message, or null on success.
     * Rejects figures more than 25% away from the current market value - catches typos like a
     * per-gram figure entered as per-pound, without second-guessing a genuine market premium.
     */
    public static function save(array $input, ?array $latest): ?string
    {
        $num = static fn ($v): float => (float) str_replace([',', ' ', 'Rs.', 'Rs', 'LKR'], '', (string) $v);
        $r22 = $num($input['rate_22k_8g'] ?? '');
        $r24 = $num($input['rate_24k_8g'] ?? '');
        $date = trim((string) ($input['date'] ?? ''));
        $source = trim((string) ($input['source'] ?? ''));
        $url = trim((string) ($input['source_url'] ?? ''));

        if ($r22 <= 0) {
            return 'Enter the 22K rate per pound (8 g).';
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || strtotime($date) === false || strtotime($date) > time() + 86400) {
            return 'Enter the date the rate applies to (YYYY-MM-DD, not in the future).';
        }
        if ($source === '' || mb_strlen($source) > 120) {
            return 'Enter where the rate comes from (e.g. "Ada Derana, citing the All Island Jewellery Merchants Association").';
        }
        if ($url !== '' && !preg_match('#^https://[^\s"<>]+$#', $url)) {
            return 'The source link must be a full https:// URL.';
        }
        if ($latest) {
            foreach ([[$r22, 'price_22k_8g', '22K'], [$r24, 'price_24k_8g', '24K']] as [$rate, $col, $label]) {
                if ($rate <= 0) {
                    continue;
                }
                $market = (float) $latest[$col];
                if ($market > 0 && abs($rate - $market) / $market > 0.25) {
                    return "The {$label} figure is more than 25% away from the market value per pound (LKR "
                        . number_format($market, 0) . ') - check it is a per-pound (8 g) rate, not per gram.';
                }
            }
        }

        $ok = @file_put_contents(self::file(), json_encode([
            'rate_22k_8g' => round($r22, 2),
            'rate_24k_8g' => round($r24, 2),
            'date' => $date,
            'source' => $source,
            'source_url' => $url,
            'entered_at' => date('c'),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), LOCK_EX);

        return $ok === false ? 'Could not write storage/trade-rate.json - check folder permissions.' : null;
    }

    /**
     * Gap between the reported trade rate and the market value, per karat.
     *
     * @return array<string, array{market: float, trade: float, diff: float, percent: float}>
     */
    public static function compare(?array $rate, ?array $latest): array
    {
        if (!$rate || !$latest) {
            return [];
        }
        $out = [];
        foreach (['22K' => ['rate_22k_8g', 'price_22k_8g'], '24K' => ['rate_24k_8g', 'price_24k_8g']] as $label => [$rKey, $mKey]) {
            $trade = (float) $rate[$rKey];
            $market = (float) $latest[$mKey];
            if ($trade <= 0 || $market <= 0) {
                continue;
            }
            $out[$label] = [
                'market' => $market,
                'trade' => $trade,
                'diff' => $trade - $market,
                'percent' => ($trade - $market) / $market * 100,
            ];
        }
        return $out;
    }
}
