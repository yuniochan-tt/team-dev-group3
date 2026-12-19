<?php

namespace App\Http\Requests;

use App\Models\Todo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TodoRequest extends FormRequest
{
    /**
     * このリクエストを許可するか（今回は誰でもOK）
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * バリデーションルール
     */
    public function rules(): array
    {
        return [
            'task' => ['required', 'string', 'max:255'],
            'due_date' => ['nullable', 'date'],
            'priority' => ['sometimes', 'required', Rule::in(array_keys(Todo::PRIORITIES))],
            'category' => ['sometimes', 'nullable', Rule::in(array_keys(Todo::CATEGORIES))],
        ];
    }

    /**
     * エラーメッセージ（日本語）
     */
    public function messages(): array
    {
        return [
            'task.required' => 'やることを入力してください。',
            'task.max' => 'やることは:max文字以内で入力してください。',
            'due_date.date' => '期限は正しい日付で入力してください。',
            'priority.required' => '優先度を選択してください。',
            'priority.in' => '優先度は「低」「中（通常）」「高」から選択してください。',
            'category.in' => '有効なカテゴリを選択してください。',
        ];
    }
}
