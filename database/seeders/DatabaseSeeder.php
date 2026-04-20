<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = ['EdTech', 'Scaling', 'Marketplace', 'Pivot', 'SaaS', 'Design', 'Hardware', 'AI', 'E-commerce', 'Fitness'];

        \App\Models\Category::query()->delete();

        foreach ($categories as $cat) {
            \App\Models\Category::firstOrCreate([
                'name' => $cat,
                'slug' => \Illuminate\Support\Str::slug($cat)
            ]);
        }
    }
}
