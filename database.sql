-- ============================================================
-- DATABASE: duanmau_shop_ao
-- Mô tả: Shop bán áo thời trang - Dự án môn học
-- Tác giả: Nhóm sinh viên
-- Ngày tạo: 2026
-- ============================================================

CREATE DATABASE IF NOT EXISTS `duanmau_shop_ao`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `duanmau_shop_ao`;

-- ============================================================
-- BẢNG: categories (Danh mục sản phẩm)
-- ============================================================
CREATE TABLE IF NOT EXISTS `categories` (
  `id`          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(150)    NOT NULL,
  `slug`        VARCHAR(150)    NOT NULL,
  `description` TEXT            DEFAULT NULL,
  `created_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_categories_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- BẢNG: users (Người dùng)
-- ============================================================
CREATE TABLE IF NOT EXISTS `users` (
  `id`          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(150)    NOT NULL,
  `email`       VARCHAR(200)    NOT NULL,
  `password`    VARCHAR(255)    NOT NULL,
  `phone`       VARCHAR(20)     DEFAULT '',
  `address`     TEXT            DEFAULT NULL,
  `avatar`      VARCHAR(255)    DEFAULT '',
  `role`        ENUM('user','admin') NOT NULL DEFAULT 'user',
  `created_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- BẢNG: products (Sản phẩm)
-- ============================================================
CREATE TABLE IF NOT EXISTS `products` (
  `id`          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED    DEFAULT NULL,
  `name`        VARCHAR(255)    NOT NULL,
  `slug`        VARCHAR(255)    NOT NULL,
  `description` TEXT            DEFAULT NULL,
  `price`       DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
  `sale_price`  DECIMAL(12,2)   DEFAULT NULL,
  `image`       VARCHAR(255)    DEFAULT '',
  `stock`       INT             NOT NULL DEFAULT 0,
  `status`      TINYINT(1)      NOT NULL DEFAULT 1,
  `created_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_products_slug` (`slug`),
  CONSTRAINT `fk_products_category`
    FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- BẢNG: comments (Bình luận & đánh giá)
-- ============================================================
CREATE TABLE IF NOT EXISTS `comments` (
  `id`          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `product_id`  INT UNSIGNED    NOT NULL,
  `user_id`     INT UNSIGNED    NOT NULL,
  `content`     TEXT            NOT NULL,
  `rating`      TINYINT(1)      NOT NULL DEFAULT 5,
  `created_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_comments_product`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_comments_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- DỮ LIỆU MẪU
-- ============================================================

-- Danh mục
INSERT INTO `categories` (`name`, `slug`, `description`) VALUES
('Áo Thun Nam',   'ao-thun-nam',   'Áo thun basic dành cho nam, nhiều màu sắc trẻ trung'),
('Áo Thun Nữ',   'ao-thun-nu',    'Áo thun thời trang dành cho nữ, đa dạng kiểu dáng'),
('Áo Polo',       'ao-polo',       'Áo polo lịch lãm phù hợp đi làm và dạo phố'),
('Áo Hoodie',     'ao-hoodie',     'Áo hoodie ấm áp cho mùa đông và những ngày se lạnh'),
('Áo Sơ Mi',      'ao-so-mi',      'Áo sơ mi nam nữ phong cách công sở và casual');

-- Tài khoản mẫu (password: 123456)
-- Hash được tạo bằng password_hash('123456', PASSWORD_DEFAULT)
INSERT INTO `users` (`name`, `email`, `password`, `phone`, `address`, `role`) VALUES
('Admin Shop',     'admin@shop.com', '$2y$12$NMX13806uSd3v9HezaxXreaUNB0kezNBlEXrPSiJq3hsXqFYv7W0y', '0901234567', 'TP. Hồ Chí Minh', 'admin'),
('Nguyễn Văn A',  'user1@shop.com', '$2y$12$NMX13806uSd3v9HezaxXreaUNB0kezNBlEXrPSiJq3hsXqFYv7W0y', '0912345678', 'Hà Nội',          'user'),
('Trần Thị B',    'user2@shop.com', '$2y$12$NMX13806uSd3v9HezaxXreaUNB0kezNBlEXrPSiJq3hsXqFYv7W0y', '0923456789', 'Đà Nẵng',         'user');

-- Sản phẩm mẫu
INSERT INTO `products` (`category_id`, `name`, `slug`, `description`, `price`, `sale_price`, `stock`, `status`) VALUES
(1, 'Áo Thun Basic Trắng Nam', 'ao-thun-basic-trang-nam',
 'Áo thun cotton 100%, form regular, thích hợp mặc hàng ngày. Chất vải mềm mịn, thấm hút mồ hôi tốt.',
 180000, 150000, 50, 1),

(1, 'Áo Thun Oversize Đen Nam', 'ao-thun-oversize-den-nam',
 'Áo thun oversize phong cách streetwear. Chất liệu cotton dày, form rộng thoải mái.',
 220000, NULL, 30, 1),

(2, 'Áo Thun Croptop Nữ Hồng', 'ao-thun-croptop-nu-hong',
 'Áo thun croptop màu hồng pastel, form ôm nhẹ, phù hợp phối với quần jeans hoặc váy.',
 165000, 140000, 45, 1),

(2, 'Áo Thun In Logo Nữ Trắng', 'ao-thun-in-logo-nu-trang',
 'Áo thun nữ in hình graphic thời thượng. Chất cotton mềm, giặt không bị phai màu.',
 195000, NULL, 20, 1),

(3, 'Áo Polo Nam Xanh Navy', 'ao-polo-nam-xanh-navy',
 'Áo polo cổ bẻ form slim fit, màu xanh navy lịch lãm. Phù hợp đi học, đi làm.',
 350000, 299000, 25, 1),

(3, 'Áo Polo Nữ Trắng', 'ao-polo-nu-trang',
 'Áo polo nữ chất liệu cotton pha spandex, co giãn tốt, dễ mặc.',
 320000, NULL, 15, 1),

(4, 'Áo Hoodie Xám Unisex', 'ao-hoodie-xam-unisex',
 'Áo hoodie unisex màu xám melange, nỉ bông dày ấm, có túi kangaroo và dây rút.',
 450000, 390000, 40, 1),

(4, 'Áo Hoodie Đen Basic', 'ao-hoodie-den-basic',
 'Áo hoodie đen basic chất nỉ bông, form rộng, thích hợp mặc mùa lạnh.',
 430000, NULL, 35, 1),

(5, 'Áo Sơ Mi Oxford Nam Trắng', 'ao-so-mi-oxford-nam-trang',
 'Áo sơ mi chất oxford cao cấp, form regular, phù hợp môi trường công sở.',
 480000, 420000, 20, 1),

(5, 'Áo Sơ Mi Kẻ Sọc Nam Xanh', 'ao-so-mi-ke-soc-nam-xanh',
 'Áo sơ mi kẻ sọc xanh trắng, chất liệu thoáng mát, dễ phối đồ.',
 390000, NULL, 18, 1);

-- Bình luận mẫu
INSERT INTO `comments` (`product_id`, `user_id`, `content`, `rating`) VALUES
(1, 2, 'Áo đẹp lắm, mặc rất thoải mái. Sẽ mua thêm màu khác!', 5),
(1, 3, 'Chất vải ổn, giao hàng nhanh. Mình mặc size M vừa lắm.', 4),
(3, 2, 'Màu hồng xinh ghê, mặc đi cafe nhận được nhiều lời khen.', 5),
(5, 3, 'Áo polo đẹp, lịch sự. Mặc đi làm rất phù hợp.', 4),
(7, 2, 'Nỉ bông rất ấm, mặc mùa đông thích lắm. Giao hàng đúng hẹn.', 5);
