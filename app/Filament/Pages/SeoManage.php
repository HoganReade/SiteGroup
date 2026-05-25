<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class SeoManage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-magnifying-glass';

    protected static ?string $navigationLabel = 'SEO管理';

    protected static string $view = 'filament.pages.seo-manage';
}
