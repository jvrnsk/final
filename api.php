<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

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

function validate($data) {
    $errors = [];
    if (empty($data['fullname']) || strlen($data['fullname']) > 150 || !preg_match('/^[а-яёА-ЯЁa-zA-Z\s\-]+$/u', $data['fullname']))
        $errors['fullname'] = 'Только буквы и пробелы, до 150 символов.';
    if (empty($data['phone']) || !preg_match('/^[\d\+\-\(\)\s]{5,20}$/', $data['phone']))
        $errors['phone'] = 'Цифры, +, -, (, ), пробелы, 5-20 символов.';
    if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL))
        $errors['email'] = 'Некорректный email.';
    if (empty($data['birthdate']) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['birthdate']))
        $errors['birthdate'] = 'Дата в формате ГГГГ-ММ-ДД.';
    if (!in_array($data['gender'] ?? '', ['male', 'female']))
        $errors['gender'] = 'Выберите пол.';
    if (empty($data['languages']))
        $errors['languages'] = 'Выберите язык.';
    if (empty($data['bio']) || !preg_match('/^[а-яёА-ЯЁa-zA-Z0-9\s\-\.\,\!\?\"\'\(\)]+$/u', $data['bio']))
        $errors['bio'] = 'Буквы, цифры, знаки препинания.';
    if (empty($data['contract']))
        $errors['contract'] = 'Нужно согласие.';
    return $errors;
}

function saveApplication($data) {
    $pdo = getPDO();
    $pdo->beginTransaction();
    try {
        $login = 'user_' . bin2hex(random_bytes(5));
        $password = bin2hex(random_bytes(4));
        $hash = password_hash($password, PASSWORD_BCRYPT);
        
        $stmt = $pdo->prepare("INSERT INTO application (login, password_hash, fullname, phone, email, birthdate, gender, bio, contract_accepted) VALUES (?,?,?,?,?,?,?,?,1)");
        $stmt->execute([$login, $hash, $data['fullname'], $data['phone'], $data['email'], $data['birthdate'], $data['gender'], $data['bio']]);
        $id = $pdo->lastInsertId();
        
        $stmt = $pdo->prepare("INSERT INTO application_language (application_id, language_id) VALUES (?,?)");
        foreach ($data['languages'] as $lid) $stmt->execute([$id, (int)$lid]);
        
        $pdo->commit();
        return ['success' => true, 'login' => $login, 'password' => $password, 'id' => $id, 'profile_url' => "/task8/?edit=$id&login=$login&pass=$password"];
    } catch (Exception $e) {
        $pdo->rollBack();
        return ['success' => false, 'error' => 'Ошибка сохранения'];
    }
}

function updateApplication($id, $data) {
    $pdo = getPDO();
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("UPDATE application SET fullname=?, phone=?, email=?, birthdate=?, gender=?, bio=?, contract_accepted=1 WHERE id=?");
        $stmt->execute([$data['fullname'], $data['phone'], $data['email'], $data['birthdate'], $data['gender'], $data['bio'], $id]);
        
        $stmt = $pdo->prepare("DELETE FROM application_language WHERE application_id=?");
        $stmt->execute([$id]);
        
        $stmt = $pdo->prepare("INSERT INTO application_language (application_id, language_id) VALUES (?,?)");
        foreach ($data['languages'] as $lid) $stmt->execute([$id, (int)$lid]);
        
        $pdo->commit();
        return ['success' => true];
    } catch (Exception $e) {
        $pdo->rollBack();
        return ['success' => false, 'error' => 'Ошибка обновления'];
    }
}

function getApplication($id) {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM application WHERE id=?");
    $stmt->execute([$id]);
    $app = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$app) return null;
    $stmt = $pdo->prepare("SELECT language_id FROM application_language WHERE application_id=?");
    $stmt->execute([$id]);
    $app['languages'] = $stmt->fetchAll(PDO::FETCH_COLUMN);
    return $app;
}

// === ГЛАВНЫЙ ОБРАБОТЧИК ===
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$input = json_decode(file_get_contents('php://input'), true) ?? [];

// POST /api.php — новая заявка
if ($method === 'POST' && $path === '/task8/api.php') {
    $errors = validate($input);
    if (!empty($errors)) {
        echo json_encode(['success' => false, 'errors' => $errors]);
        exit;
    }
    echo json_encode(saveApplication($input));
    exit;
}

// PUT /api.php?id=123 — обновление (только авторизованные)
if ($method === 'PUT' && $path === '/task8/api.php' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != $id) {
        http_response_code(403);
        echo json_encode(['success' => false, 'error' => 'Доступ запрещён']);
        exit;
    }
    $errors = validate($input);
    if (!empty($errors)) {
        echo json_encode(['success' => false, 'errors' => $errors]);
        exit;
    }
    echo json_encode(updateApplication($id, $input));
    exit;
}

// GET /api.php?id=123 — данные заявки
if ($method === 'GET' && $path === '/task8/api.php' && isset($_GET['id'])) {
    $app = getApplication((int)$_GET['id']);
    if (!$app) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Не найдено']);
        exit;
    }
    echo json_encode(['success' => true, 'data' => $app]);
    exit;
}

// POST /api.php?action=login — авторизация
if ($method === 'POST' && $path === '/task8/api.php' && isset($_GET['action']) && $_GET['action'] === 'login') {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT id, password_hash FROM application WHERE login=?");
    $stmt->execute([$input['login'] ?? '']);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($input['password'] ?? '', $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        echo json_encode(['success' => true, 'id' => $user['id']]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Неверный логин или пароль']);
    }
    exit;
}

http_response_code(400);
echo json_encode(['success' => false, 'error' => 'Неверный запрос']);
