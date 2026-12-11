<?php
use App\Core\View;
/** @var int $year */
/** @var array $rows */

$byMonth = [];
foreach ($rows as $row) {
    $m = (int) date('n', strtotime($row['date']));
    $byMonth[$m][] = $row;
}
$lkr = static fn ($v): string => 'LKR ' . number_format((float) $v, 2);
$summary = null;
if ($rows) {
    $first = $rows[0];
    $last = $rows[count($rows) - 1];
    $high = $rows[0];
    $low = $rows[0];
    foreach ($rows as $r) {
        if ((float) $r['price_22k_gram'] > (float) $high['price_22k_gram']) {
            $high = $r;
        }
        if ((float) $r['price_22k_gram'] < (float) $low['price_22k_gram']) {
            $low = $r;
        }
    }
    $change = ((float) $last['price_22k_gram'] - (float) $first['price_22k_gram']) / max(0.01, (float) $first['price_22k_gram']) * 100;
    $summary = compact('first', 'last', 'high', 'low', 'change');
}
$fmt = static fn (string $d): string => date('j F Y', strtotime($d));
?>
<section class="wrap">
    <p class="breadcrumb"><a href="/">Home</a> &rsaquo; <a href="/gold-price-history">Price History</a> &rsaquo; <?= $year ?></p>
    <h1>Gold Price History <?= $year ?> - Sri Lanka</h1>

    <?php if ($summary): ?>
    <p class="lede">
        In <?= $year ?> (records from <?= $fmt($summary['first']['date']) ?> to <?= $fmt($summary['last']['date']) ?>),
        the 22K gold price in Sri Lanka <?= $summary['change'] >= 0 ? 'rose' : 'fell' ?> by
        <strong><?= number_format(abs($summary['change']), 2) ?>%</strong>, from <?= $lkr($summary['first']['price_22k_gram']) ?>
        to <?= $lkr($summary['last']['price_22k_gram']) ?> per gram. The highest recorded 22K price was
        <?= $lkr($summary['high']['price_22k_gram']) ?> per gram on <?= $fmt($summary['high']['date']) ?>, and the lowest was
        <?= $lkr($summary['low']['price_22k_gram']) ?> on <?= $fmt($summary['low']['date']) ?>.
    </p>

    <table class="price-table">
        <thead><tr><th></th><th>22K per gram</th><th>24K per gram</th><th>Date</th></tr></thead>
        <tbody>
            <tr><td>First record</td><td><?= $lkr($summary['first']['price_22k_gram']) ?></td><td><?= $lkr($summary['first']['price_24k_gram']) ?></td><td><?= $fmt($summary['first']['date']) ?></td></tr>
            <tr><td>Latest record</td><td><?= $lkr($summary['last']['price_22k_gram']) ?></td><td><?= $lkr($summary['last']['price_24k_gram']) ?></td><td><?= $fmt($summary['last']['date']) ?></td></tr>
            <tr><td>Highest (22K)</td><td><?= $lkr($summary['high']['price_22k_gram']) ?></td><td><?= $lkr($summary['high']['price_24k_gram']) ?></td><td><?= $fmt($summary['high']['date']) ?></td></tr>
            <tr><td>Lowest (22K)</td><td><?= $lkr($summary['low']['price_22k_gram']) ?></td><td><?= $lkr($summary['low']['price_24k_gram']) ?></td><td><?= $fmt($summary['low']['date']) ?></td></tr>
        </tbody>
    </table>
    <?php endif; ?>

    <h2>Gold price in Sri Lanka by month, <?= $year ?></h2>
    <table class="price-table">
        <thead><tr><th>Month</th><th>Days recorded</th><th>Avg 22K / g</th><th>Avg 24K / g</th></tr></thead>
        <tbody>
        <?php for ($m = 1; $m <= 12; $m++): ?>
            <?php $monthRows = $byMonth[$m] ?? []; ?>
            <?php if (empty($monthRows)) continue; ?>
            <tr>
                <td><a href="/gold-price-history/<?= $year ?>/<?= sprintf('%02d', $m) ?>"><?= date('F', mktime(0, 0, 0, $m, 1)) ?> <?= $year ?></a></td>
                <td><?= count($monthRows) ?></td>
                <td><?= $lkr(array_sum(array_column($monthRows, 'price_22k_gram')) / count($monthRows)) ?></td>
                <td><?= $lkr(array_sum(array_column($monthRows, 'price_24k_gram')) / count($monthRows)) ?></td>
            </tr>
        <?php endfor; ?>
        </tbody>
    </table>

    <p>
        Prices are daily closing values of the verified market rate - international gold spot price converted at the
        USD/LKR exchange rate - not jeweller retail prices. Read <a href="/blog/how-to-read-gold-price-chart-sri-lanka">how to
        read a gold price chart</a> and <a href="/blog/why-gold-prices-increase-in-sri-lanka">why gold prices rise in Sri Lanka</a>,
        or check <a href="/">today's gold price in Sri Lanka</a>.
    </p>
    <p><a href="/gold-price-history">&larr; All years</a></p>
</section>
