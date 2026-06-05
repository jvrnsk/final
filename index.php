<?php
session_start();

$host = 'localhost';
$dbname = 'u82689';
$user = 'u82689';
$pass = '5218579';

function getPDO() {
    global $host, $dbname, $user, $pass;
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    return $pdo;
}

$editData = null;
if (isset($_SESSION['user_id'])) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM application WHERE id=?");
    $stmt->execute([$_SESSION['user_id']]);
    $editData = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($editData) {
        $stmt = $pdo->prepare("SELECT language_id FROM application_language WHERE application_id=?");
        $stmt->execute([$_SESSION['user_id']]);
        $editData['languages'] = $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}

$langs = [1=>'Pascal',2=>'C',3=>'C++',4=>'JavaScript',5=>'PHP',6=>'Python',7=>'Java',8=>'Haskell',9=>'Clojure',10=>'Prolog',11=>'Scala',12=>'Go'];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Адаптивный сайт - Проект</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Шапка сайта с видео -->
    <header class="header">
        <div class="video-container">
            <div class="video-fallback" style="width:100%;height:100%;background:linear-gradient(135deg, #3498db 0%, #2c3e50 100%);"></div>
            <div class="video-overlay"></div>
        </div>
        
        <nav class="navbar">
            <div class="container nav-container">
                <a href="#" class="logo">RoboSchool</a>
                <ul class="desktop-menu">
                    <li><a href="#home">Главная</a></li>
                    <li class="dropdown">
                        <a href="#services">Наши программы <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown-content">
                            <li><a href="#web">Веб-разработка</a></li>
                            <li><a href="#design">Дизайн</a></li>
                            <li><a href="#seo">Аналитика</a></li>
                        </ul>
                    </li>
                    <li><a href="#about">О нас</a></li>
                    <li><a href="#portfolio">Преподаватели</a></li>
                    <li><a href="#form-section">Заявка</a></li>
                </ul>
                <div class="mobile-menu-toggle" id="mobileMenuToggle">
                    <span></span><span></span><span></span>
                </div>
            </div>
        </nav>
        
        <div class="mobile-menu" id="mobileMenu">
            <div class="mobile-menu-header">
                <a href="#" class="mobile-logo">MySite</a>
                <div class="mobile-close" id="mobileClose"><i class="fas fa-times"></i></div>
            </div>
            <ul class="mobile-nav">
                <li><a href="#home">Главная</a></li>
                <li><a href="#services">Программы</a></li>
                <li><a href="#about">О нас</a></li>
                <li><a href="#portfolio">Преподаватели</a></li>
                <li><a href="#form-section">Заявка</a></li>
            </ul>
        </div>
        
        <div class="header-content">
            <div class="container">
                <h1 class="header-title">В IT с нами - легко!</h1>
                <p class="header-subtitle">Обучаем азработке, дизайну и аналитики</p>
                <a href="#form-section" class="header-btn">Оставить заявку</a>
            </div>
        </div>
    </header>

    <main class="main-content">
        <section class="section" id="services">
            <div class="container">
                <h2 class="section-title">Наши программы</h2>
                <div class="services-grid">
                    <div class="service-card">
                        <div class="service-icon"><i class="fas fa-code"></i></div>
                        <h3>Веб-разработка</h3>
                        <p>Создание современных адаптивных сайтов и веб-приложений.</p>
                    </div>
                    <div class="service-card">
                        <div class="service-icon"><i class="fas fa-paint-brush"></i></div>
                        <h3>Дизайн</h3>
                        <p>Уникальный дизайн, который привлекает внимание клиентов.</p>
                    </div>
                    <div class="service-card">
                        <div class="service-icon"><i class="fas fa-chart-line"></i></div>
                        <h3>Data-Аналитика</h3>
                        <p>Сбор, обработка и визуализация массивов данных</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section section-dark" id="about">
            <div class="container">
                <h2 class="section-title">О нашей компании</h2>
                <div class="about-content">
                    <div class="about-text">
                        <p>Robo.School — команда профессионалов, специализирующихся на создании и проведении онлайн IT-курсов, помогающих освоить современные цифровые профессии.</p>
                        <p>Уже 10 лет мы обучаем и помогаем людям получить практические навыки в различных IT-направлениях, с лёгкостью и без заморочек.</p>
                    </div>
                    <div class="about-image">
                        <div class="image-placeholder">
                            <img src="foto.jpg" alt="Наша команда" class="team-image">
                        </div>
                    </div>
                </div>
            </div>
        </section>

<section class="section" id="portfolio">
    <div class="container">
        <h2 class="section-title">Наши преподаватели</h2>

        <div class="slider-container">
            <div class="slider" id="slider">

                <div class="slide active">
                    <div class="teacher-card">
                        <div class="teacher-photo">
                            <img src="images/olga-webova.jpg" alt="Ольга Вебова">
                        </div>
                        <div class="slide-content">
                            <h3>Ольга Вебова</h3>
                            <p>Преподавательница по Web-разработке</p>
                        </div>
                    </div>
                </div>

                <div class="slide">
                    <div class="teacher-card">
                        <div class="teacher-photo">
                            <img src="images/ekaterina-dizainova.jpg" alt="Екатерина Дизайнова">
                        </div>
                        <div class="slide-content">
                            <h3>Екатерина Дизайнова</h3>
                            <p>Преподавательница по UI дизайну</p>
                        </div>
                    </div>
                </div>

                <div class="slide">
                    <div class="teacher-card">
                        <div class="teacher-photo">
                            <img src="images/igor-analitik.jpg" alt="Игорь Аналитик">
                        </div>
                        <div class="slide-content">
                            <h3>Игорь Аналитик</h3>
                            <p>Преподаватель по Data-аналитике</p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="slider-controls">
                <button class="slider-btn prev" id="prevSlide">
                    <i class="fas fa-chevron-left"></i>
                </button>

                <div class="slider-dots">
                    <span class="dot active" data-slide="0"></span>
                    <span class="dot" data-slide="1"></span>
                    <span class="dot" data-slide="2"></span>
                </div>

                <button class="slider-btn next" id="nextSlide">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</section>

<!--==================================ФОРМА ЗАЯВКИ===========================================-->
        <section class="section section-dark" id="form-section">
            <div class="container">
                <h2 class="section-title">Оставить заявку</h2>
                <div id="resultArea"></div>

                <?php if (isset($_SESSION['user_id']) && $editData): ?>
                    <p style="text-align:right;"><a href="?logout=1" style="color:#e74c3c;">Выйти</a></p>
                    <form id="mainForm" class="contact-form" data-edit-id="<?= $_SESSION['user_id'] ?>">
                <?php else: ?>
                    <div class="login-box" style="background:#f8f9fa;padding:20px;border-radius:8px;margin-bottom:20px;max-width:500px;margin-left:auto;margin-right:auto;">
                        <h3 style="text-align:center;">Вход для редактирования</h3>
                        <form id="loginForm">
                            <label>Логин:</label>
                            <input type="text" id="loginInput" style="width:100%;padding:10px;margin-bottom:10px;">
                            <label>Пароль:</label>
                            <input type="password" id="passInput" style="width:100%;padding:10px;margin-bottom:10px;">
                            <button type="submit" class="submit-btn">Войти</button>
                        </form>
                    </div>
                    <form id="mainForm" class="contact-form">
                <?php endif; ?>

                    <div class="form-group">
                        <label>ФИО:</label>
                        <input type="text" name="fullname" maxlength="150" value="<?= htmlspecialchars($editData['fullname'] ?? '') ?>">
                        <div class="error-msg" data-field="fullname"></div>
                    </div>

                    <div class="form-group">
                        <label>Телефон:</label>
                        <input type="tel" name="phone" value="<?= htmlspecialchars($editData['phone'] ?? '') ?>">
                        <div class="error-msg" data-field="phone"></div>
                    </div>

                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($editData['email'] ?? '') ?>">
                        <div class="error-msg" data-field="email"></div>
                    </div>

                    <div class="form-group">
                        <label>Дата рождения:</label>
                        <input type="date" name="birthdate" value="<?= htmlspecialchars($editData['birthdate'] ?? '') ?>">
                        <div class="error-msg" data-field="birthdate"></div>
                    </div>

                    <div class="form-group">
                        <label>Пол:</label>
                        <select name="gender">
                            <option value="male" <?= ($editData['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Мужской</option>
                            <option value="female" <?= ($editData['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Женский</option>
                        </select>
                        <div class="error-msg" data-field="gender"></div>
                    </div>

                    <div class="form-group">
                        <label>Любимые языки программирования:</label>
                        <select name="languages[]" multiple style="height:130px;">
                            <?php 
                            $selLangs = $editData['languages'] ?? [];
                            foreach ($langs as $id => $name):
                                $sel = in_array($id, $selLangs) ? 'selected' : '';
                            ?>
                                <option value="<?= $id ?>" <?= $sel ?>><?= $name ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="error-msg" data-field="languages"></div>
                    </div>

                    <div class="form-group full-width">
                        <label>Биография:</label>
                        <textarea name="bio" rows="3"><?= htmlspecialchars($editData['bio'] ?? '') ?></textarea>
                        <div class="error-msg" data-field="bio"></div>
                    </div>

                    <div class="form-group full-width">
                        <label>
                            <input type="checkbox" name="contract" value="1" <?= ($editData['contract_accepted'] ?? false) ? 'checked' : '' ?>>
                            С контрактом ознакомлен(а)
                        </label>
                        <div class="error-msg" data-field="contract"></div>
                    </div>

                    <div class="form-group full-width">
                        <button type="submit" class="submit-btn" id="submitBtn">
                            <?= isset($_SESSION['user_id']) ? 'Обновить' : 'Сохранить' ?>
                        </button>
                    </div>
                </form>

                <!-- Фолбек без JS -->
                <noscript>
                    <form action="api.php" method="POST" class="contact-form">
                        <div class="form-group"><label>ФИО:</label><input type="text" name="fullname"></div>
                        <div class="form-group"><label>Телефон:</label><input type="tel" name="phone"></div>
                        <div class="form-group"><label>Email:</label><input type="email" name="email"></div>
                        <div class="form-group"><label>Дата рождения:</label><input type="date" name="birthdate"></div>
                        <div class="form-group"><label>Пол:</label><select name="gender"><option value="male">М</option><option value="female">Ж</option></select></div>
                        <div class="form-group"><label>Языки:</label><select name="languages[]" multiple>
                            <?php foreach ($langs as $id => $name): ?>
                                <option value="<?= $id ?>"><?= $name ?></option>
                            <?php endforeach; ?>
                        </select></div>
                        <div class="form-group"><label>Биография:</label><textarea name="bio"></textarea></div>
                        <div class="form-group"><label><input type="checkbox" name="contract" value="1"> С контрактом</label></div>
                        <div class="form-group"><button type="submit" class="submit-btn">Сохранить</button></div>
                    </form>
                </noscript>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 MySite. Все права защищены.</p>
            <p>Проект выполнен в рамках учебного задания</p>
        </div>
    </footer>

    <script src="script.js"></script>
    <script>
    // JS-отправка формы (работает только если JS включен)
    const mainForm = document.getElementById('mainForm');
    const loginForm = document.getElementById('loginForm');
    const resultArea = document.getElementById('resultArea');
    const submitBtn = document.getElementById('submitBtn');

    function showMessage(msg, type) {
        resultArea.innerHTML = '<div class="form-message ' + type + '" style="display:block;background:' + (type==='success'?'#d4edda':'#f8d7da') + ';color:' + (type==='success'?'#155724':'#721c24') + ';padding:15px;border-radius:4px;margin-bottom:15px;text-align:center;">' + msg + '</div>';
    }

    function showErrors(errors) {
        document.querySelectorAll('.error-msg').forEach(el => { el.textContent = ''; el.style.display = 'none'; });
        document.querySelectorAll('input.error, select.error, textarea.error').forEach(el => el.classList.remove('error'));
        for (const [field, msg] of Object.entries(errors)) {
            const el = document.querySelector('.error-msg[data-field="' + field + '"]');
            const input = document.querySelector('[name="' + field + '"]') || document.querySelector('[name="' + field + '[]"]');
            if (el) { el.textContent = msg; el.style.display = 'block'; el.style.color = '#e74c3c'; el.style.fontSize = '12px'; }
            if (input) input.style.borderColor = '#e74c3c';
        }
    }

    if (mainForm) {
        mainForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            submitBtn.disabled = true;
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());
            data.languages = formData.getAll('languages[]').map(Number);
            data.contract = data.contract || '';

            const editId = this.dataset.editId;
            const method = editId ? 'PUT' : 'POST';
            const url = editId ? 'api.php?id=' + editId : 'api.php';

            try {
                const res = await fetch(url, {
                    method: method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const json = await res.json();

                if (json.success) {
                    if (editId) {
                        showMessage('Данные обновлены!', 'success');
                    } else {
                        showMessage('Сохранено!<br>Логин: <b>' + json.login + '</b><br>Пароль: <b>' + json.password + '</b><br><small>Сохраните их!</small>', 'success');
                        mainForm.reset();
                    }
                } else {
                    if (json.errors) showErrors(json.errors);
                    else showMessage(json.error || 'Ошибка', 'error');
                }
            } catch(e) {
                showMessage('Ошибка соединения с сервером', 'error');
            }
            submitBtn.disabled = false;
        });
    }

    if (loginForm) {
        loginForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const login = document.getElementById('loginInput').value;
            const password = document.getElementById('passInput').value;
            try {
                const res = await fetch('api.php?action=login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ login: login, password: password })
                });
                const json = await res.json();
                if (json.success) location.reload();
                else showMessage('Неверный логин или пароль', 'error');
            } catch(e) {
                showMessage('Ошибка соединения', 'error');
            }
        });
    }
    </script>
</body>
</html>
