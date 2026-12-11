<?php

use App\Core\View;

/** @var string $lastUpdated */
?>
<section class="wrap">
    <p class="breadcrumb"><a href="/">Home</a> &rsaquo; About</p>
    <h1>About Gold Price Today Sri Lanka</h1>

    <p class="lede">
        This site publishes a verified, indicative gold price for Sri Lanka - 24K, 22K, 21K and 18K, per
        gram, per 8-gram pawn/pound and per troy ounce - calculated automatically from live international
        gold spot data and the USD/LKR exchange rate, and re-checked against independent sources before
        anything is published.
    </p>

    <h2>What makes the price trustworthy</h2>
    <ul>
        <li>Our market price is never typed in by hand, estimated, or copied from a jeweller's board. The only
            figure entered by hand is the Colombo jewellers' trade rate shown beside it for comparison - always
            labelled as such, with its source and date, and hidden once it is more than a few days old.</li>
        <li>Every figure is cross-checked against a second, independent source before publication; if the
            sources disagree beyond a small tolerance, nothing is published and the last verified price
            stays live with its timestamp instead.</li>
        <li>The exact calculation - spot price &times; USD/LKR &divide; 31.1034768g &times; karat/24 - is
            published in full on the <a href="/gold-price-today-sri-lanka">step-by-step breakdown</a>, not
            hidden behind a black box.</li>
        <li>The data providers currently in use are listed, by name, on the
            <a href="/data-sources">data sources &amp; methodology</a> page.</li>
        <li>The same figures are available as a free <a href="/gold-price-api">JSON API</a> and
            <a href="/rss/gold-price.xml">RSS feed</a>, so anyone can verify the site isn't showing one
            number on the page and a different one to machines.</li>
    </ul>

    <h2>What this site is not</h2>
    <p>
        It is not a jeweller, a bullion dealer, or a source of official retail prices - retail prices
        include making charges, taxes and margin that vary by seller and are not part of this calculation.
        It is not financial advice; it is a transparent, automated conversion of public market data, provided
        for reference.
    </p>

    <h2>Who runs this site</h2>
    <?php $contact = $contact ?? []; ?>
    <p>
        Gold Price Today Sri Lanka is <?= !empty($contact['company']) ? 'operated by <strong>' . View::e($contact['company']) . '</strong>, a company based in Sri Lanka' : 'an independent Sri Lankan website' ?>.
        It is not owned by, or paid by, any jeweller, bank or bullion dealer, so it has no reason to show a higher or
        lower price than the market data supports. Advertising on the site is always labelled "Advertisement" and
        never affects the price shown.
    </p>
    <?php if (!empty($contact['email']) || !empty($contact['phone']) || !empty($contact['location'])): ?>
    <ul>
        <?php if (!empty($contact['email'])): ?><li>Email: <a href="mailto:<?= View::e($contact['email']) ?>"><?= View::e($contact['email']) ?></a></li><?php endif; ?>
        <?php if (!empty($contact['phone'])): ?><li>Phone: <a href="<?= View::e($contact['tel']) ?>"><?= View::e($contact['phone']) ?></a></li><?php endif; ?>
        <?php if (!empty($contact['location'])): ?><li>Location: <?= View::e($contact['location']) ?></li><?php endif; ?>
    </ul>
    <?php endif; ?>

    <h2>Editorial policy for our guides</h2>
    <p>
        Our <a href="/blog">gold buying guides</a> explain how gold is priced, bought, sold and pawned in Sri Lanka.
        They follow three rules:
    </p>
    <ul>
        <li>Any price in a guide uses the same published formula as the live rate, and example figures are clearly
            labelled as examples - for the current price we always point to the live page.</li>
        <li>We do not publish invented statistics, duty rates, interest rates or price forecasts. Where rules or
            rates vary by lender or change over time, the guide says so instead of quoting a number.</li>
        <li>Guides show the date they were last reviewed, and are corrected when readers report an error.</li>
    </ul>

    <h2>Corrections and questions</h2>
    <p>Spotted a wrong figure, a broken page, or have a question about the methodology? See
        <a href="/contact">Contact</a>.</p>

    <h2>Built and optimised by</h2>
    <p>This site was built and search-optimised by
        <a href="https://seoservice.lk" target="_blank" rel="nofollow noopener">SEO by seoservice.lk</a>,
        a Sri Lankan SEO service.</p>

    <p class="fine-print">Site code last updated <?= View::e($lastUpdated) ?>.</p>
</section>
