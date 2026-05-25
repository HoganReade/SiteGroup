<?php

namespace App\Observers;

use App\Models\Page;
use App\Services\SitemapService;

class PageObserver
{
    public function saved(Page $page): void
    {
        app(SitemapService::class)->generateForSite($page->site);
    }

    public function deleted(Page $page): void
    {
        app(SitemapService::class)->generateForSite($page->site);
    }
}
