<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layouts.magazine', 'layouts.app', 'layouts.guest', 'layouts.admin', 'magazine.partials.newsletter'], function ($view) {
            $settings = Schema::hasTable('site_settings') ? DB::table('site_settings')->pluck('value', 'key') : collect();
            $view->with('siteSettings', $settings);
        });

        View::composer('layouts.magazine', function ($view) {
            $categories = Schema::hasTable('categories') && Schema::hasColumn('categories', 'parent_id')
                ? Category::with('children')->whereNull('parent_id')
                    ->where(fn ($query) => $query->whereHas('children')->orWhere('slug', 'cover-story'))
                    ->orderBy('name')->get()
                : collect();
            $magazine = $categories->firstWhere('slug', 'magazine');
            $coverStory = $categories->firstWhere('slug', 'cover-story')
                ?? $magazine?->children->firstWhere('slug', 'cover-story');

            if ($coverStory) {
                $coverStory->setRelation('children', collect());
                if ($magazine) {
                    $magazine->setRelation('children', collect());
                }
                $categories = $categories->reject(fn ($category) => $category->is($coverStory) || ($magazine && $category->is($magazine)) || $category->slug === 'more')
                    ->prepend($coverStory);
                if ($magazine) {
                    $categories->push($magazine);
                }
                $categories = $categories->values();
            }

            $view->with('navigationCategories', $categories);
        });
    }
}
