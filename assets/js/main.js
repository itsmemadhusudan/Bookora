document.addEventListener('DOMContentLoaded', function () {
    var form = document.querySelector('[data-check-passwords]');
    if (form) {
        form.addEventListener('submit', function (event) {
            var password = form.querySelector('[name="password"]');
            var confirm = form.querySelector('[name="confirm_password"]');
            if (password && confirm && password.value !== confirm.value) {
                event.preventDefault();
                alert('Passwords do not match.');
            }
        });
    }

    var navToggle = document.querySelector('[data-nav-toggle]');
    var categoryNav = document.querySelector('[data-category-nav]');
    if (navToggle && categoryNav) {
        navToggle.addEventListener('click', function () {
            categoryNav.classList.toggle('open');
        });
    }

    var searchToggle = document.querySelector('[data-search-toggle]');
    var headerSearch = document.querySelector('.header-search');
    if (searchToggle && headerSearch) {
        searchToggle.addEventListener('click', function () {
            headerSearch.classList.toggle('open');
        });
    }

    document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            var input = document.getElementById(button.getAttribute('data-password-toggle'));
            if (!input) {
                return;
            }
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });

    var roleSelect = document.getElementById('roleSelect');
    var sellerFields = document.getElementById('sellerFields');
    if (roleSelect && sellerFields) {
        var toggleSellerFields = function () {
            sellerFields.classList.toggle('show', roleSelect.value === 'seller');
        };
        roleSelect.addEventListener('change', toggleSellerFields);
        toggleSellerFields();
    }

    var cover = document.querySelector('[data-zoom-cover]');
    var modal = document.querySelector('[data-zoom-modal]');
    if (cover && modal) {
        cover.addEventListener('click', function () {
            modal.classList.add('show');
        });
        modal.addEventListener('click', function () {
            modal.classList.remove('show');
        });
    }

    document.querySelectorAll('[data-thumb]').forEach(function (thumb) {
        thumb.addEventListener('click', function () {
            if (cover) {
                cover.src = thumb.src;
            }
        });
    });
});
