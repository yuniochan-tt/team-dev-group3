<?php

namespace App\Http\Controllers;

use App\Http\Requests\TodoRequest;
use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TodoController extends Controller
{
    public function dashboard(Request $request)
    {
        $userTodos = $request->user()->todos();
        $totalCount = (clone $userTodos)->count();
        $activeCount = (clone $userTodos)->where('is_completed', false)->count();
        $completedCount = $totalCount - $activeCount;
        $categoryCounts = array_merge(
            array_fill_keys(array_keys(Todo::CATEGORIES), 0),
            (clone $userTodos)
                ->select('category')
                ->selectRaw('COUNT(*) as total')
                ->groupBy('category')
                ->pluck('total', 'category')
                ->all()
        );

        return view('todos.dashboard', [
            'activeCount' => $activeCount,
            'categories' => Todo::CATEGORIES,
            'categoryCounts' => $categoryCounts,
            'completedCount' => $completedCount,
            'priorities' => Todo::PRIORITIES,
            'progressPercent' => $totalCount === 0 ? 0 : (int) round($completedCount / $totalCount * 100),
            'recentTodos' => (clone $userTodos)->latest()->take(5)->get(),
            'totalCount' => $totalCount,
        ]);
    }

    public function categories(Request $request)
    {
        $categoryCounts = array_merge(
            array_fill_keys(array_keys(Todo::CATEGORIES), 0),
            $request->user()->todos()
                ->select('category')
                ->selectRaw('COUNT(*) as total')
                ->groupBy('category')
                ->pluck('total', 'category')
                ->all()
        );

        return view('todos.categories', [
            'categories' => Todo::CATEGORIES,
            'categoryCounts' => $categoryCounts,
        ]);
    }

    /**
     * TODO一覧の表示（絞り込み対応）
     */
    public function index(Request $request)
    {
        $filters = array_merge([
            'keyword' => '',
            'filter' => 'all',
            'due_from' => '',
            'due_to' => '',
            'priority' => '',
            'category' => '',
        ], $request->validate([
            'keyword' => ['nullable', 'string', 'max:255'],
            'filter' => ['sometimes', Rule::in(['all', 'active', 'completed'])],
            'due_from' => ['nullable', 'date'],
            'due_to' => ['nullable', 'date', 'after_or_equal:due_from'],
            'priority' => ['nullable', Rule::in(array_keys(Todo::PRIORITIES))],
            'category' => ['nullable', Rule::in(array_keys(Todo::CATEGORIES))],
        ]));

        $todos = $request->user()->todos()
            ->when($filters['keyword'], fn ($query, $keyword) => $query->where('task', 'like', "%{$keyword}%"))
            ->when($filters['filter'] === 'active', fn ($query) => $query->where('is_completed', false))
            ->when($filters['filter'] === 'completed', fn ($query) => $query->where('is_completed', true))
            ->when($filters['due_from'], fn ($query, $date) => $query->whereDate('due_date', '>=', $date))
            ->when($filters['due_to'], fn ($query, $date) => $query->whereDate('due_date', '<=', $date))
            ->when($filters['priority'], fn ($query, $priority) => $query->where('priority', $priority))
            ->when($filters['category'], fn ($query, $category) => $query->where('category', $category))
            ->orderByRaw('due_date IS NULL')
            ->orderBy('due_date')
            ->latest()
            ->get();

        return view('todos.index', [
            'todos' => $todos,
            'filters' => $filters,
            'categories' => Todo::CATEGORIES,
            'priorities' => Todo::PRIORITIES,
        ]);
    }

    /**
     * TODOの追加
     */
    public function store(TodoRequest $request)
    {
        $request->user()->todos()->create($request->validated());

        if ($request->input('return_to') === 'dashboard') {
            return redirect()->route('dashboard');
        }

        return redirect()->route('todos.index');
    }

    /**
     * 編集画面の表示
     */
    public function edit(Request $request, Todo $todo)
    {
        $todo = $request->user()->todos()->findOrFail($todo->id);

        return view('todos.edit', [
            'todo' => $todo,
            'categories' => Todo::CATEGORIES,
            'priorities' => Todo::PRIORITIES,
        ]);
    }

    /**
     * TODOの更新
     */
    public function update(TodoRequest $request, Todo $todo)
    {
        $todo = $request->user()->todos()->findOrFail($todo->id);
        $todo->update($request->validated());

        return redirect()->route('todos.index');
    }

    /**
     * TODOの削除
     */
    public function destroy(Request $request, Todo $todo)
    {
        $todo = $request->user()->todos()->findOrFail($todo->id);
        $todo->delete();

        return back();
    }

    /**
     * 完了／未完了の切り替え
     */
    public function toggle(Request $request, Todo $todo)
    {
        $todo = $request->user()->todos()->findOrFail($todo->id);
        $todo->update([
            'is_completed' => ! $todo->is_completed,
        ]);

        return back();
    }
}
