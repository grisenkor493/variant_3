// Базовый JS: подтверждение не нужно, просто скрываем flash-сообщения через 5 секунд
document.addEventListener('DOMContentLoaded', function () {
    var alertBox = document.querySelector('.alert');
    if (alertBox) {
        setTimeout(function () { alertBox.style.display = 'none'; }, 5000);
    }
});
