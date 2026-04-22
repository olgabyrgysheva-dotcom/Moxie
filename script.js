document.addEventListener('DOMContentLoaded', () => {
    console.log('✅ MOXIE System: Script loaded');

    // =========================================
    // 1. ЛОГИКА ЦВЕТОВЫХ ТЕМ (CYBERPUNK STYLE)
    // =========================================
    const themeToggle = document.getElementById('theme-toggle');
    const body = document.body;

    // Список тем (пустая строка = красная тема по умолчанию)
    const themes = ['', 'theme-blue', 'theme-green', 'theme-purple', 'theme-gold'];
    const icons = ['🌙', '🔵', '🟢', '🟣', '🟡']; // Иконки для каждой темы
    
    // Текущий индекс темы
    let currentThemeIndex = 0;

    // Проверяем сохраненную тему
    const savedTheme = localStorage.getItem('moxie-theme');
    if (savedTheme) {
        const index = themes.indexOf(savedTheme);
        if (index !== -1) {
            currentThemeIndex = index;
            body.className = savedTheme; // Применяем класс
        }
    }

    // Обновляем иконку при загрузке
    if (themeToggle) {
        themeToggle.textContent = icons[currentThemeIndex];

        themeToggle.addEventListener('click', () => {
            // Переключаем на следующую тему
            currentThemeIndex = (currentThemeIndex + 1) % themes.length;
            const newTheme = themes[currentThemeIndex];

            // Применяем тему
            body.className = newTheme;
            localStorage.setItem('moxie-theme', newTheme);

            // Меняем иконку
            themeToggle.textContent = icons[currentThemeIndex];
            
            console.log(`🎨 Theme switched to: ${newTheme || 'Red Default'}`);
        });
    }

    // =========================================
    // 2. ЛОГИКА ЗАГРУЗКИ ФАЙЛОВ (Аватар + Обои)
    // =========================================
    const setupUpload = (btnId, inputId, formId) => {
        const btn = document.getElementById(btnId);
        const input = document.getElementById(inputId);
        const form = document.getElementById(formId);

        if (btn && input && form) {
            // Клик по кнопке -> клик по скрытому инпуту
            btn.addEventListener('click', (e) => {
                e.preventDefault(); // На всякий случай
                input.click();
            });

            // Выбор файла -> отправка формы
            input.addEventListener('change', () => {
                if (input.files && input.files[0]) {
                    console.log(`📂 File selected for ${btnId}. Submitting...`);
                    form.submit();
                }
            });
        } else {
            // Если элементов нет (например, мы не на странице профиля), просто молчим или пишем в консоль
            // console.log(`ℹ️ Upload elements not found on this page: ${btnId}`);
        }
    };

    // Запускаем настройку для обоев и аватара
    setupUpload('cover-btn', 'cover-input', 'cover-form');
    setupUpload('avatar-btn', 'avatar-input', 'avatar-form');
});