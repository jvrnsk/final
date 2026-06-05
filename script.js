// Дождаться загрузки DOM
document.addEventListener('DOMContentLoaded', function() {
    
    // ========== ПЕРЕМЕННЫЕ И ЭЛЕМЕНТЫ ==========
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    const mobileClose = document.getElementById('mobileClose');
    const mobileDropdowns = document.querySelectorAll('.mobile-dropdown-toggle');
    const contactForm = document.getElementById('contact-form');
    const submitBtn = document.getElementById('submitBtn');
    const formMessage = document.getElementById('formMessage');
    const slider = document.getElementById('slider');
    const prevBtn = document.getElementById('prevSlide');
    const nextBtn = document.getElementById('nextSlide');
    const dots = document.querySelectorAll('.dot');
    
    let currentSlide = 0;
    const totalSlides = document.querySelectorAll('.slide').length;
    
    // ========== МОБИЛЬНОЕ МЕНЮ ==========
    // Открытие меню
    mobileMenuToggle.addEventListener('click', function() {
        mobileMenu.classList.add('active');
        document.body.style.overflow = 'hidden'; // Блокируем скролл
    });
    
    // Закрытие меню
    mobileClose.addEventListener('click', function() {
        mobileMenu.classList.remove('active');
        document.body.style.overflow = ''; // Восстанавливаем скролл
    });
    
    // Закрытие меню при клике вне его
    document.addEventListener('click', function(event) {
        if (!mobileMenu.contains(event.target) && !mobileMenuToggle.contains(event.target)) {
            mobileMenu.classList.remove('active');
            document.body.style.overflow = '';
        }
    });
    
    // Выпадающие пункты в мобильном меню
    mobileDropdowns.forEach(function(dropdown) {
        dropdown.addEventListener('click', function(e) {
            e.preventDefault();
            const parent = this.parentElement;
            parent.classList.toggle('active');
        });
    });
    
    // ========== ВЫПАДАЮЩЕЕ МЕНЮ ДЛЯ ДЕСКТОПА ==========
    // Добавляем обработчики для выпадающего меню при наведении
    const desktopDropdowns = document.querySelectorAll('.dropdown');
    
    desktopDropdowns.forEach(function(dropdown) {
        const content = dropdown.querySelector('.dropdown-content');
        
        // Показываем меню при наведении
        dropdown.addEventListener('mouseenter', function() {
            content.style.opacity = '1';
            content.style.visibility = 'visible';
            content.style.transform = 'translateY(0)';
        });
        
        // Скрываем меню при уходе мыши
        dropdown.addEventListener('mouseleave', function() {
            content.style.opacity = '0';
            content.style.visibility = 'hidden';
            content.style.transform = 'translateY(10px)';
        });
    });
    
    // ========== СЛАЙДЕР ==========
    // Функция для показа слайда
    function showSlide(index) {
        // Корректируем индекс, если он выходит за пределы
        if (index >= totalSlides) {
            currentSlide = 0;
        } else if (index < 0) {
            currentSlide = totalSlides - 1;
        } else {
            currentSlide = index;
        }
        
        // Перемещаем слайдер
        slider.style.transform = `translateX(-${currentSlide * 100}%)`;
        
        // Обновляем активные точки
        dots.forEach(dot => dot.classList.remove('active'));
        dots[currentSlide].classList.add('active');
    }
    
    // Следующий слайд
    nextBtn.addEventListener('click', function() {
        showSlide(currentSlide + 1);
    });
    
    // Предыдущий слайд
    prevBtn.addEventListener('click', function() {
        showSlide(currentSlide - 1);
    });
    
    // Переход к слайду по точке
    dots.forEach(dot => {
        dot.addEventListener('click', function() {
            const slideIndex = parseInt(this.getAttribute('data-slide'));
            showSlide(slideIndex);
        });
    });
    
    // Автопереключение слайдов каждые 5 секунд
    setInterval(function() {
        showSlide(currentSlide + 1);
    }, 5000);
    
    // ========== ФОРМА ОБРАТНОЙ СВЯЗИ ==========
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault(); // Предотвращаем стандартную отправку
        
        // Получаем данные формы
        const formData = new FormData(contactForm);
        const formDataObj = {};
        
        for (let [key, value] of formData.entries()) {
            formDataObj[key] = value;
        }
        
        // Показываем индикатор загрузки
        const btnText = submitBtn.querySelector('.btn-text');
        const btnLoading = submitBtn.querySelector('.btn-loading');
        
        btnText.style.display = 'none';
        btnLoading.style.display = 'flex';
        submitBtn.disabled = true;
        
        // Имитируем отправку на сервер (в реальном проекте здесь будет fetch)
        setTimeout(function() {
            // Скрываем индикатор загрузки
            btnText.style.display = 'block';
            btnLoading.style.display = 'none';
            submitBtn.disabled = false;
            
            // Показываем сообщение об успехе
            formMessage.textContent = 'Сообщение успешно отправлено! Мы свяжемся с вами в ближайшее время.';
            formMessage.className = 'form-message success';
            
            // Очищаем форму
            contactForm.reset();
            
            // Скрываем сообщение через 5 секунд
            setTimeout(function() {
                formMessage.style.display = 'none';
            }, 5000);
            
        }, 2000); // Имитация задержки сети
        
        // В реальном проекте здесь будет что-то вроде:
        /*
        fetch('https://ваш-сервис-для-форм.com/submit', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            // Обработка успешной отправки
        })
        .catch(error => {
            // Обработка ошибки
            formMessage.textContent = 'Ошибка при отправке. Пожалуйста, попробуйте еще раз.';
            formMessage.className = 'form-message error';
        });
        */
    });
    
    // ========== ВАЛИДАЦИЯ ФОРМЫ ==========
    const emailInput = document.getElementById('email');
    
    emailInput.addEventListener('blur', function() {
        const email = this.value;
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (email && !emailPattern.test(email)) {
            this.style.borderColor = '#e74c3c';
        } else {
            this.style.borderColor = '#ddd';
        }
    });
    
    // ========== ПЛАВНАЯ ПРОКРУТКА К ЯКОРЯМ ==========
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            
            if (targetId === '#') return;
            
            e.preventDefault();
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                // Закрываем мобильное меню если оно открыто
                mobileMenu.classList.remove('active');
                document.body.style.overflow = '';
                
                // Плавная прокрутка
                window.scrollTo({
                    top: targetElement.offsetTop - 80,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // ========== ОБРАБОТКА ВИДЕО ==========
    const headerVideo = document.getElementById('headerVideo');
    
    // Добавляем управление видео для мобильных устройств
    if (window.innerWidth < 768) {
        // На мобильных можно поставить видео на паузу для экономии трафика
        headerVideo.pause();
        
        // Воспроизводим только когда пользователь прокручивает до шапки
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    headerVideo.play();
                } else {
                    headerVideo.pause();
                }
            });
        }, { threshold: 0.5 });
        
        observer.observe(headerVideo);
    }
    
    // ========== ДОПОЛНИТЕЛЬНЫЕ ЭФФЕКТЫ ==========
    // Эффект параллакса для шапки
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const videoContainer = document.querySelector('.video-container');
        
        if (videoContainer && scrolled < 500) {
            videoContainer.style.transform = `translateY(${scrolled * 0.5}px)`;
        }
        
        // Изменение навигации при прокрутке
        const navbar = document.querySelector('.navbar');
        if (scrolled > 100) {
            navbar.style.backgroundColor = 'rgba(44, 62, 80, 0.95)';
            navbar.style.padding = '10px 0';
        } else {
            navbar.style.backgroundColor = 'rgba(44, 62, 80, 0.9)';
            navbar.style.padding = '20px 0';
        }
    });
    
    // Анимация появления элементов при скролле
    const animateOnScroll = function() {
        const elements = document.querySelectorAll('.service-card, .section-title, .slide-content');
        
        elements.forEach(element => {
            const elementPosition = element.getBoundingClientRect().top;
            const screenPosition = window.innerHeight / 1.2;
            
            if (elementPosition < screenPosition) {
                element.style.opacity = '1';
                element.style.transform = 'translateY(0)';
            }
        });
    };
    
    // Устанавливаем начальные стили для анимации
    document.querySelectorAll('.service-card, .section-title, .slide-content').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    });
    
    // Запускаем анимацию при загрузке и скролле
    window.addEventListener('load', animateOnScroll);
    window.addEventListener('scroll', animateOnScroll);
    
    // ========== ПРОВЕРКА ПОДДЕРЖКИ ВИДЕО ==========
    // Проверяем поддержку видео формата
    function supportsVideoType(type) {
        const video = document.createElement('video');
        return video.canPlayType && video.canPlayType(`video/${type}; codecs="avc1.42E01E, mp4a.40.2"`) !== '';
    }
    
    // Если браузер не поддерживает MP4, показываем заглушку
    if (!supportsVideoType('mp4')) {
        const videoContainer = document.querySelector('.video-container');
        if (videoContainer) {
            videoContainer.innerHTML = '<div class="video-fallback" style="width:100%;height:100%;background:linear-gradient(135deg, #3498db 0%, #2c3e50 100%);"></div>';
        }
    }
});
