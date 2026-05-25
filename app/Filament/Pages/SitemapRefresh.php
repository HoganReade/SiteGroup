<?php

namespace App\Filament\Pages;

use App\Models\Site;
use App\Services\SitemapService;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class SitemapRefresh extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-arrow-path';

    protected static ?string $navigationLabel = 'Sitemap刷新';

    protected static string $view = 'filament.pages.sitemap-refresh';

    public array $urls = [];

    public function refreshAll(SitemapService $sitemapService): void
    {
        $this->urls = [];

        Site::query()->enabled()->get()->each(function (Site $site) use ($sitemapService) {
            $sitemapService->generateForSite($site);
            $this->urls[] = 'https://' . $site->domain . '/sitemap.xml';
        });

        Notification::make()->success()->title('Sitemap 已刷新')->send();
    }
}
