<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoDeletionTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_todo_list_displays_a_delete_form_for_each_todo(): void
    {
        $todo = $this->user->todos()->create(['task' => '削除するTODO']);

        $this->get(route('todos.index'))
            ->assertOk()
            ->assertSee('action="'.route('todos.destroy', $todo).'"', false)
            ->assertSee('name="_method" value="DELETE"', false)
            ->assertSee('data-confirm-ja="このTODOを削除しますか？"', false);
    }

    public function test_deleting_a_todo_removes_only_that_todo(): void
    {
        $todoToDelete = $this->user->todos()->create(['task' => '削除するTODO']);
        $todoToKeep = $this->user->todos()->create(['task' => '残すTODO']);

        $this->from(route('todos.index'))
            ->delete(route('todos.destroy', $todoToDelete))
            ->assertRedirect(route('todos.index'));

        $this->assertDatabaseMissing('todos', ['id' => $todoToDelete->id]);
        $this->assertDatabaseHas('todos', [
            'id' => $todoToKeep->id,
            'task' => '残すTODO',
        ]);
    }

    public function test_deleting_a_nonexistent_todo_returns_not_found(): void
    {
        $this->delete(route('todos.destroy', 999))
            ->assertNotFound();
    }
}
