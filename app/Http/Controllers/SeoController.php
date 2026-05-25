<?php

namespace App\Http\Controllers;

use App\Services\SitemapService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class SeoController extends Controller
{
    public function sitemap(SitemapService $sitemapService): Response
    {
        $site = app('currentSite');
        $path = "sitemaps/{$site->id}/sitemap.xml";

        if (! Storage::disk('public')->exists($path)) {
            $sitemapService->generateForSite($site);
        }

        $xml = Storage::disk('public')->get($path);

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $host = request()->getHost();
        $content = "User-agent: *\nAllow: /\nSitemap: https://{$host}/sitemap.xml\n";

        return response($content, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
