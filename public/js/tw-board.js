(() => {
    const CACHE_KEY = 'tw_notice_board_cache_v6';
    const body = document.body;
    const feedUrl = body.dataset.feedUrl;
    const refreshSeconds = Number(body.dataset.refresh || 60);
    const heroMs = Number(body.dataset.heroMs || 8000);
    const railMs = Number(body.dataset.railMs || 6000);

    const els = {
        companyName: document.getElementById('companyName'),
        brandLogo: document.getElementById('brandLogo'),
        tagline: document.getElementById('tagline'),
        footerText: document.getElementById('footerText'),
        urgentBanner: document.getElementById('urgentBanner'),
        urgentText: document.getElementById('urgentText'),
        clockTime: document.getElementById('clockTime'),
        clockDate: document.getElementById('clockDate'),
        heroSlider: document.getElementById('heroSlider'),
        heroDots: document.getElementById('heroDots'),
        heroKicker: document.getElementById('heroKicker'),
        heroProgress: document.getElementById('heroProgress'),
        kpiCard: document.getElementById('kpiCard'),
        eventsCard: document.getElementById('eventsCard'),
        railSlider: document.getElementById('railSlider'),
        railDots: document.getElementById('railDots'),
    };

    let board = window.__BOARD__ || readCache() || emptyBoard();
    let heroIndex = 0;
    let railIndex = 0;
    let heroTimer = null;
    let railTimer = null;
    let progressFrame = null;
    let heroSlides = [];
    let railPages = [];

    function emptyBoard() {
        return {
            company_name: 'Technology Wisdom',
            tagline: 'Digital Notice Board',
            footer_text: '',
            urgent_banner: null,
            sections: [],
            calendar_month: '',
            calendar_days: [],
        };
    }

    function readCache() {
        try { return JSON.parse(localStorage.getItem(CACHE_KEY) || 'null'); }
        catch (e) { return null; }
    }

    function writeCache(data) {
        try { localStorage.setItem(CACHE_KEY, JSON.stringify(data)); }
        catch (e) { /* ignore */ }
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function initials(name) {
        return String(name || '?')
            .split(/\s+/).slice(0, 2)
            .map((p) => p[0] || '').join('').toUpperCase();
    }

    function stars(rating) {
        const n = Number(rating || 0);
        return '★'.repeat(n) + '☆'.repeat(Math.max(0, 5 - n));
    }

    function sectionMap(sections) {
        const map = {};
        (sections || []).forEach((s) => { map[s.key] = s; });
        return map;
    }

    function take(items, n) {
        return (items || []).slice(0, n);
    }

    function buildHeroSlides(map) {
        const slides = [];
        const pushItems = (key, transform) => {
            const section = map[key];
            if (!section) return;
            (section.items || []).forEach((item) => {
                slides.push(transform(section, item));
            });
        };

        pushItems('announcements', (section, item) => ({
            kicker: section.label,
            icon: section.icon || 'bi-megaphone',
            title: item.title,
            meta: item.subtitle,
            body: item.body,
            image: item.image_url,
            type: 'standard',
        }));

        pushItems('recognition', (section, item) => ({
            kicker: section.label,
            icon: section.icon || 'bi-award',
            title: item.title,
            meta: item.subtitle,
            body: item.body,
            image: item.image_url,
            avatarText: initials(item.title),
            type: 'person',
        }));

        pushItems('welcome', (section, item) => ({
            kicker: section.label,
            icon: section.icon || 'bi-hand-thumbs-up',
            title: `Welcome, ${item.title}`,
            meta: item.subtitle,
            body: item.body,
            image: item.image_url,
            avatarText: initials(item.title),
            type: 'person',
        }));

        pushItems('reviews', (section, item) => ({
            kicker: section.label,
            icon: section.icon || 'bi-star',
            title: item.title,
            meta: item.subtitle,
            body: item.body,
            rating: item.rating,
            type: 'review',
        }));

        pushItems('safety', (section, item) => ({
            kicker: section.label,
            icon: section.icon || 'bi-shield-check',
            title: item.title,
            meta: item.subtitle,
            body: item.body,
            type: 'standard',
        }));

        // Office photos need a large frame — show as full-bleed hero slides.
        pushItems('office_photo', (section, item) => ({
            kicker: section.label,
            icon: section.icon || 'bi-image',
            title: item.title,
            meta: item.subtitle,
            body: item.body,
            image: item.image_url,
            type: 'photo',
        }));

        return slides.length ? slides : [{
            kicker: 'Notice Board',
            icon: 'bi-tv',
            title: 'No featured updates yet',
            meta: 'Add content from admin',
            body: 'Announcements, recognition, welcome notes and reviews will appear here with fade transitions.',
            type: 'standard',
        }];
    }

    function renderHeroSlide(slide) {
        if (slide.type === 'photo') {
            return `
                <article class="hero-slide hero-slide-photo">
                    <div class="hero-photo-bleed">
                        ${slide.image
                            ? `<img src="${escapeHtml(slide.image)}" alt="${escapeHtml(slide.title || '')}">`
                            : `<div class="hero-photo-fallback"><i class="bi bi-people"></i></div>`}
                        <div class="hero-photo-overlay">
                            <div class="eyebrow"><i class="bi ${escapeHtml(slide.icon || 'bi-image')}"></i>${escapeHtml(slide.kicker)}</div>
                            <h2>${escapeHtml(slide.title)}</h2>
                            ${slide.meta ? `<div class="meta">${escapeHtml(slide.meta)}</div>` : ''}
                            ${slide.body ? `<div class="body">${escapeHtml(slide.body)}</div>` : ''}
                        </div>
                    </div>
                </article>
            `;
        }

        let media = '';

        if (slide.image) {
            media = `<div class="hero-media"><img src="${escapeHtml(slide.image)}" alt=""></div>`;
        } else if (slide.type === 'person') {
            media = `<div class="hero-media"><div class="hero-avatar">${escapeHtml(slide.avatarText || 'TW')}</div></div>`;
        } else if (slide.type === 'review') {
            media = `<div class="hero-media"><div class="hero-visual"><div class="hero-stars">${stars(slide.rating)}</div><div class="hero-visual-label">Client Feedback</div></div></div>`;
        } else {
            media = `
                <div class="hero-media hero-media-plain">
                    <div class="hero-visual">
                        <i class="bi ${escapeHtml(slide.icon || 'bi-megaphone')}"></i>
                        <div class="hero-visual-label">${escapeHtml(slide.kicker || 'Update')}</div>
                    </div>
                </div>
            `;
        }

        return `
            <article class="hero-slide">
                <div class="hero-copy">
                    <div class="eyebrow"><i class="bi ${escapeHtml(slide.icon || 'bi-info-circle')}"></i>${escapeHtml(slide.kicker)}</div>
                    <h2>${escapeHtml(slide.title)}</h2>
                    ${slide.meta ? `<div class="meta">${escapeHtml(slide.meta)}</div>` : ''}
                    ${slide.body ? `<div class="body">${escapeHtml(slide.body)}</div>` : ''}
                </div>
                ${media}
            </article>
        `;
    }

    function renderKpi(map) {
        const section = map.kpi;
        const item = section?.items?.[0];
        if (!item) {
            els.kpiCard.innerHTML = `<div class="side-title"><i class="bi bi-graph-up"></i>KPI Dashboard</div><div class="empty">No KPI data</div>`;
            return;
        }
        const percent = Number(item.percent || 0);
        const measures = (item.meta?.measures || []).slice(0, 3);
        els.kpiCard.innerHTML = `
            <div class="side-title"><i class="bi bi-graph-up"></i>${escapeHtml(section.label)}</div>
            <div class="kpi-wrap">
                <div class="kpi-ring" style="--p:${percent}"><span>${percent}%</span></div>
                <div class="kpi-copy">
                    <strong>${escapeHtml(item.title)}</strong>
                    ${item.body ? `<div class="body">${escapeHtml(item.body)}</div>` : ''}
                    <div class="kpi-measures">${measures.map((m) => `<div>${escapeHtml(m)}</div>`).join('')}</div>
                </div>
            </div>
        `;
    }

    function renderEvents(map, boardData) {
        const section = map.events;
        const items = take(section?.items || [], 2);
        const days = boardData.calendar_days || [];
        const dow = ['S','M','T','W','T','F','S'].map((d) => `<div class="dow">${d}</div>`).join('');
        const cells = days.map((cell) => {
            if (!cell) return '<div class="day empty"></div>';
            const classes = ['day'];
            if (cell.is_today) classes.push('today');
            if (cell.event) classes.push('has-event');
            if (cell.event?.type === 'holiday') classes.push('holiday');
            return `<div class="${classes.join(' ')}">${cell.day}</div>`;
        }).join('');
        const list = items.map((item) => `
            <div class="event-chip">
                <strong>${escapeHtml(item.title)}</strong>
                <span>${escapeHtml(item.item_date_label || item.subtitle || '')}</span>
            </div>
        `).join('');

        els.eventsCard.innerHTML = `
            <div class="side-title"><i class="bi bi-calendar-event"></i>${escapeHtml(section?.label || 'Events')}</div>
            <div class="calendar-month">${escapeHtml(boardData.calendar_month || '')}</div>
            <div class="calendar">${dow}${cells}</div>
            <div class="event-list">${list || '<div class="empty">No upcoming events</div>'}</div>
        `;
    }

    function buildRailPages(map) {
        const cards = [];

        const addListCard = (key, accent, limit = 1) => {
            const section = map[key];
            if (!section) return;
            const items = take(section.items || [], limit);
            cards.push({
                key,
                accent,
                html: `
                    <div class="rail-card" style="--accent:${accent}">
                        <h3><i class="bi ${escapeHtml(section.icon || 'bi-square')}"></i>${escapeHtml(section.label)}</h3>
                        ${items.length ? items.map((item) => `
                            <div class="rail-item">
                                <strong>${escapeHtml(item.title)}</strong>
                                ${item.subtitle ? `<div class="meta">${escapeHtml(item.subtitle)}</div>` : ''}
                                ${item.body ? `<div class="body">${escapeHtml(item.body)}</div>` : ''}
                            </div>
                        `).join('') : '<div class="empty">No updates</div>'}
                    </div>
                `,
            });
        };

        const addPeopleCard = (key, accent) => {
            const section = map[key];
            if (!section) return;
            const items = take(section.items || [], 1);
            cards.push({
                key,
                accent,
                html: `
                    <div class="rail-card" style="--accent:${accent}">
                        <h3><i class="bi ${escapeHtml(section.icon || 'bi-people')}"></i>${escapeHtml(section.label)}</h3>
                        ${items.map((item) => `
                            <div class="rail-item person-row">
                                <div class="avatar">${item.image_url ? `<img src="${escapeHtml(item.image_url)}" alt="">` : escapeHtml(initials(item.title))}</div>
                                <div>
                                    <strong>${escapeHtml(item.title)}</strong>
                                    ${item.subtitle ? `<div class="meta">${escapeHtml(item.subtitle)}</div>` : ''}
                                </div>
                            </div>
                        `).join('') || '<div class="empty">No entries</div>'}
                    </div>
                `,
            });
        };

        addListCard('hr', '#0A58CA');
        addListCard('training', '#5B6CFF');
        addPeopleCard('birthdays', '#D946A6');

        const status = map.office_status;
        if (status) {
            cards.push({
                key: 'office_status',
                accent: '#1B9E5A',
                html: `
                    <div class="rail-card" style="--accent:#1B9E5A">
                        <h3><i class="bi bi-hdd-network"></i>${escapeHtml(status.label)}</h3>
                        ${take(status.items || [], 3).map((item) => {
                            const s = item.status || 'up';
                            return `
                                <div class="status-row">
                                    <div class="status-left"><span class="dot ${escapeHtml(s)}"></span>${escapeHtml(item.title)}</div>
                                    <span class="status-badge ${escapeHtml(s)}">${escapeHtml(s.toUpperCase())}</span>
                                </div>
                            `;
                        }).join('') || '<div class="empty">No status</div>'}
                    </div>
                `,
            });
        }

        addListCard('safety', '#E53935', 1);

        const pages = [];
        for (let i = 0; i < cards.length; i += 3) {
            pages.push(cards.slice(i, i + 3));
        }
        return pages.length ? pages : [[]];
    }

    function setHero(index) {
        heroIndex = (index + heroSlides.length) % heroSlides.length;
        const slides = els.heroSlider.querySelectorAll('.hero-slide');
        const dots = els.heroDots.querySelectorAll('button');
        slides.forEach((slide, i) => slide.classList.toggle('active', i === heroIndex));
        dots.forEach((dot, i) => dot.classList.toggle('active', i === heroIndex));
        if (heroSlides[heroIndex]) {
            els.heroKicker.textContent = heroSlides[heroIndex].kicker || 'Featured';
        }
        animateHeroProgress();
    }

    function setRail(index) {
        if (!railPages.length) return;
        railIndex = (index + railPages.length) % railPages.length;
        const pages = els.railSlider.querySelectorAll('.rail-page');
        const dots = els.railDots.querySelectorAll('button');
        pages.forEach((page, i) => page.classList.toggle('active', i === railIndex));
        dots.forEach((dot, i) => dot.classList.toggle('active', i === railIndex));
    }

    function animateHeroProgress() {
        if (progressFrame) cancelAnimationFrame(progressFrame);
        const start = performance.now();
        els.heroProgress.style.width = '0%';
        const tick = (now) => {
            const ratio = Math.min((now - start) / heroMs, 1);
            els.heroProgress.style.width = `${ratio * 100}%`;
            if (ratio < 1) progressFrame = requestAnimationFrame(tick);
        };
        progressFrame = requestAnimationFrame(tick);
    }

    function startHeroRotation() {
        if (heroTimer) clearInterval(heroTimer);
        setHero(heroIndex);
        heroTimer = setInterval(() => setHero(heroIndex + 1), heroMs);
    }

    function startRailRotation() {
        if (railTimer) clearInterval(railTimer);
        setRail(railIndex);
        if (railPages.length > 1) {
            railTimer = setInterval(() => setRail(railIndex + 1), railMs);
        }
    }

    function render(boardData) {
        const company = boardData.company_name || 'Technology Wisdom';
        if (els.companyName) els.companyName.textContent = company;
        if (els.brandLogo) els.brandLogo.alt = company;
        els.tagline.textContent = boardData.tagline || '';
        els.footerText.textContent = boardData.footer_text || '';

        if (boardData.urgent_banner) {
            els.urgentBanner.classList.remove('d-none');
            els.urgentText.textContent = boardData.urgent_banner;
        } else {
            els.urgentBanner.classList.add('d-none');
        }

        const map = sectionMap(boardData.sections);
        heroSlides = buildHeroSlides(map);
        railPages = buildRailPages(map);

        els.heroSlider.innerHTML = heroSlides.map(renderHeroSlide).join('');
        els.heroDots.innerHTML = heroSlides.map((_, i) => `<button type="button" aria-label="Slide ${i + 1}"></button>`).join('');
        els.heroDots.querySelectorAll('button').forEach((btn, i) => {
            btn.addEventListener('click', () => {
                setHero(i);
                startHeroRotation();
            });
        });

        renderKpi(map);
        renderEvents(map, boardData);

        els.railSlider.innerHTML = railPages.map((page) => `
            <div class="rail-page">${page.map((card) => card.html).join('')}</div>
        `).join('');
        els.railDots.innerHTML = railPages.map((_, i) => `<button type="button" aria-label="Page ${i + 1}"></button>`).join('');
        els.railDots.querySelectorAll('button').forEach((btn, i) => {
            btn.addEventListener('click', () => {
                setRail(i);
                startRailRotation();
            });
        });

        heroIndex = 0;
        railIndex = 0;
        startHeroRotation();
        startRailRotation();
    }

    async function refreshFeed() {
        try {
            const response = await fetch(feedUrl, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error('Feed failed');
            const data = await response.json();
            board = data;
            writeCache(data);
            render(board);
        } catch (error) {
            const cached = readCache();
            if (cached) {
                board = cached;
                render(board);
            }
            console.warn('Using cached board content', error);
        }
    }

    function updateClock() {
        const now = new Date();
        if (els.clockTime) {
            els.clockTime.textContent = now.toLocaleTimeString([], {
                hour: '2-digit',
                minute: '2-digit',
            });
        }
        if (els.clockDate) {
            els.clockDate.textContent = now.toLocaleDateString([], {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
            });
        }
    }

    writeCache(board);
    render(board);
    updateClock();
    setInterval(updateClock, 1000);
    setInterval(refreshFeed, refreshSeconds * 1000);
})();
