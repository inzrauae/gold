<?php

namespace App\Services;

/**
 * Static editorial copy shared across pages (method explanation, FAQ). Kept in
 * one place so every page quoting "how prices are produced" stays in sync.
 */
class Content
{
    public static function methodSteps(): array
    {
        return [
            'Fetch the international gold spot price (US$ per troy ounce) from a primary source, and an independent secondary source when configured.',
            'Fetch the USD/LKR exchange rate the same way: primary plus an independent secondary source.',
            'Validate every reading: correct format, correct currency, a positive number, within a sane range, and fresh enough.',
            'Cross-check the primary and secondary reading for each figure - they must agree within a small tolerance. The primary reading is used for the calculation; readings are never averaged.',
            'Compare the result with the last verified price. An abnormally large jump is held for a human to confirm rather than published automatically.',
            'Calculate: spot price x USD/LKR rate, divided by 31.1034768 (grams per troy ounce), multiplied by karat/24. Rounding happens once, at the end.',
            'Store the new price only if it changed, roll it into the daily history, refresh the RSS feed, and clear cached pages.',
        ];
    }

    public static function faq(): array
    {
        return [
            [
                'q' => 'Where do these prices come from?',
                'a' => 'From live international gold market data and the USD/LKR exchange rate, converted with a fixed, published formula. See /data-sources for the exact providers in use right now.',
            ],
            [
                'q' => 'Are these official retail prices?',
                'a' => 'No. They are verified, indicative market-rate conversions, not a jeweller\'s selling price. Retail prices include making charges, taxes and margins that vary by seller.',
            ],
            [
                'q' => 'Why is this gold price lower than the gold price in the news?',
                'a' => 'This site shows the real market value of the gold itself: the international gold price converted at the USD/LKR exchange rate, with nothing added. The daily gold price reported in Sri Lankan news is the Colombo jewellers\' trade rate (Sea Street, published by the jewellers\' association), which adds import duty and taxes, dealer and refining costs and the local market premium, so it is higher. Both are genuine figures that measure different things; the homepage shows the two side by side with the difference.',
            ],
            [
                'q' => 'Why does the price sometimes not update for a while?',
                'a' => 'If a source is unavailable, disagrees with its counterpart, or looks like an abnormal jump, nothing is published until it can be verified. The last verified price stays live with its timestamp.',
            ],
            [
                'q' => 'What is a "pawn"?',
                'a' => 'A common Sri Lankan unit equal to 8 grams, used heavily in the pawning (jewellery-backed lending) market. It is also commonly called a "pound" (paun) or "sovereign" - all three names refer to the same 8-gram weight and the same price shown on our per-8-gram page.',
            ],
            [
                'q' => 'Why does gold price change so often in Sri Lanka?',
                'a' => 'Two moving parts drive it: the international gold spot price (set globally, in US dollars) and the USD/LKR exchange rate. Local factors also shape demand - and therefore what jewellers charge over this base rate - including import duty on gold, seasonal buying around the Sinhala and Tamil New Year (Avurudu) and the wedding season, and general currency conditions. Our figure tracks only the first two, verified, internationally sourced inputs.',
            ],
            [
                'q' => 'Is the gold price in Sri Lanka going up or down today?',
                'a' => 'Check the "as of" line at the top of the homepage for today\'s live direction and percentage change versus the previous verified price. Gold price moves with the international spot price and the USD/LKR exchange rate, so it can change several times a day.',
            ],
            [
                'q' => 'Does the gold price differ in Colombo versus the rest of Sri Lanka?',
                'a' => 'No. This is a national market-rate conversion based on the international gold spot price and the USD/LKR exchange rate, not a city-specific quote, so the same verified price applies in Colombo and everywhere else in Sri Lanka. Retail jewellers may still vary their selling price by making charges and location.',
            ],
            [
                'q' => 'What about gold biscuits, bars or sovereigns?',
                'a' => 'A gold biscuit or bar is simply gold sold at a specific weight (commonly 1 gram to 100 grams), and a sovereign is another name for the 8-gram unit also called a pawn or pound. Use the calculator on the homepage to price any weight at today\'s verified rate.',
            ],
            [
                'q' => 'Is there a free API?',
                'a' => 'Yes - see /gold-price-api for the JSON endpoints, and /gold-price-widget for an embeddable price widget.',
            ],
        ];
    }

    /**
     * Editorial copy unique to each karat page, so the four pages are genuinely different
     * documents (use cases, hallmark, buying/pawning notes, FAQ), not the same template
     * with a number swapped.
     *
     * @return array{name: string, purity: string, hallmark: string, intro: string, uses: array<int, string>, notes: array<int, string>, faq: array<int, array{q: string, a: string}>, guides: array<int, string>}
     */
    public static function karatInfo(int $k): array
    {
        $info = [
            24 => [
                'name' => '24 carat (pure gold)',
                'purity' => '99.9%',
                'hallmark' => '999',
                'intro' => '24K gold is pure gold - about 99.9% gold with almost no other metal. It has the highest value per gram and a deep, rich yellow colour, but it is soft, so in Sri Lanka it is mostly bought as gold bars, biscuits and coins rather than jewellery.',
                'uses' => [
                    'Gold bars, biscuits and coins bought as savings or investment',
                    'A reference price: every other karat is calculated as a fraction of the 24K rate',
                    'Very occasionally, simple ceremonial or religious items',
                ],
                'notes' => [
                    'Because 24K bars and coins carry little design work, the price you pay is usually close to the market value below plus a dealer premium - compare that premium between sellers.',
                    'Check for the refiner\'s name, weight, purity (999 or 999.9) and serial number on any bar, and keep the certificate - it makes resale and pawning easier.',
                    'The 24K price moves with both the international gold price and the USD/LKR exchange rate, so a weaker rupee raises it even on a day the world gold price is flat.',
                ],
                'faq' => [
                    ['q' => 'What is the 24K gold price in Sri Lanka today?', 'a' => ''],
                    ['q' => 'Why is 24K gold not used for most jewellery?', 'a' => 'Pure gold is soft and scratches or bends easily, so everyday jewellery in Sri Lanka is usually made in 22K or 18K, which are alloyed with other metals for strength.'],
                    ['q' => 'Is the gold biscuit price the same as the 24K price?', 'a' => 'A gold biscuit or bar is usually 24K, so its metal value is its weight multiplied by the 24K price per gram. Sellers add a premium on top for minting, transport and margin.'],
                ],
                'guides' => ['gold-biscuits-bars-coins-sri-lanka-investment', '22k-vs-24k-vs-18k-gold-sri-lanka', 'how-gold-price-in-sri-lanka-is-calculated'],
            ],
            22 => [
                'name' => '22 carat',
                'purity' => '91.67%',
                'hallmark' => '916',
                'intro' => '22K gold is 22 parts gold out of 24 - about 91.7% pure. It is the standard karat for Sri Lankan jewellery, including wedding sets, thali chains, bangles and necklaces, and it is the karat banks and pawn centres value most often, which makes the 22K price the most-watched gold figure in the country.',
                'uses' => [
                    'Wedding jewellery, thali chains, necklaces and bangles',
                    'Gold that may later be pawned - 22K is the karat lenders are most familiar with',
                    'Gifts counted in pounds (8 grams), such as for a newborn or a bride',
                ],
                'notes' => [
                    'Look for the "916" hallmark - it means 22K (91.6% gold).',
                    'A jeweller\'s price adds making charges (wastage), any stone value, taxes and margin to the gold value shown here. Ask for the net gold weight and making charge as separate lines on the bill.',
                    'Pawn advances are a portion of the 22K value per 8 grams, after stones and fillings are deducted from the weight.',
                ],
                'faq' => [
                    ['q' => 'What is the 22K gold price in Sri Lanka today?', 'a' => ''],
                    ['q' => 'What is the 22K gold price for 8 grams (one pound) today?', 'a' => ''],
                    ['q' => 'What does the 916 mark on gold mean?', 'a' => '916 means the item is 91.6% gold, which is 22 carat. It is the most common hallmark on Sri Lankan jewellery.'],
                ],
                'guides' => ['22k-vs-24k-vs-18k-gold-sri-lanka', 'gold-pound-price-sri-lanka-8-gram-guide', 'gold-pawning-sri-lanka-guide'],
            ],
            21 => [
                'name' => '21 carat',
                'purity' => '87.5%',
                'hallmark' => '875',
                'intro' => '21K gold is 21 parts gold out of 24 - 87.5% pure. It is less common in Sri Lankan shops but is the everyday jewellery standard in many Gulf countries, so a lot of 21K gold reaches Sri Lanka through workers and families returning from the Middle East.',
                'uses' => [
                    'Jewellery bought in the Gulf and brought home to Sri Lanka',
                    'Pieces that need to be slightly harder than 22K while staying a rich yellow',
                ],
                'notes' => [
                    'When you sell or pawn 21K gold, make sure it is valued at the 21K rate, not rounded into the 22K rate or down to 18K.',
                    'Look for an "875" hallmark. Jewellery bought abroad may carry the hallmark of the country where it was made.',
                    'Gold brought into Sri Lanka from abroad is subject to customs rules - check the current allowance before travelling.',
                ],
                'faq' => [
                    ['q' => 'What is the 21K gold price in Sri Lanka today?', 'a' => ''],
                    ['q' => 'Is 21K gold accepted for pawning in Sri Lanka?', 'a' => 'Many lenders accept it, valued at the 21K rate after testing. Policies differ, so ask the lender before you go.'],
                ],
                'guides' => ['22k-vs-24k-vs-18k-gold-sri-lanka', 'gold-pawning-sri-lanka-guide', 'live-gold-price-vs-jeweller-price-sri-lanka'],
            ],
            18 => [
                'name' => '18 carat',
                'purity' => '75%',
                'hallmark' => '750',
                'intro' => '18K gold is 18 parts gold out of 24 - 75% pure. The extra alloy makes it much harder and more scratch-resistant than 22K, so it is the usual choice for engagement rings and for jewellery set with diamonds or Sri Lankan sapphires, and it is the karat used for white and rose gold.',
                'uses' => [
                    'Engagement and wedding rings worn every day',
                    'Diamond, sapphire and other gem-set jewellery - the harder metal holds stones securely',
                    'White gold and rose gold designs',
                ],
                'notes' => [
                    'Look for the "750" hallmark - it means 18K (75% gold).',
                    'Making charges on designer 18K pieces are often higher than on plain 22K chains, so compare the gold value here with the total price.',
                    'Because it holds less gold per gram, 18K is worth less when sold or pawned than the same weight of 22K, and some lenders value it more cautiously.',
                ],
                'faq' => [
                    ['q' => 'What is the 18K gold price in Sri Lanka today?', 'a' => ''],
                    ['q' => 'Is 18K gold real gold?', 'a' => 'Yes. 18K gold is 75% pure gold; the remaining 25% is other metals that make it harder and can change its colour to white or rose.'],
                ],
                'guides' => ['22k-vs-24k-vs-18k-gold-sri-lanka', '1-gram-gold-price-sri-lanka', 'live-gold-price-vs-jeweller-price-sri-lanka'],
            ],
        ];

        return $info[$k];
    }

    /**
     * Change in the given karat's per-gram price between a daily_history row and the latest price.
     *
     * @return array{percent: float, diff: float, from: float, date: string}|null
     */
    public static function changeSince(?array $latest, ?array $baseline, int $karat): ?array
    {
        if (!$latest || !$baseline) {
            return null;
        }
        $now = (float) ($latest["price_{$karat}k_gram"] ?? 0);
        $then = (float) ($baseline["price_{$karat}k_gram"] ?? 0);
        if ($now <= 0 || $then <= 0) {
            return null;
        }
        return [
            'percent' => round(($now - $then) / $then * 100, 2),
            'diff' => round($now - $then, 2),
            'from' => $then,
            'date' => (string) $baseline['date'],
        ];
    }

    /**
     * A single, self-contained, quotable sentence comparing the latest verified price
     * to the previous day's close - drives the "gold price increase/decrease" content
     * and doubles as an AI-Overview-friendly direct answer.
     *
     * @return array{direction: string, percent: float, diff: float, sentence: string}|null
     */
    public static function trendSentence(?array $latest, ?array $previous, int $karat = 22): ?array
    {
        if (!$latest || !$previous) {
            return null;
        }

        $todayVal = (float) ($latest["price_{$karat}k_gram"] ?? 0);
        $prevVal = (float) ($previous["price_{$karat}k_gram"] ?? 0);
        if ($todayVal <= 0 || $prevVal <= 0) {
            return null;
        }

        $diff = $todayVal - $prevVal;
        $percent = ($diff / $prevVal) * 100;
        $direction = abs($percent) < 0.005 ? 'unchanged' : ($diff > 0 ? 'up' : 'down');
        $verb = $direction === 'up' ? 'increased' : ($direction === 'down' ? 'decreased' : 'stayed flat');

        $sentence = $direction === 'unchanged'
            ? sprintf(
                'Gold price in Sri Lanka today is unchanged for %dK gold per gram, holding at LKR %s compared to the previous verified update.',
                $karat,
                number_format($todayVal, 2)
            )
            : sprintf(
                'Gold price in Sri Lanka today has %s by %s%% (LKR %s) for %dK gold per gram, from LKR %s to LKR %s, compared to the previous verified update.',
                $verb,
                number_format(abs($percent), 2),
                number_format(abs($diff), 2),
                $karat,
                number_format($prevVal, 2),
                number_format($todayVal, 2)
            );

        return [
            'direction' => $direction,
            'percent' => round($percent, 2),
            'diff' => round($diff, 2),
            'sentence' => $sentence,
        ];
    }
}
