<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f6f3e9">
    <title>@yield('title', 'Todo app')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=M+PLUS+Rounded+1c:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            --page: #f6f3e9;
            --surface: #fffdf7;
            --surface-soft: #f1edf9;
            --ink: #30264a;
            --muted: #7d7593;
            --purple: #6f54bb;
            --purple-dark: #4a347e;
            --purple-pale: #e9e1ff;
            --line: #e8e2f3;
            --warning: #d9573d;
            --shadow: 0 14px 38px rgb(66 45 112 / 9%);
            font-family: "M PLUS Rounded 1c", "Hiragino Maru Gothic ProN", "Yu Gothic", sans-serif;
        }

        * { box-sizing: border-box; }
        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            padding: 0 28px max(28px, env(safe-area-inset-bottom));
            color: var(--ink);
            background:
                radial-gradient(circle at 8% 20%, rgb(255 255 255 / 75%) 0 3px, transparent 4px),
                var(--page);
        }

        button, input, select { font: inherit; }
        a { color: inherit; }
        button:focus-visible, a:focus-visible, input:focus-visible, select:focus-visible {
            outline: 3px solid #a88cf0;
            outline-offset: 3px;
        }

        .app-header {
            position: sticky;
            z-index: 5;
            top: 0;
            margin: 0 -28px 32px;
            border-bottom: 1px solid rgb(106 84 160 / 10%);
            background: rgb(255 253 247 / 92%);
            backdrop-filter: blur(14px);
        }

        .app-header-inner {
            display: flex;
            width: min(100%, 1320px);
            min-height: 76px;
            align-items: center;
            gap: 34px;
            margin: 0 auto;
            padding: 0 28px;
        }

        .app-brand {
            display: inline-flex;
            flex: 0 0 auto;
            align-items: center;
            gap: 11px;
            color: var(--purple-dark);
            font-size: 20px;
            font-weight: 800;
            text-decoration: none;
        }

        .app-brand-mark {
            display: grid;
            width: 40px;
            height: 40px;
            place-items: center;
            border-radius: 14px;
            color: white;
            background: linear-gradient(145deg, #8069cb, #573d98);
            box-shadow: 0 6px 14px rgb(84 61 145 / 20%);
        }

        .app-brand-mark svg { width: 23px; height: 23px; }
        .main-nav { display: flex; align-items: center; gap: 8px; }
        .main-nav a {
            padding: 10px 15px;
            border-radius: 12px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: color .16s ease, background-color .16s ease;
        }

        .main-nav a:hover, .main-nav a.is-active { color: var(--purple-dark); background: var(--surface-soft); }
        .header-spacer { flex: 1; }
        .header-tools { display: flex; align-items: center; gap: 8px; }
        .tool-button {
            min-height: 40px;
            padding: 0 14px;
            border: 1px solid var(--line);
            border-radius: 999px;
            color: var(--purple-dark);
            background: var(--surface);
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .user-name { max-width: 180px; overflow: hidden; color: var(--muted); font-size: 13px; text-overflow: ellipsis; white-space: nowrap; }
        .logout-form { margin: 0; }
        .logout-button {
            min-height: 40px;
            padding: 0 15px;
            border: 0;
            border-radius: 12px;
            color: white;
            background: var(--purple-dark);
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .app-main { width: min(100%, 1180px); min-height: calc(100vh - 160px); margin: 0 auto; }
        .page-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; margin: 0 0 24px; }
        .page-eyebrow { margin: 0 0 7px; color: var(--purple); font-size: 11px; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; }
        .page-heading h1 { margin: 0; font-size: clamp(25px, 3vw, 34px); font-weight: 800; line-height: 1.35; }
        .page-heading p { margin: 7px 0 0; color: var(--muted); font-size: 13px; line-height: 1.7; }
        .page-date { padding: 10px 15px; border-radius: 14px; color: var(--purple-dark); background: var(--surface); font-size: 12px; font-weight: 700; white-space: nowrap; }

        .welcome-toast {
            position: fixed;
            z-index: 20;
            top: max(18px, env(safe-area-inset-top));
            left: 50%;
            width: max-content;
            max-width: calc(100vw - 32px);
            padding: 14px 22px;
            border-radius: 16px;
            color: #fff;
            background: #4e3b7a;
            box-shadow: var(--shadow);
            font-size: 14px;
            font-weight: 700;
            text-align: center;
            transform: translateX(-50%);
            transition: opacity .25s ease, transform .25s ease;
        }

        .welcome-toast.is-hidden { opacity: 0; transform: translate(-50%, -10px); }
        .alert-errors { margin-bottom: 18px; padding: 14px 18px; border-radius: 14px; color: var(--warning); background: #fff1e9; font-size: 13px; }
        .alert-errors ul { margin: 0; padding-left: 18px; }

        .panel {
            border: 1px solid rgb(106 84 160 / 8%);
            border-radius: 22px;
            background: var(--surface);
            box-shadow: var(--shadow);
        }

        .panel-heading { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 18px; }
        .panel-heading h2 { margin: 0; font-size: 17px; font-weight: 800; }
        .panel-heading p { margin: 5px 0 0; color: var(--muted); font-size: 12px; }
        .text-link { color: var(--purple); font-size: 12px; font-weight: 800; text-decoration: none; white-space: nowrap; }
        .text-link:hover { text-decoration: underline; }

        .dashboard-grid { display: grid; grid-template-columns: minmax(0, 1.55fr) minmax(290px, .85fr); gap: 22px; }
        .dashboard-main, .dashboard-side { display: grid; align-content: start; gap: 22px; }
        .stat-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
        .stat-card { display: flex; min-height: 112px; align-items: center; gap: 15px; padding: 20px; }
        .stat-icon {
            display: grid;
            width: 46px;
            height: 46px;
            flex: 0 0 46px;
            place-items: center;
            border-radius: 16px;
            color: var(--purple-dark);
            background: var(--surface-soft);
            font-size: 20px;
            font-weight: 800;
        }
        .stat-card strong { display: block; font-size: 25px; font-weight: 800; line-height: 1.15; }
        .stat-card span:last-child { display: block; margin-top: 5px; color: var(--muted); font-size: 11px; font-weight: 700; }
        .progress-panel { padding: 24px; }
        .progress-content { display: flex; align-items: center; gap: 24px; }
        .progress-ring {
            display: grid;
            width: 112px;
            height: 112px;
            flex: 0 0 112px;
            place-items: center;
            border-radius: 50%;
            background: conic-gradient(var(--purple) calc(var(--progress) * 1%), var(--surface-soft) 0);
        }
        .progress-ring-inner { display: grid; width: 88px; height: 88px; place-content: center; border-radius: 50%; background: var(--surface); text-align: center; }
        .progress-ring-inner strong { font-size: 22px; line-height: 1.1; }
        .progress-ring-inner span { margin-top: 4px; color: var(--muted); font-size: 10px; font-weight: 700; }
        .progress-copy h3 { margin: 0; font-size: 15px; font-weight: 800; }
        .progress-copy p { margin: 7px 0 0; color: var(--muted); font-size: 12px; line-height: 1.75; }

        .quick-add { padding: 24px; }
        .quick-add-form { display: grid; grid-template-columns: minmax(180px, 1.7fr) minmax(130px, 1fr) minmax(130px, 1fr) minmax(130px, 1fr) auto; gap: 10px; align-items: end; }
        .field label { display: block; margin: 0 0 7px; color: var(--muted); font-size: 11px; font-weight: 800; }
        .filter-field .field-label { display: block; margin: 0 0 7px; color: var(--muted); font-size: 11px; font-weight: 800; }
        .field input, .field select, .filter-field input, .filter-field select {
            width: 100%;
            min-height: 46px;
            padding: 0 12px;
            border: 1px solid var(--line);
            border-radius: 12px;
            color: var(--ink);
            background: var(--surface);
            font-size: 12px;
        }
        .field input::placeholder, .filter-field input::placeholder { color: #a29bb2; }
        .primary-button, .secondary-button {
            display: inline-flex;
            min-height: 46px;
            align-items: center;
            justify-content: center;
            padding: 0 17px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
        }
        .primary-button { border: 0; color: #fff; background: linear-gradient(135deg, #775dca, #5d43a0); box-shadow: 0 6px 14px rgb(93 67 160 / 18%); }
        .primary-button:hover { color: #fff; box-shadow: 0 8px 18px rgb(93 67 160 / 25%); }
        .secondary-button { border: 1px solid var(--line); color: var(--purple-dark); background: var(--surface); }

        .recent-list, .todo-list { display: grid; gap: 10px; }
        .recent-panel { padding: 24px; }
        .todo-row {
            display: grid;
            grid-template-columns: auto minmax(0, 1fr) auto;
            align-items: center;
            gap: 13px;
            padding: 14px 15px;
            border: 1px solid var(--line);
            border-radius: 15px;
            background: var(--surface);
        }
        .todo-toggle-form { margin: 0; }
        .todo-check {
            display: grid;
            width: 22px;
            height: 22px;
            place-items: center;
            border: 1.5px solid #b7abd2;
            border-radius: 8px;
            color: white;
            background: transparent;
            cursor: pointer;
        }
        .todo-check.is-complete { border-color: var(--purple); background: var(--purple); }
        .todo-check svg { width: 14px; height: 14px; }
        .todo-title { margin: 0; font-size: 13px; font-weight: 700; overflow-wrap: anywhere; }
        .todo-title.is-complete { color: var(--muted); text-decoration: line-through; }
        .todo-meta { display: flex; flex-wrap: wrap; gap: 7px; margin-top: 7px; }
        .meta-chip { display: inline-flex; min-height: 23px; align-items: center; padding: 2px 9px; border-radius: 999px; color: var(--purple-dark); background: var(--surface-soft); font-size: 10px; font-weight: 700; }
        .priority-high { color: #8b3f34; background: #fff0e9; }
        .priority-low { color: #716a80; background: #f1eff5; }
        .todo-actions { display: flex; align-items: center; gap: 7px; }
        .icon-link, .icon-button {
            display: inline-grid;
            min-width: 34px;
            min-height: 34px;
            place-items: center;
            border: 1px solid var(--line);
            border-radius: 10px;
            color: var(--purple-dark);
            background: var(--surface);
            font-size: 12px;
            text-decoration: none;
            cursor: pointer;
        }
        .icon-button { color: var(--muted); }
        .empty-state { padding: 38px 24px; border: 1px dashed #cfc5e4; border-radius: 18px; color: var(--muted); text-align: center; }
        .empty-state strong { display: block; margin-bottom: 7px; color: var(--purple-dark); font-size: 15px; }

        .filter-panel { padding: 22px; margin-bottom: 18px; }
        .filter-grid { display: grid; grid-template-columns: minmax(180px, 1.4fr) repeat(5, minmax(110px, 1fr)); gap: 10px; align-items: end; }
        .filter-actions { display: flex; gap: 8px; margin-top: 14px; }
        .list-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin: 24px 0 14px; }
        .list-toolbar h2 { margin: 0; font-size: 18px; font-weight: 800; }
        .result-count { color: var(--muted); font-size: 12px; font-weight: 700; }

        .category-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
        .category-card { position: relative; overflow: hidden; padding: 24px; }
        .category-card::after { position: absolute; top: -30px; right: -28px; width: 100px; height: 100px; border-radius: 50%; background: var(--surface-soft); content: ""; opacity: .85; }
        .category-icon { position: relative; z-index: 1; display: grid; width: 48px; height: 48px; place-items: center; border-radius: 16px; color: var(--purple-dark); background: var(--surface-soft); font-size: 19px; font-weight: 800; }
        .category-card h2 { position: relative; z-index: 1; margin: 22px 0 5px; font-size: 17px; font-weight: 800; }
        .category-card p { position: relative; z-index: 1; margin: 0 0 20px; color: var(--muted); font-size: 12px; }
        .category-card .text-link { position: relative; z-index: 1; }
        .category-total { position: relative; z-index: 1; display: flex; align-items: baseline; gap: 6px; margin: 15px 0 20px; }
        .category-total strong { font-size: 30px; font-weight: 800; }
        .category-total span { color: var(--muted); font-size: 11px; }
        .category-shortcuts { display: grid; gap: 8px; }
        .category-shortcut {
            display: grid;
            grid-template-columns: 34px minmax(0, 1fr) auto;
            min-height: 52px;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border: 1px solid var(--line);
            border-radius: 14px;
            color: var(--ink);
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }
        .category-shortcut:hover { border-color: #c7b8e8; background: var(--surface-soft); }
        .category-shortcut-icon { display: grid; width: 32px; height: 32px; place-items: center; border-radius: 11px; color: var(--purple-dark); background: var(--surface-soft); font-size: 15px; }
        .category-shortcut strong { color: var(--purple); font-size: 14px; }
        .dashboard-side .quick-add-form { grid-template-columns: 1fr 1fr; }
        .dashboard-side .quick-add-form .field:first-child,
        .dashboard-side .quick-add-form .quick-add-submit { grid-column: 1 / -1; }

        .edit-panel { max-width: 760px; padding: 28px; }
        .edit-form { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .edit-form .field:first-child, .edit-actions { grid-column: 1 / -1; }
        .edit-form .field input, .edit-form .field select { min-height: 50px; font-size: 13px; }
        .edit-actions { display: flex; gap: 10px; margin-top: 5px; }

        @media (max-width: 1080px) {
            .quick-add-form { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .quick-add-form .field:first-child { grid-column: 1 / -1; }
            .filter-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .filter-field:first-child { grid-column: 1 / -1; }
        }
        @media (max-width: 820px) {
            body { padding-right: 18px; padding-left: 18px; }
            .app-header { margin-right: -18px; margin-left: -18px; }
            .app-header-inner { flex-wrap: wrap; gap: 12px 20px; padding: 12px 18px; }
            .main-nav { order: 3; width: 100%; }
            .main-nav a { flex: 1; padding: 9px 10px; text-align: center; }
            .header-spacer { flex: 1; }
            .dashboard-grid { grid-template-columns: 1fr; }
            .dashboard-side { grid-template-columns: 1fr 1fr; align-items: start; }
            .category-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 560px) {
            body { padding-right: 14px; padding-left: 14px; }
            .app-header { margin-right: -14px; margin-left: -14px; margin-bottom: 22px; }
            .app-header-inner { padding-right: 14px; padding-left: 14px; }
            .app-brand { font-size: 17px; }
            .app-brand-mark { width: 36px; height: 36px; }
            .tool-button { min-height: 36px; padding: 0 10px; font-size: 11px; }
            .user-name { display: none; }
            .logout-button { min-height: 36px; padding: 0 11px; font-size: 11px; }
            .main-nav { gap: 3px; }
            .main-nav a { padding: 8px 5px; font-size: 11px; }
            .app-main { min-height: calc(100vh - 150px); }
            .page-heading { align-items: flex-start; margin-bottom: 19px; }
            .page-heading h1 { font-size: 25px; }
            .page-heading p { max-width: 30ch; font-size: 12px; }
            .page-date { padding: 8px 10px; font-size: 10px; }
            .stat-grid { gap: 8px; }
            .stat-card { min-height: 92px; flex-direction: column; align-items: flex-start; gap: 8px; padding: 12px; }
            .stat-icon { width: 32px; height: 32px; flex-basis: 32px; border-radius: 11px; font-size: 15px; }
            .stat-card strong { font-size: 19px; }
            .stat-card span:last-child { margin-top: 2px; font-size: 9px; }
            .dashboard-side { grid-template-columns: 1fr; }
            .progress-panel, .quick-add, .recent-panel { padding: 19px; }
            .progress-content { gap: 16px; }
            .progress-ring { width: 88px; height: 88px; flex-basis: 88px; }
            .progress-ring-inner { width: 68px; height: 68px; }
            .progress-ring-inner strong { font-size: 18px; }
            .quick-add-form { grid-template-columns: 1fr 1fr; gap: 9px; }
            .quick-add-form .field:first-child, .quick-add-form .quick-add-submit { grid-column: 1 / -1; }
            .field input, .field select { min-height: 44px; }
            .quick-add-submit { width: 100%; }
            .filter-panel { padding: 16px; }
            .filter-grid { grid-template-columns: 1fr 1fr; gap: 9px; }
            .filter-field:first-child { grid-column: 1 / -1; }
            .list-toolbar { margin-top: 21px; }
            .todo-row { grid-template-columns: auto minmax(0, 1fr); gap: 10px; padding: 12px; }
            .todo-actions { grid-column: 2; justify-content: flex-end; }
            .todo-actions form { margin: 0; }
            .category-grid { grid-template-columns: 1fr; gap: 12px; }
            .category-card { padding: 20px; }
            .category-card h2 { margin-top: 16px; }
            .edit-panel { padding: 20px; }
            .edit-form { grid-template-columns: 1fr; gap: 14px; }
            .edit-form .field:first-child, .edit-actions { grid-column: auto; }
            .edit-actions > * { flex: 1; }
        }
        @media (prefers-color-scheme: dark) {
            :root:not([data-theme="light"]) {
                color-scheme: dark;
                --page: #191522;
                --surface: #272133;
                --surface-soft: #332b43;
                --ink: #f5f0ff;
                --muted: #b9afca;
                --purple: #c0a9ff;
                --purple-dark: #e4d8ff;
                --purple-pale: #3a3150;
                --line: #453b58;
                --warning: #ff9278;
                --shadow: 0 14px 38px rgb(0 0 0 / 24%);
            }
        }
        :root[data-theme="dark"] {
            color-scheme: dark;
            --page: #191522;
            --surface: #272133;
            --surface-soft: #332b43;
            --ink: #f5f0ff;
            --muted: #b9afca;
            --purple: #c0a9ff;
            --purple-dark: #e4d8ff;
            --purple-pale: #3a3150;
            --line: #453b58;
            --warning: #ff9278;
            --shadow: 0 14px 38px rgb(0 0 0 / 24%);
        }
        :root[data-theme="light"] { color-scheme: light; }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>
<body>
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

    <header class="app-header">
        <div class="app-header-inner">
            <a class="app-brand" href="{{ route('dashboard') }}">
                <span class="app-brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="m5 12 4.2 4.2L19 6.5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <span>Todo app</span>
            </a>
            <nav class="main-nav" aria-label="Main navigation">
                <a href="{{ route('dashboard') }}" @class(['is-active' => request()->routeIs('dashboard')]) data-i18n="navDashboard">概要</a>
                <a href="{{ route('todos.index') }}" @class(['is-active' => request()->routeIs('todos.*')]) data-i18n="navTodos">TODO一覧</a>
                <a href="{{ route('categories.index') }}" @class(['is-active' => request()->routeIs('categories.*')]) data-i18n="navCategories">カテゴリ</a>
            </nav>
            <span class="header-spacer"></span>
            <div class="header-tools">
                <button class="tool-button" id="language-toggle" type="button" aria-label="Switch language">日本語 / VI</button>
                <button class="tool-button" id="theme-toggle" type="button" aria-label="Toggle dark mode">☾</button>
                @auth
                    <span class="user-name">{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="logout-form" data-logout-form
                          data-confirm-ja="ログアウトしますか？アカウントとTODOは削除されません。"
                          data-confirm-vi="Bạn muốn đăng xuất? Tài khoản và TODO của bạn sẽ không bị xóa.">
                        @csrf
                        <button type="submit" class="logout-button" data-i18n="logout">ログアウト</button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <main class="app-main">
        @yield('content')
    </main>

    <script>
        (() => {
            const translations = {
                ja: {
                    navDashboard: "概要", navTodos: "TODO一覧", navCategories: "カテゴリ", logout: "ログアウト",
                    themeLabel: "ダークモード切替", themeLight: "☾", themeDark: "☀",
                    search: "検索", clear: "クリア", all: "すべて", active: "未完了", completed: "完了済み",
                    dueDate: "期限", noDueDate: "期限なし", priority: "優先度", category: "カテゴリ",
                    low: "低", medium: "中（通常）", high: "高", work: "仕事", study: "学習", personal: "個人",
                    markComplete: "完了にする", markActive: "未完了に戻す", edit: "編集", delete: "削除",
                    noTasks: "まだTODOがありません", noTasksDescription: "小さなことから、ひとつ追加してみよう。",
                    noResults: "条件に合うTODOがありません", noResultsDescription: "検索条件を変えるか、クリアしてください。",
                    today: "今日", total: "すべて", toDo: "未完了", done: "完了",
                    recent: "最近のTODO", seeAll: "一覧を見る", quickAdd: "クイック追加",
                    quickAddDescription: "思いついたことをすぐにメモしよう。", addTask: "やることを入力", taskLabel: "やること",
                    addTodo: "TODOを追加", progress: "完了率", progressDescription: "自分のペースで、ひとつずつ進めよう。",
                    categoryDescription: "カテゴリごとにTODOを見渡せます。", taskCount: "件のTODO",
                    workDescription: "授業やアルバイト、提出物など。", studyDescription: "勉強や試験の準備。", personalDescription: "自分のための予定や習慣。",
                    listTitle: "TODO一覧", listDescription: "やることを探して、優先順位をつけよう。",
                    keyword: "キーワード", status: "ステータス", dueFrom: "期限（開始）", dueTo: "期限（終了）",
                    filterPriority: "優先度", filterCategory: "カテゴリ", searchFilter: "検索・絞り込み",
                    keywordPlaceholder: "TODOを検索", allTasksHeading: "やること一覧",
                    resultCount: "件表示", editTitle: "TODOを編集", contentLabel: "内容", editDescription: "内容や優先度、期限を見直せます。",
                    categoryNone: "カテゴリなし", save: "更新する", cancel: "キャンセル",
                    dateLabel: "今日の日付", dashboardTitle: "今日も一歩ずつ。", dashboardSubtitle: "。今日のTODOを確認しよう。",
                    greetingPrefix: "おかえりなさい、", greetingSuffix: "さん", totalTodos: "すべてのTODO",
                    unfinishedTodos: "未完了", completedTodos: "完了", smallStepsTitle: "小さな達成を積み重ねよう",
                    smallStepsDescription: "終わったTODOはチェックして、今日のがんばりを見える形に。",
                    seeTasks: "TODOを確認する", categoryTitle: "カテゴリ別に見る",
                    categoryWork: "学校・仕事", categoryStudy: "勉強", categoryPersonal: "個人",
                    seeCategoryTasks: "このカテゴリのTODOを見る", dashboardLink: "概要へ戻る",
                    welcome: "ようこそ、"
                },
                vi: {
                    navDashboard: "Tổng quan", navTodos: "Danh sách TODO", navCategories: "Danh mục", logout: "Đăng xuất",
                    themeLabel: "Đổi giao diện sáng/tối", themeLight: "☾", themeDark: "☀",
                    search: "Tìm", clear: "Xóa lọc", all: "Tất cả", active: "Chưa xong", completed: "Đã hoàn thành",
                    dueDate: "Hạn chót", noDueDate: "Không có hạn", priority: "Ưu tiên", category: "Danh mục",
                    low: "Thấp", medium: "Vừa", high: "Cao", work: "Công việc", study: "Học tập", personal: "Cá nhân",
                    markComplete: "Đánh dấu xong", markActive: "Đánh dấu chưa xong", edit: "Sửa", delete: "Xóa",
                    noTasks: "Chưa có TODO nào", noTasksDescription: "Hãy bắt đầu bằng một việc nhỏ nhé.",
                    noResults: "Không tìm thấy TODO phù hợp", noResultsDescription: "Thử đổi điều kiện tìm kiếm hoặc xóa bộ lọc.",
                    today: "Hôm nay", total: "Tất cả", toDo: "Chưa xong", done: "Đã xong",
                    recent: "TODO gần đây", seeAll: "Xem tất cả", quickAdd: "Thêm nhanh",
                    quickAddDescription: "Ghi lại ngay khi bạn vừa nghĩ ra.", addTask: "Nhập việc cần làm", taskLabel: "Việc cần làm",
                    addTodo: "Thêm TODO", progress: "Tiến độ", progressDescription: "Cứ tiến từng bước theo nhịp của bạn.",
                    categoryDescription: "Xem và lọc việc theo từng danh mục.", taskCount: "TODO",
                    workDescription: "Lớp học, làm thêm và bài cần nộp.", studyDescription: "Việc học và ôn thi.", personalDescription: "Kế hoạch và thói quen cá nhân.",
                    listTitle: "Danh sách TODO", listDescription: "Tìm việc cần làm và sắp xếp thứ tự ưu tiên.",
                    keyword: "Từ khóa", status: "Trạng thái", dueFrom: "Hạn từ ngày", dueTo: "Đến ngày",
                    filterPriority: "Ưu tiên", filterCategory: "Danh mục", searchFilter: "Tìm & lọc", keywordPlaceholder: "Tìm TODO",
                    allTasksHeading: "Việc cần làm",
                    resultCount: "việc", editTitle: "Sửa TODO", contentLabel: "Nội dung", editDescription: "Cập nhật nội dung, ưu tiên hoặc hạn chót.",
                    categoryNone: "Không có danh mục", save: "Lưu thay đổi", cancel: "Hủy",
                    dateLabel: "Hôm nay", dashboardTitle: "Hôm nay tiến thêm một bước.", dashboardSubtitle: " Cùng xem các TODO hôm nay nhé.",
                    greetingPrefix: "Chào mừng, ", greetingSuffix: "!", totalTodos: "Tổng số TODO",
                    unfinishedTodos: "Chưa hoàn thành", completedTodos: "Đã hoàn thành",
                    smallStepsTitle: "Ghi nhận từng bước tiến nhỏ",
                    smallStepsDescription: "Đánh dấu việc đã xong để thấy những nỗ lực hôm nay.",
                    seeTasks: "Xem TODO", categoryTitle: "TODO theo danh mục",
                    categoryWork: "Học tập & công việc", categoryStudy: "Học tập", categoryPersonal: "Cá nhân",
                    seeCategoryTasks: "Xem TODO trong danh mục này", dashboardLink: "Về tổng quan",
                    welcome: "Chào mừng, "
                }
            };
            const root = document.documentElement;
            let language = sessionStorage.getItem('todo-language') || 'ja';
            const applyLanguage = () => {
                const copy = translations[language];
                root.lang = language;
                document.querySelectorAll('[data-i18n]').forEach((element) => {
                    const value = copy[element.dataset.i18n];
                    if (value !== undefined) element.textContent = value;
                });
                document.querySelectorAll('[data-i18n-placeholder]').forEach((element) => {
                    const value = copy[element.dataset.i18nPlaceholder];
                    if (value !== undefined) element.placeholder = value;
                });
                document.querySelectorAll('[data-i18n-aria]').forEach((element) => {
                    const value = copy[element.dataset.i18nAria];
                    if (value !== undefined) element.setAttribute('aria-label', value);
                });
                document.querySelectorAll('[data-category-key]').forEach((element) => {
                    const key = element.dataset.categoryKey;
                    element.textContent = copy[key] || element.dataset.defaultLabel;
                });
                document.querySelectorAll('[data-priority-key]').forEach((element) => {
                    element.textContent = copy[element.dataset.priorityKey];
                });
                document.getElementById('language-toggle').textContent = language === 'ja' ? '日本語 / VI' : 'VI / 日本語';
                document.getElementById('language-toggle').setAttribute('aria-label', language === 'ja' ? '言語を切り替える' : 'Chuyển ngôn ngữ');
                document.getElementById('theme-toggle').setAttribute('aria-label', copy.themeLabel);
            };

            document.getElementById('language-toggle').addEventListener('click', () => {
                language = language === 'ja' ? 'vi' : 'ja';
                sessionStorage.setItem('todo-language', language);
                applyLanguage();
            });
            document.getElementById('theme-toggle').addEventListener('click', () => {
                const dark = root.dataset.theme === 'dark'
                    || (!root.dataset.theme && window.matchMedia('(prefers-color-scheme: dark)').matches);
                root.dataset.theme = dark ? 'light' : 'dark';
                document.getElementById('theme-toggle').textContent = dark
                    ? translations[language].themeLight
                    : translations[language].themeDark;
            });
            document.getElementById('theme-toggle').textContent =
                root.dataset.theme === 'dark' || (!root.dataset.theme && window.matchMedia('(prefers-color-scheme: dark)').matches)
                    ? translations[language].themeDark
                    : translations[language].themeLight;

            document.querySelectorAll('[data-logout-form]').forEach((form) => {
                form.addEventListener('submit', (event) => {
                    const message = language === 'vi' ? form.dataset.confirmVi : form.dataset.confirmJa;
                    if (!window.confirm(message)) event.preventDefault();
                });
            });
            document.querySelectorAll('[data-delete-form]').forEach((form) => {
                form.addEventListener('submit', (event) => {
                    const message = language === 'vi' ? form.dataset.confirmVi : form.dataset.confirmJa;
                    if (!window.confirm(message)) event.preventDefault();
                });
            });
            applyLanguage();
        })();
    </script>
</body>
</html>
