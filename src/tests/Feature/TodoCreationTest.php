<?php

namespace Tests\Feature;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoCreationTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_todo_list_displays_the_creation_form(): void
    {
        $this->get('/todos')
            ->assertOk()
            ->assertSee('name="task"', false)
            ->assertSee('action="'.route('todos.store').'"', false)
            ->assertSee('_token', false);
    }

    public function test_todo_can_be_created_and_is_shown_in_the_list(): void
    {
        $otherUser = User::factory()->create();

        $this->post(route('todos.store'), [
            'task' => '英語の宿題をやる',
            'user_id' => $otherUser->id,
        ])->assertRedirect(route('todos.index'));

        $this->assertDatabaseHas('todos', [
            'task' => '英語の宿題をやる',
            'user_id' => $this->user->id,
        ]);

        $this->assertDatabaseMissing('todos', [
            'task' => '英語の宿題をやる',
            'user_id' => $otherUser->id,
        ]);

        $this->get(route('todos.index'))
            ->assertOk()
            ->assertSee('英語の宿題をやる');
    }

    public function test_todo_task_is_required_and_limited_to_255_characters(): void
    {
        $this->from(route('todos.index'))
            ->post(route('todos.store'), ['task' => ''])
            ->assertRedirect(route('todos.index'))
            ->assertSessionHasErrors('task');

        $this->from(route('todos.index'))
            ->post(route('todos.store'), ['task' => str_repeat('a', 256)])
            ->assertRedirect(route('todos.index'))
            ->assertSessionHasErrors('task');

        $this->assertSame(0, Todo::count());
    }

    public function test_todo_can_be_created_with_category(): void
    {
        $this->post(route('todos.store'), [
            'task' => '資料を準備する',
            'category' => 'work',
        ])->assertRedirect(route('todos.index'));

        $this->assertDatabaseHas('todos', [
            'task' => '資料を準備する',
            'category' => 'work',
            'user_id' => $this->user->id,
        ]);

        $this->get(route('todos.index'))
            ->assertOk()
            ->assertSee('仕事');
    }

    public function test_todo_category_can_be_filtered_and_updated(): void
    {
        $workTodo = $this->user->todos()->create([
            'task' => '仕事のタスク',
            'category' => 'work',
        ]);
        $studyTodo = $this->user->todos()->create([
            'task' => '学習のタスク',
            'category' => 'study',
        ]);

        $this->get(route('todos.index', ['category' => 'work']))
            ->assertOk()
            ->assertSee('仕事のタスク')
            ->assertDontSee('学習のタスク');

        $this->put(route('todos.update', $workTodo), [
            'task' => '仕事のタスク（変更）',
            'category' => 'personal',
        ])->assertRedirect(route('todos.index'));

        $this->assertDatabaseHas('todos', [
            'id' => $workTodo->id,
            'task' => '仕事のタスク（変更）',
            'category' => 'personal',
        ]);

        $this->assertSame('study', $studyTodo->category);
    }

    public function test_todo_category_must_be_a_supported_value(): void
    {
        $this->from(route('todos.index'))
            ->post(route('todos.store'), [
                'task' => '不正なカテゴリ',
                'category' => 'other',
            ])
            ->assertRedirect(route('todos.index'))
            ->assertSessionHasErrors('category');

        $this->assertDatabaseMissing('todos', ['task' => '不正なカテゴリ']);
    }
}
