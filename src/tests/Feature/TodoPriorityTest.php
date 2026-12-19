<?php

namespace Tests\Feature;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoPriorityTest extends TestCase
{
    use RefreshDatabase;

    public function test_todo_forms_offer_the_three_priority_options(): void
    {
        $user = User::factory()->create();
        $todo = $user->todos()->create(['task' => '優先度を変更する']);

        $this->actingAs($user)
            ->get(route('todos.index'))
            ->assertOk()
            ->assertSee('低')
            ->assertSee('中（通常）')
            ->assertSee('高');

        $this->get(route('todos.edit', $todo))
            ->assertOk()
            ->assertSee('name="priority"', false)
            ->assertSee('中（通常）');
    }

    public function test_created_todos_default_to_normal_priority_and_can_select_another_priority(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('todos.store'), ['task' => '通常のTODO'])
            ->assertRedirect(route('todos.index'));

        $this->assertDatabaseHas('todos', [
            'task' => '通常のTODO',
            'priority' => 'medium',
            'user_id' => $user->id,
        ]);

        $this->post(route('todos.store'), [
            'task' => '重要なTODO',
            'priority' => 'high',
        ])->assertRedirect(route('todos.index'));

        $this->assertDatabaseHas('todos', [
            'task' => '重要なTODO',
            'priority' => 'high',
            'user_id' => $user->id,
        ]);
    }

    public function test_invalid_priority_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('todos.index'))
            ->post(route('todos.store'), [
                'task' => '不正な優先度',
                'priority' => 'urgent',
            ])
            ->assertRedirect(route('todos.index'))
            ->assertSessionHasErrors('priority');

        $this->assertSame(0, Todo::count());
    }

    public function test_todo_priority_can_be_updated(): void
    {
        $user = User::factory()->create();
        $todo = $user->todos()->create(['task' => '更新するTODO']);

        $this->actingAs($user)
            ->put(route('todos.update', $todo), [
                'task' => $todo->task,
                'priority' => 'low',
            ])
            ->assertRedirect(route('todos.index'));

        $this->assertDatabaseHas('todos', [
            'id' => $todo->id,
            'priority' => 'low',
        ]);
    }
}
