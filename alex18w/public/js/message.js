document.addEventListener('DOMContentLoaded', () => {
    const buttons = document.querySelectorAll('.closeBtn');
    
    // кнопки "закрыть" по щелчку и перейти на домашнюю страницу
    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            window.location = '/';
        });
    });
});