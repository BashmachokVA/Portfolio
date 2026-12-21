<?php
header('Content-Type: application/json');
require __DIR__ . '/db.php';

// Только POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit(json_encode(['success' => false, 'message' => 'Method not allowed']));
}

// Читаем и очищаем данные
$first    = trim($_POST['first_name']   ?? '');
$last     = trim($_POST['last_name']    ?? '');
$email    = trim($_POST['email']        ?? '');
$pass     = $_POST['password']          ?? '';
$pass2    = $_POST['confirm_password']  ?? '';
$terms    = !empty($_POST['accept_terms']);

// Валидация
$errors = [];
if (!$first)                       $errors[] = 'First name is required.';
if (!$last)                        $errors[] = 'Last name is required.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
if (strlen($pass) < 8)             $errors[] = 'Password must be at least 8 characters.';
if ($pass !== $pass2)              $errors[] = 'Passwords do not match.';
if (!$terms)                       $errors[] = 'You must accept the Terms.';

if ($errors) {
    http_response_code(422);
    exit(json_encode(['success' => false, 'message' => implode(' ', $errors)]));
}

try {
    $db = getDB();

    // Проверка: email уже занят
    $stmt = $db->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        http_response_code(409);
        exit(json_encode(['success' => false, 'message' => 'This email is already registered.']));
    }

    // Сохраняем пользователя
    $hash = password_hash($pass, PASSWORD_BCRYPT, ['cost' => 12]);
    $ins  = $db->prepare('INSERT INTO users (first_name, last_name, email, password_hash) VALUES (?, ?, ?, ?)');
    $ins->execute([$first, $last, $email, $hash]);

    $userId = $db->lastInsertId();

    // Стартуем сессию и логиним сразу
    session_start();
    $_SESSION['user_id']   = $userId;
    $_SESSION['user_name'] = $first;
    $_SESSION['user_role'] = 'user';
    $_SESSION['user_first_name'] = $first;
    $_SESSION['user_initials']   = strtoupper(substr($first,0,1) . substr($last,0,1));

    echo json_encode([
        'success'  => true,
        'message'  => 'Account created successfully!',
        'redirect' => '/bdproject/dashboard.php'
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    // В продакшене не раскрывайте детали ошибки
    exit(json_encode(['success' => false, 'message' => 'Server error. Please try again later.']));
}
?>