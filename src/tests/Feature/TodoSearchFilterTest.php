<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoSearchFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_todos_can_be_filtered_by_all_criteria_together(): void
    {
        $user = User::factory()->create();

        $matchingTodo = $user->todos()->create([
            'task' => 'Prepare quarterly report',
            'is_completed' => true,
            'due_date' => '2026-12-20',
            'priority' => 'high',
            'category' => 'work',
        ]);

        $user->todos()->create([
            'task' => 'Prepare another report',
            'is_completed' => false,
            'due_date' => '2026-12-20',
            'priority' => 'high',
            'category' => 'work',
        ]);
        $user->todos()->create([
            'task' => 'Prepare study report',
            'is_completed' => true,
            'due_date' => '2026-12-20',
            'priority' => 'high',
            'category' => 'study',
        ]);
        $user->todos()->create([
            'task' => 'Prepare late report',
            'is_completed' => true,
            'due_date' => '2027-01-01',
            'priority' => 'high',
            'category' => 'work',
        ]);
        $user->todos()->create([
            'task' => 'Prepare normal report',
            'is_completed' => true,
            'due_date' => '2026-12-20',
            'priority' => 'medium',
            'category' => 'work',
        ]);
        User::factory()->create()->todos()->create([
            'task' => 'Prepare private report',
            'is_completed' => true,
            'due_date' => '2026-12-20',
            'priority' => 'high',
            'category' => 'work',
        ]);

        $this->actingAs($user)
            ->get(route('todos.index', [
                'keyword' => 'quarterly',
                'filter' => 'completed',
                'due_from' => '2026-12-01',
                'due_to' => '2026-12-31',
                'priority' => 'high',
                'category' => 'work',
            ]))
            ->assertOk()
            ->assertSee($matchingTodo->task)
            ->assertDontSee('Prepare another report')
            ->assertDontSee('Prepare study report')
            ->assertDontSee('Prepare late report')
            ->assertDontSee('Prepare normal report')
            ->assertDontSee('Prepare private report');
    }

    public function test_search_form_exposes_and_preserves_combined_filter_values(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('todos.index', [
                'keyword' => 'report',
                'filter' => 'active',
                'due_from' => '2026-12-01',
                'due_to' => '2026-12-31',
                'priority' => 'high',
                'category' => 'work',
            ]))
            ->assertOk()
            ->assertSee('name="keyword"', false)
            ->assertSee('name="filter"', false)
            ->assertSee('name="due_from"', false)
            ->assertSee('name="due_to"', false)
            ->assertSee('name="priority"', false)
            ->assertSee('name="category"', false)
            ->assertSee('value="report"', false)
            ->assertSee('value="active" selected', false)
            ->assertSee('value="high" selected', false)
            ->assertSee('value="work" selected', false);
    }

    public function test_invalid_filter_values_and_reversed_due_date_range_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('todos.index'))
            ->get(route('todos.index', [
                'priority' => 'urgent',
                'due_from' => '2026-12-31',
                'due_to' => '2026-12-01',
            ]))
            ->assertRedirect(route('todos.index'))
            ->assertSessionHasErrors(['priority', 'due_to']);
    }
}
