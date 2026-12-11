<?php

use App\Core\View;
use App\Services\Seo;

/** @var array<string, mixed> $post */
/** @var array<int, array<string, mixed>> $related */
/** @var array|null $latest */
$byline = $post['author'] !== ''
    ? $post['author'] . ($post['author_role'] !== '' ? ', ' . $post['author_role'] : '')
    : Seo::siteName() . ' editorial team';
?>
<article class="wrap blog-post">
    <p class="breadcrumb"><a href="/">Home</a> &rsaquo; <a href="/blog">Guides</a> &rsaquo; <?= View::e($post['title']) ?></p>
    <h1><?= View::e($post['title']) ?></h1>
    <p class="blog-meta">
        By <?= $post['author'] !== '' ? View::e($byline) : '<a href="/about">' . View::e($byline) . '</a>' ?>
        <?php if ($post['reviewed_by'] !== ''): ?> · Reviewed by <?= View::e($post['reviewed_by']) ?><?php endif; ?>
        · Updated <time datetime="<?= View::e($post['updated']) ?>"><?= date('j F Y', strtotime($post['updated'])) ?></time>
        · <?= max(1, (int) round($post['words'] / 220)) ?> min read
    </p>

    <?php if ($post['image']): ?>
    <img class="blog-hero" src="<?= View::e($post['image']['src']) ?>" width="<?= $post['image']['width'] ?>" height="<?= $post['image']['height'] ?>" alt="<?= View::e($post['image_alt']) ?>" fetchpriority="high" decoding="async">
    <?php endif; ?>

    <?php if ($latest): ?>
    <aside class="blog-live-price">
        <strong>Live rate:</strong>
        22K LKR <?= number_format((float) $latest['price_22k_gram'], 2) ?>/g
        (LKR <?= number_format((float) $latest['price_22k_8g'], 2) ?> per 8g pound) ·
        24K LKR <?= number_format((float) $latest['price_24k_gram'], 2) ?>/g,
        as of <?= date('j M Y, g:i A', strtotime($latest['created_at'])) ?>.
        <a href="/">See all karats &rarr;</a>
    </aside>
    <?php endif; ?>
    <!--ad-slot-->

    <?php if (count($post['toc']) >= 4): ?>
    <nav class="blog-toc" aria-label="In this guide">
        <strong>In this guide</strong>
        <ol>
            <?php foreach ($post['toc'] as $h): ?>
            <li><a href="#<?= View::e($h['id']) ?>"><?= View::e($h['text']) ?></a></li>
            <?php endforeach; ?>
        </ol>
    </nav>
    <?php endif; ?>

    <div class="blog-body">
        <?= $post['html'] ?>
    </div>

    <?php if ($post['disclaimer'] !== ''): ?>
    <p class="blog-disclaimer"><?= View::e($post['disclaimer']) ?></p>
    <?php endif; ?>

    <aside class="blog-about">
        <h2>About this guide</h2>
        <p>
            Written by the <?= $post['author'] !== '' ? View::e($byline) : View::e(Seo::siteName()) . ' editorial team' ?>.
            Prices in our guides follow the same published method as the live rate - international spot price
            &times; USD/LKR &divide; 31.1034768 grams &times; karat/24 - explained step by step on the
            <a href="/gold-price-today-sri-lanka">calculation breakdown</a>, with sources listed on
            <a href="/data-sources">data sources &amp; methodology</a>. Example figures in guides are illustrative;
            for the current price always use the live rate. Found an error? <a href="/contact#enquiry">Tell us</a> and we will correct it.
        </p>
    </aside>

    <?php if ($related): ?>
    <section class="blog-related">
        <h2>Related guides</h2>
        <ul>
            <?php foreach ($related as $r): ?>
            <li><a href="/blog/<?= View::e($r['slug']) ?>"><?= View::e($r['title']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </section>
    <?php endif; ?>
</article>
