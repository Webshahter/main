/**
 * main.js
 * Простая логика лайтбокса без изменения URL, с обработкой плейсхолдеров.
 */
document.addEventListener('DOMContentLoaded', () => {
    const galleryContainer = document.querySelector('.gallery-figures');
    if (!galleryContainer) return;

    // Создаем элементы лайтбокса один раз
    const lightbox = document.createElement('div');
    lightbox.id = 'simple-lightbox';
    lightbox.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.85); display: none; align-items: center; justify-content: center; z-index: 1000; cursor: pointer;';
    
    const lightboxImg = document.createElement('img');
    lightboxImg.style.cssText = 'max-width: 90%; max-height: 80%; border-radius: 5px;';
    
    lightbox.appendChild(lightboxImg);
    document.body.appendChild(lightbox);

    // Функция для показа лайтбокса
    const showLightbox = (imgElement, urlToShow) => {
        // Проверяем, что URL передан
        if (!urlToShow) return;

        lightboxImg.src = urlToShow;
        lightboxImg.alt = imgElement.alt;
        lightbox.style.display = 'flex';
        document.body.style.overflow = 'hidden'; // Запрещаем прокрутку фона
    };

    // Функция для скрытия лайтбокса
    const hideLightbox = () => {
        lightbox.style.display = 'none';
        lightboxImg.src = ''; // Очищаем src для остановки загрузки
        document.body.style.overflow = 'auto'; // Возвращаем прокрутку
    };
    
    // Закрытие лайтбокса
    lightbox.addEventListener('click', hideLightbox);
    document.addEventListener('keydown', (e) => {
        if (e.key === "Escape") {
            hideLightbox();
        }
    });

    // Обработчик кликов на всю галерею
    galleryContainer.addEventListener('click', (e) => {
        // Ищем ближайший родительский элемент <figure>
        const targetFigure = e.target.closest('figure');

        if (targetFigure) {
            e.preventDefault();
            // Находим картинку <img> внутри этой <figure>
            const imgElement = targetFigure.querySelector('img');
            
            if (imgElement) {
                const thumbSrc = imgElement.src;

                // --- НОВАЯ ЛОГИКА ---
                // Проверяем, является ли превью картинкой-заглушкой
                // (Ищем в названии файла характерные слова)
                if (thumbSrc.includes('not_image_available') || thumbSrc.includes('noimage')) {
                    // Если это заглушка, то в лайтбоксе показываем её же
                    showLightbox(imgElement, thumbSrc);
                } else {
                    // Иначе, как и раньше, показываем полноразмерную картинку
                    showLightbox(imgElement, imgElement.dataset.srcOriginal);
                }
            }
        }
    });
});


/**
 * Auto-fill report abuse form with current URL
 */
document.addEventListener('DOMContentLoaded', () => {
    const reportUrlField = document.getElementById('report_url');
    if (reportUrlField && !reportUrlField.value) {
        // If URL field is empty, fill it with current page URL
        reportUrlField.value = window.location.href;
    }
});
