<?php

namespace App\Observers;

use App\Models\Post;
use App\Services\SitemapService;

class PostObserver
{
    public function saved(Post $post): void
    {
        app(SitemapService::class)->generateForSite($post->site);
    }

    public function deleted(Post $post): void
    {
        app(SitemapService::class)->generateForSite($post->site);
    }
}
