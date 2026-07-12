<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $roots = [
            'تقنية المعلومات وخدمات البرمجة',
            'التسويق والإعلان',
            'الخدمات اللوجستية والشحن',
            'التصنيع والمواد الخام',
            'الاستشارات والخدمات المهنية',
        ];

        foreach ($roots as $index => $name) {
            $slug = Str::slug($name) ?: 'category-'.($index + 1);

            $parent = Category::factory()->create([
                'name' => $name,
                'slug' => $slug,
                'sort_order' => $index,
                'is_active' => true,
                'parent_id' => null,
            ]);

            Category::factory()
                ->count(random_int(2, 4))
                ->childOf($parent)
                ->create();
        }
    }
}
