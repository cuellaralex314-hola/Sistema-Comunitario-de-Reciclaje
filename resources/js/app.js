const mobileMenuToggle = document.querySelector('[data-mobile-menu-toggle]');
const mobileMenu = document.getElementById('mobile-menu');

if (mobileMenuToggle && mobileMenu) {
    const openIcon = mobileMenuToggle.querySelector('[data-menu-icon="open"]');
    const closeIcon = mobileMenuToggle.querySelector('[data-menu-icon="close"]');

    mobileMenuToggle.addEventListener('click', () => {
        const isExpanded = mobileMenuToggle.getAttribute('aria-expanded') === 'true';
        const shouldExpand = !isExpanded;

        mobileMenuToggle.setAttribute('aria-expanded', String(shouldExpand));
        mobileMenu.classList.toggle('hidden', !shouldExpand);
        mobileMenu.classList.toggle('block', shouldExpand);
        openIcon?.classList.toggle('hidden', shouldExpand);
        closeIcon?.classList.toggle('hidden', !shouldExpand);
    });
}

// Tarjetas de la guía: al tocarlas giran (la animación está en app.css, clase .is-flipped).
document.addEventListener('click', (evento) => {
    const tarjeta = evento.target.closest('[data-flip]');

    if (!tarjeta) {
        return;
    }

    const girada = tarjeta.classList.toggle('is-flipped');
    tarjeta.setAttribute('aria-pressed', String(girada));
});

// Filtro "Todos / Abiertos ahora" de los puntos verdes.
document.querySelectorAll('[data-filtro-puntos]').forEach((grupo) => {
    const lista = document.getElementById(grupo.dataset.filtroPuntos);
    const vacio = document.getElementById(`${grupo.dataset.filtroPuntos}-vacio`);

    if (!lista) {
        return;
    }

    grupo.querySelectorAll('button[data-filtro]').forEach((boton) => {
        boton.addEventListener('click', () => {
            const soloAbiertos = boton.dataset.filtro === 'abiertos';
            let visibles = 0;

            lista.querySelectorAll('[data-abierto]').forEach((punto) => {
                const mostrar = !soloAbiertos || punto.dataset.abierto === '1';
                punto.hidden = !mostrar;
                visibles += mostrar ? 1 : 0;
            });

            grupo.querySelectorAll('button[data-filtro]').forEach((otro) => {
                otro.setAttribute('aria-pressed', String(otro === boton));
            });

            vacio?.classList.toggle('hidden', visibles > 0);
        });
    });
});

// Echo: conexión WebSocket con Laravel Reverb (notificaciones en tiempo real).

import './echo';
