<?php

namespace App\Services;

use App\Models\Site;
use Illuminate\Support\Facades\Storage;

class SitemapService
{
    public function generateForSite(Site $site): string
    {
        $base = 'https://' . $site->domain;

        $urls = [rtrim($base, '/') . '/'];

        $posts = $site->posts()->published()->get(['slug']);
        foreach ($posts as $post) {
            $urls[] = rtrim($base, '/') . '/post/' . $post->slug;
        }

        $categories = $site->categories()->enabled()->get(['slug']);
        foreach ($categories as $category) {
            $urls[] = rtrim($base, '/') . '/category/' . $category->slug;
        }

        $pages = $site->pages()->published()->get(['slug']);
        foreach ($pages as $page) {
            if ($page->slug === '/') {
                continue;
            }
            $urls[] = rtrim($base, '/') . '/' . ltrim($page->slug, '/');
        }

        $xml = $this->renderXml(array_values(array_unique($urls)));

        Storage::disk('public')->put("sitemaps/{$site->id}/sitemap.xml", $xml);

        return $xml;
    }

    private function renderXml(array $urls): string
    {
        $out = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $out .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";

        foreach ($urls as $url) {
            $escaped = htmlspecialchars($url, ENT_XML1);
            $out .= "  <url><loc>{$escaped}</loc></url>\n";
        }

        $out .= "</urlset>\n";

        return $out;
    }
}
