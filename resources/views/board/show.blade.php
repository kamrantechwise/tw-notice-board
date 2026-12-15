<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $board['company_name'] }} · Notice Board</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/tw-board.css') }}?v={{ filemtime(public_path('css/tw-board.css')) }}">
</head>
<body
    data-feed-url="{{ route('board.feed') }}"
    data-refresh="{{ $board['refresh_seconds'] }}"
    data-hero-ms="8000"
    data-rail-ms="6000"
>
<div class="tv-frame" id="tvBoard">
    <div id="urgentBanner" class="urgent-banner {{ empty($board['urgent_banner']) ? 'd-none' : '' }}">
        <span class="urgent-pill">URGENT</span>
        <span id="urgentText">{{ $board['urgent_banner'] ?? '' }}</span>
    </div>

    <header class="tv-header">
        <div class="brand">
            <img
                id="brandLogo"
                class="brand-logo"
                src="{{ asset('images/tw-logo.png') }}"
                alt="{{ $board['company_name'] }}"
            >
            <span id="companyName" class="visually-hidden">{{ $board['company_name'] }}</span>
            <span id="tagline" class="brand-tagline">{{ $board['tagline'] }}</span>
        </div>
        <div class="clock-block">
            <div id="clockTime" class="clock-time">--:--</div>
            <div id="clockDate" class="clock-date">Loading...</div>
        </div>
    </header>

    <div class="tv-stage">
        <section class="hero-panel glass">
            <div class="hero-top">
                <div class="hero-kicker" id="heroKicker">Featured</div>
                <div class="hero-dots" id="heroDots"></div>
            </div>
            <div class="hero-slider" id="heroSlider"></div>
            <div class="hero-progress"><span id="heroProgress"></span></div>
        </section>

        <aside class="side-stack">
            <section class="side-card glass" id="kpiCard"></section>
            <section class="side-card glass" id="eventsCard"></section>
        </aside>
    </div>

    <section class="rail-panel glass">
        <div class="rail-head">
            <span>More Updates</span>
            <div class="rail-dots" id="railDots"></div>
        </div>
        <div class="rail-slider" id="railSlider"></div>
    </section>

    <footer class="tv-footer">
        <span id="footerText">{{ $board['footer_text'] }}</span>
        <span class="sync-dot" title="Live sync"></span>
    </footer>
</div>

<script>
    window.__BOARD__ = @json($board);
</script>
<script src="{{ asset('js/tw-board.js') }}?v={{ filemtime(public_path('js/tw-board.js')) }}"></script>
</body>
</html>
