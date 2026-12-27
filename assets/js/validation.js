// Extra beginner form checks can be added here later.
document.addEventListener('DOMContentLoaded', function () {
    var requiredForms = document.querySelectorAll('form[data-required]');
    requiredForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var empty = false;
            form.querySelectorAll('[required]').forEach(function (field) {
                if (!field.value.trim()) {
                    empty = true;
                }
            });
            if (empty) {
                event.preventDefault();
                alert('Please fill all required fields.');
            }
        });
    });
});
