/* ─── DATA ─── */
// These will be replaced by actual backend data in the blade views
let APORTS = [];
let USERS = [];

/* ─── NAV ─── */
const VIEWS = ['dash', 'stats', 'aport', 'users', 'temas', 'articulos', 'reports', 'export', 'config'];

function goV(n) {
    closeDD();
    VIEWS.forEach(v => {
        const viewEl = document.getElementById('view-' + v);
        const navEl = document.getElementById('sbi-' + v);
        if (viewEl) viewEl.classList.toggle('on', v === n);
        if (navEl) navEl.classList.toggle('on', v === n);
    });
    
    // Call specific view init functions if they exist
    if (n === 'aport' && typeof fillAport === 'function') fillAport();
    if (n === 'users' && typeof fillUsers === 'function') fillUsers();
    if (['dash', 'stats', 'temas', 'articulos'].includes(n) && typeof initCharts === 'function') {
        setTimeout(() => initCharts(n), 60);
    }
}

/* ─── DROPDOWN ─── */
function toggleDD(e) {
    e.stopPropagation();
    const dd = document.getElementById('userDD');
    if (dd) dd.classList.toggle('open');
}

function closeDD() {
    const dd = document.getElementById('userDD');
    if (dd) dd.classList.remove('open');
}

document.addEventListener('click', closeDD);

/* ─── THEME ─── */
let dark = false, tT;
function toggleTheme() {
    dark = !dark;
    document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
    const ic = dark ? '☀️' : '🌙';
    ['ti-login', 'ti-app'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.textContent = ic;
    });
    
    if (window._C) {
        window._C.forEach(c => {
            try { c.destroy(); } catch (e) {}
        });
    }
    window._C = [];
    
    const curView = document.querySelector('.view.on');
    if (curView) {
        const viewName = curView.id.replace('view-', '');
        if (typeof initCharts === 'function') {
            setTimeout(() => initCharts(viewName), 60);
        }
    }
}

/* ─── TOAST ─── */
function toast(msg) {
    const el = document.getElementById('toastEl');
    const msgEl = document.getElementById('toastMsg');
    if (!el || !msgEl) return;
    
    msgEl.textContent = msg;
    el.classList.add('show');
    clearTimeout(tT);
    tT = setTimeout(() => el.classList.remove('show'), 3200);
}

/* ─── SEARCH ─── */
let sT;
let searchAbortController = null;

function debounce(fn, ms) {
    return function() {
        clearTimeout(sT);
        sT = setTimeout(() => fn.apply(this, arguments), ms);
    };
}

const doSearch = debounce((type) => {
    const q = document.getElementById('search-' + type).value;
    const sector = type === 'ap' ? document.getElementById('filter-ap-sector').value : null;
    
    // Abort previous request if it's still pending
    if (searchAbortController) {
        searchAbortController.abort();
    }
    searchAbortController = new AbortController();

    // Show a loading state if needed
    const tableId = type === 'ap' ? 'tbl-aport' : 'tbl-users';
    document.getElementById(tableId).style.opacity = '0.5';

    const url = type === 'ap' ? '/admin/search/aportaciones' : '/admin/search/users';
    const params = new URLSearchParams({ q });
    if (sector) params.append('sector', sector);

    fetch(`${url}?${params.toString()}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        signal: searchAbortController.signal
    })
    .then(r => r.json())
    .then(res => {
        const tableId = type === 'ap' ? 'tbl-aport' : 'tbl-users';
        const pagId = type === 'ap' ? 'pagination-ap' : 'pagination-us';
        document.getElementById(tableId).style.opacity = '1';
        document.getElementById(tableId).innerHTML = res.html;
        document.getElementById(pagId).innerHTML = res.pagination;
        
        // Bind AJAX to new pagination links
        bindPagination(type);
    })
    .catch(err => {
        if (err.name === 'AbortError') return;
        console.error('Search error:', err);
        const tableId = type === 'ap' ? 'tbl-aport' : 'tbl-users';
        document.getElementById(tableId).style.opacity = '1';
    });
}, 250);

function bindPagination(type) {
    const pagId = type === 'ap' ? 'pagination-ap' : 'pagination-us';
    const container = document.getElementById(pagId);
    if (!container) return;

    container.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const url = new URL(this.href);
            const page = url.searchParams.get(type === 'ap' ? 'ap_page' : 'us_page') || 1;
            
            const q = document.getElementById('search-' + type).value;
            const sector = type === 'ap' ? document.getElementById('filter-ap-sector').value : null;
            
            const searchUrl = type === 'ap' ? '/admin/search/aportaciones' : '/admin/search/users';
            const params = new URLSearchParams({ q, page });
            if (sector) params.append('sector', sector);
            if (type === 'ap') params.append('ap_page', page);
            else params.append('us_page', page);

            fetch(`${searchUrl}?${params.toString()}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(res => {
                const tableId = type === 'ap' ? 'tbl-aport' : 'tbl-users';
                document.getElementById(tableId).innerHTML = res.html;
                document.getElementById(pagId).innerHTML = res.pagination;
                bindPagination(type);
                // Scroll to top of table
                document.querySelector('.main').scrollTop = 0;
            });
        });
    });
}

// Initial bind
document.addEventListener('DOMContentLoaded', () => {
    bindPagination('ap');
    bindPagination('us');
});

function clearSearch(type) {
    document.getElementById('search-' + type).value = '';
    document.getElementById('search-global').value = '';
    if (type === 'ap') document.getElementById('filter-ap-sector').value = 'Todos los sectores';
    doSearch(type);
}

function globalSearch(val) {
    const curView = document.querySelector('.view.on').id;
    if (curView === 'view-users') {
        const inputUs = document.getElementById('search-us');
        if (inputUs) {
            inputUs.value = val;
            doSearch('us');
        }
    } else {
        // Default to Aportaciones view if not in Users or already in it
        if (curView !== 'view-aport') goV('aport');
        const inputAp = document.getElementById('search-ap');
        if (inputAp) {
            inputAp.value = val;
            doSearch('ap');
        }
    }
}

/* ─── ACTIONS ─── */
function updateStatus(id, status) {
    if(!confirm('¿Estás seguro de marcar esta aportación como ' + status + '?')) return;
    
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    
    fetch('/admin/aportaciones/' + id + '/status', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrf,
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ status: status })
    })
    .then(r => r.json())
    .then(res => {
        if(res.success) {
            toast(res.message);
            doSearch('ap'); // Refrescar tabla
        }
    });
}

function confirmDelete(id) {
    if(!confirm('¿Estás seguro de eliminar permanentemente esta aportación? Esta acción no se puede deshacer.')) return;
    
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    
    fetch('/admin/aportaciones/' + id, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': csrf,
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(r => r.json())
    .then(res => {
        if(res.success) {
            toast(res.message);
            doSearch('ap'); // Refrescar tabla
        }
    });
}

/* ─── CHARTS ─── */
window._C = [];
function mkChart(id, type, data, opts = {}) {
    const el = document.getElementById(id);
    if (!el) return;
    
    try {
        const existingChart = Chart.getChart(id);
        if (existingChart) existingChart.destroy();
    } catch (e) {}
    
    const def = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: dark ? '#0f1a2e' : '#fff',
                titleColor: dark ? '#e8eef8' : '#0f1f3d',
                bodyColor: dark ? '#8ea4c8' : '#3d4f6e',
                borderColor: dark ? 'rgba(255,255,255,.1)' : 'rgba(15,31,61,.1)',
                borderWidth: 1,
                cornerRadius: 8,
                padding: 10
            }
        },
        scales: {
            x: {
                grid: { color: dark ? 'rgba(255,255,255,.05)' : 'rgba(15,31,61,.06)' },
                ticks: {
                    color: dark ? '#4a607e' : '#7a8aa8',
                    font: { size: 11, family: "'Plus Jakarta Sans',sans-serif" }
                }
            },
            y: {
                grid: { color: dark ? 'rgba(255,255,255,.05)' : 'rgba(15,31,61,.06)' },
                ticks: {
                    color: dark ? '#4a607e' : '#7a8aa8',
                    font: { size: 11, family: "'Plus Jakarta Sans',sans-serif" }
                }
            }
        }
    };
    
    const c = new Chart(el, { type, data, options: { ...def, ...opts } });
    window._C.push(c);
    return c;
}
