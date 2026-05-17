/**
 * search.js — AJAX Live Search with debounce
 */
document.addEventListener('DOMContentLoaded', () => {
    const input   = document.getElementById('live-search-input');
    const results = document.getElementById('search-results');
    if (!input || !results) return;

    let timer = null;
    const BASE = document.querySelector('meta[name="base-url"]')?.content || '';

    input.addEventListener('input', () => {
        clearTimeout(timer);
        const q = input.value.trim();
        if (q.length < 2) { results.innerHTML = ''; return; }

        timer = setTimeout(async () => {
            try {
                const res = await fetch(`${BASE}/ajax/live-search.php?q=${encodeURIComponent(q)}`);
                const data = await res.json();
                if (data.length === 0) {
                    results.innerHTML = '<div class="empty-state"><div class="empty-state__icon">🔍</div><p>No notes found for "' + q + '"</p></div>';
                    return;
                }
                results.innerHTML = data.map(note => `
                    <a href="${BASE}/single-note.php?id=${note.id}" class="card" style="text-decoration:none;">
                        <span class="card__badge">${note.department_name}</span>
                        <h3 class="card__title">${note.title}</h3>
                        <div class="card__meta">
                            <span>👤 ${note.author_name}</span>
                            <span>⬇ ${note.download_count}</span>
                        </div>
                    </a>
                `).join('');
            } catch (err) {
                console.error('Search error:', err);
            }
        }, 300);
    });
});
