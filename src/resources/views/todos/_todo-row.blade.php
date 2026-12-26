<article class="todo-row">
    <form action="{{ route('todos.toggle', $todo) }}" method="POST" class="todo-toggle-form">
        @csrf
        @method('PATCH')
        <button type="submit" class="todo-check {{ $todo->is_completed ? 'is-complete' : '' }}"
                aria-label="{{ $todo->is_completed ? '未完了に戻す' : '完了にする' }}"
                data-i18n-aria="{{ $todo->is_completed ? 'markActive' : 'markComplete' }}">
            @if ($todo->is_completed)
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m3 8 3.2 3.2L13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            @endif
        </button>
    </form>
    <div class="todo-copy">
        <p class="todo-title {{ $todo->is_completed ? 'is-complete' : '' }}">{{ $todo->task }}</p>
        <div class="todo-meta">
            <span class="meta-chip {{ $todo->priority === 'high' ? 'priority-high' : ($todo->priority === 'low' ? 'priority-low' : '') }}"
                  data-priority-key="{{ $todo->priority }}">{{ $priorities[$todo->priority] }}</span>
            @if ($todo->category)
                <span class="meta-chip" data-category-key="{{ $todo->category }}" data-default-label="{{ $categories[$todo->category] }}">{{ $categories[$todo->category] }}</span>
            @endif
            @if ($todo->due_date)
                <span class="meta-chip"><span data-i18n="dueDate">期限</span>: {{ $todo->due_date->format('Y/m/d') }}</span>
            @endif
        </div>
    </div>
    <div class="todo-actions">
        <a href="{{ route('todos.edit', $todo) }}" class="icon-link" aria-label="編集" data-i18n-aria="edit">↗</a>
        <form action="{{ route('todos.destroy', $todo) }}" method="POST" data-delete-form
              data-confirm-ja="このTODOを削除しますか？"
              data-confirm-vi="Bạn muốn xóa TODO này chứ?">
            @csrf
            @method('DELETE')
            <button type="submit" class="icon-button" aria-label="削除" data-i18n-aria="delete">×</button>
        </form>
    </div>
</article>
