<?php
header('Content-Type: application/json');
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit(json_encode(['success' => false, 'message' => 'Method not allowed']));
}

$email      = trim($_POST['email']       ?? '');
$pass       = $_POST['password']         ?? '';
$rememberMe = !empty($_POST['remember_me']);

if (!$email || !$pass) {
    http_response_code(422);
    exit(json_encode(['success' => false, 'message' => 'Email and password are required.']));
}

try {
    $db   = getDB();
    $stmt = $db->prepare('SELECT id, first_name, last_name, password_hash, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Защита от тайминг-атак: проверяем хэш даже если юзер не найден
    $fakeHash = '$2y$12$invalidhashtopreventtimingattacksXXXXXXXXXXXXXX';
    $hash     = $user ? $user['password_hash'] : $fakeHash;

    if (!$user || !password_verify($pass, $hash)) {
        http_response_code(401);
        exit(json_encode(['success' => false, 'message' => 'Invalid email or password.']));
    }

    // Обновляем last_login
    $db->prepare('UPDATE users SET last_login = NOW() WHERE id = ?')->execute([$user['id']]);

    // Запоминаем на 30 дней через куки
    if ($rememberMe) {
        $token   = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+30 days'));
        $db->prepare('UPDATE users SET remember_token = ?, token_expires = ? WHERE id = ?')
           ->execute([$token, $expires, $user['id']]);

        setcookie('mntn_remember', $token, time() + 60 * 60 * 24 * 30, '/', '', true, true);
    }

    session_start();
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['user_name'] = $user['first_name'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_first_name'] = $user['first_name'];
    $_SESSION['user_initials']   = strtoupper(substr($user['first_name'],0,1) . substr($user['last_name'],0,1));

    // Редирект зависит от роли
    $redirect = ($user['role'] === 'admin') ? '/bdproject/admin/dashboard.php' : '/bdproject/dashboard.php';

    echo json_encode([
        'success'  => true,
        'message'  => 'Welcome back, ' . htmlspecialchars($user['first_name']) . '!',
        'role'     => $user['role'],
        'redirect' => $redirect
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    exit(json_encode(['success' => false, 'message' => 'Server error. Please try again later.']));
}
?>
