<?php
// equipment_api.php — Public API for the Equipment page
header('Content-Type: application/json');
require __DIR__ . '/auth/db.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    $db = getDB();

    switch ($action) {

        // ── GET ALL ACTIVE PRODUCTS (public) ──
        case 'get_products':
            $rows = $db->query("
                SELECT id, name, description, price, stock, category,
                       is_featured, image_url, created_at
                FROM products
                WHERE is_active = 1
                ORDER BY is_featured DESC, created_at DESC
            ")->fetchAll();

            echo json_encode(['success' => true, 'products' => $rows]);
            break;

        // ── NEWSLETTER SUBSCRIBE ──
        case 'subscribe':
            $email = trim($_POST['email'] ?? '');
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                http_response_code(422);
                exit(json_encode(['success' => false, 'message' => 'Invalid email address.']));
            }

            // Check already subscribed
            $check = $db->prepare('SELECT id, unsubscribed FROM newsletter_subscribers WHERE email = ? LIMIT 1');
            $check->execute([$email]);
            $existing = $check->fetch();

            if ($existing) {
                if ($existing['unsubscribed']) {
                    // Re-subscribe
                    $db->prepare('UPDATE newsletter_subscribers SET unsubscribed = 0, confirmed = 1 WHERE email = ?')
                       ->execute([$email]);
                    echo json_encode(['success' => true, 'message' => 'Welcome back! You\'ve been re-subscribed.']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'You\'re already subscribed!']);
                }
                break;
            }

            $db->prepare('INSERT INTO newsletter_subscribers (email, confirmed, subscribed_at) VALUES (?, 1, NOW())')
               ->execute([$email]);

            echo json_encode(['success' => true, 'message' => 'You\'re in! Gear drops coming your way.']);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Unknown action.']);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error. Please try again.']);
}
