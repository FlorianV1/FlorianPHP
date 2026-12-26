<?php

namespace Database\Seeders;

use App\Models\Settings;
use App\Support\SiteBranding;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'navbar_brand_text' => 'florian.dev',
            'navbar_brand_color' => '#ffffff',
            'theme' => 'default',
            'custom_colors' => [
                'app_bg' => '#0E0E10',
                'surface' => '#111418',
                'accent' => '#4A9FFF',
                'accent_hover' => '#2D7CE8',
                'text_primary' => '#E7EAF0',
                'text_secondary' => '#A8ACB3',
                'text_muted' => '#6F737A',
            ],
            'overlay' => 'none',
            'overlay_intensity' => 50,
            'sections_order' => [
                ['section' => 'hero', 'enabled' => true],
                ['section' => 'services', 'enabled' => true],
                ['section' => 'projects', 'enabled' => true],
                ['section' => 'experience', 'enabled' => true],
                ['section' => 'now', 'enabled' => true],
                ['section' => 'skills', 'enabled' => true],
                ['section' => 'about', 'enabled' => true],
                ['section' => 'contact', 'enabled' => true],
            ],
            'navbar_links' => [
                ['label' => 'Projects', 'url' => '#projects', 'enabled' => true],
                ['label' => 'Experience', 'url' => '#experience', 'enabled' => true],
                ['label' => 'Skills', 'url' => '#skills', 'enabled' => true],
                ['label' => 'About', 'url' => '#about', 'enabled' => true],
                ['label' => 'Contact', 'url' => '#contact', 'enabled' => true],
                ['label' => 'Nederlands', 'url' => '/nl', 'enabled' => true],
            ],
        ];

        foreach ($defaults as $key => $value) {
            Settings::set($key, $value);
        }

        // Merged, so an uploaded share image or a changed logo survives a re-run.
        Settings::set(SiteBranding::KEY, array_merge(Settings::get(SiteBranding::KEY, []), [
            'full_name' => 'Florian Geense',
            'site_title' => 'Florian Geense — Laravel & Filament developer, Netherlands',
            'meta_description' => 'I build custom websites, booking platforms and business software with Laravel and Filament. Based in the Netherlands and available for projects.',
        ]));
    }
}
