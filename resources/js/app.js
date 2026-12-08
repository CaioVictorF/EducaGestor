import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';

window.Swal = Swal;

function initConfirmations() {
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        if (form.dataset.confirmBound === 'true') {
            return;
        }

        form.dataset.confirmBound = 'true';

        form.addEventListener('submit', (event) => {
            if (form.dataset.confirmed === 'true') {
                return;
            }

            event.preventDefault();

            Swal.fire({
                title: form.dataset.confirmTitle || 'Tem certeza?',
                text: form.dataset.confirm,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: form.dataset.confirmButton || 'Sim, excluir',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: form.dataset.confirmColor || '#dc2626',
                cancelButtonColor: '#64748b',
                reverseButtons: true,
                focusCancel: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    form.dataset.confirmed = 'true';
                    form.submit();
                }
            });
        });
    });
}

function initMobileMenu() {
    const toggle = document.querySelector('[data-mobile-menu-toggle]');
    const menu = document.querySelector('[data-mobile-menu]');

    if (!toggle || !menu) {
        return;
    }

    toggle.addEventListener('click', () => {
        menu.classList.toggle('hidden');
        toggle.setAttribute('aria-expanded', String(!menu.classList.contains('hidden')));
    });
}

function initAutoDismiss() {
    document.querySelectorAll('[data-auto-dismiss]').forEach((element) => {
        setTimeout(() => {
            element.classList.add('opacity-0', 'transition-opacity', 'duration-500');
            setTimeout(() => element.remove(), 500);
        }, 5000);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initConfirmations();
    initMobileMenu();
    initAutoDismiss();
});
