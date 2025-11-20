<?php

namespace Database\Seeders;

use App\Models\Brew;
use App\Models\Category;
use App\Models\Event;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = collect([
            ['name' => 'Coffee', 'description' => 'Bold roasts, filter favorites, and espresso-based blends.'],
            ['name' => 'Tea', 'description' => 'Bright loose-leafs, floral notes, and calming herbal mixes.'],
            ['name' => 'Kombucha', 'description' => 'Effervescent ferments with funk-forward flavors.'],
            ['name' => 'Milk Tea', 'description' => 'Creamy milk tea creations with boba or silky layers.'],
            ['name' => 'Cold Brew', 'description' => 'Chilled, smooth extractions for warm days.'],
        ])->map(function ($category) {
            return Category::factory()->create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
            ]);
        });

        $sellers = collect([
            ['name' => 'Mara Brewerley', 'email' => 'mara@brew.com'],
            ['name' => 'Jonas Kettle', 'email' => 'jonas@brew.com'],
            ['name' => 'Leena Roast', 'email' => 'leena@brew.com'],
            ['name' => 'Reed Market', 'email' => 'reed@brew.com'],
        ])->map(fn ($seller) => User::factory()->seller()->create([
            'name' => $seller['name'],
            'email' => $seller['email'],
        ]));

        $customers = collect([
            ['name' => 'Maya Spot', 'email' => 'maya@brew.com'],
            ['name' => 'Cal Vel', 'email' => 'cal@brew.com'],
            ['name' => 'Nora Finch', 'email' => 'nora@brew.com'],
            ['name' => 'Rae Easton', 'email' => 'rae@brew.com'],
            ['name' => 'Sunny Vale', 'email' => 'sunny@brew.com'],
        ])->map(fn ($customer) => User::factory()->customer()->create([
            'name' => $customer['name'],
            'email' => $customer['email'],
        ]));

        $brews = Brew::factory(18)->state(function () use ($sellers, $categories) {
            return [
                'user_id' => $sellers->random()->id,
                'category_id' => $categories->random()->id,
            ];
        })->create();

        Order::factory(14)->state(function () use ($customers, $brews) {
            return [
                'user_id' => $customers->random()->id,
                'brew_id' => $brews->random()->id,
            ];
        })->create();

        collect([
            ['title' => 'Weekend Tasting at Riverfront', 'location' => 'Riverfront Market', 'date' => now()->addDays(6), 'description' => 'Meet the brewers as they pour small-batch espresso chocolates and kombucha flights.'],
            ['title' => 'Nighttime Sip & Chill', 'location' => 'Moonlight Alley', 'date' => now()->addDays(13), 'description' => 'A mellow event for cold brew lovers with vinyl soundscapes.'],
            ['title' => 'Tea & Treats', 'location' => 'Greenhouse Studio', 'date' => now()->addDays(21), 'description' => 'Chai, oolong, and floral tea pairings curated by local artisans.'],
            ['title' => 'Pop-Up Coffee Lab', 'location' => 'Northside Loft', 'date' => now()->addDays(28), 'description' => 'Learn latte art tricks and sample nitro cold brew.'],
        ])->each(fn ($event) => Event::factory()->create($event));
    }
}
