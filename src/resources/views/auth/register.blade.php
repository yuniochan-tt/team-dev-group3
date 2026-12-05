@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4">アカウント新規登録</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('register') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label">名前</label>
        <input type="text" id="name" name="name" class="form-control"
               value="{{ old('name') }}" autocomplete="name" maxlength="255" required autofocus>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">メールアドレス</label>
        <input type="email" id="email" name="email" class="form-control"
               value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">パスワード（8文字以上）</label>
        <input type="password" id="password" name="password" class="form-control"
               autocomplete="new-password" required>
    </div>

    <div class="mb-3">
        <label for="password_confirmation" class="form-label">パスワード（確認）</label>
        <input type="password" id="password_confirmation" name="password_confirmation"
               class="form-control" autocomplete="new-password" required>
    </div>

    <button type="submit" class="btn btn-primary">登録</button>
    <a href="{{ route('login') }}" class="btn btn-link">ログインはこちら</a>
</form>
@endsection
