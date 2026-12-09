$(document).ready(function () {
    const $menuToggle = $('.menu-toggle');
    const $sidebar = $('.sidebar');

    $menuToggle.on('click', function () {
        const isOpen = $sidebar.toggleClass('sidebar-open').hasClass('sidebar-open');
        $menuToggle.attr('aria-expanded', isOpen ? 'true' : 'false');
    });

    $(document).on('click', function (event) {
        if (window.innerWidth > 900) return;

        const clickedInsideMenu = $(event.target).closest('.sidebar, .menu-toggle').length > 0;
        if (!clickedInsideMenu) {
            $sidebar.removeClass('sidebar-open');
            $menuToggle.attr('aria-expanded', 'false');
        }
    });

    $(document).on('submit', 'form[data-confirm]', function (event) {
        event.preventDefault();

        const form = this;
        const message = $(form).data('confirm');

        Swal.fire({
            icon: 'warning',
            title: 'Tem certeza?',
            text: message,
            showCancelButton: true,
            confirmButtonText: 'Sim, continuar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#D71920',
        }).then(function (result) {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
