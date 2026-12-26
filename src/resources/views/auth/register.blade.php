@extends('layouts.auth')

@section('title', 'Todo app — 新規登録')

@section('content')
    <nav class="auth-tabs" aria-label="アカウント">
        <a class="auth-tab" href="{{ route('login') }}" data-i18n="tabLogin">ログイン</a>
        <a class="auth-tab is-active" href="{{ route('register') }}" aria-current="page" data-i18n="tabRegister">新規登録</a>
    </nav>

    <div id="register-entry">
        <div class="auth-heading">
            <h2 data-i18n="registerTitle">新しい一歩をはじめよう</h2>
            <p data-i18n="registerDescription">ニックネームとメールアドレスを登録してね。</p>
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

        <form action="{{ route('register') }}" method="POST" id="register-form" novalidate>
            @csrf

            <div class="field">
                <label for="name" data-i18n="nicknameLabel">ニックネーム</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       data-i18n-placeholder="nicknamePlaceholder" placeholder="例：さくら"
                       autocomplete="nickname" maxlength="255"
                       aria-describedby="name-client-error @error('name') name-server-error @enderror"
                       @error('name') aria-invalid="true" @enderror required>
                <p class="field-error" id="name-client-error" aria-live="polite"></p>
                @error('name') <p class="field-error" id="name-server-error" role="alert">{{ $message }}</p> @enderror
            </div>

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
                    <input type="password" id="password" name="password" autocomplete="new-password"
                           data-i18n-placeholder="passwordPlaceholder" placeholder="8文字以上"
                           aria-describedby="password-client-error @error('password') password-server-error @enderror"
                           @error('password') aria-invalid="true" @enderror required>
                    <button class="password-toggle" type="button" data-password-toggle="password" data-i18n="showPassword">表示</button>
                </div>
                <p class="field-error" id="password-client-error" aria-live="polite"></p>
                @error('password') <p class="field-error" id="password-server-error" role="alert">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="password_confirmation" data-i18n="passwordConfirmLabel">パスワード（確認）</label>
                <div class="password-wrap">
                    <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                           data-i18n-placeholder="passwordConfirmPlaceholder" placeholder="もう一度入力してね"
                           aria-describedby="password-confirmation-client-error" required>
                    <button class="password-toggle" type="button" data-password-toggle="password_confirmation" data-i18n="showPassword">表示</button>
                </div>
                <p class="field-error" id="password-confirmation-client-error" aria-live="polite"></p>
            </div>

            <button class="primary-button" type="submit" data-i18n="continueButton">確認画面へ</button>
        </form>

        <p class="auth-switch">
            <span data-i18n="alreadyHaveAccount">アカウントをお持ちの方は</span>
            <a href="{{ route('login') }}" data-i18n="loginHere">ログイン</a>
        </p>
    </div>

    <section class="confirm-screen" id="confirm-screen" aria-labelledby="confirm-title" hidden>
        <div class="auth-heading">
            <h2 id="confirm-title" data-i18n="confirmTitle">この内容で登録する？</h2>
            <p data-i18n="confirmDescription">入力した内容を確認してね。</p>
        </div>
        <div class="confirm-summary">
            <div class="summary-row">
                <span class="summary-label" data-i18n="nicknameLabel">ニックネーム</span>
                <span class="summary-value" id="confirm-name"></span>
            </div>
            <div class="summary-row">
                <span class="summary-label" data-i18n="emailLabel">メールアドレス</span>
                <span class="summary-value" id="confirm-email"></span>
            </div>
            <div class="summary-row">
                <span class="summary-label" data-i18n="passwordLabelShort">パスワード</span>
                <span class="summary-value" aria-label="Password hidden">●●●</span>
            </div>
        </div>
        <div class="confirm-actions">
            <button class="outline-button" id="back-to-form" type="button" data-i18n="backButton">戻る</button>
            <button class="primary-button" id="confirm-register" type="button" data-i18n="registerButton">登録する</button>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (() => {
            const messages = {
                ja: {
                    nickname: "ニックネームを入力してね",
                    email: "メールアドレスの形式が正しくないよ",
                    password: "パスワードは8文字以上にしてね",
                    passwordMismatch: "パスワードが一致しないよ"
                },
                vi: {
                    nickname: "Bạn hãy nhập biệt danh nhé",
                    email: "Địa chỉ email chưa đúng định dạng nhé",
                    password: "Mật khẩu cần ít nhất 8 ký tự nhé",
                    passwordMismatch: "Hai mật khẩu chưa khớp nhé"
                }
            };
            const form = document.getElementById("register-form");
            const entry = document.getElementById("register-entry");
            const confirmation = document.getElementById("confirm-screen");
            const name = document.getElementById("name");
            const email = document.getElementById("email");
            const password = document.getElementById("password");
            const passwordConfirmation = document.getElementById("password_confirmation");
            const nameError = document.getElementById("name-client-error");
            const emailError = document.getElementById("email-client-error");
            const passwordError = document.getElementById("password-client-error");
            const confirmationError = document.getElementById("password-confirmation-client-error");
            let confirmed = false;

            function setFieldError(input, output, message) {
                output.textContent = message;
                input.setAttribute("aria-invalid", String(Boolean(message)));
            }

            function validate() {
                const copy = messages[window.todoLanguage()];
                const validName = Boolean(name.value.trim());
                const validEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim());
                const validPassword = password.value.length >= 8;
                const validConfirmation = passwordConfirmation.value === password.value && Boolean(passwordConfirmation.value);
                setFieldError(name, nameError, validName ? "" : copy.nickname);
                setFieldError(email, emailError, validEmail ? "" : copy.email);
                setFieldError(password, passwordError, validPassword ? "" : copy.password);
                setFieldError(passwordConfirmation, confirmationError, validConfirmation ? "" : copy.passwordMismatch);
                return validName && validEmail && validPassword && validConfirmation;
            }

            function revalidateFilledFields() {
                if ([name, email, password, passwordConfirmation].some((input) => input.getAttribute("aria-invalid") === "true")) {
                    validate();
                }
            }

            form.addEventListener("submit", (event) => {
                if (confirmed) {
                    confirmed = false;
                    return;
                }
                event.preventDefault();
                if (!validate()) {
                    const firstInvalid = form.querySelector('[aria-invalid="true"]');
                    if (firstInvalid) firstInvalid.focus();
                    return;
                }
                document.getElementById("confirm-name").textContent = name.value.trim();
                document.getElementById("confirm-email").textContent = email.value.trim();
                entry.hidden = true;
                confirmation.hidden = false;
                document.getElementById("back-to-form").focus();
            });

            [name, email, password, passwordConfirmation].forEach((input) => {
                input.addEventListener("input", revalidateFilledFields);
                input.addEventListener("blur", revalidateFilledFields);
            });
            window.addEventListener("todo-language-changed", revalidateFilledFields);

            document.getElementById("back-to-form").addEventListener("click", () => {
                confirmation.hidden = true;
                entry.hidden = false;
                name.focus();
            });

            document.getElementById("confirm-register").addEventListener("click", () => {
                confirmed = true;
                form.requestSubmit();
            });
        })();
    </script>
@endpush
