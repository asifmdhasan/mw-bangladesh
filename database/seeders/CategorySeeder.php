<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    private const HIERARCHY = [
        'Cover Story' => [],
        'Magazine' => ['From the Magazine', 'Web Special', 'Fast Forward'],
        'Entertainment' => ['Binge', 'Cinema'],
        'Culture' => ['Art', 'Astrology', 'Books', 'Features', 'Music', 'Pop Culture'],
        'Experiences' => ['Destination', 'Food & Drink', 'Heritage', 'Travel'],
        'Health & Fitness' => ['Fitness', 'Wellness'],
        'People' => ['The Interview', 'Life Lessons', 'Radar', 'Talk'],
        'Style & Luxury' => ['Decor', 'Fashion', 'Grooming Special', 'The Brand', 'Watches'],
        'Sports' => ['Cricket', 'Football'],
        'Tech' => ['Gadgets'],
        'Wheels' => ['Auto', 'Car & Bike Special'],
        'Events' => ['Dhaka Diorama'],
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            $parents = [];

            foreach (array_keys(self::HIERARCHY) as $name) {
                $parents[$name] = $this->saveCategory($name, null);
            }

            foreach (self::HIERARCHY as $parentName => $children) {
                foreach ($children as $name) {
                    $this->saveCategory($name, $parents[$parentName]);
                }
            }
        });
    }

    private function saveCategory(string $name, ?Category $parent): Category
    {
        $parentId = $parent?->id;
        $category = Category::where('name', $name)->where('parent_id', $parentId)->first();

        // Preserve existing category IDs and article associations when moving categories.
        if (! $category) {
            $category = Category::where('name', $name)->orderBy('id')->first();
        }

        $category ??= new Category();
        $category->name = $name;
        $category->parent_id = $parentId;
        $category->slug = Category::uniqueSlug($name, $category->exists ? (int) $category->id : null);
        $category->save();

        return $category;
    }
}
