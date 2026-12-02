// ==========================================================================
// Catálogo Musical - Scripts de interfaz (main.js)
// ==========================================================================

document.addEventListener('DOMContentLoaded', () => {

    // 1. Filtrado dinámico de tarjetas (artistas, canciones, usuarios)
    const filterInput = document.getElementById('filter-catalog');
    const cards = document.querySelectorAll('.catalog-card');

    if (filterInput) {
        filterInput.addEventListener('input', (e) => {
            const term = e.target.value.toLowerCase().trim();
            cards.forEach((card) => {
                const name = (card.getAttribute('data-nombre') || '').toLowerCase();
                card.style.display = name.includes(term) ? '' : 'none';
            });
        });
    }

    // 2. Botón "Ver": muestra el nombre del elemento seleccionado
    document.querySelectorAll('.btn-ver-info').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            alert(`Has seleccionado: ${e.currentTarget.getAttribute('data-item')}`);
        });
    });

    // 3. Marca como activo el enlace de la sección actual en la barra de navegación
    const path = window.location.pathname.replace(/\/$/, '');
    document.querySelectorAll('.cm-nav .nav-link').forEach((link) => {
        const href = link.getAttribute('href') || '';
        if (href.startsWith('#') || href.includes('#')) return;
        if (new URL(href, window.location.origin).pathname.replace(/\/$/, '') === path) {
            link.classList.add('active');
            link.setAttribute('aria-current', 'page');
        }
    });
});
