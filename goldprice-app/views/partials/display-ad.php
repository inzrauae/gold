<?php
/** Standard display ad slots. Artwork is served locally; no third-party scripts. */
$ads = [
    'leaderboard' => ['possystem.lk', 'pos-leaderboard', 728, 90, 'POS solutions for your business'],
    'sidebar' => ['attendancesystem.lk', 'attendance-skyscraper', 160, 600, 'Explore staff attendance solutions'],
    'inline' => ['e-sms.lk', 'sms-gold-banner', 1456, 485, 'Business SMS: offers, reminders and alerts'],
    'footer' => ['seoservice.lk', 'seo-gold-banner', 1456, 485, 'Request a free SEO audit'],
];
[$domain, $asset, $width, $height, $description] = $ads[$slot ?? 'footer'];
?>
<aside class="display-ad display-ad-<?= \App\Core\View::e($slot ?? 'footer') ?>" aria-label="Advertisement">
    <span class="display-ad-label">Advertisement</span>
    <a class="display-ad-creative" href="https://<?= $domain ?>/" target="_blank" rel="sponsored noopener noreferrer" aria-label="<?= $domain ?>: <?= $description ?> (opens in a new tab)">
        <?php if (($slot ?? '') === 'leaderboard'): ?>
        <span class="pos-ad-art" aria-hidden="true"><img src="/assets/ads/pos-mobile.webp" width="320" height="100" alt="" decoding="async"></span>
        <img class="pos-ad-logo" src="/assets/ads/logos/pos.webp" width="340" height="93" alt="POSSystem.lk — Powered by Applantics">
        <span class="pos-ad-copy"><strong>Smarter sales start here.</strong><span>Billing. Stock. Sales.</span><span class="pos-ad-cta">Explore POS solutions &rarr;</span></span>
        <?php else: ?>
        <img src="/assets/ads/<?= $asset ?>.webp" width="<?= $width ?>" height="<?= $height ?>" alt="<?= $domain ?> — <?= $description ?>" loading="lazy" decoding="async">
        <?php if (($slot ?? '') === 'sidebar'): ?>
        <span class="ad-original-logo ad-original-logo-attendance" aria-hidden="true"><img src="/assets/ads/logos/attendance.svg" width="600" height="96" alt=""></span>
        <?php elseif (($slot ?? '') === 'inline'): ?>
        <span class="ad-original-logo ad-original-logo-sms" aria-hidden="true"><img src="/assets/ads/logos/e-sms-white.svg" width="512" height="512" alt=""><span>e-SMS<small>Powered by Applantics</small></span></span>
        <?php elseif (($slot ?? '') === 'footer'): ?>
        <span class="ad-original-logo ad-original-logo-seo" aria-hidden="true"><img src="/assets/ads/logos/seo-icon.svg" width="44" height="40" alt=""><span><span class="ad-seo-name"><span>seo</span>service<span>.lk</span></span><small>SEO Specialist Sri Lanka</small></span></span>
        <?php endif; ?>
        <?php endif; ?>
    </a>
</aside>
