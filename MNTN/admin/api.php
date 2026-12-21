<?php
session_start();
header('Content-Type: application/json');

// Auth check
if (empty($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    http_response_code(403);
    exit(json_encode(['success' => false, 'message' => 'Unauthorized']));
}

require __DIR__ . '/../auth/db.php';

$input  = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $input['action'] ?? '';

try {
    $db = getDB();

    switch ($action) {

        // ── STATS ──
        case 'get_stats':
            echo json_encode([
                'success'  => true,
                'users'    => $db->query('SELECT COUNT(*) FROM users')->fetchColumn(),
                'products' => $db->query('SELECT COUNT(*) FROM products')->fetchColumn(),
                'orders'   => $db->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn(),
                'subs'     => $db->query('SELECT COUNT(*) FROM newsletter_subscribers WHERE unsubscribed=0')->fetchColumn(),
            ]);
            break;

        // ── USERS ──
        case 'get_users':
            $limit = isset($input['limit']) ? (int)$input['limit'] : 1000;
            $rows  = $db->query("SELECT id,first_name,last_name,email,role,is_active,last_login,created_at FROM users ORDER BY id DESC LIMIT $limit")->fetchAll();
            echo json_encode(['success' => true, 'users' => $rows]);
            break;

        case 'add_user':
            $first = trim($input['first_name'] ?? '');
            $last  = trim($input['last_name']  ?? '');
            $email = trim($input['email']      ?? '');
            $pass  = $input['password']         ?? '';
            $role  = in_array($input['role'] ?? '', ['user','admin']) ? $input['role'] : 'user';

            if (!$first || !$email || strlen($pass) < 8)
                exit(json_encode(['success'=>false,'message'=>'Invalid data.']));

            $check = $db->prepare('SELECT id FROM users WHERE email=? LIMIT 1');
            $check->execute([$email]);
            if ($check->fetch()) exit(json_encode(['success'=>false,'message'=>'Email already exists.']));

            $hash = password_hash($pass, PASSWORD_BCRYPT, ['cost'=>12]);
            $db->prepare('INSERT INTO users (first_name,last_name,email,password_hash,role) VALUES (?,?,?,?,?)')
               ->execute([$first,$last,$email,$hash,$role]);

            if ($role === 'admin') {
                $db->prepare('INSERT IGNORE INTO admins (user_id,permissions) VALUES (?,?)')
                   ->execute([$db->lastInsertId(), '["manage_products","manage_users"]']);
            }
            echo json_encode(['success'=>true,'message'=>"User $first $last created."]);
            break;

        case 'edit_user':
            $id     = (int)($input['id']        ?? 0);
            $first  = trim($input['first_name'] ?? '');
            $last   = trim($input['last_name']  ?? '');
            $email  = trim($input['email']      ?? '');
            $role   = in_array($input['role'] ?? '', ['user','admin']) ? $input['role'] : 'user';
            $active = isset($input['is_active']) ? (int)$input['is_active'] : 1;

            $db->prepare('UPDATE users SET first_name=?,last_name=?,email=?,role=?,is_active=?,updated_at=NOW() WHERE id=?')
               ->execute([$first,$last,$email,$role,$active,$id]);

            // Sync admins table
            if ($role === 'admin') {
                $db->prepare('INSERT IGNORE INTO admins (user_id,permissions) VALUES (?,?)')->execute([$id,'["manage_products"]']);
            } else {
                $db->prepare('DELETE FROM admins WHERE user_id=?')->execute([$id]);
            }
            echo json_encode(['success'=>true,'message'=>'User updated.']);
            break;

        case 'delete_user':
            $id = (int)($input['id'] ?? 0);
            if ($id === $_SESSION['user_id']) exit(json_encode(['success'=>false,'message'=>'Cannot delete yourself.']));
            $db->prepare('DELETE FROM users WHERE id=?')->execute([$id]);
            echo json_encode(['success'=>true,'message'=>'User deleted.']);
            break;

        // ── ADMINS ──
        case 'get_admins':
            $rows = $db->query('SELECT a.*,u.first_name,u.last_name,u.email FROM admins a JOIN users u ON u.id=a.user_id ORDER BY a.id DESC')->fetchAll();
            echo json_encode(['success'=>true,'admins'=>$rows]);
            break;

        case 'promote_user':
            $uid   = (int)($input['user_id'] ?? 0);
            $perms = $input['permissions'] ?? '[]';

            $db->prepare('UPDATE users SET role=? WHERE id=?')->execute(['admin',$uid]);
            $check = $db->prepare('SELECT id FROM admins WHERE user_id=? LIMIT 1');
            $check->execute([$uid]);
            if ($check->fetch()) {
                $db->prepare('UPDATE admins SET permissions=? WHERE user_id=?')->execute([$perms,$uid]);
            } else {
                $db->prepare('INSERT INTO admins (user_id,permissions) VALUES (?,?)')->execute([$uid,$perms]);
            }
            echo json_encode(['success'=>true,'message'=>'User promoted to admin.']);
            break;

        case 'demote_admin':
            $uid = (int)($input['user_id'] ?? 0);
            if ($uid === $_SESSION['user_id']) exit(json_encode(['success'=>false,'message'=>'Cannot demote yourself.']));
            $db->prepare('UPDATE users SET role=? WHERE id=?')->execute(['user',$uid]);
            $db->prepare('DELETE FROM admins WHERE user_id=?')->execute([$uid]);
            echo json_encode(['success'=>true,'message'=>'Admin demoted to user.']);
            break;
// ════════════════════════════════════════════════════════════
// ЗАМЕНИ существующие case 'add_product', case 'delete_product'
// в admin/api.php на этот блок, и добавь case 'edit_product'
// ════════════════════════════════════════════════════════════

// ── PRODUCTS ──
case 'get_products':
    $rows = $db->query('SELECT * FROM products ORDER BY is_featured DESC, id DESC')->fetchAll();
    echo json_encode(['success' => true, 'products' => $rows]);
    break;

case 'add_product':
    $name       = trim($input['name']        ?? '');
    $desc       = trim($input['description'] ?? '');
    $price      = (float)($input['price']    ?? 0);
    $stock      = (int)($input['stock']      ?? 0);
    $cat        = $input['category']          ?? 'other';
    $imageUrl   = trim($input['image_url']   ?? '');
    $isFeatured = isset($input['is_featured']) ? (int)$input['is_featured'] : 0;
    $slug       = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));

    if (!$name) exit(json_encode(['success' => false, 'message' => 'Product name is required.']));

    // If marking as featured, clear other featured products first
    if ($isFeatured) {
        $db->exec('UPDATE products SET is_featured = 0');
    }

    $db->prepare('
        INSERT INTO products (name, slug, description, price, stock, category, image_url, is_featured, created_by)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ')->execute([$name, $slug, $desc, $price, $stock, $cat, $imageUrl ?: null, $isFeatured, $_SESSION['user_id']]);

    echo json_encode(['success' => true, 'message' => "Product \"$name\" added successfully."]);
    break;

case 'edit_product':
    $id         = (int)($input['id']           ?? 0);
    $name       = trim($input['name']          ?? '');
    $desc       = trim($input['description']   ?? '');
    $price      = (float)($input['price']      ?? 0);
    $stock      = (int)($input['stock']        ?? 0);
    $cat        = $input['category']            ?? 'other';
    $imageUrl   = trim($input['image_url']     ?? '');
    $isActive   = isset($input['is_active'])   ? (int)$input['is_active']   : 1;
    $isFeatured = isset($input['is_featured']) ? (int)$input['is_featured'] : 0;
    $slug       = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));

    if (!$id || !$name) exit(json_encode(['success' => false, 'message' => 'Invalid product data.']));

    // Clear other featured if this one is being set as featured
    if ($isFeatured) {
        $db->prepare('UPDATE products SET is_featured = 0 WHERE id != ?')->execute([$id]);
    }

    $db->prepare('
        UPDATE products
        SET name = ?, slug = ?, description = ?, price = ?, stock = ?,
            category = ?, image_url = ?, is_active = ?, is_featured = ?, updated_at = NOW()
        WHERE id = ?
    ')->execute([$name, $slug, $desc, $price, $stock, $cat, $imageUrl ?: null, $isActive, $isFeatured, $id]);

    echo json_encode(['success' => true, 'message' => "Product \"$name\" updated."]);
    break;

case 'delete_product':
    $id = (int)($input['id'] ?? 0);
    if (!$id) exit(json_encode(['success' => false, 'message' => 'Invalid product ID.']));
    $db->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
    echo json_encode(['success' => true, 'message' => 'Product deleted.']);
    break;

// ── TOGGLE PRODUCT VISIBILITY ──
case 'toggle_product':
    $id = (int)($input['id'] ?? 0);
    $db->prepare('UPDATE products SET is_active = NOT is_active WHERE id = ?')->execute([$id]);
    echo json_encode(['success' => true, 'message' => 'Product visibility toggled.']);
    break;

// ── TOGGLE FEATURED ──
case 'toggle_featured':
    $id = (int)($input['id'] ?? 0);
    // Only one featured at a time
    $db->exec('UPDATE products SET is_featured = 0');
    $db->prepare('UPDATE products SET is_featured = 1 WHERE id = ?')->execute([$id]);
    echo json_encode(['success' => true, 'message' => 'Featured product updated.']);
    break;

        // ── ORDERS ──
        case 'get_orders':
            $rows = $db->query('SELECT o.*,u.email AS user_email FROM orders o LEFT JOIN users u ON u.id=o.user_id ORDER BY o.id DESC')->fetchAll();
            echo json_encode(['success'=>true,'orders'=>$rows]);
            break;

        case 'update_order_status':
            $statuses = ['pending','paid','processing','shipped','delivered','cancelled','refunded'];
            $id     = (int)($input['id']    ?? 0);
            $status = $input['status']       ?? '';
            if (!in_array($status,$statuses)) exit(json_encode(['success'=>false,'message'=>'Invalid status.']));
            $db->prepare('UPDATE orders SET status=?,updated_at=NOW() WHERE id=?')->execute([$status,$id]);
            echo json_encode(['success'=>true,'message'=>"Order #$id → $status"]);
            break;

        // ── NEWSLETTER ──
        case 'get_newsletter':
            $rows = $db->query('SELECT * FROM newsletter_subscribers ORDER BY id DESC')->fetchAll();
            echo json_encode(['success'=>true,'subs'=>$rows]);
            break;

        case 'delete_sub':
            $db->prepare('DELETE FROM newsletter_subscribers WHERE id=?')->execute([(int)($input['id']??0)]);
            echo json_encode(['success'=>true,'message'=>'Subscriber removed.']);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success'=>false,'message'=>'Unknown action: '.$action]);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>'DB error: '.$e->getMessage()]);
}
