<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Services\Blog;
use App\Services\PriceRepository;
use App\Services\Seo;

class BlogController
{
    public function index(Request $request): void
    {
        $posts = Blog::all();
        $title = 'Gold Buying Guides for Sri Lanka | Gold Price Today Blog';
        $description = 'Practical guides to gold prices in Sri Lanka: 22K vs 24K, the 8-gram pound, pawning, live vs jeweller prices, charts and investing in gold bars.';

        $jsonLd = [
            Seo::breadcrumbSchema([
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Guides', 'url' => '/blog'],
            ]),
            [
                '@type' => 'CollectionPage',
                '@id' => Seo::siteUrl('/blog') . '#webpage',
                'url' => Seo::siteUrl('/blog'),
                'name' => $title,
                'description' => $description,
                'isPartOf' => ['@id' => Seo::siteUrl('/#website')],
                'mainEntity' => [
                    '@type' => 'ItemList',
                    'itemListElement' => array_map(static fn (array $p, int $i): array => [
                        '@type' => 'ListItem',
                        'position' => $i + 1,
                        'url' => Seo::siteUrl('/blog/' . $p['slug']),
                        'name' => $p['title'],
                    ], $posts, array_keys($posts)),
                ],
            ],
        ];

        Response::html(View::layout('blog-index', [
            'title' => $title,
            'description' => $description,
            'canonical' => '/blog',
            'jsonLd' => $jsonLd,
            'posts' => $posts,
        ]));
    }

    public function show(Request $request, string $slug): void
    {
        $post = Blog::find($slug);
        if (!$post) {
            Response::notFound();
            return;
        }

        $url = '/blog/' . $post['slug'];
        $org = ['@id' => Seo::siteUrl('/#organization')];
        $author = $post['author'] !== ''
            ? array_filter(['@type' => 'Person', 'name' => $post['author'], 'jobTitle' => $post['author_role']])
            : ['@type' => 'Organization', 'name' => Seo::siteName() . ' editorial team', 'url' => Seo::siteUrl('/about')];

        $article = array_filter([
            '@type' => 'Article',
            '@id' => Seo::siteUrl($url) . '#article',
            'headline' => $post['title'],
            'description' => $post['meta_description'],
            'url' => Seo::siteUrl($url),
            'mainEntityOfPage' => Seo::siteUrl($url),
            'datePublished' => $post['published'],
            'dateModified' => $post['updated'],
            'author' => $author,
            'publisher' => $org,
            'inLanguage' => 'en-LK',
            'wordCount' => $post['words'],
            'keywords' => implode(', ', $post['keywords']),
            'about' => ['@type' => 'Thing', 'name' => 'Gold price in Sri Lanka'],
            'image' => $post['image'] ? Seo::siteUrl($post['image']['src']) : Seo::ogImageUrl(),
            'reviewedBy' => $post['reviewed_by'] !== '' ? ['@type' => 'Person', 'name' => $post['reviewed_by']] : null,
        ]);

        Response::html(View::layout('blog-post', [
            'title' => $post['meta_title'],
            'description' => $post['meta_description'],
            'canonical' => $url,
            'ogImage' => $post['image'] ? Seo::siteUrl($post['image']['src']) : null,
            'ogType' => 'article',
            'updatedAt' => $post['updated'] . ' 00:00:00',
            'jsonLd' => [
                $article,
                Seo::breadcrumbSchema([
                    ['name' => 'Home', 'url' => '/'],
                    ['name' => 'Guides', 'url' => '/blog'],
                    ['name' => $post['title'], 'url' => $url],
                ]),
            ],
            'post' => $post,
            'related' => Blog::related($post),
            'latest' => (new PriceRepository())->latest(),
        ]));
    }
}
