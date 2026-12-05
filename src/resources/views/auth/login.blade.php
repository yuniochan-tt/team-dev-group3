@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4">ログイン</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('login') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="email" class="form-label">メールアドレス</label>
        <input type="email" id="email" name="email" class="form-control"
               value="{{ old('email') }}" autocomplete="email" required autofocus>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">パスワード</label>
        <input type="password" id="password" name="password" class="form-control"
               autocomplete="current-password" required>
    </div>

    <div class="form-check mb-3">
        <input type="checkbox" id="remember" name="remember" class="form-check-input">
        <label for="remember" class="form-check-label">ログイン状態を保持する</label>
    </div>

    <button type="submit" class="btn btn-primary">ログイン</button>
    <a href="{{ route('register') }}" class="btn btn-link">新規登録はこちら</a>
</form>
@endsection
