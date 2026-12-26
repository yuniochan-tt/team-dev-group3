<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoOwnershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_todo_routes(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('categories.index'))->assertRedirect(route('login'));
        $this->get(route('todos.index'))->assertRedirect(route('login'));
        $this->post(route('todos.store'), ['task' => 'Guest TODO'])->assertRedirect(route('login'));
    }

    public function test_users_only_see_their_own_todos_and_filters(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $todoA = $userA->todos()->create(['task' => 'User A TODO']);
        $todoB = $userB->todos()->create(['task' => 'User B TODO']);

        $this->actingAs($userA)
            ->get(route('todos.index'))
            ->assertOk()
            ->assertSee('User A TODO')
            ->assertDontSee('User B TODO');

        $this->actingAs($userA)
            ->get(route('todos.index', ['filter' => 'completed']))
            ->assertOk()
            ->assertDontSee('User B TODO');

        $this->assertNotNull($todoA->id);
        $this->assertNotNull($todoB->id);
    }

    public function test_user_cannot_edit_update_toggle_or_delete_another_users_todo(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $todoB = $userB->todos()->create(['task' => 'Private TODO']);

        $this->actingAs($userA);

        $this->get(route('todos.edit', $todoB))->assertNotFound();
        $this->put(route('todos.update', $todoB), ['task' => 'Changed'])->assertNotFound();
        $this->patch(route('todos.toggle', $todoB))->assertNotFound();
        $this->delete(route('todos.destroy', $todoB))->assertNotFound();

        $this->assertDatabaseHas('todos', [
            'id' => $todoB->id,
            'task' => 'Private TODO',
            'is_completed' => false,
            'user_id' => $userB->id,
        ]);
    }

    public function test_user_can_update_toggle_and_delete_their_own_todo(): void
    {
        $user = User::factory()->create();
        $todo = $user->todos()->create(['task' => 'My TODO']);

        $this->actingAs($user);

        $this->put(route('todos.update', $todo), ['task' => 'Updated TODO'])
            ->assertRedirect(route('todos.index'));

        $this->patch(route('todos.toggle', $todo))->assertRedirect();

        $this->assertDatabaseHas('todos', [
            'id' => $todo->id,
            'task' => 'Updated TODO',
            'is_completed' => true,
            'user_id' => $user->id,
        ]);

        $this->delete(route('todos.destroy', $todo))
            ->assertRedirect();

        $this->assertDatabaseMissing('todos', ['id' => $todo->id]);
    }
}
