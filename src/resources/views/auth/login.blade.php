@extends('layouts.auth')

@section('title', 'Todo app — ログイン')

@section('content')
    <nav class="auth-tabs" aria-label="アカウント">
        <a class="auth-tab is-active" href="{{ route('login') }}" aria-current="page" data-i18n="tabLogin">ログイン</a>
        <a class="auth-tab" href="{{ route('register') }}" data-i18n="tabRegister">新規登録</a>
    </nav>

    <div class="auth-heading">
        <h2 data-i18n="loginTitle">おかえりなさい</h2>
        <p data-i18n="loginDescription">今日の「やること」を一緒に整理しよう。</p>
    </div>

    @if ($errors->any())
        <div class="server-errors" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST" id="login-form" novalidate>
        @csrf

        <div class="field">
            <label for="email" data-i18n="emailLabel">メールアドレス</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   placeholder="li@example.com" autocomplete="email" inputmode="email"
                   aria-describedby="email-client-error @error('email') email-server-error @enderror"
                   @error('email') aria-invalid="true" @enderror required>
            <p class="field-error" id="email-client-error" aria-live="polite"></p>
            @error('email') <p class="field-error" id="email-server-error" role="alert">{{ $message }}</p> @enderror
        </div>

        <div class="field">
            <label for="password" data-i18n="passwordLabel">パスワード（8文字以上）</label>
            <div class="password-wrap">
                <input type="password" id="password" name="password" autocomplete="current-password"
                       data-i18n-placeholder="passwordPlaceholder" placeholder="8文字以上"
                       aria-describedby="password-client-error @error('password') password-server-error @enderror"
                       @error('password') aria-invalid="true" @enderror required>
                <button class="password-toggle" type="button" data-password-toggle="password" data-i18n="showPassword">表示</button>
            </div>
            <p class="field-error" id="password-client-error" aria-live="polite"></p>
            @error('password') <p class="field-error" id="password-server-error" role="alert">{{ $message }}</p> @enderror
        </div>

        <label class="remember-row" for="remember">
            <input type="checkbox" id="remember" name="remember" value="1">
            <span data-i18n="rememberLabel">ログイン状態を保持する</span>
        </label>

        <button class="primary-button" type="submit" data-i18n="loginButton">ログインする</button>
    </form>

    <p class="auth-switch">
        <span data-i18n="newHere">はじめて利用する方は</span>
        <a href="{{ route('register') }}" data-i18n="createAccount">新規登録</a>
    </p>
@endsection

@push('scripts')
    <script>
        (() => {
            const messages = {
                ja: {
                    email: "メールアドレスの形式が正しくないよ",
                    password: "パスワードは8文字以上にしてね"
                },
                vi: {
                    email: "Địa chỉ email chưa đúng định dạng nhé",
                    password: "Mật khẩu cần ít nhất 8 ký tự nhé"
                }
            };
            const form = document.getElementById("login-form");
            const email = document.getElementById("email");
            const password = document.getElementById("password");
            const errors = {
                email: document.getElementById("email-client-error"),
                password: document.getElementById("password-client-error")
            };
            const isValidEmail = (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);

            function validate(input, error, message, valid) {
                error.textContent = valid ? "" : message;
                input.setAttribute("aria-invalid", String(!valid));
                return valid;
            }

            function revalidate() {
                const copy = messages[window.todoLanguage()];
                if (email.value || email.getAttribute("aria-invalid") === "true") {
                    validate(email, errors.email, copy.email, isValidEmail(email.value.trim()));
                }
                if (password.value || password.getAttribute("aria-invalid") === "true") {
                    validate(password, errors.password, copy.password, password.value.length >= 8);
                }
            }

            form.addEventListener("submit", (event) => {
                const copy = messages[window.todoLanguage()];
                const emailValid = validate(email, errors.email, copy.email, isValidEmail(email.value.trim()));
                const passwordValid = validate(password, errors.password, copy.password, password.value.length >= 8);
                if (!emailValid || !passwordValid) {
                    event.preventDefault();
                    (emailValid ? password : email).focus();
                }
            });

            [email, password].forEach((input) => {
                input.addEventListener("input", revalidate);
                input.addEventListener("blur", revalidate);
            });
            window.addEventListener("todo-language-changed", revalidate);
        })();
    </script>
@endpush
