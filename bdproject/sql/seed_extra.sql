-- ============================================================
--  MNTN — ДОПОЛНИТЕЛЬНЫЕ ТЕСТОВЫЕ ДАННЫЕ
--  Запускать ПОСЛЕ основного mntn_db.sql
-- ============================================================

USE `mntn_db`;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================
-- ШАГ 1: ДОПОЛНИТЕЛЬНЫЕ ПОЛЬЗОВАТЕЛИ
-- ============================================================
INSERT IGNORE INTO `users`
    (`first_name`, `last_name`, `email`, `password_hash`, `role`, `is_active`)
VALUES
    ('Emma',  'Harlow',   'emma@example.com',  '$2y$12$GJRPs4mMOlydXBVl5w.FoOFWDjmyozLgMZSNFOg0TXzJRWIwC8ElG', 'user', 1),
    ('Liam',  'Carter',   'liam@example.com',  '$2y$12$WL.vrYXriEWPdeHbK9/TqODYCpDwEXoKRneSVtc/47R1E0yHcS29i',  'user', 1),
    ('Sofia', 'Müller',   'sofia@example.com', '$2y$12$ZJhHHZ35xhQ5xAZxWM7FTePritdmV.5.CWgKL1T9BqFed5zCunVum',  'user', 1),
    ('Noah',  'Yamamoto', 'noah@example.com',  '$2y$12$S.1Sximbcs9t0NYTD4Sl6OpDZ/G7/Sk6m9f0e5EzQiJZLLbVcUSzG',  'user', 1),
    ('Ava',   'Dubois',   'ava@example.com',   '$2y$12$BP0JtS3NJXI4L/RY1RP3AuS/fVXqrVWgxnYsJKoPdYn1UbhDUKP2G',  'user', 1);

-- ============================================================
-- ШАГ 2: ДОПОЛНИТЕЛЬНЫЕ ТОВАРЫ
-- ============================================================
INSERT IGNORE INTO `products`
    (`name`, `slug`, `description`, `price`, `stock`, `category`, `is_featured`, `is_active`)
VALUES
    ('Merino Hiking Socks 3-Pack',     'merino-hiking-socks-3-pack',
     'Temperature-regulating merino wool, reinforced heel and toe.',
     24.99,  300, 'apparel',     0, 1),
    ('Trekking Poles Carbon X2',       'trekking-poles-carbon-x2',
     'Ultra-light carbon fibre, folding, 3-section, 420g/pair.',
     119.00,  75, 'climbing',    0, 1),
    ('Waterproof Shell Jacket',        'waterproof-shell-jacket',
     '20 000mm waterproof rating, fully taped seams, pit-zip venting.',
     229.00,  40, 'apparel',     0, 1),
    ('Headlamp Pro 700lm',             'headlamp-pro-700lm',
     '700-lumen output, red-light mode, USB-C rechargeable, IPX6.',
     59.99,  180, 'safety',      0, 1),
    ('GPS Watch Trail Edition',        'gps-watch-trail-edition',
     'Topographic maps, barometric altimeter, 60-hr battery life.',
     449.00,  22, 'navigation',  0, 1),
    ('Sleeping Bag -15C',              'sleeping-bag-minus-15',
     '800-fill-power down, mummy cut, stuff sack included.',
     319.00,  35, 'camping',     0, 1),
    ('Hydration Bladder 3L',           'hydration-bladder-3l',
     'BPA-free, wide-mouth fill, magnetic bite valve.',
     34.00,  220, 'camping',     0, 1),
    ('Crampons Ice Pro 12-Point',      'crampons-ice-pro-12-point',
     'Compatible with B1-B3 boots, anti-balling plates, carry bag.',
     89.00,   60, 'climbing',    0, 1),
    ('First Aid Kit Alpine',           'first-aid-kit-alpine',
     '73-piece kit, blister treatment, altitude sickness guide.',
     42.50,  150, 'safety',      0, 1),
    ('Trail Running Shoes V2',         'trail-running-shoes-v2',
     'Vibram Megagrip sole, rock plate, wide-toe box, 265g.',
     169.00,  55, 'footwear',    0, 1),
    ('Down Vest Ultralight',           'down-vest-ultralight',
     '700-fill down, packable to chest pocket, wind-resistant shell.',
     129.00,  90, 'apparel',     0, 1),
    ('Micro Spikes Ice Traction',      'micro-spikes-ice-traction',
     'Stainless steel spikes 10mm, elastic harness, all-size fit.',
     64.99,  110, 'climbing',    0, 1),
    ('Solar Charger 21W Foldable',     'solar-charger-21w-foldable',
     'Dual USB-A + USB-C, 21W peak, IPX4 water resistant.',
     79.00,   80, 'navigation',  0, 1),
    ('Insulated Water Bottle 750ml',   'insulated-water-bottle-750ml',
     'Double-wall vacuum, keeps cold 24hr / hot 12hr, leakproof lid.',
     32.00,  400, 'camping',     0, 1),
    ('Approach Shoe Gore-Tex',         'approach-shoe-gore-tex',
     'Sticky rubber rand, waterproof membrane, lace-lock system.',
     195.00,  48, 'footwear',    0, 0);

-- ============================================================
-- ШАГ 3: ЗАКАЗЫ — через подзапросы по email (без хардкода id)
-- ============================================================
INSERT INTO `orders`
    (`user_id`, `status`, `total_amount`, `currency`, `shipping_name`, `shipping_addr`, `paid_at`, `shipped_at`, `created_at`)
VALUES
    ((SELECT id FROM users WHERE email='kowalski@gmail.com'),
     'delivered', 149.99,'USD','Jan Kowalski',  'ul. Krakowska 5, 30-001 Krakow, PL',    '2025-01-10 09:15:00','2025-01-12 14:00:00','2025-01-09 18:30:00'),
    ((SELECT id FROM users WHERE email='emma@example.com'),
     'shipped',   258.99,'USD','Emma Harlow',   '14 Baker St, London W1U 6SJ, GB',       '2025-02-03 11:00:00','2025-02-05 09:30:00','2025-02-02 20:45:00'),
    ((SELECT id FROM users WHERE email='liam@example.com'),
     'paid',      169.00,'USD','Liam Carter',   '221B Oxford Ave, Boston MA 02108, US',  '2025-02-14 16:20:00', NULL,               '2025-02-14 15:55:00'),
    ((SELECT id FROM users WHERE email='sofia@example.com'),
     'processing',549.00,'USD','Sofia Muller',  'Hauptstrasse 22, 80331 Munchen, DE',    '2025-03-01 08:00:00', NULL,               '2025-02-28 22:10:00'),
    ((SELECT id FROM users WHERE email='noah@example.com'),
     'pending',   449.00,'USD','Noah Yamamoto', '1-2-3 Shibuya, Tokyo 150-0002, JP',     NULL,                  NULL,               '2025-03-10 13:00:00'),
    ((SELECT id FROM users WHERE email='ava@example.com'),
     'cancelled',  89.00,'USD','Ava Dubois',    '12 Rue de Rivoli, 75001 Paris, FR',     NULL,                  NULL,               '2025-03-11 10:30:00'),
    ((SELECT id FROM users WHERE email='kowalski@gmail.com'),
     'refunded',  299.00,'USD','Jan Kowalski',  'ul. Krakowska 5, 30-001 Krakow, PL',    '2025-03-15 12:00:00', NULL,               '2025-03-14 19:00:00'),
    ((SELECT id FROM users WHERE email='emma@example.com'),
     'delivered',  76.50,'USD','Emma Harlow',   '14 Baker St, London W1U 6SJ, GB',       '2025-03-20 10:00:00','2025-03-22 11:00:00','2025-03-19 21:00:00'),
    ((SELECT id FROM users WHERE email='liam@example.com'),
     'shipped',   319.00,'USD','Liam Carter',   '221B Oxford Ave, Boston MA 02108, US',  '2025-04-01 09:00:00','2025-04-03 15:00:00','2025-03-31 17:30:00'),
    ((SELECT id FROM users WHERE email='sofia@example.com'),
     'pending',   129.00,'USD','Sofia Muller',  'Hauptstrasse 22, 80331 Munchen, DE',    NULL,                  NULL,               '2025-04-05 08:45:00'),
    ((SELECT id FROM users WHERE email='noah@example.com'),
     'paid',      319.00,'USD','Noah Yamamoto', '1-2-3 Shibuya, Tokyo 150-0002, JP',     '2025-04-07 14:00:00', NULL,               '2025-04-07 13:30:00'),
    ((SELECT id FROM users WHERE email='ava@example.com'),
     'delivered', 393.00,'USD','Ava Dubois',    '12 Rue de Rivoli, 75001 Paris, FR',     '2025-04-10 09:00:00','2025-04-12 10:00:00','2025-04-09 16:00:00'),
    ((SELECT id FROM users WHERE email='kowalski@gmail.com'),
     'processing',214.00,'USD','Jan Kowalski',  'ul. Krakowska 5, 30-001 Krakow, PL',    '2025-04-18 11:30:00', NULL,               '2025-04-18 10:00:00'),
    ((SELECT id FROM users WHERE email='emma@example.com'),
     'pending',   229.00,'USD','Emma Harlow',   '14 Baker St, London W1U 6SJ, GB',       NULL,                  NULL,               '2025-04-20 22:00:00'),
    ((SELECT id FROM users WHERE email='liam@example.com'),
     'shipped',    94.99,'USD','Liam Carter',   '221B Oxford Ave, Boston MA 02108, US',  '2025-04-22 08:00:00','2025-04-24 12:00:00','2025-04-21 19:45:00');

-- ============================================================
-- ШАГ 4: ПОЗИЦИИ ЗАКАЗОВ
-- Привязываемся к order_id через MAX(id) после каждой вставки,
-- поэтому используем LAST_INSERT_ID() — но для batch insert
-- LAST_INSERT_ID() = id первой строки. Считаем от него.
-- Безопаснее — подзапрос по уникальным полям заказа.
-- ============================================================
INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
SELECT o.id, p.id, 1, 149.99
FROM orders o JOIN products p ON p.slug='trail-shoes-pro-2026'
WHERE o.shipping_name='Jan Kowalski' AND o.total_amount=149.99 LIMIT 1;

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
SELECT o.id, p.id, 1, 24.99
FROM orders o JOIN products p ON p.slug='merino-hiking-socks-3-pack'
WHERE o.shipping_name='Emma Harlow' AND o.status='shipped' LIMIT 1;

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
SELECT o.id, p.id, 1, 119.00
FROM orders o JOIN products p ON p.slug='trekking-poles-carbon-x2'
WHERE o.shipping_name='Emma Harlow' AND o.status='shipped' LIMIT 1;

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
SELECT o.id, p.id, 1, 34.50
FROM orders o JOIN products p ON p.slug='topo-map-kit-v3'
WHERE o.shipping_name='Emma Harlow' AND o.status='shipped' LIMIT 1;

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
SELECT o.id, p.id, 1, 169.00
FROM orders o JOIN products p ON p.slug='trail-running-shoes-v2'
WHERE o.shipping_name='Liam Carter' AND o.status='paid' LIMIT 1;

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
SELECT o.id, p.id, 1, 549.00
FROM orders o JOIN products p ON p.slug='alpine-tent-2p'
WHERE o.shipping_name='Sofia Muller' AND o.status='processing' LIMIT 1;

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
SELECT o.id, p.id, 1, 449.00
FROM orders o JOIN products p ON p.slug='gps-watch-trail-edition'
WHERE o.shipping_name='Noah Yamamoto' AND o.status='pending' LIMIT 1;

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
SELECT o.id, p.id, 1, 89.00
FROM orders o JOIN products p ON p.slug='crampons-ice-pro-12-point'
WHERE o.shipping_name='Ava Dubois' AND o.status='cancelled' LIMIT 1;

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
SELECT o.id, p.id, 1, 299.00
FROM orders o JOIN products p ON p.slug='avalanche-beacon-pro'
WHERE o.shipping_name='Jan Kowalski' AND o.status='refunded' LIMIT 1;

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
SELECT o.id, p.id, 2, 34.00
FROM orders o JOIN products p ON p.slug='hydration-bladder-3l'
WHERE o.shipping_name='Emma Harlow' AND o.status='delivered' AND o.total_amount=76.50 LIMIT 1;

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
SELECT o.id, p.id, 1, 42.50
FROM orders o JOIN products p ON p.slug='first-aid-kit-alpine'
WHERE o.shipping_name='Emma Harlow' AND o.status='delivered' AND o.total_amount=76.50 LIMIT 1;

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
SELECT o.id, p.id, 1, 319.00
FROM orders o JOIN products p ON p.slug='sleeping-bag-minus-15'
WHERE o.shipping_name='Liam Carter' AND o.status='shipped' LIMIT 1;

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
SELECT o.id, p.id, 1, 319.00
FROM orders o JOIN products p ON p.slug='sleeping-bag-minus-15'
WHERE o.shipping_name='Noah Yamamoto' AND o.status='paid' LIMIT 1;

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
SELECT o.id, p.id, 1, 129.00
FROM orders o JOIN products p ON p.slug='down-vest-ultralight'
WHERE o.shipping_name='Sofia Muller' AND o.status='pending' LIMIT 1;

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
SELECT o.id, p.id, 1, 119.00
FROM orders o JOIN products p ON p.slug='trekking-poles-carbon-x2'
WHERE o.shipping_name='Ava Dubois' AND o.status='delivered' LIMIT 1;

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
SELECT o.id, p.id, 1, 89.00
FROM orders o JOIN products p ON p.slug='ultralight-base-layer'
WHERE o.shipping_name='Ava Dubois' AND o.status='delivered' LIMIT 1;

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
SELECT o.id, p.id, 1, 59.99
FROM orders o JOIN products p ON p.slug='headlamp-pro-700lm'
WHERE o.shipping_name='Liam Carter' AND o.status='shipped' AND o.total_amount=94.99 LIMIT 1;

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
SELECT o.id, p.id, 1, 34.00
FROM orders o JOIN products p ON p.slug='hydration-bladder-3l'
WHERE o.shipping_name='Liam Carter' AND o.status='shipped' AND o.total_amount=94.99 LIMIT 1;

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
SELECT o.id, p.id, 1, 89.00
FROM orders o JOIN products p ON p.slug='ultralight-base-layer'
WHERE o.shipping_name='Jan Kowalski' AND o.status='processing' LIMIT 1;

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
SELECT o.id, p.id, 1, 24.99
FROM orders o JOIN products p ON p.slug='merino-hiking-socks-3-pack'
WHERE o.shipping_name='Jan Kowalski' AND o.status='processing' LIMIT 1;

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`)
SELECT o.id, p.id, 1, 229.00
FROM orders o JOIN products p ON p.slug='waterproof-shell-jacket'
WHERE o.shipping_name='Emma Harlow' AND o.status='pending' LIMIT 1;

-- ============================================================
-- ШАГ 5: ПОДПИСЧИКИ РАССЫЛКИ — 30 записей
-- ============================================================
INSERT IGNORE INTO `newsletter_subscribers`
    (`email`, `user_id`, `confirmed`, `unsubscribed`, `subscribed_at`, `confirmed_at`)
VALUES
    ('kowalski@gmail.com',         (SELECT id FROM users WHERE email='kowalski@gmail.com'), 1, 0, '2025-01-05 10:00:00', '2025-01-05 10:22:00'),
    ('emma@example.com',           (SELECT id FROM users WHERE email='emma@example.com'),   1, 0, '2025-01-15 14:30:00', '2025-01-15 15:01:00'),
    ('liam@example.com',           (SELECT id FROM users WHERE email='liam@example.com'),   1, 0, '2025-02-01 09:00:00', '2025-02-01 09:45:00'),
    ('sofia@example.com',          (SELECT id FROM users WHERE email='sofia@example.com'),  0, 0, '2025-02-10 18:00:00', NULL),
    ('noah@example.com',           (SELECT id FROM users WHERE email='noah@example.com'),   1, 0, '2025-02-20 12:00:00', '2025-02-20 12:30:00'),
    ('ava@example.com',            (SELECT id FROM users WHERE email='ava@example.com'),    1, 1, '2025-03-01 08:00:00', '2025-03-01 08:18:00'),
    ('alex.trail@gmail.com',       NULL, 1, 0, '2025-01-08 07:30:00', '2025-01-08 08:00:00'),
    ('hiker.jane@outlook.com',     NULL, 1, 0, '2025-01-12 11:00:00', '2025-01-12 11:45:00'),
    ('peakbagger99@yahoo.com',     NULL, 0, 0, '2025-01-18 16:20:00', NULL),
    ('summit.lovers@proton.me',    NULL, 1, 0, '2025-01-22 20:00:00', '2025-01-22 20:33:00'),
    ('outdoor.marie@gmail.com',    NULL, 1, 0, '2025-01-29 09:10:00', '2025-01-29 09:50:00'),
    ('wander.lust88@gmail.com',    NULL, 1, 1, '2025-02-03 14:00:00', '2025-02-03 14:20:00'),
    ('k2aspirant@gmail.com',       NULL, 1, 0, '2025-02-07 06:45:00', '2025-02-07 07:00:00'),
    ('mountain.therapy@icloud.com',NULL, 0, 0, '2025-02-11 19:30:00', NULL),
    ('trail.runner.uk@gmail.com',  NULL, 1, 0, '2025-02-15 10:00:00', '2025-02-15 10:22:00'),
    ('cold.feet@hotmail.com',      NULL, 1, 0, '2025-02-18 08:30:00', '2025-02-18 09:00:00'),
    ('alpinist.edu@gmail.com',     NULL, 1, 0, '2025-02-22 12:15:00', '2025-02-22 12:40:00'),
    ('gear.freak.nordic@gmail.com',NULL, 0, 0, '2025-02-26 17:00:00', NULL),
    ('hikewithme.au@gmail.com',    NULL, 1, 0, '2025-03-02 06:00:00', '2025-03-02 06:25:00'),
    ('verticalworld@proton.me',    NULL, 1, 0, '2025-03-05 21:00:00', '2025-03-05 21:30:00'),
    ('snowline.fan@gmail.com',     NULL, 1, 0, '2025-03-09 13:00:00', '2025-03-09 13:20:00'),
    ('ridgeline.runner@yahoo.com', NULL, 0, 0, '2025-03-13 15:45:00', NULL),
    ('high.camp.news@gmail.com',   NULL, 1, 0, '2025-03-17 09:30:00', '2025-03-17 10:00:00'),
    ('basecamp.blog@outlook.com',  NULL, 1, 1, '2025-03-20 11:00:00', '2025-03-20 11:18:00'),
    ('trekker.global@gmail.com',   NULL, 1, 0, '2025-03-24 08:00:00', '2025-03-24 08:30:00'),
    ('ice.axe.fan@gmail.com',      NULL, 1, 0, '2025-03-28 16:00:00', '2025-03-28 16:45:00'),
    ('packlight.go@gmail.com',     NULL, 0, 0, '2025-04-01 10:00:00', NULL),
    ('mntn.addict@proton.me',      NULL, 1, 0, '2025-04-05 07:00:00', '2025-04-05 07:20:00'),
    ('coldbrew.hiker@gmail.com',   NULL, 1, 0, '2025-04-10 14:00:00', '2025-04-10 14:33:00'),
    ('skyline.patrol@icloud.com',  NULL, 1, 0, '2025-04-15 09:00:00', '2025-04-15 09:15:00');

SET FOREIGN_KEY_CHECKS = 1;