// Ask before removing a cart item
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-confirm-remove]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!confirm('Remove this book from the cart?')) {
                event.preventDefault();
            }
        });
    });
});
