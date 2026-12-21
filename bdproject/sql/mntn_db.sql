-- ============================================================
--  MNTN DATABASE
--  Импорт: phpMyAdmin → Импорт → выбрать этот файл → OK
--  Совместим с: register.php, login.php, db.php
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------------------------------------------
-- БАЗА ДАННЫХ
-- ------------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `mntn_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `mntn_db`;


-- ============================================================
-- 1. ТАБЛИЦА: users (обычные пользователи)
--    Используется в: register.php, login.php, logout.php
-- ============================================================
CREATE TABLE IF NOT EXISTS `users` (
    `id`              INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `first_name`      VARCHAR(80)      NOT NULL,
    `last_name`       VARCHAR(80)      NOT NULL,
    `email`           VARCHAR(255)     NOT NULL,
    `password_hash`   VARCHAR(255)     NOT NULL,
    `role`            ENUM('user','admin') NOT NULL DEFAULT 'user',
    `avatar_url`      VARCHAR(500)     NULL         DEFAULT NULL    COMMENT 'URL аватара пользователя',
    `bio`             TEXT             NULL         DEFAULT NULL    COMMENT 'Краткое описание профиля',
    `remember_token`  VARCHAR(64)      NULL         DEFAULT NULL,
    `token_expires`   DATETIME         NULL         DEFAULT NULL,
    `is_active`       TINYINT(1)       NOT NULL     DEFAULT 1       COMMENT '0 = заблокирован',
    `last_login`      DATETIME         NULL         DEFAULT NULL,
    `created_at`      DATETIME         NOT NULL     DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      DATETIME         NOT NULL     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_email` (`email`),
    KEY `idx_users_role`        (`role`),
    KEY `idx_users_is_active`   (`is_active`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Зарегистрированные пользователи сайта';


-- ============================================================
-- 2. ТАБЛИЦА: admins (расширенный профиль администраторов)
--    Администратор — это users.role = "admin" + запись здесь.
--    login.php проверяет роль в users, затем может подгрузить
--    доп. права из этой таблицы.
-- ============================================================
CREATE TABLE IF NOT EXISTS `admins` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`     INT UNSIGNED NOT NULL               COMMENT 'FK → users.id',
    `permissions` JSON         NULL     DEFAULT NULL  COMMENT '["manage_products","manage_users","manage_orders"]',
    `notes`       TEXT         NULL     DEFAULT NULL  COMMENT 'Внутренние заметки о сотруднике',
    `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_admins_user_id` (`user_id`),
    CONSTRAINT `fk_admins_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Расширенные профили администраторов (связь 1:1 с users)';


-- ============================================================
-- 3. ТАБЛИЦА: products (товары)
--    Управляется из admin-панели.
--    Отображается на страницах Equipment / Blog.
-- ============================================================
CREATE TABLE IF NOT EXISTS `products` (
    `id`            INT UNSIGNED      NOT NULL AUTO_INCREMENT,
    `name`          VARCHAR(255)      NOT NULL,
    `slug`          VARCHAR(255)      NOT NULL               COMMENT 'URL-friendly: trail-shoes-2026',
    `description`   TEXT              NULL     DEFAULT NULL,
    `price`         DECIMAL(10,2)     NOT NULL DEFAULT 0.00,
    `stock`         INT UNSIGNED      NOT NULL DEFAULT 0     COMMENT 'Остаток на складе',
    `category`      ENUM(
                        'footwear',
                        'apparel',
                        'navigation',
                        'safety',
                        'camping',
                        'climbing',
                        'other'
                    )                NOT NULL DEFAULT 'other',
    `image_url`     VARCHAR(500)      NULL     DEFAULT NULL,
    `is_featured`   TINYINT(1)        NOT NULL DEFAULT 0     COMMENT '1 = показывать на главной',
    `is_active`     TINYINT(1)        NOT NULL DEFAULT 1     COMMENT '0 = скрыт',
    `created_by`    INT UNSIGNED      NULL     DEFAULT NULL  COMMENT 'FK → users.id (кто добавил)',
    `created_at`    DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_products_slug`       (`slug`),
    KEY `idx_products_category`         (`category`),
    KEY `idx_products_is_active`        (`is_active`),
    KEY `idx_products_is_featured`      (`is_featured`),
    CONSTRAINT `fk_products_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Каталог товаров MNTN';


-- ============================================================
-- 4. ТАБЛИЦА: orders (заказы пользователей)
--    Связывает users ↔ products через order_items.
-- ============================================================
CREATE TABLE IF NOT EXISTS `orders` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`        INT UNSIGNED NOT NULL               COMMENT 'FK → users.id',
    `status`         ENUM(
                         'pending',
                         'paid',
                         'processing',
                         'shipped',
                         'delivered',
                         'cancelled',
                         'refunded'
                     )            NOT NULL DEFAULT 'pending',
    `total_amount`   DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `currency`       CHAR(3)       NOT NULL DEFAULT 'USD',
    `shipping_name`  VARCHAR(160)  NULL     DEFAULT NULL,
    `shipping_addr`  VARCHAR(500)  NULL     DEFAULT NULL,
    `notes`          TEXT          NULL     DEFAULT NULL  COMMENT 'Комментарий к заказу',
    `paid_at`        DATETIME      NULL     DEFAULT NULL,
    `shipped_at`     DATETIME      NULL     DEFAULT NULL,
    `created_at`     DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_orders_user_id`  (`user_id`),
    KEY `idx_orders_status`   (`status`),
    CONSTRAINT `fk_orders_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Заказы пользователей';

-- Строки заказа (позиции)
CREATE TABLE IF NOT EXISTS `order_items` (
    `id`          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `order_id`    INT UNSIGNED  NOT NULL,
    `product_id`  INT UNSIGNED  NOT NULL,
    `quantity`    SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    `unit_price`  DECIMAL(10,2) NOT NULL     COMMENT 'Цена на момент заказа',
    PRIMARY KEY (`id`),
    KEY `idx_oi_order_id`   (`order_id`),
    KEY `idx_oi_product_id` (`product_id`),
    CONSTRAINT `fk_oi_order`
        FOREIGN KEY (`order_id`)   REFERENCES `orders`   (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_oi_product`
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Позиции заказа';


-- ============================================================
-- 5. ТАБЛИЦА: newsletter_subscribers (подписчики рассылки)
--    Используется формой Subscribe в blog.html / home.html.
--    Может подключаться отдельным subscribe.php.
-- ============================================================
CREATE TABLE IF NOT EXISTS `newsletter_subscribers` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `email`         VARCHAR(255) NOT NULL,
    `user_id`       INT UNSIGNED NULL     DEFAULT NULL  COMMENT 'FK → users.id если подписчик зарегистрирован',
    `confirmed`     TINYINT(1)   NOT NULL DEFAULT 0     COMMENT '1 = подтвердил email',
    `confirm_token` VARCHAR(64)  NULL     DEFAULT NULL,
    `unsubscribed`  TINYINT(1)   NOT NULL DEFAULT 0,
    `subscribed_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `confirmed_at`  DATETIME     NULL     DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_newsletter_email` (`email`),
    KEY `idx_newsletter_user_id` (`user_id`),
    CONSTRAINT `fk_newsletter_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Подписчики email-рассылки Field Notes';


-- ============================================================
-- ТЕСТОВЫЕ ДАННЫЕ
-- ============================================================

-- Администратор (пароль: secret)
INSERT INTO `users`
    (`first_name`, `last_name`, `email`, `password_hash`, `role`, `is_active`)
VALUES (
    'Admin', 'MNTN',
    'admin@mntn.com',
    '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm',
    'admin', 1
);

-- Запись в admins для этого администратора
INSERT INTO `admins` (`user_id`, `permissions`)
VALUES (
    LAST_INSERT_ID(),
    '["manage_products","manage_users","manage_orders","manage_newsletter"]'
);

-- Тестовый пользователь (пароль: 1234kowalski)
INSERT INTO `users`
    (`first_name`, `last_name`, `email`, `password_hash`, `role`, `is_active`)
VALUES (
    'Jan', 'Kowalski',
    'kowalski@gmail.com',
    '$2y$12$L6fCfjlWP38ryUWHr69ADujZQS4.wz7AL30P8SEgRtZULp2kOyEIO',
    'user', 1
);

-- Тестовые товары
INSERT INTO `products`
    (`name`, `slug`, `description`, `price`, `stock`, `category`, `is_featured`, `is_active`)
VALUES
    ('Trail Shoes Pro 2026',  'trail-shoes-pro-2026',
     'Seven-model tested on 400 miles of real terrain.',
     149.99, 50, 'footwear', 1, 1),

    ('Ultralight Base Layer', 'ultralight-base-layer',
     'Merino wool blend, 150gsm. Shoulder-season ready.',
     89.00,  120, 'apparel', 0, 1),

    ('Topo Map Kit v3',       'topo-map-kit-v3',
     'Waterproof maps + compass + field booklet.',
     34.50,  200, 'navigation', 1, 1),

    ('Avalanche Beacon Pro',  'avalanche-beacon-pro',
     '3-antenna digital beacon, 60m range.',
     299.00, 30, 'safety', 0, 1),

    ('Alpine Tent 2P',        'alpine-tent-2p',
     '4-season, 1.8kg, geodesic dome.',
     549.00, 15, 'camping', 1, 1);

SET FOREIGN_KEY_CHECKS = 1;







