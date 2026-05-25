<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Page;
use App\Models\Site;
use Illuminate\Support\Facades\DB;

class SiteService
{
    public function __construct(private readonly SitemapService $sitemapService)
    {
    }

    public function createSiteWithDefaults(array $data): Site
    {
        return DB::transaction(function () use ($data) {
            $site = Site::create([
                'name' => $data['name'],
                'domain' => $data['domain'],
                'title' => $data['title'] ?? $data['name'],
                'description' => $data['description'] ?? null,
                'keywords' => $data['keywords'] ?? null,
                'theme_key' => $data['theme_key'] ?? 'blog-default',
                'logo' => $data['logo'] ?? null,
                'status' => (bool)($data['status'] ?? true),
            ]);

            Category::create([
                'site_id' => $site->id,
                'name' => 'News',
                'slug' => 'news',
                'description' => 'Default news category',
                'status' => true,
            ]);

            $this->createDefaultPage($site, 'Home', '/', 'home');
            $this->createDefaultPage($site, 'About', 'about', 'about');
            $this->createDefaultPage($site, 'Contact', 'contact', 'contact');

            $this->sitemapService->generateForSite($site);

            return $site;
        });
    }

    private function createDefaultPage(Site $site, string $title, string $slug, string $type): void
    {
        Page::create([
            'site_id' => $site->id,
            'title' => $title,
            'slug' => $slug,
            'content' => "<p>{$title} page for {$site->name}</p>",
            'page_type' => $type,
            'seo_title' => "{$title} | {$site->title}",
            'seo_description' => $site->description,
            'seo_keywords' => $site->keywords,
            'status' => 'published',
        ]);
    }
}
