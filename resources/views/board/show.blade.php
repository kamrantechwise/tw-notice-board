<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $companyName }} · Notice Board</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/tw-board.css') }}">
</head>
<body
    data-feed-url="{{ route('board.feed') }}"
    data-rotation="{{ $rotationSeconds }}"
    data-refresh="{{ $refreshSeconds }}"
>
    <div class="board">
        <header class="board-header">
            <div class="brand">
                <div class="brand-mark" aria-hidden="true"></div>
                <div>
                    <strong id="companyName">{{ $companyName }}</strong>
                    <span id="tagline">{{ $tagline }}</span>
                </div>
            </div>
            <div class="clock-block">
                <div id="clockTime" class="clock-time">--:--</div>
                <div id="clockDate" class="clock-date">Loading...</div>
            </div>
        </header>

        <main class="board-main">
            <section id="featured" class="featured empty">
                <div class="featured-empty">No active notices right now.</div>
            </section>

            <aside class="sidebar-rail">
                <h2>Now Showing</h2>
                <div id="noticeList" class="notice-list"></div>
            </aside>
        </main>

        <footer class="board-footer">
            <div id="footerText">{{ $footerText }}</div>
            <div class="progress"><span id="progressBar"></span></div>
        </footer>
    </div>

    <script>
        window.__INITIAL_NOTICES__ = @json($notices);
    </script>
    <script src="{{ asset('js/tw-board.js') }}"></script>
</body>
</html>
