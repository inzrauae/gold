<?php

use App\Core\View;

/** @var array<int, array<string, mixed>> $posts */
?>
<section class="wrap">
    <p class="breadcrumb"><a href="/">Home</a> &rsaquo; Guides</p>
    <h1>Gold Buying Guides for Sri Lanka</h1>
    <p class="lede">
        Plain-English guides to the gold price in Sri Lanka: how today's rate is calculated, how 22K, 24K and 18K
        compare, what a gold pound (8 grams) is worth, how pawning works and how to check a jeweller's quote.
        For the live figure itself, see <a href="/">today's gold price in Sri Lanka</a>.
    </p>

    <div class="blog-list">
        <?php foreach ($posts as $p): ?>
        <article class="blog-card">
            <?php if ($p['image']): ?>
            <a class="blog-card-img" href="/blog/<?= View::e($p['slug']) ?>" tabindex="-1" aria-hidden="true">
                <img src="<?= View::e($p['image']['src']) ?>" width="<?= $p['image']['width'] ?>" height="<?= $p['image']['height'] ?>" alt="" loading="lazy" decoding="async">
            </a>
            <?php endif; ?>
            <h2><a href="/blog/<?= View::e($p['slug']) ?>"><?= View::e($p['title']) ?></a></h2>
            <p><?= View::e($p['meta_description']) ?></p>
            <p class="blog-meta">Updated <time datetime="<?= View::e($p['updated']) ?>"><?= date('j F Y', strtotime($p['updated'])) ?></time> · <?= max(1, (int) round($p['words'] / 220)) ?> min read</p>
        </article>
        <?php endforeach; ?>
    </div>
</section>
