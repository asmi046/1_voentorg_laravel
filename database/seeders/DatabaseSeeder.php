<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            OptionSeeder::class,
            // CategorySeeder::class,
            CategorySeederArray::class,
            PromocodSeeder::class,
            CitySeeder::class,
            NewsSeeder::class,
            ShopSeeder::class,
            VedomstvoSeeder::class,
            ProductSqlSeeder::class,
            ProductDimensionsSeeder::class,
            SitePagesSeeder::class,

            // ProductSeeder::class,

        ]);
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
