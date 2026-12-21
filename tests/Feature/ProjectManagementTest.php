<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectManagementTest extends TestCase
{
    use RefreshDatabase;

    private function owner(): User
    {
        return User::factory()->create(['is_owner' => true]);
    }

    public function test_public_portfolio_shows_saved_projects(): void
    {
        Project::create(['title' => 'Quiz App']);

        $this->get('/')->assertOk()->assertSee('Quiz App');
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/projects')->assertRedirect(route('login'));
        $this->post('/projects', ['title' => 'X'])->assertRedirect(route('login'));
    }

    public function test_non_owners_are_denied(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/projects')->assertForbidden();
        $this->post('/projects', ['title' => 'X'])->assertForbidden();
        $this->assertDatabaseCount('projects', 0);
    }

    public function test_owner_can_add_edit_and_delete_a_project(): void
    {
        $this->actingAs($this->owner());

        $this->post('/projects', ['title' => 'First', 'category' => 'Vue'])
            ->assertRedirect(route('projects.index'));
        $project = Project::firstOrFail();

        $this->put("/projects/{$project->id}", ['title' => 'Renamed'])
            ->assertRedirect(route('projects.index'));
        $this->assertSame('Renamed', $project->fresh()->title);

        $this->delete("/projects/{$project->id}")->assertRedirect(route('projects.index'));
        $this->assertDatabaseCount('projects', 0);
    }

    public function test_project_without_title_is_rejected(): void
    {
        $this->actingAs($this->owner());

        $this->post('/projects', ['title' => ''])->assertSessionHasErrors('title');
        $this->assertDatabaseCount('projects', 0);
    }

    public function test_visitors_can_send_messages_and_owner_can_mark_them_read(): void
    {
        $this->post('/contact', [
            'name' => 'Ana',
            'email' => 'ana@example.com',
            'message' => 'Hello!',
        ])->assertRedirect();

        $message = Message::firstOrFail();
        $this->assertNull($message->read_at);

        $this->actingAs($this->owner())
            ->patch("/inbox/{$message->id}/read")
            ->assertRedirect(route('inbox.index'));

        $this->assertNotNull($message->fresh()->read_at);
    }
}
