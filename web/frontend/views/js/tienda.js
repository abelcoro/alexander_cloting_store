/* Utilidades compartidas de la tienda: sesión, navbar y carrito en localStorage. */
const CART_KEY = 'carrito_alexander';

function getCarrito()  { try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; } catch { return []; } }
function setCarrito(c) { localStorage.setItem(CART_KEY, JSON.stringify(c)); actualizarContador(); }
function vaciarCarrito() { localStorage.removeItem(CART_KEY); actualizarContador(); }

function agregarAlCarrito(prod) {
    const c = getCarrito();
    const ex = c.find(x => x.id_producto === prod.id_producto);
    if (ex) ex.cantidad += 1;
    else c.push({ id_producto: prod.id_producto, nombre: prod.nombre, precio: Number(prod.precio), imagen: prod.imagen, cantidad: 1 });
    setCarrito(c);
}

function actualizarContador() {
    const n = getCarrito().reduce((s, x) => s + x.cantidad, 0);
    document.querySelectorAll('.cart-count').forEach(e => e.textContent = n);
}

async function sesionActual() {
    try { const d = await apiGet('/auth/me'); return d.usuario; } catch { return null; }
}

async function cerrarSesion() {
    await fetch(API_BASE + '/auth/logout', { method: 'POST', credentials: 'include' });
    window.location.href = '../inicio/index.html';
}

async function renderNav(activo) {
    const cont = document.getElementById('nav');
    if (!cont) return;

    const link = (mod, txt) =>
        `<li class="nav-item">
            <a class="nav-link${activo === mod ? ' active' : ''}" href="../${mod}/index.html">${txt}</a>
        </li>`;

    const user = await sesionActual();

    const sesionHtml = user
        ? `<li class="nav-item">
               <a class="nav-link" href="../reservas/index.html">
                   <span style="color:rgba(255,255,255,.6);font-size:.8rem;">Hola,</span>
                   <strong style="color:#fff;"> ${esc(user.nombre.split(' ')[0])}</strong>
               </a>
           </li>
           <li class="nav-item">
               <a class="nav-link" href="#" onclick="cerrarSesion();return false;"
                  style="color:rgba(255,200,200,.85);font-weight:600;">Salir</a>
           </li>`
        : `<li class="nav-item">
               <a class="nav-link" href="../auth/login.html">Ingresar</a>
           </li>
           <li class="nav-item">
               <a class="nav-link" href="../auth/registro.html"
                  style="background:rgba(255,255,255,.15);border-radius:6px;font-weight:600;">Registrarse</a>
           </li>`;

    cont.innerHTML = `
        <nav class="navbar navbar-expand-lg navbar-alexander">
            <div class="container">
                <a class="navbar-brand" href="../inicio/index.html">
                    Alexander <span>Clothing</span>
                </a>
                <button class="navbar-toggler" type="button"
                        data-bs-toggle="collapse" data-bs-target="#navmenu"
                        aria-controls="navmenu" aria-expanded="false">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navmenu">
                    <ul class="navbar-nav me-auto">
                        ${link('inicio',    'Inicio')}
                        ${link('productos', 'Productos')}
                        ${link('ubicacion', 'Ubicación')}
                    </ul>
                    <ul class="navbar-nav align-items-lg-center gap-1">
                        <li class="nav-item">
                            <a class="nav-link" href="../carrito/index.html">
                                🛒 Carrito
                                <span class="badge badge-carrito cart-count">0</span>
                            </a>
                        </li>
                        ${sesionHtml}
                    </ul>
                </div>
            </div>
        </nav>`;
    actualizarContador();
}
