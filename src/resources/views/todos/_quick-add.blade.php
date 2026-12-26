<form action="{{ route('todos.store') }}" method="POST" class="quick-add-form">
    @csrf
    <input type="hidden" name="return_to" value="{{ $returnTo }}">

    <div class="field">
        <label for="quick-task-{{ $returnTo }}" data-i18n="taskLabel">やること</label>
        <input type="text" id="quick-task-{{ $returnTo }}" name="task"
               data-i18n-placeholder="addTask" placeholder="やることを入力"
               value="{{ old('task') }}" maxlength="255" required>
    </div>
    <div class="field">
        <label for="quick-due-{{ $returnTo }}" data-i18n="dueDate">期限</label>
        <input type="date" id="quick-due-{{ $returnTo }}" name="due_date" value="{{ old('due_date') }}">
    </div>
    <div class="field">
        <label for="quick-category-{{ $returnTo }}" data-i18n="category">カテゴリ</label>
        <select id="quick-category-{{ $returnTo }}" name="category">
            <option value="" data-i18n="categoryNone">カテゴリなし</option>
            @foreach ($categories as $value => $label)
                <option value="{{ $value }}" data-category-key="{{ $value }}" data-default-label="{{ $label }}" @selected(old('category') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label for="quick-priority-{{ $returnTo }}" data-i18n="priority">優先度</label>
        <select id="quick-priority-{{ $returnTo }}" name="priority" required>
            @foreach ($priorities as $value => $label)
                <option value="{{ $value }}" data-priority-key="{{ $value }}" @selected(old('priority', 'medium') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="primary-button quick-add-submit" data-i18n="addTodo">追加</button>
</form>
