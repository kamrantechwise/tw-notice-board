(() => {
    const body = document.body;
    const feedUrl = body.dataset.feedUrl;
    let rotationSeconds = Number(body.dataset.rotation || 10);
    const refreshSeconds = Number(body.dataset.refresh || 60);

    const featured = document.getElementById('featured');
    const noticeList = document.getElementById('noticeList');
    const progressBar = document.getElementById('progressBar');
    const clockTime = document.getElementById('clockTime');
    const clockDate = document.getElementById('clockDate');
    const companyName = document.getElementById('companyName');
    const tagline = document.getElementById('tagline');
    const footerText = document.getElementById('footerText');

    let notices = Array.isArray(window.__INITIAL_NOTICES__) ? window.__INITIAL_NOTICES__ : [];
    let index = 0;
    let timer = null;
    let progressTimer = null;

    function updateClock() {
        const now = new Date();
        clockTime.textContent = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        clockDate.textContent = now.toLocaleDateString([], {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
        });
    }

    function durationFor(notice) {
        if (!notice) return rotationSeconds * 1000;
        if (notice.priority === 'urgent') return (rotationSeconds + 4) * 1000;
        if (notice.priority === 'important') return (rotationSeconds + 2) * 1000;
        return rotationSeconds * 1000;
    }

    function truncate(text, length = 90) {
        const clean = String(text || '').replace(/\s+/g, ' ').trim();
        return clean.length > length ? `${clean.slice(0, length - 1)}…` : clean;
    }

    function renderList() {
        if (!notices.length) {
            noticeList.innerHTML = '<div class="notice-card"><strong>No live notices</strong><div class="excerpt">Add content from the admin panel.</div></div>';
            return;
        }

        noticeList.innerHTML = notices.map((notice, i) => `
            <article class="notice-card ${i === index ? 'active' : ''}" data-index="${i}">
                <div class="top">
                    <span class="cat" style="--chip:${notice.category?.color || '#0693E3'}">${notice.category?.name || 'Notice'}</span>
                    <span class="priority-badge ${notice.priority}">${notice.priority}</span>
                </div>
                <strong>${escapeHtml(notice.title)}</strong>
                <div class="excerpt">${escapeHtml(truncate(notice.body))}</div>
            </article>
        `).join('');

        noticeList.querySelectorAll('.notice-card').forEach((card) => {
            card.addEventListener('click', () => {
                index = Number(card.dataset.index);
                showCurrent();
                startRotation();
            });
        });
    }

    function escapeHtml(value) {
        return String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function renderFeatured(notice) {
        if (!notice) {
            featured.className = 'featured empty';
            featured.innerHTML = '<div class="featured-empty">No active notices right now.</div>';
            return;
        }

        const hasImage = Boolean(notice.image_url);
        featured.className = `featured ${hasImage ? 'has-image' : ''} fade-in`;
        featured.innerHTML = `
            <div class="featured-copy">
                <div class="featured-kicker">
                    <span class="chip" style="--chip:${notice.category?.color || '#0693E3'}">${escapeHtml(notice.category?.name || 'Notice')}</span>
                    <span class="priority-badge ${notice.priority}">${escapeHtml(notice.priority)}${notice.is_pinned ? ' · pinned' : ''}</span>
                </div>
                <h1>${escapeHtml(notice.title)}</h1>
                <p>${escapeHtml(notice.body)}</p>
                <div class="featured-meta">${escapeHtml(notice.created_at || '')}</div>
            </div>
            ${hasImage ? `<img class="featured-image" src="${escapeHtml(notice.image_url)}" alt="">` : ''}
        `;
    }

    function animateProgress(ms) {
        if (progressTimer) cancelAnimationFrame(progressTimer);
        const start = performance.now();
        progressBar.style.width = '0%';

        function tick(now) {
            const ratio = Math.min((now - start) / ms, 1);
            progressBar.style.width = `${ratio * 100}%`;
            if (ratio < 1) {
                progressTimer = requestAnimationFrame(tick);
            }
        }

        progressTimer = requestAnimationFrame(tick);
    }

    function showCurrent() {
        const notice = notices[index] || null;
        renderFeatured(notice);
        renderList();
        animateProgress(durationFor(notice));
    }

    function startRotation() {
        if (timer) clearTimeout(timer);
        if (!notices.length) {
            showCurrent();
            return;
        }

        showCurrent();
        const ms = durationFor(notices[index]);
        timer = setTimeout(() => {
            index = (index + 1) % notices.length;
            startRotation();
        }, ms);
    }

    async function refreshFeed() {
        try {
            const response = await fetch(feedUrl, { headers: { Accept: 'application/json' } });
            if (!response.ok) return;
            const data = await response.json();
            notices = data.notices || [];
            rotationSeconds = Number(data.rotation_seconds || rotationSeconds);
            if (data.company_name) companyName.textContent = data.company_name;
            if (data.tagline) tagline.textContent = data.tagline;
            if (data.footer_text) footerText.textContent = data.footer_text;
            if (index >= notices.length) index = 0;
            startRotation();
        } catch (error) {
            console.warn('Board refresh failed', error);
        }
    }

    updateClock();
    setInterval(updateClock, 1000);
    startRotation();
    setInterval(refreshFeed, refreshSeconds * 1000);
})();
