<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\Project;
use App\Models\User;
use App\Support\SpamFilter;
use Database\Seeders\ProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private const PROJECT = ['name' => 'Clinic desk', 'kind' => 'freelance', 'role' => 'Developer', 'summary' => 'A desk.', 'inside' => 'Bookings.', 'stack' => 'Laravel', 'url' => 'https://example.com', 'building' => 'yozya', 'color' => '#aabbcc', 'sort' => 5, 'is_published' => '1'];

    public function test_every_admin_page_asks_a_guest_to_sign_in(): void
    {
        foreach (['/admin/messages', '/admin/projects', '/admin/projects/create'] as $page) {
            $this->get($page)->assertRedirect(route('login'));
        }

        $this->post('/admin/projects', self::PROJECT)->assertRedirect(route('login'));
        $this->assertDatabaseEmpty('projects');
    }

    public function test_the_login_command_checks_the_password_before_saving_it(): void
    {
        $this->artisan('admin:create', ['--show' => true])
            ->expectsQuestion('Email', 'me@example.com')->expectsQuestion('Password, 12 characters or more', 'a-long-password')
            ->expectsQuestion('The same password again', 'another-password')->assertFailed();
        $this->assertDatabaseEmpty('users');

        $this->artisan('admin:create')
            ->expectsQuestion('Email', 'me@example.com')->expectsQuestion('Password, 12 characters or more', 'a-long-password')
            ->expectsQuestion('The same password again', 'a-long-password')->assertSuccessful();
        $this->post('/admin/login', ['email' => 'me@example.com', 'password' => 'a-long-password'])->assertRedirect(route('admin.messages.index'));
    }

    public function test_signing_in_and_out(): void
    {
        $user = User::factory()->create(['password' => 'a-long-password']);

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'a-long-password'])->assertRedirect(route('admin.messages.index'));
        $this->assertAuthenticatedAs($user);
        $this->post('/admin/logout');
        $this->assertGuest();
    }

    public function test_opening_a_message_marks_it_read_and_it_can_be_deleted(): void
    {
        $message = Message::create(['name' => 'Mona', 'email' => 'mona@example.com', 'body' => 'Hello <b>there</b>']);
        $this->actingAs(User::factory()->create());

        $this->get('/admin/messages')->assertOk()->assertSee('Mona');
        $this->get("/admin/messages/{$message->id}")->assertOk()->assertDontSee('<b>there</b>', false);
        $this->assertNotNull($message->fresh()?->read_at);
        $this->delete("/admin/messages/{$message->id}")->assertRedirect();
        $this->assertDatabaseEmpty('messages');
    }

    public function test_a_message_moves_to_spam_and_back(): void
    {
        $message = Message::create(['name' => 'Rank Pro', 'email' => 'rank@example.com', 'body' => 'Buy this now']);
        $this->actingAs(User::factory()->create());

        $this->put("/admin/messages/{$message->id}", ['spam' => 1])->assertRedirect();
        $this->get('/admin/messages')->assertDontSee('Rank Pro')->assertSee('Spam (1)');
        $this->get('/admin/messages/spam')->assertSee('Rank Pro');
        $this->assertSame('This address sent spam before', app(SpamFilter::class)->reason(['name' => 'X', 'email' => 'rank@example.com', 'body' => 'Hello again'], tap(SpamFilter::stamp(), fn () => $this->travel(9)->seconds())));

        $this->put("/admin/messages/{$message->id}", ['spam' => 0]);
        $this->get('/admin/messages')->assertSee('Rank Pro');

        $message->update(['spam_reason' => 'Marked by you']);
        $this->delete('/admin/messages/spam')->assertRedirect();
        $this->assertDatabaseEmpty('messages');
    }

    public function test_a_new_project_takes_the_next_free_plot(): void
    {
        $this->seed(ProjectSeeder::class);
        $this->actingAs(User::factory()->create());

        $this->get('/admin/projects/create')->assertOk();
        $this->post('/admin/projects', self::PROJECT)->assertSessionHasNoErrors();

        $this->assertDatabaseHas('projects', ['slug' => 'clinic-desk', 'plot_x' => 0, 'plot_z' => 4]);
        $this->get('/')->assertSee('Clinic desk');
    }

    public function test_a_project_can_be_hidden_and_deleted(): void
    {
        $this->seed(ProjectSeeder::class);
        $this->actingAs(User::factory()->create());
        $project = Project::where('slug', 'drovox')->firstOrFail();

        $this->get("/admin/projects/{$project->id}/edit")->assertOk();
        $this->put("/admin/projects/{$project->id}", [...self::PROJECT, 'is_published' => null])->assertSessionHasNoErrors();
        $this->assertFalse($project->fresh()?->is_published);
        $this->delete("/admin/projects/{$project->id}");
        $this->assertModelMissing($project);
    }

    public function test_a_project_link_must_be_a_web_address(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/admin/projects', [...self::PROJECT, 'url' => 'javascript:alert(1)'])->assertSessionHasErrors('url');
    }
}
