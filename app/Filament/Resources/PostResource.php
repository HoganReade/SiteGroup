<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Category;
use App\Models\Post;
use App\Models\Site;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationLabel = '文章管理';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('site_id')->required()->options(Site::query()->pluck('name', 'id'))->live(),
            Forms\Components\Select::make('category_id')
                ->options(fn (Forms\Get $get) => Category::query()->where('site_id', $get('site_id'))->pluck('name', 'id')),
            Forms\Components\TextInput::make('title')->required(),
            Forms\Components\TextInput::make('slug')->required(),
            Forms\Components\RichEditor::make('content')->required()->columnSpanFull(),
            Forms\Components\Textarea::make('excerpt'),
            Forms\Components\TextInput::make('cover_image'),
            Forms\Components\TextInput::make('seo_title'),
            Forms\Components\Textarea::make('seo_description'),
            Forms\Components\Textarea::make('seo_keywords'),
            Forms\Components\Select::make('status')
                ->required()
                ->options(['draft' => 'draft', 'published' => 'published', 'scheduled' => 'scheduled'])
                ->default('draft'),
            Forms\Components\DateTimePicker::make('published_at'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('site.name')->label('站点'),
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('slug')->searchable(),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('published_at')->dateTime('Y-m-d H:i'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
