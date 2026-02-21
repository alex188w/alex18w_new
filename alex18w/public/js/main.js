document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById("modal");
    const modalImage = document.getElementById("modal-image");
    const alexPhoto = document.getElementById("alex1"); // 👈 получаем изображение

    // Клик на изображение — показать модальное окно
    alexPhoto.addEventListener('click', () => {
        modal.style.display = "block";
        modalImage.src = alexPhoto.src;
    });

    // Клик по фону модального окна — скрыть его
    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            modal.style.display = "none";
        }
    });

    // Клик по изображению — тоже закрываем
    modalImage.addEventListener('click', function () {
        modal.style.display = "none";
    });
});

// Скрипт для отображения времени
var div = document.getElementById('time');
function showTime() {
    var now_t = new Date();
    var Hours = now_t.getHours();
    if (Hours < 10) {
        Hours = "0" + Hours;
    }
    var Minutes = now_t.getMinutes();
    if (Minutes < 10) {
        Minutes = "0" + Minutes;
    }
    var Seconds = now_t.getSeconds();
    if (Seconds < 10) {
        Seconds = "0" + Seconds;
    }
    div.innerHTML = '<div>' + Hours + ":" + Minutes + ":" + Seconds + '</div>';
}
setInterval(showTime, 250);