<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Site;
use App\Models\Theme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteFrontendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Theme::query()->create([
            'name' => 'Blog Default',
            'theme_key' => 'blog-default',
            'type' => 'blog',
            'status' => true,
        ]);
    }

    public function test_disabled_or_missing_site_returns_404(): void
    {
        $this->get('http://none.local/')->assertNotFound();
    }

    public function test_site_home_resolves_by_host(): void
    {
        Site::query()->create([
            'name' => 'Demo',
            'domain' => 'demo.local',
            'title' => 'Demo Title',
            'theme_key' => 'blog-default',
            'status' => true,
        ]);

        $this->get('http://demo.local/')->assertOk();
    }

    public function test_sitemap_route_not_overridden_by_slug_route(): void
    {
        $site = Site::query()->create([
            'name' => 'Demo',
            'domain' => 'demo.local',
            'title' => 'Demo Title',
            'theme_key' => 'blog-default',
            'status' => true,
        ]);

        $category = Category::query()->create([
            'site_id' => $site->id,
            'name' => 'News',
            'slug' => 'news',
            'status' => true,
        ]);

        Post::query()->create([
            'site_id' => $site->id,
            'category_id' => $category->id,
            'title' => 'A',
            'slug' => 'a',
            'content' => 'x',
            'status' => 'published',
        ]);

        Page::query()->create([
            'site_id' => $site->id,
            'title' => 'About',
            'slug' => 'about',
            'content' => 'About',
            'status' => 'published',
            'page_type' => 'about',
        ]);

        $response = $this->get('http://demo.local/sitemap.xml');
        $response->assertOk();
        $response->assertSee('/post/a', false);
        $response->assertSee('/category/news', false);
        $response->assertSee('/about', false);
    }
}
