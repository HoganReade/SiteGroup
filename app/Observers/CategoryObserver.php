<?php

namespace App\Observers;

use App\Models\Category;
use App\Services\SitemapService;

class CategoryObserver
{
    public function saved(Category $category): void
    {
        app(SitemapService::class)->generateForSite($category->site);
    }

    public function deleted(Category $category): void
    {
        app(SitemapService::class)->generateForSite($category->site);
    }
}
