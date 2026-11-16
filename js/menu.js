// js/menu.js - Menú desplegable d'usuari amb jQuery

$(function () {
    const $boto = $('#boto-compte');
    const $desplegable = $('#desplegable-compte');

    function tancar() {
        $desplegable.slideUp(200);
        $boto.attr('aria-expanded', 'false');
    }

    $boto.on('click', function (event) {
        event.stopPropagation();
        $desplegable.stop().slideToggle(200);
        const obert = $boto.attr('aria-expanded') === 'true';
        $boto.attr('aria-expanded', obert ? 'false' : 'true');
    });

    $desplegable.on('click', function (event) {
        event.stopPropagation();
    });

    $(document).on('click', tancar);

    $(document).on('keydown', function (event) {
        if (event.key === 'Escape') {
            tancar();
        }
    });
});