<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Styles（見た目を整えるためにBootstrapをCDNから読み込む） -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .welcome-toast {
            position: fixed;
            z-index: 1050;
            top: 20px;
            left: 50%;
            width: max-content;
            max-width: calc(100vw - 32px);
            padding: 14px 22px;
            border-radius: 16px;
            color: #fff;
            background: #4e3b7a;
            box-shadow: 0 12px 32px rgb(38 27 61 / 22%);
            font-weight: 700;
            text-align: center;
            opacity: 1;
            transform: translateX(-50%);
            transition: opacity .25s ease, transform .25s ease;
        }
        .welcome-toast.is-hidden { opacity: 0; transform: translate(-50%, -10px); }
        @media (prefers-reduced-motion: reduce) {
            .welcome-toast { transition: none; }
        }
    </style>
</head>
<body class="bg-light">
    @if (session('welcome'))
        <div class="welcome-toast" id="welcome-toast" role="status"
             data-name="{{ session('welcome') }}"
             data-japanese="ようこそ、{{ session('welcome') }}さん！"
             data-vietnamese="Chào mừng, {{ session('welcome') }}!"></div>
        <script>
            (() => {
                const toast = document.getElementById('welcome-toast');
                const language = sessionStorage.getItem('todo-language') || 'ja';
                toast.textContent = language === 'vi' ? toast.dataset.vietnamese : toast.dataset.japanese;
                window.setTimeout(() => toast.classList.add('is-hidden'), 3600);
                window.setTimeout(() => toast.remove(), 4000);
            })();
        </script>
    @endif

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('todos.index') }}">{{ config('app.name') }}</a>
            <div class="d-flex align-items-center gap-3">
                @auth
                    <span class="navbar-text">{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" data-logout-form
                          data-confirm-ja="ログアウトしますか？アカウントとTODOは削除されません。"
                          data-confirm-vi="Bạn muốn đăng xuất? Tài khoản và TODO của bạn sẽ không bị xóa.">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">ログアウト</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">ログイン</a>
                    <a href="{{ route('register') }}" class="btn btn-light btn-sm">新規登録</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container" style="max-width: 720px;">
        @yield('content')
    </main>
    <script>
        document.querySelectorAll('[data-logout-form]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                const language = sessionStorage.getItem('todo-language') || 'ja';
                const message = language === 'vi' ? form.dataset.confirmVi : form.dataset.confirmJa;
                if (!window.confirm(message)) event.preventDefault();
            });
        });
    </script>
</body>
</html>