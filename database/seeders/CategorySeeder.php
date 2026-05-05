<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'properties' => ['Houses', 'Apartments', 'Shops', 'Rooms', 'House Portions'],
            'vehicles' => ['Bikes', 'Cars', 'Scooters', 'Rickshaws'],
            'shadi-wear' => ['Bridal Dresses', 'Groom Sherwani', 'Jewelry', 'Makeup'],
            'electronics' => ['Mobile Phones', 'Laptops', 'Cameras', 'Gaming Consoles', 'Projectors'],
            'tools' => ['Power Tools', 'Hand Tools', 'Gardening Equipment', 'Construction Equipment'],
            'others' => ['Furniture', 'Sports Gear', 'Books', 'Musical Instruments'],
        ];

        foreach ($categories as $slug => $subs) {
            $category = Category::query()->updateOrCreate(
                ['slug' => $slug],
                ['name' => ucwords(str_replace('-', ' ', $slug)), 'is_active' => true]
            );

            foreach ($subs as $subName) {
                SubCategory::query()->updateOrCreate(
                    ['category_id' => $category->id, 'slug' => str($subName)->slug()->value()],
                    ['name' => $subName, 'is_active' => true]
                );
            }
        }
    }
}
