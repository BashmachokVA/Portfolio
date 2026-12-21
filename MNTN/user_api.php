<?php
session_start();
header('Content-Type: application/json');

if (empty($_SESSION['user_id'])) {
    http_response_code(403);
    exit(json_encode(['success' => false, 'message' => 'Not authenticated']));
}

require __DIR__ . '/auth/db.php';
$db  = getDB();
$uid = (int)$_SESSION['user_id'];
$action = $_POST['action'] ?? '';

try {
    switch ($action) {

        case 'update_profile':
            $first = trim($_POST['first_name'] ?? '');
            $last  = trim($_POST['last_name']  ?? '');
            $email = trim($_POST['email']      ?? '');
            $bio   = trim($_POST['bio']        ?? '');

            if (!$first || !$last || !filter_var($email, FILTER_VALIDATE_EMAIL))
                exit(json_encode(['success'=>false,'message'=>'Invalid data.']));

            // Check email uniqueness
            $chk = $db->prepare('SELECT id FROM users WHERE email=? AND id!=? LIMIT 1');
            $chk->execute([$email, $uid]);
            if ($chk->fetch()) exit(json_encode(['success'=>false,'message'=>'Email already in use.']));

            $db->prepare('UPDATE users SET first_name=?,last_name=?,email=?,bio=?,updated_at=NOW() WHERE id=?')
               ->execute([$first,$last,$email,$bio,$uid]);

            $_SESSION['user_name'] = $first;
            echo json_encode(['success'=>true,'message'=>'Profile updated successfully.']);
            break;

        case 'change_password':
            $current = $_POST['current']  ?? '';
            $newPass = $_POST['new_pass'] ?? '';

            if (strlen($newPass) < 8)
                exit(json_encode(['success'=>false,'message'=>'New password must be at least 8 characters.']));

            $stmt = $db->prepare('SELECT password_hash FROM users WHERE id=? LIMIT 1');
            $stmt->execute([$uid]);
            $row = $stmt->fetch();

            if (!$row || !password_verify($current, $row['password_hash']))
                exit(json_encode(['success'=>false,'message'=>'Current password is incorrect.']));

            $hash = password_hash($newPass, PASSWORD_BCRYPT, ['cost'=>12]);
            $db->prepare('UPDATE users SET password_hash=?,updated_at=NOW() WHERE id=?')->execute([$hash,$uid]);
            echo json_encode(['success'=>true,'message'=>'Password changed successfully.']);
            break;

        case 'get_my_stats':
            $orders = $db->prepare('SELECT COUNT(*) FROM orders WHERE user_id=?');
            $orders->execute([$uid]);
            echo json_encode(['success'=>true, 'orders'=>$orders->fetchColumn()]);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success'=>false,'message'=>'Unknown action.']);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>'Server error.']);
}
