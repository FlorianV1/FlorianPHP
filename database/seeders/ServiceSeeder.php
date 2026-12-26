<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'Custom websites',
                'description' => 'Fast websites you manage yourself. Text, photos and pages are edited in a clear admin panel.',
                'icon' => 'heroicon-o-globe-alt',
                'sort_order' => 1,
            ],
            [
                'title' => 'Webshops and booking platforms',
                'description' => 'Sell products or take bookings online, with payments, confirmation emails and one place to manage every order.',
                'icon' => 'heroicon-o-shopping-cart',
                'sort_order' => 2,
            ],
            [
                'title' => 'Business software',
                'description' => 'Back-office tools built with Laravel and Filament for clients, planning, hours or invoices, replacing scattered spreadsheets.',
                'icon' => 'heroicon-o-squares-2x2',
                'sort_order' => 3,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['title' => $service['title']], $service);
        }
    }
}
