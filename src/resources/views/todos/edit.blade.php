@extends('layouts.app')

@section('title', 'Todo app — Edit TODO')

@section('content')
    <div class="page-heading">
        <div>
            <p class="page-eyebrow">MAKE IT YOURS</p>
            <h1 data-i18n="editTitle">TODOを編集</h1>
            <p data-i18n="editDescription">内容や優先度、期限を見直せます。</p>
        </div>
        <a href="{{ route('todos.index') }}" class="secondary-button" data-i18n="cancel">キャンセル</a>
    </div>

    <section class="panel edit-panel">
        @if ($errors->any())
            <div class="alert-errors" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('todos.update', $todo) }}" method="POST" class="edit-form">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="task" data-i18n="contentLabel">内容</label>
                <input type="text" id="task" name="task" value="{{ old('task', $todo->task) }}"
                       maxlength="255" required>
            </div>
            <div class="field">
                <label for="due_date" data-i18n="dueDate">期限</label>
                <input type="date" id="due_date" name="due_date"
                       value="{{ old('due_date', $todo->due_date?->format('Y-m-d')) }}">
            </div>
            <div class="field">
                <label for="priority" data-i18n="priority">優先度</label>
                <select id="priority" name="priority" required>
                    @foreach ($priorities as $value => $label)
                        <option value="{{ $value }}" data-priority-key="{{ $value }}" @selected(old('priority', $todo->priority) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="category" data-i18n="category">カテゴリ</label>
                <select id="category" name="category">
                    <option value="" data-i18n="categoryNone" @selected(old('category', $todo->category) === '')>カテゴリなし</option>
                    @foreach ($categories as $value => $label)
                        <option value="{{ $value }}" data-category-key="{{ $value }}" data-default-label="{{ $label }}" @selected(old('category', $todo->category) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="edit-actions">
                <button type="submit" class="primary-button" data-i18n="save">更新する</button>
                <a href="{{ route('todos.index') }}" class="secondary-button" data-i18n="cancel">キャンセル</a>
            </div>
        </form>
    </section>
@endsection
