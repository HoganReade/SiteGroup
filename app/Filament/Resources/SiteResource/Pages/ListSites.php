<?php

namespace App\Filament\Resources\SiteResource\Pages;

use App\Filament\Resources\SiteResource;
use App\Services\SiteService;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListSites extends ListRecords
{
    protected static string $resource = SiteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('oneClickCreate')
                ->label('一键建站')
                ->icon('heroicon-o-bolt')
                ->form([
                    Forms\Components\TextInput::make('name')->required(),
                    Forms\Components\TextInput::make('domain')->required(),
                    Forms\Components\TextInput::make('title')->required(),
                    Forms\Components\Textarea::make('description'),
                    Forms\Components\Textarea::make('keywords'),
                    Forms\Components\TextInput::make('theme_key')->default('blog-default')->required(),
                ])
                ->action(function (array $data, SiteService $siteService): void {
                    $siteService->createSiteWithDefaults($data);
                    Notification::make()->success()->title('站点创建完成')->send();
                }),
            Actions\CreateAction::make(),
        ];
    }
}
