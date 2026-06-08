async function apiGet(ruta) {
    const res = await fetch(API_BASE + ruta, { credentials: 'include' });
    if (!res.ok) throw new Error('Error ' + res.status);
    return res.json();
}
async function apiSend(ruta, metodo, data) {
    const res = await fetch(API_BASE + ruta, {
        method: metodo, credentials: 'include',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data || {})
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok) throw new Error(json.error || ('Error ' + res.status));
    return json;
}
const apiPost = (r, d) => apiSend(r, 'POST', d);

function esc(t) {
    return String(t ?? '').replace(/[&<>"']/g, c =>
        ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
}
