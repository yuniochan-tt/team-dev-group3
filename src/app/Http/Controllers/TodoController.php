<?php

namespace App\Http\Controllers;

use App\Http\Requests\TodoRequest;
use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    /**
     * TODO一覧の表示（絞り込み対応）
     */
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'all');
        $category = $request->query('category');

        $todos = $request->user()->todos()
            ->when($filter === 'active', fn ($query) => $query->where('is_completed', false))
            ->when($filter === 'completed', fn ($query) => $query->where('is_completed', true))
            ->when(in_array($category, ['work', 'study', 'personal'], true), fn ($query) => $query->where('category', $category))
            ->orderByRaw('due_date IS NULL')
            ->orderBy('due_date')
            ->latest()
            ->get();

        return view('todos.index', [
            'todos' => $todos,
            'filter' => $filter,
            'category' => $category,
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
