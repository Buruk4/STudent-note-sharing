/**
 * ajax.js — Bookmark toggle, delete note, add comment
 */
const BASE = document.querySelector('meta[name="base-url"]')?.content || '';

async function fetchAPI(url, options = {}) {
    const res = await fetch(url, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        ...options
    });
    return res.json();
}

/* ── Bookmark ──────────────────────────────────────────────── */
async function toggleBookmark(noteId, btn) {
    try {
        const data = await fetchAPI(`${BASE}/ajax/bookmark-note.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `note_id=${noteId}`
        });
        if (data.success) {
            btn.classList.toggle('bookmarked', data.bookmarked);
            btn.innerHTML = (data.bookmarked ? '★' : '☆') + ' ' + (data.bookmarked ? 'Bookmarked' : 'Bookmark');
        }
    } catch (err) { console.error(err); }
}

/* ── Delete Note ───────────────────────────────────────────── */
async function deleteNote(noteId, el) {
    if (!confirm('Are you sure you want to delete this note?')) return;
    try {
        const data = await fetchAPI(`${BASE}/ajax/delete-note.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `note_id=${noteId}`
        });
        if (data.success) {
            const row = el.closest('tr') || el.closest('.card');
            if (row) { row.style.opacity = '0'; setTimeout(() => row.remove(), 300); }
        } else {
            alert(data.error || 'Failed to delete note.');
        }
    } catch (err) { console.error(err); }
}

/* ── Add Comment ───────────────────────────────────────────── */
async function addComment(e) {
    e.preventDefault();
    const form = e.target;
    const body = new FormData(form);
    try {
        const data = await fetchAPI(`${BASE}/single-note.php?id=${body.get('note_id')}`, {
            method: 'POST',
            body
        });
        if (data.success) {
            location.reload();
        }
    } catch (err) {
        form.submit(); // fallback
    }
}
