@extends('layouts.app')

@section('title', 'Todo app — TODO list')

@section('content')
    <div class="page-heading">
        <div>
            <p class="page-eyebrow">YOUR TASKS, YOUR PACE</p>
            <h1 data-i18n="listTitle">TODO一覧</h1>
            <p data-i18n="listDescription">やることを探して、優先順位をつけよう。</p>
        </div>
        <a href="{{ route('dashboard') }}" class="secondary-button" data-i18n="dashboardLink">総覽へ戻る</a>
    </div>

    @if ($errors->any())
        <div class="alert-errors" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="panel quick-add">
        <div class="panel-heading">
            <div>
                <h2 data-i18n="quickAdd">クイック追加</h2>
                <p data-i18n="quickAddDescription">思いついたことをすぐにメモしよう。</p>
            </div>
        </div>
        @include('todos._quick-add', ['returnTo' => 'todos'])
    </section>

    <section class="panel filter-panel">
        <form method="GET" action="{{ route('todos.index') }}">
            <div class="filter-grid">
                <div class="filter-field">
                    <label for="keyword" class="field-label" data-i18n="keyword">キーワード</label>
                    <input type="search" id="keyword" name="keyword"
                           data-i18n-placeholder="keywordPlaceholder" placeholder="TODOを検索"
                           value="{{ $filters['keyword'] }}">
                </div>
                <div class="filter-field">
                    <label for="filter" class="field-label" data-i18n="status">ステータス</label>
                    <select id="filter" name="filter">
                        <option value="all" @selected($filters['filter'] === 'all') data-i18n="all">すべて</option>
                        <option value="active" @selected($filters['filter'] === 'active') data-i18n="active">未完了</option>
                        <option value="completed" @selected($filters['filter'] === 'completed') data-i18n="completed">完了済み</option>
                    </select>
                </div>
                <div class="filter-field">
                    <label for="due_from" class="field-label" data-i18n="dueFrom">期限（開始）</label>
                    <input type="date" id="due_from" name="due_from" value="{{ $filters['due_from'] }}">
                </div>
                <div class="filter-field">
                    <label for="due_to" class="field-label" data-i18n="dueTo">期限（終了）</label>
                    <input type="date" id="due_to" name="due_to" value="{{ $filters['due_to'] }}">
                </div>
                <div class="filter-field">
                    <label for="filter-priority" class="field-label" data-i18n="filterPriority">優先度</label>
                    <select id="filter-priority" name="priority">
                        <option value="" @selected($filters['priority'] === '') data-i18n="all">すべて</option>
                        @foreach ($priorities as $value => $label)
                            <option value="{{ $value }}" @selected($filters['priority'] === $value) data-priority-key="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-field">
                    <label for="filter-category" class="field-label" data-i18n="filterCategory">カテゴリ</label>
                    <select id="filter-category" name="category">
                        <option value="" @selected($filters['category'] === '') data-i18n="all">すべて</option>
                        @foreach ($categories as $value => $label)
                            <option value="{{ $value }}" @selected($filters['category'] === $value)
                                    data-category-key="{{ $value }}" data-default-label="{{ $label }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="filter-actions">
                <button type="submit" class="primary-button" data-i18n="searchFilter">検索・絞り込み</button>
                <a href="{{ route('todos.index') }}" class="secondary-button" data-i18n="clear">クリア</a>
            </div>
        </form>
    </section>

    <div class="list-toolbar">
        <h2 data-i18n="allTasksHeading">やること一覧</h2>
        <span class="result-count"><strong>{{ $todos->count() }}</strong> <span data-i18n="resultCount">件表示</span></span>
    </div>

    @if ($todos->isNotEmpty())
        <div class="todo-list">
            @foreach ($todos as $todo)
                @include('todos._todo-row', ['todo' => $todo])
            @endforeach
        </div>
    @elseif ($filters['keyword'] || $filters['filter'] !== 'all' || $filters['due_from'] || $filters['due_to'] || $filters['priority'] || $filters['category'])
        <div class="empty-state">
            <strong data-i18n="noResults">条件に合うTODOがありません</strong>
            <span data-i18n="noResultsDescription">検索条件を変えるか、クリアしてください。</span>
        </div>
    @else
        <div class="empty-state">
            <strong data-i18n="noTasks">まだTODOがありません</strong>
            <span data-i18n="noTasksDescription">小さなことから、ひとつ追加してみよう。</span>
        </div>
    @endif
@endsection
