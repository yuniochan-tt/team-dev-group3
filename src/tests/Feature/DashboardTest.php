<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_only_the_authenticated_users_summary_and_recent_todos(): void
    {
        $user = User::factory()->create();
        $user->todos()->create(['task' => 'My active task', 'category' => 'study']);
        $user->todos()->create(['task' => 'My completed task', 'is_completed' => true]);

        User::factory()->create()->todos()->create(['task' => 'Another users private task']);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('My active task')
            ->assertSee('My completed task')
            ->assertDontSee('Another users private task')
            ->assertSee('name="return_to"', false)
            ->assertSee('value="dashboard"', false)
            ->assertSee('50%');
    }

    public function test_dashboard_quick_add_returns_to_dashboard_and_assigns_the_todo_to_the_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('todos.store'), [
                'task' => 'Quick dashboard task',
                'priority' => 'high',
                'return_to' => 'dashboard',
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('todos', [
            'task' => 'Quick dashboard task',
            'priority' => 'high',
            'user_id' => $user->id,
        ]);
    }

    public function test_category_screen_shows_counts_for_only_the_authenticated_users_todos(): void
    {
        $user = User::factory()->create();
        $user->todos()->create(['task' => 'Work item', 'category' => 'work']);
        $user->todos()->create(['task' => 'Study item', 'category' => 'study']);

        $otherUser = User::factory()->create();
        $otherUser->todos()->create(['task' => 'Other work one', 'category' => 'work']);
        $otherUser->todos()->create(['task' => 'Other work two', 'category' => 'work']);

        $this->actingAs($user)
            ->get(route('categories.index'))
            ->assertOk()
            ->assertSee('data-i18n="workDescription"', false)
            ->assertSee('href="'.route('todos.index', ['category' => 'work']).'"', false)
            ->assertSee('<strong>1</strong>', false)
            ->assertDontSee('<strong>3</strong>', false);
    }
}
