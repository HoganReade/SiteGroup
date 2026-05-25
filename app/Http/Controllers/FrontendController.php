<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Response;

class FrontendController extends Controller
{
    public function home(): Response
    {
        $site = app('currentSite');

        $posts = Post::query()
            ->where('site_id', $site->id)
            ->published()
            ->latest('published_at')
            ->latest('id')
            ->limit(12)
            ->get();

        return response()->view("themes.{$site->theme_key}.home", [
            'site' => $site,
            'posts' => $posts,
            'seoTitle' => $site->title,
            'seoDescription' => $site->description,
            'seoKeywords' => $site->keywords,
            'seoImage' => $site->logo,
        ]);
    }

    public function post(string $slug): Response
    {
        $site = app('currentSite');

        $post = Post::query()
            ->where('site_id', $site->id)
            ->where('slug', $slug)
            ->published()
            ->firstOrFail();

        return response()->view("themes.{$site->theme_key}.post", [
            'site' => $site,
            'post' => $post,
            'seoTitle' => $post->seo_title ?: $post->title,
            'seoDescription' => $post->seo_description ?: $site->description,
            'seoKeywords' => $post->seo_keywords ?: $site->keywords,
            'seoImage' => $post->cover_image ?: $site->logo,
        ]);
    }

    public function category(string $slug): Response
    {
        $site = app('currentSite');

        $category = Category::query()
            ->where('site_id', $site->id)
            ->where('slug', $slug)
            ->enabled()
            ->firstOrFail();

        $posts = Post::query()
            ->where('site_id', $site->id)
            ->where('category_id', $category->id)
            ->published()
            ->latest('published_at')
            ->latest('id')
            ->paginate(10);

        return response()->view("themes.{$site->theme_key}.category", [
            'site' => $site,
            'category' => $category,
            'posts' => $posts,
            'seoTitle' => $category->seo_title ?: $category->name,
            'seoDescription' => $category->seo_description ?: $site->description,
            'seoKeywords' => $site->keywords,
            'seoImage' => $site->logo,
        ]);
    }

    public function page(string $slug): Response
    {
        $site = app('currentSite');

        $page = Page::query()
            ->where('site_id', $site->id)
            ->where('slug', $slug)
            ->published()
            ->firstOrFail();

        return response()->view("themes.{$site->theme_key}.page", [
            'site' => $site,
            'page' => $page,
            'seoTitle' => $page->seo_title ?: $page->title,
            'seoDescription' => $page->seo_description ?: $site->description,
            'seoKeywords' => $page->seo_keywords ?: $site->keywords,
            'seoImage' => $site->logo,
        ]);
    }
}
