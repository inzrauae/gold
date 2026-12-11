<?php
use App\Core\Csrf;
use App\Core\View;
use App\Services\EnquiryService;
/** @var array $user */
/** @var array $enquiries */
/** @var array|null $latest */
/** @var array $logs */
/** @var array $pending */
/** @var array $sources */
/** @var array $recentLogLines */
?>
<section class="wrap admin-dashboard">
    <div class="admin-bar">
        <h1>Admin Dashboard</h1>
        <form method="post" action="/admin/logout"><?= Csrf::field() ?><button type="submit" class="link-button">Log out (<?= View::e($user['email']) ?>)</button></form>
    </div>

    <?php if (!empty($pending)): ?>
    <section class="alert alert-warn">
        <h2>Held Updates Awaiting Review</h2>
        <?php foreach ($pending as $p): ?>
            <?php $payload = json_decode($p['payload_json'], true) ?: []; ?>
            <div class="pending-item">
                <p><strong><?= View::e($p['reason']) ?></strong> at <?= View::e($p['created_at']) ?></p>
                <?php if (isset($payload['gold_move_percent'])): ?>
                <p>Gold move: <?= View::e((string) $payload['gold_move_percent']) ?>% · FX move: <?= View::e((string) ($payload['fx_move_percent'] ?? '-')) ?>%</p>
                <?php endif; ?>
                <form method="post" action="/admin/accept-change/<?= (int) $p['id'] ?>" onsubmit="return confirm('Publish this price despite the abnormal move?');">
                    <?= Csrf::field() ?>
                    <label><input type="checkbox" required> I confirm this large change is genuine</label>
                    <button type="submit">Accept large change</button>
                </form>
            </div>
        <?php endforeach; ?>
    </section>
    <?php endif; ?>

    <section>
        <h2>Current Price</h2>
        <?php if ($latest): ?>
        <table class="price-table">
            <tr><td>As of</td><td><?= View::e($latest['created_at']) ?></td></tr>
            <tr><td>Verification</td><td><?= View::e($latest['verification_mode']) ?></td></tr>
            <tr><td>22K / g</td><td>LKR <?= number_format((float) $latest['price_22k_gram'], 2) ?></td></tr>
            <tr><td>24K / g</td><td>LKR <?= number_format((float) $latest['price_24k_gram'], 2) ?></td></tr>
            <tr><td>Spot</td><td>US$<?= number_format((float) $latest['spot_usd_per_oz'], 2) ?>/oz</td></tr>
            <tr><td>USD/LKR</td><td><?= number_format((float) $latest['usd_lkr'], 2) ?></td></tr>
        </table>
        <?php else: ?>
        <p>No verified price published yet.</p>
        <?php endif; ?>

        <form method="post" action="/admin/update-now">
            <?= Csrf::field() ?>
            <button type="submit">Update now / Retry</button>
        </form>
    </section>

    <section id="trade-rate">
        <h2>Colombo Jewellers' Trade Rate (shown beside the market value)</h2>
        <p>Enter the per-pound (8 g) rates reported for today - e.g. from Ada Derana / Hiru News citing the
        All Island Jewellery Merchants Association. Shown on the homepage with its source and date, and hidden
        automatically when it is more than <?= \App\Services\TradeRate::MAX_AGE_DAYS ?> days old.
        Only enter figures you have actually seen published.</p>
        <?php $tradeStatus = $tradeStatus ?? ''; ?>
        <?php if ($tradeStatus === 'saved'): ?>
        <p class="badge badge-ok">Saved.</p>
        <?php elseif ($tradeStatus !== ''): ?>
        <p class="badge badge-warn"><?= View::e($tradeStatus) ?></p>
        <?php endif; ?>
        <?php $tr = $tradeRate ?? null; ?>
        <?php if ($tr): ?>
        <p>Current entry: 22K LKR <?= number_format($tr['rate_22k_8g'], 2) ?> / 24K LKR <?= number_format($tr['rate_24k_8g'], 2) ?> per pound,
            for <?= View::e($tr['date']) ?>, source: <?= View::e($tr['source']) ?>.</p>
        <?php endif; ?>
        <?php if (\App\Core\Auth::isAdmin()): ?>
        <form method="post" action="/admin/trade-rate" class="trade-form">
            <?= Csrf::field() ?>
            <label>22K per pound (LKR) <input name="rate_22k_8g" inputmode="decimal" required value="<?= $tr ? View::e((string) $tr['rate_22k_8g']) : '' ?>"></label>
            <label>24K per pound (LKR) <input name="rate_24k_8g" inputmode="decimal" value="<?= $tr ? View::e((string) $tr['rate_24k_8g']) : '' ?>"></label>
            <label>Rate date <input type="date" name="date" required value="<?= View::e(date('Y-m-d')) ?>"></label>
            <label>Source <input name="source" maxlength="120" required placeholder="Ada Derana, citing the All Island Jewellery Merchants Association" value="<?= $tr ? View::e($tr['source']) : '' ?>"></label>
            <label>Source link (https://, optional) <input name="source_url" type="url" value="<?= $tr ? View::e($tr['source_url']) : '' ?>"></label>
            <button type="submit">Save trade rate</button>
        </form>
        <?php endif; ?>
    </section>

    <section>
        <h2>Source Status</h2>
        <table class="price-table">
            <thead><tr><th>Slot</th><th>Status</th><th>Value</th><th>Age</th></tr></thead>
            <tbody>
            <?php foreach ($sources as $label => $reading): ?>
                <tr>
                    <td><?= View::e($label) ?></td>
                    <td><?= $reading['ok'] ? '✅ OK' : '❌ ' . View::e($reading['error']) ?></td>
                    <td><?= $reading['ok'] ? number_format((float) $reading['value'], 4) . ' ' . View::e($reading['currency']) : '-' ?></td>
                    <td><?= $reading['ok'] ? (time() - $reading['timestamp']) . 's' : '-' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section>
        <h2>Update Log</h2>
        <table class="price-table">
            <thead><tr><th>Time</th><th>Status</th><th>Reason</th></tr></thead>
            <tbody>
            <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?= View::e($log['created_at']) ?></td>
                    <td><?= View::e($log['status']) ?></td>
                    <td><?= View::e($log['reason'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section>
        <h2>Advertising Enquiries</h2>
        <?php if (empty($enquiries)): ?>
        <p class="muted">No enquiries yet. They arrive from the form on <a href="/contact">/contact</a>.</p>
        <?php else: ?>
        <div class="table-scroll">
        <table class="price-table">
            <thead><tr><th>Received</th><th>From</th><th>Interest</th><th>Budget</th><th>Message</th></tr></thead>
            <tbody>
            <?php foreach ($enquiries as $q): ?>
                <tr>
                    <td><?= View::e($q['created_at']) ?></td>
                    <td>
                        <strong><?= View::e($q['name']) ?></strong><?= $q['company'] ? ' · ' . View::e($q['company']) : '' ?><br>
                        <a href="mailto:<?= View::e($q['email']) ?>"><?= View::e($q['email']) ?></a>
                        <?= $q['phone'] ? '<br>' . View::e($q['phone']) : '' ?>
                    </td>
                    <td><?= View::e(EnquiryService::TYPES[$q['enquiry_type']] ?? $q['enquiry_type']) ?></td>
                    <td><?= View::e(EnquiryService::BUDGETS[$q['budget'] ?? ''] ?? '-') ?></td>
                    <td style="white-space: pre-line; min-width: 240px"><?= View::e($q['message']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </section>

    <section>
        <h2>Recent Log Lines</h2>
        <pre class="code-block log-lines"><?php foreach ($recentLogLines as $line): ?><?= View::e($line['time'] . ' [' . $line['level'] . '] ' . $line['message']) ?>
<?php endforeach; ?></pre>
    </section>
</section>
