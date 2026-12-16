<?php /* https://chat.deepseek.com/a/chat/s/a2c76d6d-1690-4d26-ac6a-5644b80a78aa */ ?>
<div class="wheel-wrapper" id="wheelContainer">
    <div class="wheel-header">
        <h2 class="wheel-title">
            <span class="highlight-text">Колесо призов</span>
        </h2>
        <p class="wheel-subtitle">
            Крутите и получите <span class="green-text">гарантированный подарок</span> при вызове инженера на замер
        </p>
    </div>

    <!-- Слайдер с карточками -->
    <div class="slider-container" id="sliderContainer">
        <div class="slider-track" id="sliderTrack">
            <!-- Карточки будут добавлены JS -->
        </div>
    </div>

    <!-- Форма -->
    <form class="wheel-form" id="wheelForm" novalidate>
        <div class="input-row">
            <input type="text" class="input-field" id="userName" placeholder="Ваше имя" required>
            <input type="tel" class="input-field" id="userPhone" placeholder="+7 (___) ___-__-__" required>
            <button type="button" class="btn-spin" id="spinButton">
                <span class="icon">🎰</span> Крутить
            </button>
        </div>

        <div class="privacy-check">
            <input type="checkbox" id="privacyConsent" checked required>
            <label for="privacyConsent">
                Согласен(на) на обработку <a href="/privacy-policy" target="_blank">персональных данных</a>
            </label>
        </div>
        <input type="hidden" name="csrf_token" value="<?= csrf_hash() ?>">
        <input type="hidden" name="source" value="wheel">
    </form>

    <!-- Результат -->
    <div class="result-box" id="resultBox">
        <div class="result-title">
            🎉 Ваш приз: <span class="prize-name" id="resultPrizeName">Скидка 10%</span>
        </div>
        <div class="result-desc" id="resultDesc">
            Приз активируется при вызове инженера на <span class="highlight">бесплатный замер</span>
            <small>⏱ Действует 5 дней. Менеджер свяжется с вами в ближайшее время.</small>
        </div>
    </div>
</div>
<script>
    (function() {
        "use strict";

/*
        // ----- НАСТРОЙКИ ПРИЗОВ -----
        const PRIZES = [
            { name: 'Скидка 5% на монтаж', desc: 'Активируется при заказе монтажа', image: '<?= STATIC_FILES ?>images/gifter/prize-montazh5.png', badge: '💰 Экономия' },
            { name: 'Бесплатный монтаж', desc: 'Монтаж станции в подарок', image: '<?= STATIC_FILES ?>images/gifter/prize-free-montazh.png', badge: '⭐ ДЖЕКПОТ', isJackpot: true },
            { name: 'Скидка 50% на ТО', desc: 'При покупке и установке станции', image: '<?= STATIC_FILES ?>images/gifter/prize-to50.png', badge: '🛠 Сервис' },
            { name: 'Скидка 10% на монтаж', desc: 'Активируется при заказе монтажа', image: '<?= STATIC_FILES ?>images/gifter/prize-montazh10.png', badge: '🔥 Выгода' },
            { name: 'Бактерии в подарок', desc: 'Годовой запас бактерий для септика', image: '<?= STATIC_FILES ?>images/gifter/prize-bacteria.png', badge: '🧪 Расходник' },
            { name: 'Бесплатное ТО', desc: 'При покупке и установке станции', image: '<?= STATIC_FILES ?>images/gifter/prize-to-free.png', badge: '🎁 Подарок' },
            { name: 'Насос дренажный', desc: 'Насос в подарок при заказе', image: '<?= STATIC_FILES ?>images/gifter/prize-pump.png', badge: '💧 Оборудование' },
            { name: 'Скидка 5% на ТО', desc: 'Скидка на обслуживание', image: '<?= STATIC_FILES ?>images/gifter/prize-to5.png', badge: '💰 Экономия' },
            { name: 'Аварийная сигнализация', desc: 'Сигнализация в подарок', image: '<?= STATIC_FILES ?>images/gifter/prize-alarm.png', badge: '🚨 Безопасность' },
            { name: 'Скидка 10% на ТО', desc: 'Скидка на обслуживание', image: '<?= STATIC_FILES ?>images/gifter/prize-to10.png', badge: '🔥 Выгода' }
        ];
*/
                // ----- НАСТРОЙКИ ПРИЗОВ -----
        const PRIZES = [
          { name: 'Бесплатный монтаж', desc: 'Монтаж станции в подарок', image: '<?= STATIC_FILES ?>images/gifter/prize-free-montazh.png', badge: '⭐ ДЖЕКПОТ', isJackpot: true },
          { name: 'Зимний монтаж со скидкой 15%', desc: 'Скидка на монтаж в зимний период', image: '<?= STATIC_FILES ?>images/gifter/prize-montazh10.png', badge: '❄️ Сезон' },
          { name: 'Откачка в подарок', desc: 'Бесплатная откачка септика', image: '<?= STATIC_FILES ?>images/gifter/prize-pump.png', badge: '🚛 Сезон' },
          { name: 'Скидка 50% на ТО', desc: 'При покупке и установке станции', image: '<?= STATIC_FILES ?>images/gifter/prize-to50.png', badge: '🛠 Сервис' },
          { name: 'Аварийный выезд в праздники без наценки', desc: 'Выезд в праздничные дни по обычной цене', image: '<?= STATIC_FILES ?>images/gifter/prize-alarm.png', badge: '🎉 Сезон' },
          { name: 'Бактерии в подарок', desc: 'Годовой запас бактерий для септика', image: '<?= STATIC_FILES ?>images/gifter/prize-bacteria.png', badge: '🧪 Расходник' },
          { name: 'Бесплатное ТО', desc: 'При покупке и установке станции', image: '<?= STATIC_FILES ?>images/gifter/prize-to-free.png', badge: '🎁 Подарок' },
          { name: 'Цена 2026 года до 1 апреля', desc: 'Фиксация цены 2026 года при заказе до 1 апреля', image: '<?= STATIC_FILES ?>images/gifter/prize-montazh5.png', badge: '📅 Сезон' },
          { name: 'Насос дренажный', desc: 'Насос в подарок при заказе', image: '<?= STATIC_FILES ?>images/gifter/prize-pump.png', badge: '💧 Оборудование' },
          { name: 'Аварийная сигнализация', desc: 'Сигнализация в подарок', image: '<?= STATIC_FILES ?>images/gifter/prize-alarm.png', badge: '🚨 Безопасность' },
        ];

        // ----- ЭЛЕМЕНТЫ DOM -----
        const sliderTrack = document.getElementById('sliderTrack');
        const spinBtn = document.getElementById('spinButton');
        const userName = document.getElementById('userName');
        const userPhone = document.getElementById('userPhone');
        const privacyCheck = document.getElementById('privacyConsent');
        const resultBox = document.getElementById('resultBox');
        const resultPrizeName = document.getElementById('resultPrizeName');
        const resultDesc = document.getElementById('resultDesc');
        const sliderContainer = document.getElementById('sliderContainer');

        let currentIndex = 0;
        let isSpinning = false;
        let totalCards = 0;
        let autoSlideInterval = null;
        let isAutoSliding = true;

        // ----- СОЗДАНИЕ КАРТОЧЕК (2 повтора для зацикливания) -----
        function buildCards() {
            sliderTrack.innerHTML = '';
            const repeatCount = 2;
            for (let r = 0; r < repeatCount; r++) {
                PRIZES.forEach((prize, index) => {
                    const card = document.createElement('div');
                    card.className = 'prize-card';
                    card.dataset.prizeIndex = index;
                    card.innerHTML = `
                        <div class="card-image">
                            <img src="${prize.image}" alt="${prize.name}" loading="lazy">
                        </div>
                        <div class="card-name">${prize.name}</div>
                        ${prize.badge ? `<span class="card-badge">${prize.badge}</span>` : ''}
                    `;
                    sliderTrack.appendChild(card);
                });
            }
            totalCards = sliderTrack.querySelectorAll('.prize-card').length;
        }

        // ----- ОБНОВЛЕНИЕ СЛАЙДЕРА -----
        function updateSlider(animate = true) {
            const cards = sliderTrack.querySelectorAll('.prize-card');
            if (!cards.length) return;

            const cardWidth = cards[0].offsetWidth || 120;
            const gap = 16;
            const containerWidth = sliderContainer.offsetWidth;
            
            const cardWithGap = cardWidth + gap;
            const centerOffset = (containerWidth - cardWidth) / 2;
            
            const normalizedIndex = ((currentIndex % totalCards) + totalCards) % totalCards;
            const offset = normalizedIndex * cardWithGap;
            const translateX = -offset + centerOffset;

            if (!animate) {
                sliderTrack.style.transition = 'none';
            } else {
                sliderTrack.style.transition = 'transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
            }
            sliderTrack.style.transform = `translateX(${translateX}px)`;

            cards.forEach((card, i) => {
                card.classList.toggle('active', i === normalizedIndex);
            });

            if (!animate) {
                setTimeout(() => {
                    sliderTrack.style.transition = 'transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
                }, 50);
            }
        }

        // ----- АВТОМАТИЧЕСКАЯ ПРОКРУТКА -----
        function startAutoSlide() {
            if (autoSlideInterval) {
                clearInterval(autoSlideInterval);
                autoSlideInterval = null;
            }
            
            isAutoSliding = true;
            autoSlideInterval = setInterval(function() {
                if (!isAutoSliding || isSpinning) return;
                // Перемещаемся на следующую карточку
                currentIndex++;
                updateSlider(true);
            }, 1500); // Каждые 2 секунды
        }

        function stopAutoSlide() {
            isAutoSliding = false;
            if (autoSlideInterval) {
                clearInterval(autoSlideInterval);
                autoSlideInterval = null;
            }
        }

        // ----- ВЫБОР ПРИЗА -----
        function getRandomPrizeIndex() {
            const available = PRIZES.filter(p => !p.isJackpot);
            const randomIndex = Math.floor(Math.random() * available.length);
            return PRIZES.indexOf(available[randomIndex]);
        }

        // ----- АНИМАЦИЯ ВРАЩЕНИЯ (замедленная) -----
        function runSpinAnimation(targetPrizeIndex, callback) {
            if (isSpinning) return;
            isSpinning = true;

            // Останавливаем автопрокрутку
            stopAutoSlide();

            const cards = sliderTrack.querySelectorAll('.prize-card');
            
            let targetCardIndex = -1;
            for (let i = 0; i < cards.length; i++) {
                if (parseInt(cards[i].dataset.prizeIndex) === targetPrizeIndex) {
                    targetCardIndex = i;
                    break;
                }
            }

            if (targetCardIndex === -1) {
                isSpinning = false;
                if (callback) callback();
                return;
            }

            let stepsToTarget = targetCardIndex - (currentIndex % totalCards);
            if (stepsToTarget <= 0) stepsToTarget += totalCards;
            
            const totalSteps = stepsToTarget + totalCards;
            const finalIndex = currentIndex + totalSteps;

            spinBtn.classList.add('spinning');
            spinBtn.disabled = true;
            spinBtn.innerHTML = '<span class="icon">⏳</span> Крутим...';

            let currentStep = 0;
            let delay = 120;

            function doStep() {
                currentIndex++;
                currentStep++;
                updateSlider(true);

                if (currentStep >= totalSteps) {
                    currentIndex = finalIndex;
                    updateSlider(true);
                    
                    const finalActiveIndex = ((currentIndex % totalCards) + totalCards) % totalCards;
                    cards.forEach((card, i) => {
                        card.classList.toggle('active', i === finalActiveIndex);
                    });

                    spinBtn.classList.remove('spinning');
                    spinBtn.disabled = false;
                    spinBtn.innerHTML = '<span class="icon">✅</span> Приз получен';
                    spinBtn.disabled = true;
                    isSpinning = false;
                    
                    if (callback) callback();
                    return;
                }

                const progress = currentStep / totalSteps;
                if (progress < 0.3) {
                    delay = 100 + Math.random() * 30;
                } else if (progress < 0.6) {
                    delay = 140 + Math.random() * 40;
                } else if (progress < 0.85) {
                    delay = 180 + (progress - 0.6) * 200;
                } else {
                    delay = 250 + (progress - 0.85) * 600;
                }
                delay = Math.min(Math.max(delay, 80), 500);

                setTimeout(doStep, delay);
            }

            setTimeout(doStep, 300);
        }

        // ----- ПРОВЕРКА COOKIE -----
        function hasSpunBefore() {
            return document.cookie.split('; ').some(row => row.startsWith('wheelSpin=true'));
        }

        function setSpinCookie() {
            const expires = new Date(Date.now() + 24 * 60 * 60 * 1000).toUTCString();
            document.cookie = `wheelSpin=true; expires=${expires}; path=/; SameSite=Lax`;
        }

        // ----- ВАЛИДАЦИЯ -----
        function validatePhone(phone) {
            return phone.replace(/\D/g, '').length >= 10;
        }

        // ----- ОТПРАВКА ДАННЫХ -----
        function sendLeadData(name, phone, prizeName) {
            // Получаем CSRF токен
            const csrfToken = document.querySelector('input[name="csrf_token"]')?.value || '';
            
            // Создаем FormData
            const formData = new FormData();
            formData.append('name', name);
            formData.append('phone', phone);
            formData.append('prize', prizeName);
            formData.append('source', 'wheel');
            formData.append('fetch', 'true');
            formData.append('csrf_token', csrfToken);
            
            // Добавляем UTM метки из скрытых полей, если они есть
            document.querySelectorAll('input[name^="utm_"], input[name="formname"]').forEach(field => {
                if (field.value) {
                    formData.append(field.name, field.value);
                }
            });

            console.log('📤 Отправка данных:', { name, phone, prize: prizeName });

            // Отправка
            fetch('/forms/wheel_spin', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('✅ Заявка успешно отправлена:', data);
                } else {
                    console.warn('⚠️ Ошибка при отправке:', data.message);
                    // Можно показать сообщение пользователю
                    // alert(data.message);
                }
            })
            .catch(error => {
                console.error('❌ Ошибка сети:', error);
            });
        }

        // ----- ОБРАБОТЧИК ВРАЩЕНИЯ -----
        function handleSpin() {
            if (hasSpunBefore()) {
                alert('Вы уже участвовали в розыгрыше. Спасибо!');
                return;
            }
            if (isSpinning) return;

            // Останавливаем автопрокрутку при клике
            stopAutoSlide();

            const name = userName.value.trim();
            const phone = userPhone.value.trim();

            if (!name || name.length < 2) {
                alert('Введите ваше имя.');
                userName.focus();
                // Возвращаем автопрокрутку, если пользователь отменил
                startAutoSlide();
                return;
            }
            if (!validatePhone(phone)) {
                alert('Введите корректный номер телефона.');
                userPhone.focus();
                startAutoSlide();
                return;
            }
            if (!privacyCheck.checked) {
                alert('Необходимо согласие на обработку данных.');
                privacyCheck.focus();
                startAutoSlide();
                return;
            }

            const prizeIndex = getRandomPrizeIndex();
            const prize = PRIZES[prizeIndex];

            runSpinAnimation(prizeIndex, function() {
                setSpinCookie();
                resultPrizeName.textContent = prize.name;
                resultDesc.innerHTML = `
                    ${prize.desc}
                    <small>⏱ Приз действует 5 дней. Активация — при вызове инженера на <strong>бесплатный замер</strong>.</small>
                `;
                resultBox.classList.add('show');
                sendLeadData(name, phone, prize.name);
                resultBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        }

        // ----- ИНИЦИАЛИЗАЦИЯ -----
        function init() {
            buildCards();
            
            currentIndex = 0;
            updateSlider(false);

            // Запускаем автопрокрутку через 1 секунду после загрузки
            setTimeout(function() {
                startAutoSlide();
            }, 1000);

            spinBtn.addEventListener('click', handleSpin);
            
            // Останавливаем автопрокрутку при наведении на слайдер (опционально)
            sliderContainer.addEventListener('mouseenter', function() {
                if (isAutoSliding && !isSpinning) {
                    // Можно приостановить при наведении, но я оставлю работу
                }
            });

            document.getElementById('wheelForm').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    if (!spinBtn.disabled) spinBtn.click();
                }
            });

            // Маска телефона
            userPhone.addEventListener('input', function() {
                let value = this.value.replace(/\D/g, '');
                if (value.length > 11) value = value.slice(0, 11);
                let formatted = '';
                if (value.length > 0) formatted = '+7 (';
                if (value.length > 1) formatted += value.slice(1, 4);
                if (value.length > 4) formatted += ') ' + value.slice(4, 7);
                if (value.length > 7) formatted += '-' + value.slice(7, 9);
                if (value.length > 9) formatted += '-' + value.slice(9, 11);
                this.value = formatted;
            });

            window.addEventListener('resize', function() {
                updateSlider(true);
            });

            if (hasSpunBefore()) {
                stopAutoSlide();
                spinBtn.disabled = true;
                spinBtn.innerHTML = '<span class="icon">✅</span> Участие принято';
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
    })();
</script>
