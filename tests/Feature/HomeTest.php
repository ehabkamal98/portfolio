<?php

namespace Tests\Feature;

use App\Models\DailyCount;
use App\Models\Project;
use Database\Seeders\ProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_published_projects_and_ways_to_get_in_touch(): void
    {
        $this->seed(ProjectSeeder::class);
        config(['portfolio.whatsapp' => null]);
        Project::where('slug', 'instaprop')->update(['is_published' => false]);

        $this->get('/')->assertOk()->assertSee('Drovox')->assertDontSee('InstaProp')
            ->assertDontSee('wa.me')->assertDontSee('tel:')->assertDontSee('.pdf')
            ->assertHeader('Content-Security-Policy');
    }

    public function test_it_opens_with_no_projects(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_project_text_cannot_break_out_of_the_page_data(): void
    {
        $this->seed(ProjectSeeder::class);
        Project::where('slug', 'drovox')->update(['summary' => '</script><script>alert(1)</script>']);

        $this->get('/')->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_whatsapp_opens_by_username(): void
    {
        config(['portfolio.whatsapp' => 'some.name']);

        $this->get('/')->assertSee('https://wa.me/some.name', false);
    }

    public function test_taps_are_counted_per_day(): void
    {
        $this->post('/hit/whatsapp')->assertNoContent();
        $this->post('/hit/whatsapp')->assertNoContent();
        $this->post('/hit/anything')->assertNotFound();

        $this->assertSame(2, DailyCount::firstWhere('action', 'whatsapp')?->total);
    }
}
