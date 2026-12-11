<?php

use App\Core\View;

/** @var string $unit */
/** @var array|null $latest */
/** @var string $date */
/** @var array<int, array{q: string, a: string}> $faq */
/** @var array<int, array<string, mixed>> $guides */
$suffix = $unit === 'gram' ? '_gram' : '_8g';
$label = $unit === 'gram' ? 'per gram' : 'per 8 grams (pawn/pound)';
$isPawn = $unit !== 'gram';
$lkr = static fn ($v): string => 'LKR ' . number_format((float) $v, 2);
?>
<section class="wrap">
    <p class="breadcrumb"><a href="/">Home</a> &rsaquo; <?= $isPawn ? 'Per 8g (Pawn/Pound)' : 'Per Gram' ?></p>
    <h1><?= $isPawn ? 'Gold Pawn / Pound Price in Sri Lanka Today (8g)' : 'Gold Price Per Gram in Sri Lanka Today' ?> - <?= View::e($date) ?></h1>
    <?php if ($isPawn): ?>
    <p class="lede">
        <?php if ($latest): ?>
        The gold pound (8 gram) price in Sri Lanka today, <?= View::e($date) ?>, is
        <strong><?= $lkr($latest['price_22k_8g']) ?> for 22K</strong> and <?= $lkr($latest['price_24k_8g']) ?> for 24K.
        <?php endif; ?>
        "Pawn", "pound" (paun) and "sovereign" all refer to the same 8-gram gold unit widely used in
        Sri Lanka's jewellery and pawning market. The verified price below is the same for every name.
    </p>
    <?php else: ?>
    <p class="lede">
        <?php if ($latest): ?>
        The 1 gram gold price in Sri Lanka today, <?= View::e($date) ?>, is
        <strong><?= $lkr($latest['price_24k_gram']) ?> for 24K</strong> and <?= $lkr($latest['price_22k_gram']) ?> for 22K
        - live, verified gold prices per gram for every purity sold locally.
        <?php else: ?>
        Live gold price per gram in Sri Lanka today, <?= View::e($date) ?>, for every purity sold locally.
        <?php endif; ?>
    </p>
    <?php endif; ?>
    <table class="price-table">
        <thead><tr><th>Purity</th><th>Price <?= $label ?></th></tr></thead>
        <tbody>
        <?php foreach ([24, 22, 21, 18] as $k): ?>
            <tr>
                <td><a href="/gold-price-<?= $k ?>k-sri-lanka"><?= $k ?>K (<?= $k ?> carat)</a></td>
                <td><?= $latest ? $lkr($latest["price_{$k}k{$suffix}"]) : '-' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php if ($latest): ?>
    <p class="as-of">As of <?= date('j M Y, g:i A', strtotime($latest['created_at'])) ?> · Updated daily</p>

    <?php if ($isPawn): ?>
    <h2>Gold price by number of pounds</h2>
    <table class="price-table">
        <thead><tr><th>Pounds (grams)</th><th>22K value</th><th>24K value</th></tr></thead>
        <tbody>
        <?php foreach ([0.25, 0.5, 1, 2, 3, 5, 10] as $p): ?>
            <tr>
                <td><?= rtrim(rtrim(number_format($p, 2), '0'), '.') ?> pound<?= $p == 1 ? '' : 's' ?> (<?= rtrim(rtrim(number_format($p * 8, 1), '0'), '.') ?> g)</td>
                <td><?= $lkr($latest['price_22k_8g'] * $p) ?></td>
                <td><?= $lkr($latest['price_24k_8g'] * $p) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <h2>Gold price for common weights</h2>
    <table class="price-table">
        <thead><tr><th>Weight</th><th>22K value</th><th>24K value</th></tr></thead>
        <tbody>
        <?php foreach ([1, 2, 5, 10, 20, 50, 100] as $g): ?>
            <tr>
                <td><?= $g ?> gram<?= $g === 1 ? '' : 's' ?></td>
                <td><?= $lkr($latest['price_22k_gram'] * $g) ?></td>
                <td><?= $lkr($latest['price_24k_gram'] * $g) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
    <p>Market value of the gold only, before making charges, stones and taxes. For any other weight use the <a href="/#calculator">gold price calculator</a>.</p>
    <?php endif; ?>

    <?php if ($isPawn): ?>
    <h2>What is a gold pound (paun) in Sri Lanka?</h2>
    <p>
        In Sri Lanka one gold pound is <strong>8 grams</strong>. The name comes from the British gold sovereign, a 22K coin
        of about 7.99 grams that circulated in Ceylon; the weight was rounded to 8 grams and the name stuck. Jewellery,
        family gifts and pawn loans are still counted in pounds, and unless someone says otherwise they usually mean
        <a href="/gold-price-22k-sri-lanka">22K gold</a>. The pound price is simply the per-gram price multiplied by 8.
    </p>
    <h2>How the pound price is used when pawning</h2>
    <ol>
        <li>The lender tests the gold's purity and weighs it.</li>
        <li>Stones, lac (lakada) fillings and non-gold parts are deducted to get the net gold weight.</li>
        <li>The net weight is valued in pounds at the market rate for that karat - the figure on this page.</li>
        <li>You receive an advance that is a portion of that value; interest and terms vary by lender.</li>
    </ol>
    <p>Knowing today's value per pound lets you judge whether an advance offer is reasonable. Read the full <a href="/blog/gold-pawning-sri-lanka-guide">guide to gold pawning in Sri Lanka</a>.</p>
    <?php else: ?>
    <h2>Why the per-gram price matters</h2>
    <p>
        The gram is gold's basic unit: the <a href="/gold-price-per-8-grams-sri-lanka">pound price</a> is the gram price
        &times; 8, the troy-ounce price is the gram price &times; 31.1035, and the value of any jewellery item is its net
        gold weight &times; the gram price for its karat. Knowing the gram rate lets you check a jeweller's quote in seconds:
        the difference between the gold value and the shop price is the making charge, taxes and margin.
    </p>
    <h2>How the per-gram price is calculated</h2>
    <p>
        24K price per gram = international gold spot price (US$ per troy ounce) &times; USD/LKR exchange rate &divide;
        31.1034768. Every other karat is a fraction of that: 22K = 22/24, 21K = 21/24 and 18K = 18/24 of the 24K price.
        Each step, with today's actual inputs, is shown on the <a href="/gold-price-today-sri-lanka">calculation breakdown</a>.
    </p>
    <?php endif; ?>
</section>

<?php if ($faq): ?>
<section class="wrap faq">
    <h2>Frequently Asked Questions</h2>
    <?php foreach ($faq as $item): ?>
    <details>
        <summary><?= View::e($item['q']) ?></summary>
        <p><?= View::e($item['a']) ?></p>
    </details>
    <?php endforeach; ?>
</section>
<?php endif; ?>

<section class="wrap">
    <?php if ($guides): ?>
    <h2>Guides</h2>
    <ul>
        <?php foreach ($guides as $g): ?>
        <li><a href="/blog/<?= View::e($g['slug']) ?>"><?= View::e($g['title']) ?></a></li>
        <?php endforeach; ?>
    </ul>
    <?php endif; ?>
    <p>
        <a href="/">&larr; All purities and calculator</a> ·
        <a href="<?= $isPawn ? '/gold-price-per-gram-sri-lanka' : '/gold-price-per-8-grams-sri-lanka' ?>">
            <?= $isPawn ? 'Per-gram table' : 'Per-8g (pawn/pound) table' ?>
        </a> ·
        <a href="/gold-price-history">Price history &amp; chart</a>
    </p>
</section>
