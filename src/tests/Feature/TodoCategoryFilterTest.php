<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoCategoryFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_todo_list_renders_category_filter_and_preserves_selection(): void
    {
        $user = User::factory()->create();
        $todo = $user->todos()->create(['task' => 'カテゴリ付きTODO']);

        $this->actingAs($user)
            ->get(route('todos.index', ['category' => 'work']))
            ->assertOk()
            ->assertSee('name="category"', false)
            ->assertSee('仕事')
            ->assertSee('value="work" selected', false)
            ->assertSee('value="study"', false)
            ->assertSee('value="personal"', false);

        $this->get(route('todos.edit', $todo))
            ->assertOk()
            ->assertSee('id="category"', false)
            ->assertSee('カテゴリなし');
    }
}
