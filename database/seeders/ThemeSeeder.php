<?php

namespace Database\Seeders;

use App\Models\Theme;
use Illuminate\Database\Seeder;

class ThemeSeeder extends Seeder
{
    public function run(): void
    {
        $themes = [
            ['name' => 'Blog Default', 'theme_key' => 'blog-default', 'type' => 'blog'],
            ['name' => 'Company Default', 'theme_key' => 'company-default', 'type' => 'company'],
            ['name' => 'B2B Default', 'theme_key' => 'b2b-default', 'type' => 'b2b'],
        ];

        foreach ($themes as $theme) {
            Theme::query()->updateOrCreate(
                ['theme_key' => $theme['theme_key']],
                array_merge($theme, ['status' => true])
            );
        }
    }
}
