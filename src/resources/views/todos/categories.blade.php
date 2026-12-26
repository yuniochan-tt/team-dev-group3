@extends('layouts.app')

@section('title', 'Todo app — Categories')

@section('content')
    <div class="page-heading">
        <div>
            <p class="page-eyebrow">ORGANIZE YOUR TASKS</p>
            <h1 data-i18n="categoryTitle">カテゴリ別に見る</h1>
            <p data-i18n="categoryDescription">カテゴリごとにTODOを見渡せます。</p>
        </div>
    </div>

    <section class="category-grid" aria-label="Todo categories">
        @foreach ($categories as $key => $label)
            @php
                $categoryTranslationKey = ['work' => 'categoryWork', 'study' => 'categoryStudy', 'personal' => 'categoryPersonal'][$key];
                $descriptionKey = ['work' => 'workDescription', 'study' => 'studyDescription', 'personal' => 'personalDescription'][$key];
                $icon = ['work' => '✎', 'study' => '☆', 'personal' => '♡'][$key];
            @endphp
            <article class="panel category-card">
                <span class="category-icon" aria-hidden="true">{{ $icon }}</span>
                <h2 data-i18n="{{ $categoryTranslationKey }}">{{ $label }}</h2>
                <p data-i18n="{{ $descriptionKey }}">
                    {{ ['work' => '授業やアルバイト、提出物など。', 'study' => '勉強や試験の準備。', 'personal' => '自分のための予定や習慣。'][$key] }}
                </p>
                <div class="category-total">
                    <strong>{{ $categoryCounts[$key] }}</strong>
                    <span data-i18n="taskCount">件のTODO</span>
                </div>
                <a href="{{ route('todos.index', ['category' => $key]) }}" class="text-link">
                    <span data-i18n="seeCategoryTasks">このカテゴリのTODOを見る</span> →
                </a>
            </article>
        @endforeach
    </section>
@endsection
