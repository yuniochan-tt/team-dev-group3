@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4">TODOリスト</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('todos.store') }}" method="POST" class="d-flex gap-2 mb-4">
    @csrf
    <input type="text" name="task" class="form-control" placeholder="やることを入力"
           value="{{ old('task') }}" maxlength="255" required>
    <input type="date" name="due_date" class="form-control" style="max-width: 11rem;"
           value="{{ old('due_date') }}">
    <select name="category" class="form-select" style="max-width: 10rem;">
        <option value="">カテゴリなし</option>
        @foreach ($categories as $value => $label)
            <option value="{{ $value }}" @selected(old('category') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    <select name="priority" class="form-select" style="max-width: 10rem;" required>
        @foreach ($priorities as $value => $label)
            <option value="{{ $value }}" @selected(old('priority', 'medium') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-primary text-nowrap">追加</button>
</form>

<h2 class="h5">やること一覧</h2>
<form method="GET" action="{{ route('todos.index') }}" class="row g-2 mb-4">
    <div class="col-md-4">
        <label for="keyword" class="form-label">キーワード</label>
        <input type="search" id="keyword" name="keyword" class="form-control"
               value="{{ $filters['keyword'] }}" placeholder="タスク名で検索">
    </div>
    <div class="col-md-2">
        <label for="filter" class="form-label">ステータス</label>
        <select id="filter" name="filter" class="form-select">
            <option value="all" @selected($filters['filter'] === 'all')>すべて</option>
            <option value="active" @selected($filters['filter'] === 'active')>未完了</option>
            <option value="completed" @selected($filters['filter'] === 'completed')>完了済み</option>
        </select>
    </div>
    <div class="col-md-2">
        <label for="due_from" class="form-label">期限（開始）</label>
        <input type="date" id="due_from" name="due_from" class="form-control"
               value="{{ $filters['due_from'] }}">
    </div>
    <div class="col-md-2">
        <label for="due_to" class="form-label">期限（終了）</label>
        <input type="date" id="due_to" name="due_to" class="form-control"
               value="{{ $filters['due_to'] }}">
    </div>
    <div class="col-md-2">
        <label for="priority" class="form-label">優先度</label>
        <select id="priority" name="priority" class="form-select">
            <option value="">すべて</option>
            @foreach ($priorities as $value => $label)
                <option value="{{ $value }}" @selected($filters['priority'] === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <label for="category-filter" class="form-label">カテゴリ</label>
        <select id="category-filter" name="category" class="form-select">
            <option value="">すべて</option>
            @foreach ($categories as $value => $label)
                <option value="{{ $value }}" @selected($filters['category'] === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-outline-primary">検索・絞り込み</button>
        <a href="{{ route('todos.index') }}" class="btn btn-outline-secondary">クリア</a>
    </div>
</form>

<ul class="list-group">
    @foreach ($todos as $todo)
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <span class="{{ $todo->is_completed ? 'text-decoration-line-through text-muted' : '' }}">
                {{ $todo->task }}
                <span class="badge {{ $todo->priority === 'high' ? 'bg-danger' : ($todo->priority === 'low' ? 'bg-secondary' : 'bg-primary') }}">
                    {{ $priorities[$todo->priority] }}
                </span>
                @if ($todo->due_date)
                    <small class="text-muted">（期限：{{ $todo->due_date->format('Y/m/d') }}）</small>
                @endif
                @if ($todo->category)
                    <span class="badge text-bg-secondary">{{ $categories[$todo->category] }}</span>
                @endif
            </span>

            <div class="d-flex gap-1">
                <form action="{{ route('todos.toggle', $todo) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-outline-success">
                        {{ $todo->is_completed ? '未完了に戻す' : '完了' }}
                    </button>
                </form>

                <a href="{{ route('todos.edit', $todo) }}" class="btn btn-sm btn-outline-secondary">編集</a>

                <form action="{{ route('todos.destroy', $todo) }}" method="POST"
                      onsubmit="return confirm('本当に削除しますか？');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">削除</button>
                </form>
            </div>
        </li>
    @endforeach
</ul>
@endsection