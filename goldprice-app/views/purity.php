<?php

use App\Core\View;

/** @var int $karat */
/** @var array|null $latest */
/** @var string $date */
/** @var array $info */
/** @var array<string, array{percent: float, diff: float, from: float, date: string}> $changes */
/** @var array<int, array<string, mixed>> $guides */
$col = static fn (string $unit, int $k): string => "price_{$k}k_{$unit}";
$lkr = static fn ($v): string => 'LKR ' . number_format((float) $v, 2);
?>
<section class="wrap">
    <p class="breadcrumb"><a href="/">Home</a> &rsaquo; <?= $karat ?>K Gold Price</p>
    <h1><?= $karat ?>K Gold Price Today in Sri Lanka - <?= View::e($date) ?></h1>
    <?php if ($latest): ?>
    <p class="lede">
        The <?= $karat ?>K (<?= View::e($info['name']) ?>) gold price in Sri Lanka today, <?= View::e($date) ?>, is
        <strong><?= $lkr($latest[$col('gram', $karat)]) ?> per gram</strong>
        (<?= $lkr($latest[$col('8g', $karat)]) ?> per 8g pawn/pound), live as of
        <?= date('j M Y, g:i A', strtotime($latest['created_at'])) ?>. This is a verified, indicative
        market-rate conversion for Colombo and all of Sri Lanka - updated daily.
    </p>
    <div class="price-grid single">
        <div class="price-card">
            <div class="karat"><?= $karat ?>K</div>
            <div class="lkr"><?= $lkr($latest[$col('gram', $karat)]) ?></div>
            <div class="unit">per gram</div>
        </div>
    </div>
    <table class="price-table">
        <tr><td>Per gram</td><td><?= $lkr($latest[$col('gram', $karat)]) ?></td></tr>
        <tr><td>Per 8 grams (pawn / pound)</td><td><?= $lkr($latest[$col('8g', $karat)]) ?></td></tr>
        <tr><td>Per troy ounce (31.1035 g)</td><td><?= $lkr($latest[$col('oz', $karat)]) ?></td></tr>
    </table>
    <p class="as-of">As of <?= date('j M Y, g:i A', strtotime($latest['created_at'])) ?> · Updated daily</p>

    <?php if ($changes): ?>
    <h2>Is the <?= $karat ?>K gold price going up or down?</h2>
    <ul>
        <?php foreach ($changes as $label => $c): ?>
        <li>
            Over the last <?= View::e($label) ?>, the <?= $karat ?>K price per gram has
            <?= $c['diff'] > 0 ? 'risen' : ($c['diff'] < 0 ? 'fallen' : 'stayed flat') ?>
            <?php if ($c['diff'] != 0): ?>by <strong><?= number_format(abs($c['percent']), 2) ?>%</strong> (<?= $lkr(abs($c['diff'])) ?>)<?php endif; ?>,
            from <?= $lkr($c['from']) ?> on <?= date('j F Y', strtotime($c['date'])) ?>.
        </li>
        <?php endforeach; ?>
    </ul>
    <p>See the full daily record in the <a href="/gold-price-history">gold price history and chart</a>.</p>
    <?php endif; ?>

    <h2><?= $karat ?>K gold price by weight</h2>
    <p>The market value of common <?= $karat ?>K weights at today's rate, before any making charges:</p>
    <table class="price-table">
        <thead><tr><th>Weight</th><th><?= $karat ?>K value</th></tr></thead>
        <tbody>
        <?php foreach ([[1, '1 gram'], [2, '2 grams (quarter pound)'], [4, '4 grams (half pound)'], [8, '8 grams (1 pound)'], [10, '10 grams'], [16, '16 grams (2 pounds)'], [40, '40 grams (5 pounds)']] as [$g, $label]): ?>
            <tr><td><?= View::e($label) ?></td><td><?= $lkr((float) $latest[$col('gram', $karat)] * $g) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <p>For any other weight, use the <a href="/#calculator">gold price calculator</a>.</p>
    <?php else: ?>
    <p>No verified price has been published yet.</p>
    <?php endif; ?>

    <h2>What is <?= $karat ?>K gold?</h2>
    <p><?= View::e($info['intro']) ?></p>
    <ul>
        <li><strong>Gold content:</strong> <?= View::e($info['purity']) ?> (<?= $karat ?> parts out of 24)</li>
        <li><strong>Hallmark:</strong> usually stamped "<?= View::e($info['hallmark']) ?>"</li>
        <li><strong>Price formula:</strong> 24K price per gram &times; <?= $karat ?>/24</li>
    </ul>

    <h2>What <?= $karat ?>K gold is used for in Sri Lanka</h2>
    <ul>
        <?php foreach ($info['uses'] as $use): ?>
        <li><?= View::e($use) ?></li>
        <?php endforeach; ?>
    </ul>

    <h2>Before you buy, sell or pawn <?= $karat ?>K gold</h2>
    <ul>
        <?php foreach ($info['notes'] as $note): ?>
        <li><?= View::e($note) ?></li>
        <?php endforeach; ?>
    </ul>

    <?php if ($latest): ?>
    <h2>Compare with other karats</h2>
    <table class="price-table">
        <thead><tr><th>Karat</th><th>Per gram</th><th>Per 8g (pound)</th></tr></thead>
        <tbody>
        <?php foreach ([24, 22, 21, 18] as $k): ?>
            <tr<?= $k === $karat ? ' aria-current="true"' : '' ?>>
                <td><?= $k === $karat ? "<strong>{$k}K</strong>" : "<a href=\"/gold-price-{$k}k-sri-lanka\">{$k}K gold price</a>" ?></td>
                <td><?= $lkr($latest[$col('gram', $k)]) ?></td>
                <td><?= $lkr($latest[$col('8g', $k)]) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>

    <p>
        This is the market value of the gold only. A jeweller's price adds making charges, any stones, taxes and
        margin - see <a href="/blog/live-gold-price-vs-jeweller-price-sri-lanka">why the jeweller's price is higher</a>.
        How the figure is calculated and verified is shown on the
        <a href="/gold-price-today-sri-lanka">step-by-step breakdown</a>.
    </p>
</section>

<?php if ($info['faq']): ?>
<section class="wrap faq">
    <h2><?= $karat ?>K Gold Price - Frequently Asked Questions</h2>
    <?php foreach ($info['faq'] as $item): ?>
    <details>
        <summary><?= View::e($item['q']) ?></summary>
        <p><?= View::e($item['a']) ?></p>
    </details>
    <?php endforeach; ?>
</section>
<?php endif; ?>

<?php if ($guides): ?>
<section class="wrap">
    <h2>Guides</h2>
    <ul>
        <?php foreach ($guides as $g): ?>
        <li><a href="/blog/<?= View::e($g['slug']) ?>"><?= View::e($g['title']) ?></a></li>
        <?php endforeach; ?>
    </ul>
    <p>
        <a href="/">&larr; All purities and calculator</a> ·
        <a href="/gold-price-per-gram-sri-lanka">Per-gram table</a> ·
        <a href="/gold-price-per-8-grams-sri-lanka">Per-8g (pawn/pound) table</a> ·
        <a href="/gold-price-history">Price history &amp; chart</a>
    </p>
</section>
<?php endif; ?>
