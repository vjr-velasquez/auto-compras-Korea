function iniciarCarruseles() {
    document.querySelectorAll('[data-product-carousel]').forEach((carrusel) => {
        const fotos = [...carrusel.querySelectorAll('[data-carousel-slide]')];
        if (fotos.length < 2) return;

        const contador = carrusel.querySelector('[data-carousel-counter]');
        let actual = 0;

        const mostrar = (indice) => {
            actual = (indice + fotos.length) % fotos.length;
            fotos.forEach((foto, posicion) => {
                foto.hidden = posicion !== actual;
            });
            contador.textContent = (actual + 1) + ' / ' + fotos.length;
        };

        carrusel.querySelector('[data-carousel-prev]').addEventListener('click', () => mostrar(actual - 1));
        carrusel.querySelector('[data-carousel-next]').addEventListener('click', () => mostrar(actual + 1));
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', iniciarCarruseles);
} else {
    iniciarCarruseles();
}
