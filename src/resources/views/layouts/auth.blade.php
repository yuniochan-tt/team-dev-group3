<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f1edff">
    <title>@yield('title', 'Todo app')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=M+PLUS+Rounded+1c:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            --page: #f2efff;
            --surface: #fff;
            --surface-soft: #f8f6ff;
            --ink: #30264a;
            --muted: #7d7593;
            --purple: #6f54bb;
            --purple-dark: #4a347e;
            --purple-light: #e9e1ff;
            --line: #e8e2f3;
            --danger: #d9573d;
            --shadow: 0 20px 60px rgb(66 45 112 / 13%);
            font-family: "M PLUS Rounded 1c", "Hiragino Maru Gothic ProN", "Yu Gothic", sans-serif;
        }

        * { box-sizing: border-box; }
        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            padding: max(24px, env(safe-area-inset-top)) 32px max(24px, env(safe-area-inset-bottom));
            color: var(--ink);
            background:
                radial-gradient(circle at 7% 17%, rgb(255 255 255 / 75%) 0 3px, transparent 4px),
                radial-gradient(circle at 92% 69%, rgb(255 255 255 / 65%) 0 4px, transparent 5px),
                var(--page);
            transition: background-color .2s ease, color .2s ease;
        }

        button, input { font: inherit; }
        a { color: inherit; }
        button:focus-visible, a:focus-visible, input:focus-visible {
            outline: 3px solid #a88cf0;
            outline-offset: 3px;
        }

        .site-shell { width: min(100%, 1180px); margin: 0 auto; }
        .site-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            min-height: 64px;
            margin-bottom: 28px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: var(--purple-dark);
            font-size: 20px;
            font-weight: 800;
            text-decoration: none;
        }

        .brand-mark {
            display: grid;
            width: 42px;
            height: 42px;
            place-items: center;
            border-radius: 14px;
            color: white;
            background: linear-gradient(145deg, #8069cb, #573d98);
            box-shadow: 0 7px 16px rgb(84 61 145 / 20%);
        }

        .brand-mark svg { width: 24px; height: 24px; }
        .header-tools { display: flex; gap: 8px; }
        .tool-button {
            min-height: 42px;
            padding: 0 16px;
            border: 0;
            border-radius: 999px;
            color: var(--purple-dark);
            background: rgb(255 255 255 / 78%);
            box-shadow: 0 4px 14px rgb(66 45 112 / 6%);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .auth-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.08fr) minmax(420px, .92fr);
            align-items: stretch;
            gap: 30px;
        }

        .story-panel {
            position: relative;
            display: flex;
            min-height: 610px;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            padding: 36px 42px;
            border-radius: 36px;
            color: white;
            background:
                radial-gradient(circle at 12% 76%, rgb(255 255 255 / 10%) 0 3px, transparent 4px),
                radial-gradient(circle at 88% 30%, rgb(255 255 255 / 11%) 0 4px, transparent 5px),
                linear-gradient(145deg, #7258bd, #493578);
            box-shadow: 0 22px 54px rgb(76 53 126 / 22%);
        }

        .story-panel::before, .story-panel::after {
            position: absolute;
            width: 260px;
            height: 260px;
            border: 1px solid rgb(255 255 255 / 10%);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }
        .story-panel::before { right: -132px; bottom: -128px; }
        .story-panel::after { right: -92px; bottom: -88px; }

        .flower-row {
            position: relative;
            z-index: 1;
            display: flex;
            max-width: 430px;
            align-items: center;
            justify-content: space-between;
            margin: 0 auto;
        }

        .flower { width: clamp(40px, 5vw, 58px); height: auto; filter: drop-shadow(0 5px 7px rgb(31 21 51 / 12%)); }
        .story-mascot {
            position: absolute;
            top: 49px;
            left: 50%;
            z-index: 2;
            width: 152px;
            height: 152px;
            transform: translateX(-50%);
            filter: drop-shadow(0 9px 8px rgb(31 21 51 / 18%));
        }

        .story-copy { position: relative; z-index: 1; max-width: 520px; margin-top: 155px; }
        .story-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
            color: #e8e0ff;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .08em;
        }

        .story-kicker::before { width: 24px; height: 2px; border-radius: 2px; background: #efc8df; content: ""; }
        .story-copy h1 { max-width: 480px; margin: 0; font-size: clamp(32px, 4vw, 48px); font-weight: 800; line-height: 1.4; letter-spacing: .02em; }
        .story-copy p { max-width: 460px; margin: 16px 0 0; color: #e7e0f7; font-size: 15px; line-height: 2; }
        .story-points { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 28px; }
        .story-point {
            padding: 9px 14px;
            border: 1px solid rgb(255 255 255 / 19%);
            border-radius: 999px;
            color: #f5f0ff;
            background: rgb(255 255 255 / 8%);
            font-size: 12px;
            font-weight: 600;
        }

        .story-foot { position: relative; z-index: 1; margin-top: 36px; color: #d8cff0; font-size: 12px; }
        .auth-side { display: flex; align-items: center; justify-content: center; padding: 18px 10px; }
        .auth-card {
            width: min(100%, 490px);
            padding: 40px;
            border: 1px solid rgb(255 255 255 / 84%);
            border-radius: 30px;
            background: var(--surface);
            box-shadow: var(--shadow);
        }

        .auth-tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5px;
            padding: 5px;
            margin-bottom: 30px;
            border-radius: 17px;
            background: var(--surface-soft);
        }

        .auth-tab {
            display: grid;
            min-height: 48px;
            place-items: center;
            border-radius: 13px;
            color: var(--muted);
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: color .18s ease, background-color .18s ease, box-shadow .18s ease;
        }

        .auth-tab.is-active { color: var(--purple-dark); background: var(--surface); box-shadow: 0 3px 12px rgb(63 44 104 / 9%); }
        .auth-heading { margin: 0 0 24px; }
        .auth-heading h2 { margin: 0; font-size: 27px; font-weight: 800; line-height: 1.4; }
        .auth-heading p { margin: 8px 0 0; color: var(--muted); font-size: 13px; line-height: 1.8; }
        .field { margin-bottom: 18px; }
        .field label { display: block; margin: 0 0 8px; font-size: 13px; font-weight: 700; }

        .field input {
            display: block;
            width: 100%;
            min-height: 54px;
            padding: 0 16px;
            border: 1px solid transparent;
            border-radius: 15px;
            color: var(--ink);
            background: var(--surface-soft);
            font-size: 15px;
            transition: box-shadow .18s ease, border-color .18s ease;
        }

        .field input::placeholder { color: #a29bb2; opacity: 1; }
        .field input:focus { border-color: #aa96df; outline: 0; box-shadow: 0 0 0 4px rgb(111 84 187 / 12%); }
        .field input[aria-invalid="true"] { border-color: var(--danger); }
        .password-wrap { position: relative; }
        .password-wrap input { padding-right: 72px; }

        .password-toggle {
            position: absolute;
            top: 6px;
            right: 6px;
            min-width: 54px;
            min-height: 42px;
            padding: 0 8px;
            border: 0;
            border-radius: 11px;
            color: var(--purple);
            background: transparent;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .field-error { margin: 6px 2px 0; color: var(--danger); font-size: 12px; font-weight: 600; line-height: 1.6; }
        .field-error:empty { display: none; }
        .server-errors {
            margin: 0 0 18px;
            padding: 14px 16px;
            border-radius: 14px;
            color: var(--danger);
            background: color-mix(in srgb, var(--danger) 9%, var(--surface));
            font-size: 12px;
            line-height: 1.7;
        }
        .server-errors ul { margin: 0; padding-left: 18px; }

        .remember-row { display: flex; align-items: center; gap: 9px; margin: 2px 0 22px; color: var(--muted); font-size: 12px; }
        .remember-row input { width: 17px; height: 17px; accent-color: var(--purple); }
        .primary-button, .outline-button {
            display: inline-flex;
            min-height: 54px;
            align-items: center;
            justify-content: center;
            padding: 12px 20px;
            border-radius: 15px;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            transition: transform .16s ease, box-shadow .16s ease, background-color .16s ease;
        }

        .primary-button {
            width: 100%;
            border: 0;
            color: #fff;
            background: linear-gradient(135deg, #775dca, #5d43a0);
            box-shadow: 0 8px 18px rgb(93 67 160 / 24%);
        }
        .primary-button:hover { box-shadow: 0 11px 22px rgb(93 67 160 / 30%); transform: translateY(-1px); }
        .outline-button { border: 1.5px solid #b9add8; color: var(--purple-dark); background: transparent; text-decoration: none; }
        .outline-button:hover { background: var(--surface-soft); }
        .primary-button:active, .outline-button:active { transform: scale(.99); }
        .auth-switch { margin: 20px 0 0; color: var(--muted); font-size: 12px; text-align: center; }
        .auth-switch a { color: var(--purple); font-weight: 800; text-decoration: none; }
        .auth-switch a:hover { text-decoration: underline; }

        .confirm-screen[hidden] { display: none; }
        .confirm-summary { display: grid; gap: 0; margin: 22px 0 24px; padding: 8px 18px; border-radius: 18px; background: var(--surface-soft); }
        .summary-row { display: grid; grid-template-columns: 120px minmax(0, 1fr); gap: 14px; padding: 14px 0; border-bottom: 1px solid var(--line); font-size: 13px; line-height: 1.6; }
        .summary-row:last-child { border-bottom: 0; }
        .summary-label { color: var(--muted); font-weight: 600; }
        .summary-value { overflow-wrap: anywhere; font-weight: 700; }
        .confirm-actions { display: grid; grid-template-columns: .8fr 1.2fr; gap: 12px; }
        .confirm-actions .primary-button { width: auto; }

        .auth-foot { padding: 24px 0 8px; color: var(--muted); font-size: 12px; text-align: center; }
        .auth-foot span { color: var(--purple); }

        :root[data-theme="dark"] {
            color-scheme: dark;
            --page: #171321;
            --surface: #251f33;
            --surface-soft: #302941;
            --ink: #f5f0ff;
            --muted: #b9afca;
            --purple: #c0a9ff;
            --purple-dark: #e4d8ff;
            --purple-light: #3a3150;
            --line: #453b58;
            --danger: #ff9278;
            --shadow: 0 20px 60px rgb(0 0 0 / 32%);
        }
        :root[data-theme="light"] { color-scheme: light; }

        @media (prefers-color-scheme: dark) {
            :root:not([data-theme="light"]) {
                color-scheme: dark;
                --page: #171321;
                --surface: #251f33;
                --surface-soft: #302941;
                --ink: #f5f0ff;
                --muted: #b9afca;
                --purple: #c0a9ff;
                --purple-dark: #e4d8ff;
                --purple-light: #3a3150;
                --line: #453b58;
                --danger: #ff9278;
                --shadow: 0 20px 60px rgb(0 0 0 / 32%);
            }
        }

        @media (max-width: 900px) {
            body { padding-right: 20px; padding-left: 20px; }
            .site-header { margin-bottom: 20px; }
            .auth-layout { grid-template-columns: minmax(0, 1fr); gap: 18px; }
            .story-panel { min-height: 360px; padding: 28px 32px; }
            .story-copy { max-width: 620px; margin: 135px auto 0; text-align: center; }
            .story-copy h1, .story-copy p { margin-right: auto; margin-left: auto; }
            .story-points { justify-content: center; }
            .story-foot { margin-top: 24px; text-align: center; }
            .auth-side { padding: 0; }
            .auth-card { width: min(100%, 620px); }
        }

        @media (max-width: 560px) {
            body { padding-right: 16px; padding-left: 16px; }
            .site-header { min-height: 54px; }
            .brand { gap: 9px; font-size: 18px; }
            .brand-mark { width: 38px; height: 38px; }
            .tool-button { min-height: 40px; padding: 0 12px; font-size: 12px; }
            .story-panel { min-height: 310px; padding: 24px 20px; border-radius: 28px; }
            .flower { width: 36px; }
            .story-mascot { top: 35px; width: 126px; height: 126px; }
            .story-copy { margin-top: 112px; }
            .story-kicker { margin-bottom: 8px; font-size: 11px; }
            .story-copy h1 { font-size: 29px; }
            .story-copy p { margin-top: 9px; font-size: 12px; line-height: 1.8; }
            .story-points { gap: 6px; margin-top: 14px; }
            .story-point { padding: 7px 10px; font-size: 10px; }
            .story-foot { display: none; }
            .auth-card { padding: 24px 20px; border-radius: 24px; }
            .auth-tabs { margin-bottom: 22px; }
            .auth-heading { margin-bottom: 20px; }
            .auth-heading h2 { font-size: 23px; }
            .summary-row { grid-template-columns: 100px minmax(0, 1fr); }
        }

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
<div class="site-shell">
    <header class="site-header">
        <a class="brand" href="{{ route('login') }}" aria-label="Todo app home">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="m5 12 4.2 4.2L19 6.5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
            <span>Todo app</span>
        </a>
        <div class="header-tools">
            <button class="tool-button" id="language-toggle" type="button" aria-label="Switch language">日本語 / VI</button>
            <button class="tool-button" id="theme-toggle" type="button" aria-label="Toggle dark mode">☾</button>
        </div>
    </header>

    <main class="auth-layout">
        <section class="story-panel" aria-label="Todo app introduction">
            <div class="flower-row" aria-hidden="true">
                <svg class="flower" viewBox="0 0 48 48"><g fill="#8e70d0"><ellipse cx="24" cy="8" rx="6" ry="9"/><ellipse cx="24" cy="40" rx="6" ry="9"/><ellipse cx="8" cy="24" rx="9" ry="6"/><ellipse cx="40" cy="24" rx="9" ry="6"/><ellipse cx="12.5" cy="12.5" rx="7" ry="6" transform="rotate(-45 12.5 12.5)"/><ellipse cx="35.5" cy="12.5" rx="7" ry="6" transform="rotate(45 35.5 12.5)"/><ellipse cx="12.5" cy="35.5" rx="7" ry="6" transform="rotate(45 12.5 35.5)"/><ellipse cx="35.5" cy="35.5" rx="7" ry="6" transform="rotate(-45 35.5 35.5)"/></g><circle cx="24" cy="24" r="11" fill="#fff1b8"/><path d="M20 23h.1M28 23h.1M20 27q4 4 8 0" fill="none" stroke="#594378" stroke-linecap="round" stroke-width="1.8"/></svg>
                <svg class="flower" viewBox="0 0 48 48"><g fill="#ee9ec4"><ellipse cx="24" cy="8" rx="6" ry="9"/><ellipse cx="24" cy="40" rx="6" ry="9"/><ellipse cx="8" cy="24" rx="9" ry="6"/><ellipse cx="40" cy="24" rx="9" ry="6"/><ellipse cx="12.5" cy="12.5" rx="7" ry="6" transform="rotate(-45 12.5 12.5)"/><ellipse cx="35.5" cy="12.5" rx="7" ry="6" transform="rotate(45 35.5 12.5)"/><ellipse cx="12.5" cy="35.5" rx="7" ry="6" transform="rotate(45 12.5 35.5)"/><ellipse cx="35.5" cy="35.5" rx="7" ry="6" transform="rotate(-45 35.5 35.5)"/></g><circle cx="24" cy="24" r="11" fill="#fff1b8"/><path d="M20 23h.1M28 23h.1M20 27q4 4 8 0" fill="none" stroke="#594378" stroke-linecap="round" stroke-width="1.8"/></svg>
                <svg class="flower" viewBox="0 0 48 48"><g fill="#b9a1e9"><ellipse cx="24" cy="8" rx="6" ry="9"/><ellipse cx="24" cy="40" rx="6" ry="9"/><ellipse cx="8" cy="24" rx="9" ry="6"/><ellipse cx="40" cy="24" rx="9" ry="6"/><ellipse cx="12.5" cy="12.5" rx="7" ry="6" transform="rotate(-45 12.5 12.5)"/><ellipse cx="35.5" cy="12.5" rx="7" ry="6" transform="rotate(45 35.5 12.5)"/><ellipse cx="12.5" cy="35.5" rx="7" ry="6" transform="rotate(45 12.5 35.5)"/><ellipse cx="35.5" cy="35.5" rx="7" ry="6" transform="rotate(-45 35.5 35.5)"/></g><circle cx="24" cy="24" r="11" fill="#fff1b8"/><path d="M20 23h.1M28 23h.1M20 27q4 4 8 0" fill="none" stroke="#594378" stroke-linecap="round" stroke-width="1.8"/></svg>
                <svg class="flower" viewBox="0 0 48 48"><g fill="#8e70d0"><ellipse cx="24" cy="8" rx="6" ry="9"/><ellipse cx="24" cy="40" rx="6" ry="9"/><ellipse cx="8" cy="24" rx="9" ry="6"/><ellipse cx="40" cy="24" rx="9" ry="6"/><ellipse cx="12.5" cy="12.5" rx="7" ry="6" transform="rotate(-45 12.5 12.5)"/><ellipse cx="35.5" cy="12.5" rx="7" ry="6" transform="rotate(45 35.5 12.5)"/><ellipse cx="12.5" cy="35.5" rx="7" ry="6" transform="rotate(45 12.5 35.5)"/><ellipse cx="35.5" cy="35.5" rx="7" ry="6" transform="rotate(-45 35.5 35.5)"/></g><circle cx="24" cy="24" r="11" fill="#fff1b8"/><path d="M20 23h.1M28 23h.1M20 27q4 4 8 0" fill="none" stroke="#594378" stroke-linecap="round" stroke-width="1.8"/></svg>
                <svg class="flower" viewBox="0 0 48 48"><g fill="#ee9ec4"><ellipse cx="24" cy="8" rx="6" ry="9"/><ellipse cx="24" cy="40" rx="6" ry="9"/><ellipse cx="8" cy="24" rx="9" ry="6"/><ellipse cx="40" cy="24" rx="9" ry="6"/><ellipse cx="12.5" cy="12.5" rx="7" ry="6" transform="rotate(-45 12.5 12.5)"/><ellipse cx="35.5" cy="12.5" rx="7" ry="6" transform="rotate(45 35.5 12.5)"/><ellipse cx="12.5" cy="35.5" rx="7" ry="6" transform="rotate(45 12.5 35.5)"/><ellipse cx="35.5" cy="35.5" rx="7" ry="6" transform="rotate(-45 35.5 35.5)"/></g><circle cx="24" cy="24" r="11" fill="#fff1b8"/><path d="M20 23h.1M28 23h.1M20 27q4 4 8 0" fill="none" stroke="#594378" stroke-linecap="round" stroke-width="1.8"/></svg>
            </div>
            <svg class="story-mascot" viewBox="0 0 180 180" role="img" aria-label="Momotaro sitting on a peach">
                <defs>
                    <linearGradient id="peach" x1="0" x2="1" y1="0" y2="1"><stop offset="0" stop-color="#ffd3c1"/><stop offset="1" stop-color="#f3a68f"/></linearGradient>
                    <linearGradient id="kimono" x1="0" x2="1"><stop offset="0" stop-color="#fff9ef"/><stop offset="1" stop-color="#d9cef7"/></linearGradient>
                </defs>
                <path d="M89 145c-10-16-35-21-44-1-7 15 7 28 22 29 10 1 18-5 22-12 5 9 14 14 25 11 16-4 24-20 15-33-12-16-31-10-40 6z" fill="url(#peach)" stroke="#e99a86" stroke-width="2"/>
                <path d="M111 139c4-12 13-16 23-14-5 9-12 13-23 14zM87 135c-10-12-28-10-35 2 14 0 24 4 34 9z" fill="#91bf7b"/>
                <path d="M62 139c4-18 13-27 28-28 16 0 28 10 31 29l-9 17H70z" fill="url(#kimono)" stroke="#6f5a9b" stroke-width="2"/>
                <path d="m88 114 9 26 13-21-10-8z" fill="#876bc2"/>
                <path d="M78 153c8 4 17 4 27 0l10 13H69z" fill="#fff4e7" stroke="#6f5a9b" stroke-width="2"/>
                <path d="M65 65c0-25 13-39 30-39 20 0 34 15 34 39v28c0 20-15 34-34 34S62 113 62 92z" fill="#f7c7a8" stroke="#41334e" stroke-width="2"/>
                <path d="M62 72c-3-25 5-43 22-50 15-7 34-2 43 10 8 10 9 25 5 42-5-5-9-13-11-24-7 12-21 17-43 16-5 0-10 3-16 6z" fill="#24202c"/>
                <path d="M61 57c13 4 37 4 65-5l3 10c-24 10-49 12-68 4z" fill="#fffdf7" stroke="#ded7cd" stroke-width="2"/>
                <circle cx="94" cy="60" r="5" fill="#d9573d" stroke="#fff" stroke-width="2"/>
                <path d="M77 83h.1M108 83h.1" stroke="#3d3047" stroke-width="5" stroke-linecap="round"/>
                <path d="M86 99q9 8 18 0" fill="none" stroke="#a34d54" stroke-width="2.5" stroke-linecap="round"/>
                <circle cx="72" cy="93" r="5" fill="#e9958e" opacity=".55"/><circle cx="116" cy="93" r="5" fill="#e9958e" opacity=".55"/>
                <path d="m69 72-7 10m57-12 8 10" stroke="#24202c" stroke-width="5" stroke-linecap="round"/>
            </svg>

            <div class="story-copy">
                <div class="story-kicker" data-i18n="storyKicker">YOUR FRIENDLY TODO SPACE</div>
                <h1 data-i18n="storyTitle">「できた！」を、<br>毎日の習慣に。</h1>
                <p data-i18n="storyDescription">勉強も、やりたいことも。優先順位をつけて、ひとつずつ自分のペースで進めよう。</p>
                <div class="story-points">
                    <span class="story-point" data-i18n="pointPriority">優先度がひと目でわかる</span>
                    <span class="story-point" data-i18n="pointOrganize">自分のTODOを整理</span>
                    <span class="story-point" data-i18n="pointSmallSteps">小さな達成を積み重ねる</span>
                </div>
            </div>
            <div class="story-foot" data-i18n="storyFooter">A little progress, every day.</div>
        </section>

        <section class="auth-side">
            <div class="auth-card">
                @yield('content')
            </div>
        </section>
    </main>

    <footer class="auth-foot"><span>✿</span> <span data-i18n="footerText">自分のペースで大丈夫。</span></footer>
</div>

<script>
    (() => {
        const strings = {
            ja: {
                storyKicker: "YOUR FRIENDLY TODO SPACE",
                storyTitle: "「できた！」を、<br>毎日の習慣に。",
                storyDescription: "勉強も、やりたいことも。優先順位をつけて、ひとつずつ自分のペースで進めよう。",
                pointPriority: "優先度がひと目でわかる", pointOrganize: "自分のTODOを整理", pointSmallSteps: "小さな達成を積み重ねる",
                storyFooter: "A little progress, every day.", footerText: "自分のペースで大丈夫。",
                languageLabel: "日本語 / VI", themeLight: "☾", themeDark: "☀", darkMode: "ダークモード切替",
                languageAria: "言語を切り替える",
                showPassword: "表示", hidePassword: "隠す",
                tabLogin: "ログイン", tabRegister: "新規登録",
                loginTitle: "おかえりなさい", loginDescription: "今日の「やること」を一緒に整理しよう。",
                registerTitle: "新しい一歩をはじめよう", registerDescription: "ニックネームとメールアドレスを登録してね。",
                emailLabel: "メールアドレス", passwordLabel: "パスワード（8文字以上）",
                passwordPlaceholder: "8文字以上", nicknameLabel: "ニックネーム", nicknamePlaceholder: "例：さくら",
                rememberLabel: "ログイン状態を保持する", loginButton: "ログインする", newHere: "はじめて利用する方は",
                createAccount: "新規登録", passwordConfirmLabel: "パスワード（確認）",
                passwordConfirmPlaceholder: "もう一度入力してね", continueButton: "確認画面へ",
                alreadyHaveAccount: "アカウントをお持ちの方は", loginHere: "ログイン",
                confirmTitle: "この内容で登録する？", confirmDescription: "入力した内容を確認してね。",
                passwordLabelShort: "パスワード", backButton: "戻る", registerButton: "登録する"
            },
            vi: {
                storyKicker: "GÓC TODO THÂN THIỆN CỦA BẠN",
                storyTitle: "Mỗi ngày thêm một<br>điều hoàn thành!",
                storyDescription: "Việc học hay điều bạn muốn làm — hãy sắp xếp ưu tiên và tiến từng bước theo nhịp riêng.",
                pointPriority: "Nhìn rõ mức ưu tiên", pointOrganize: "Sắp xếp TODO cá nhân", pointSmallSteps: "Gom góp thành tựu nhỏ",
                storyFooter: "Mỗi ngày tiến một chút.", footerText: "Cứ đi theo nhịp của bạn.",
                languageLabel: "VI / 日本語", themeLight: "☾", themeDark: "☀", darkMode: "Đổi giao diện sáng/tối",
                languageAria: "Chuyển ngôn ngữ",
                showPassword: "Hiện", hidePassword: "Ẩn",
                tabLogin: "Đăng nhập", tabRegister: "Đăng ký",
                loginTitle: "Mừng bạn quay lại", loginDescription: "Cùng sắp xếp việc cần làm hôm nay nhé.",
                registerTitle: "Bắt đầu hành trình mới", registerDescription: "Hãy nhập biệt danh và email của bạn.",
                emailLabel: "Địa chỉ email", passwordLabel: "Mật khẩu (ít nhất 8 ký tự)",
                passwordPlaceholder: "Ít nhất 8 ký tự", nicknameLabel: "Biệt danh", nicknamePlaceholder: "Ví dụ: Sakura",
                rememberLabel: "Duy trì đăng nhập", loginButton: "Đăng nhập", newHere: "Chưa có tài khoản?",
                createAccount: "Đăng ký", passwordConfirmLabel: "Xác nhận mật khẩu",
                passwordConfirmPlaceholder: "Nhập lại mật khẩu", continueButton: "Tiếp tục xác nhận",
                alreadyHaveAccount: "Đã có tài khoản?", loginHere: "Đăng nhập",
                confirmTitle: "Xác nhận thông tin", confirmDescription: "Hãy kiểm tra lại thông tin trước khi đăng ký nhé.",
                passwordLabelShort: "Mật khẩu", backButton: "Quay lại", registerButton: "Đăng ký"
            }
        };

        let language = sessionStorage.getItem("todo-language") || "ja";
        const root = document.documentElement;
        const setLanguage = (next) => {
            language = next;
            sessionStorage.setItem("todo-language", next);
            root.lang = next;
            document.querySelectorAll("[data-i18n]").forEach((element) => {
                const value = strings[language][element.dataset.i18n];
                if (value !== undefined) element.innerHTML = value;
            });
            document.querySelectorAll("[data-i18n-placeholder]").forEach((element) => {
                const value = strings[language][element.dataset.i18nPlaceholder];
                if (value !== undefined) element.placeholder = value;
            });
            document.getElementById("language-toggle").textContent = strings[language].languageLabel;
            document.getElementById("language-toggle").setAttribute("aria-label", strings[language].languageAria);
            document.getElementById("theme-toggle").setAttribute("aria-label", strings[language].darkMode);
            document.querySelectorAll("[data-password-toggle]").forEach((button) => {
                const input = document.getElementById(button.dataset.passwordToggle);
                button.textContent = input.type === "password" ? strings[language].showPassword : strings[language].hidePassword;
            });
        };

        document.getElementById("language-toggle").addEventListener("click", () => {
            setLanguage(language === "ja" ? "vi" : "ja");
            window.dispatchEvent(new CustomEvent("todo-language-changed", { detail: { language } }));
        });

        document.getElementById("theme-toggle").addEventListener("click", () => {
            const dark = root.dataset.theme === "dark"
                || (!root.dataset.theme && window.matchMedia("(prefers-color-scheme: dark)").matches);
            root.dataset.theme = dark ? "light" : "dark";
            document.getElementById("theme-toggle").textContent = dark ? strings[language].themeLight : strings[language].themeDark;
        });

        document.querySelectorAll("[data-password-toggle]").forEach((button) => {
            button.addEventListener("click", () => {
                const input = document.getElementById(button.dataset.passwordToggle);
                input.type = input.type === "password" ? "text" : "password";
                button.textContent = input.type === "password" ? strings[language].showPassword : strings[language].hidePassword;
                button.setAttribute("aria-pressed", String(input.type === "text"));
            });
        });

        window.todoLanguage = () => language;
        setLanguage(language);
        const darkThemeActive = root.dataset.theme === "dark"
            || (!root.dataset.theme && window.matchMedia("(prefers-color-scheme: dark)").matches);
        document.getElementById("theme-toggle").textContent = darkThemeActive
            ? strings[language].themeDark
            : strings[language].themeLight;
    })();
</script>
@stack('scripts')
</body>
</html>
