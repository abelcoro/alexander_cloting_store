/* Helpers para consumir la API. Usan cookies de sesión (credentials: include). */

async function apiGet(ruta) {
    const res = await fetch(API_BASE + ruta, { credentials: 'include' });
    if (res.status === 401) { window.location.href = '../auth/login.html'; throw new Error('401'); }
    if (!res.ok) throw new Error('Error ' + res.status);
    return res.json();
}

async function apiSend(ruta, metodo, data) {
    const res = await fetch(API_BASE + ruta, {
        method: metodo,
        credentials: 'include',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data || {})
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok) throw new Error(json.error || ('Error ' + res.status));
    return json;
}

/* Para enviar formularios con archivos (productos). */
async function apiForm(ruta, formData) {
    const res = await fetch(API_BASE + ruta, { method: 'POST', credentials: 'include', body: formData });
    const json = await res.json().catch(() => ({}));
    if (!res.ok) throw new Error(json.error || ('Error ' + res.status));
    return json;
}

const apiPost   = (ruta, data) => apiSend(ruta, 'POST', data);
const apiPut    = (ruta, data) => apiSend(ruta, 'PUT', data);
const apiDelete = (ruta)       => apiSend(ruta, 'DELETE', {});

/* Escapa texto para evitar inyección de HTML al pintar. */
function esc(t) {
    return String(t ?? '').replace(/[&<>"']/g, c =>
        ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
}
