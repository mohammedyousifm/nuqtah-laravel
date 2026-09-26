<?php

namespace Tests\Feature;

use App\Livewire\Site\PortfolioGrid;
use App\Models\PortfolioCategory;
use App\Models\PortfolioProject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PortfolioGridTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_are_filtered_by_category(): void
    {
        $web = PortfolioCategory::create(['slug' => 'websites', 'name_ar' => 'مواقع']);
        $apps = PortfolioCategory::create(['slug' => 'apps', 'name_ar' => 'تطبيقات']);
        PortfolioCategory::create(['slug' => 'empty', 'name_ar' => 'فارغ']);
        PortfolioProject::factory()->create(['name_ar' => 'موقع أ', 'portfolio_category_id' => $web->id]);
        PortfolioProject::factory()->create(['name_ar' => 'تطبيق ب', 'portfolio_category_id' => $apps->id]);
        PortfolioProject::factory()->unpublished()->create(['name_ar' => 'مسودة', 'portfolio_category_id' => $web->id]);

        Livewire::test(PortfolioGrid::class)
            ->assertSee('موقع أ')->assertSee('تطبيق ب')->assertDontSee('مسودة')
            ->assertDontSee('فارغ') // categories without visible projects are not offered
            ->call('filter', 'apps')
            ->assertSee('تطبيق ب')->assertDontSee('موقع أ')
            ->call('filter', 'nonsense')
            ->assertSet('category', 'all');
    }

    public function test_the_homepage_preview_is_limited(): void
    {
        PortfolioProject::factory()->count(10)->create();

        $this->assertCount(8, Livewire::test(PortfolioGrid::class, ['limit' => 8])->instance()->projects);
    }
}
