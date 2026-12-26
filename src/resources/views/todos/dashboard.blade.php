@extends('layouts.app')

@section('title', 'Todo app — Dashboard')

@section('content')
    <div class="page-heading">
        <div>
            <p class="page-eyebrow">YOUR STUDY SPACE</p>
            <h1 data-i18n="dashboardTitle">今日も一歩ずつ。</h1>
            <p>
                <span data-i18n="greetingPrefix">おかえりなさい、</span>{{ Auth::user()->name }}<span data-i18n="greetingSuffix">さん</span>
                <span data-i18n="dashboardSubtitle">。今日のTODOを確認しよう。</span>
            </p>
        </div>
        <div class="page-date"><span data-i18n="dateLabel">今日の日付</span> · {{ now()->format('Y/m/d') }}</div>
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

    <div class="dashboard-grid">
        <div class="dashboard-main">
            <section class="stat-grid" aria-label="TODO summary">
                <article class="panel stat-card">
                    <span class="stat-icon" aria-hidden="true">✦</span>
                    <div><strong>{{ $totalCount }}</strong><span data-i18n="totalTodos">すべてのTODO</span></div>
                </article>
                <article class="panel stat-card">
                    <span class="stat-icon" aria-hidden="true">○</span>
                    <div><strong>{{ $activeCount }}</strong><span data-i18n="unfinishedTodos">未完了</span></div>
                </article>
                <article class="panel stat-card">
                    <span class="stat-icon" aria-hidden="true">✓</span>
                    <div><strong>{{ $completedCount }}</strong><span data-i18n="completedTodos">完了</span></div>
                </article>
            </section>

            <section class="panel progress-panel">
                <div class="panel-heading">
                    <div>
                        <h2 data-i18n="progress">完了率</h2>
                        <p data-i18n="progressDescription">自分のペースで、ひとつずつ進めよう。</p>
                    </div>
                    <a href="{{ route('todos.index') }}" class="text-link" data-i18n="seeTasks">TODOを確認する</a>
                </div>
                <div class="progress-content">
                    <div class="progress-ring" style="--progress: {{ $progressPercent }}">
                        <div class="progress-ring-inner">
                            <strong>{{ $progressPercent }}%</strong>
                            <span data-i18n="progress">完了率</span>
                        </div>
                    </div>
                    <div class="progress-copy">
                        <h3 data-i18n="smallStepsTitle">小さな達成を積み重ねよう</h3>
                        <p data-i18n="smallStepsDescription">終わったTODOはチェックして、今日のがんばりを見える形に。</p>
                    </div>
                </div>
            </section>

            <section class="panel recent-panel">
                <div class="panel-heading">
                    <div><h2 data-i18n="recent">最近のTODO</h2></div>
                    <a href="{{ route('todos.index') }}" class="text-link" data-i18n="seeAll">一覧を見る</a>
                </div>
                @if ($recentTodos->isNotEmpty())
                    <div class="recent-list">
                        @foreach ($recentTodos as $todo)
                            @include('todos._todo-row', ['todo' => $todo])
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <strong data-i18n="noTasks">まだTODOがありません</strong>
                        <span data-i18n="noTasksDescription">小さなことから、ひとつ追加してみよう。</span>
                    </div>
                @endif
            </section>
        </div>

        <aside class="dashboard-side">
            <section class="panel quick-add">
                <div class="panel-heading">
                    <div>
                        <h2 data-i18n="quickAdd">クイック追加</h2>
                        <p data-i18n="quickAddDescription">思いついたことをすぐにメモしよう。</p>
                    </div>
                </div>
                @include('todos._quick-add', ['returnTo' => 'dashboard'])
            </section>

            <section class="panel recent-panel">
                <div class="panel-heading">
                    <div>
                        <h2 data-i18n="categoryTitle">カテゴリ別に見る</h2>
                        <p data-i18n="categoryDescription">TODOをテーマごとに整理しよう。</p>
                    </div>
                    <a href="{{ route('categories.index') }}" class="text-link" data-i18n="seeAll">一覧を見る</a>
                </div>
                <div class="category-shortcuts">
                    @foreach ($categories as $key => $label)
                        <a href="{{ route('todos.index', ['category' => $key]) }}" class="category-shortcut">
                            <span class="category-shortcut-icon" aria-hidden="true">{{ ['work' => '✎', 'study' => '☆', 'personal' => '♡'][$key] }}</span>
                            <span data-category-key="category{{ ucfirst($key) }}" data-default-label="{{ $label }}">{{ $label }}</span>
                            <strong>{{ $categoryCounts[$key] }}</strong>
                        </a>
                    @endforeach
                </div>
            </section>
        </aside>
    </div>
@endsection
