-- ============================================================
-- CƠ SỞ DỮ LIỆU: HỆ THỐNG QUẢN LÝ NHÀ TRỌ (LTW)
-- MSSV: B23DCAT013
-- ============================================================

CREATE DATABASE IF NOT EXISTS `quanlynhatro`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `quanlynhatro`;

-- 1. BẢNG USERS (Tài khoản người dùng: Chủ trọ & Khách thuê)
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `role` ENUM('admin', 'tenant') NOT NULL DEFAULT 'tenant',
    `email` VARCHAR(100) DEFAULT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. BẢNG ROOMS (Danh sách phòng trọ)
CREATE TABLE IF NOT EXISTS `rooms` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `room_name` VARCHAR(50) NOT NULL,
    `floor` INT DEFAULT 1,
    `area` DECIMAL(6,2) DEFAULT 20.00,
    `price` DECIMAL(12,0) NOT NULL,
    `status` ENUM('available', 'occupied', 'maintenance') NOT NULL DEFAULT 'available',
    `description` TEXT DEFAULT NULL,
    `image` VARCHAR(500) DEFAULT NULL,
    `max_tenants` INT NOT NULL DEFAULT 2,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. BẢNG TENANTS (Thông tin khách thuê)
CREATE TABLE IF NOT EXISTS `tenants` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT DEFAULT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `email` VARCHAR(100) DEFAULT NULL,
    `cccd` VARCHAR(20) NOT NULL,
    `gender` ENUM('male', 'female', 'other') DEFAULT 'male',
    `date_of_birth` DATE DEFAULT NULL,
    `address` TEXT DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_tenants_users` FOREIGN KEY (`user_id`)
        REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. BẢNG CONTRACTS (Hợp đồng thuê phòng)
CREATE TABLE IF NOT EXISTS `contracts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `tenant_id` INT NOT NULL,
    `room_id` INT NOT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE DEFAULT NULL,
    `deposit` DECIMAL(12,0) DEFAULT 0,
    `rent_price` DECIMAL(12,0) NOT NULL,
    `status` ENUM('active', 'expired', 'terminated') NOT NULL DEFAULT 'active',
    `note` TEXT DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_contracts_tenants` FOREIGN KEY (`tenant_id`)
        REFERENCES `tenants`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_contracts_rooms` FOREIGN KEY (`room_id`)
        REFERENCES `rooms`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. BẢNG INVOICES (Hóa đơn hàng tháng)
CREATE TABLE IF NOT EXISTS `invoices` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `contract_id` INT NOT NULL,
    `billing_month` VARCHAR(7) NOT NULL,
    `room_price` DECIMAL(12,0) NOT NULL,
    `old_electric` INT NOT NULL DEFAULT 0,
    `new_electric` INT NOT NULL DEFAULT 0,
    `electric_usage` INT GENERATED ALWAYS AS (GREATEST(0, `new_electric` - `old_electric`)) STORED,
    `electric_price` DECIMAL(12,0) NOT NULL DEFAULT 3500,
    `old_water` INT NOT NULL DEFAULT 0,
    `new_water` INT NOT NULL DEFAULT 0,
    `water_usage` INT GENERATED ALWAYS AS (GREATEST(0, `new_water` - `old_water`)) STORED,
    `water_price` DECIMAL(12,0) NOT NULL DEFAULT 15000,
    `service_total` DECIMAL(12,0) NOT NULL DEFAULT 0,
    `service_details` JSON DEFAULT NULL COMMENT 'Snapshot dịch vụ tại lúc lập hóa đơn; NULL với hóa đơn cũ chưa ghi chi tiết',
    `total_amount` DECIMAL(12,0) NOT NULL,
    `payment_status` ENUM('unpaid', 'paid') NOT NULL DEFAULT 'unpaid',
    `payment_date` DATE DEFAULT NULL,
    `note` TEXT DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_invoices_contracts` FOREIGN KEY (`contract_id`)
        REFERENCES `contracts`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. BẢNG SERVICES (Cài đặt đơn giá dịch vụ)
CREATE TABLE IF NOT EXISTS `services` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `service_name` VARCHAR(100) NOT NULL,
    `unit` VARCHAR(50) NOT NULL,
    `unit_price` DECIMAL(12,0) NOT NULL,
    `is_metered` TINYINT(1) NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. BẢNG CONTRACT_SERVICES (Người thuê đăng ký thêm dịch vụ theo tháng)
CREATE TABLE IF NOT EXISTS `contract_services` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `contract_id` INT NOT NULL,
    `service_id` INT NOT NULL,
    `status` ENUM('active', 'cancelled') NOT NULL DEFAULT 'active',
    `registered_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`contract_id`) REFERENCES `contracts`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_contract_service` (`contract_id`, `service_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- DỮ LIỆU MẪU SẴN SÀNG SỬ DỤNG
-- ============================================================

-- 1. Tài khoản: admin (admin123), tenant1 đến tenant5 (123456)
INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `role`, `email`, `phone`, `is_active`) VALUES
(1, 'admin', '$2y$10$IgdpnnrXCNS4v7VNjcq/tu53KiadtswHEdWqmnHxgJ1Zlm3g6HgBS', 'Chủ Trọ Quản Trị', 'admin', 'chutro@quanlynhatro.vn', '0901234567', 1),
(2, 'tenant1', '$2y$10$Ss.OBCfMeeeMQ.UjJUAx2.MjmOpDZ8p0KfFA/xY6AVuefxO8s.QNa', 'Nguyễn Văn An', 'tenant', 'an.nguyen@gmail.com', '0912345678', 1),
(3, 'tenant2', '$2y$10$jfPSFt.l/jCI6y7R2QLeMO4U6WiiJ1qGdMstajtJaok9hE4KcKvIa', 'Trần Thị Mai', 'tenant', 'maitt@gmail.com', '0987654321', 1),
(4, 'tenant3', '$2y$10$jfPSFt.l/jCI6y7R2QLeMO4U6WiiJ1qGdMstajtJaok9hE4KcKvIa', 'Lê Hoàng Long', 'tenant', 'longlh@gmail.com', '0934567890', 1),
(5, 'tenant4', '$2y$10$jfPSFt.l/jCI6y7R2QLeMO4U6WiiJ1qGdMstajtJaok9hE4KcKvIa', 'Phạm Thị Thu Trang', 'tenant', 'trangptt@gmail.com', '0978123456', 1),
(6, 'tenant5', '$2y$10$jfPSFt.l/jCI6y7R2QLeMO4U6WiiJ1qGdMstajtJaok9hE4KcKvIa', 'Vũ Minh Đức', 'tenant', 'ducvm@gmail.com', '0965234567', 1)
ON DUPLICATE KEY UPDATE `full_name` = VALUES(`full_name`);

-- 2. Hệ thống 40 phòng trọ (10 tầng, mỗi tầng 4 phòng) kèm ảnh thực tế
INSERT INTO `rooms` (`id`, `room_name`, `floor`, `area`, `price`, `status`, `description`, `image`, `max_tenants`) VALUES
(1, 'Phòng 101', 1, 25.50, 2650000, 'occupied', 'Phòng khép kín đầy đủ tiện nghi: Điều hòa Daikin, bình nóng lạnh, giường nệm cao cấp, tủ quần áo 3 cánh, ban công thoáng mát.', 'assets/images/rooms/photo-1522708323590-d24dbb6b0267.jpg', 2),
(2, 'Phòng 102', 1, 22.50, 2850000, 'available', 'Căn hộ mini gác lửng đúc cao 2m, không gian rộng rãi tách biệt nơi ngủ và tiếp khách, kệ bếp nấu ăn riêng tiện lợi.', 'assets/images/rooms/photo-1502672260266-1c1ef2d93688.jpg', 2),
(3, 'Phòng 103', 1, 26.00, 2450000, 'available', 'Phòng studio đón nắng tự nhiên, view nhìn ra đường Trần Phú thoáng đãng, trang bị sẵn máy giặt riêng và rèm cửa chống nắng.', 'assets/images/rooms/photo-1560448204-e02f11c3d0e2.jpg', 3),
(4, 'Phòng 104', 1, 23.00, 2650000, 'occupied', 'Phòng mới sơn sửa sạch sẽ, trang bị khóa cửa vân tay bảo mật, wifi cáp quang riêng từng phòng, giờ giấc tự do không chung chủ.', 'assets/images/rooms/photo-1598928506311-c55ded91a20c.jpg', 2),
(5, 'Phòng 201', 2, 26.50, 2700000, 'occupied', 'Phòng đôi cao cấp diện tích lớn, bàn học/làm việc đôi, ban công phơi đồ riêng biệt, thiết bị vệ sinh Inax hiện đại.', 'assets/images/rooms/placeholder.jpg', 3),
(6, 'Phòng 202', 2, 23.50, 2900000, 'available', 'Căn hộ studio tầng cao thoáng mát, gió tự nhiên, nội thất gỗ ấm cúng, tủ lạnh mini và bếp từ an toàn tiết kiệm điện.', 'assets/images/rooms/photo-1505691938895-1758d7feb511.jpg', 2),
(7, 'Phòng 203', 2, 27.00, 2500000, 'available', 'Phòng khép kín đầy đủ tiện nghi: Điều hòa Daikin, bình nóng lạnh, giường nệm cao cấp, tủ quần áo 3 cánh, ban công thoáng mát.', 'assets/images/rooms/placeholder.jpg', 3),
(8, 'Phòng 204', 2, 24.00, 2700000, 'occupied', 'Căn hộ mini gác lửng đúc cao 2m, không gian rộng rãi tách biệt nơi ngủ và tiếp khách, kệ bếp nấu ăn riêng tiện lợi.', 'assets/images/rooms/photo-1493809842364-78817add7ffb.jpg', 2),
(9, 'Phòng 301', 3, 27.50, 2750000, 'available', 'Phòng studio đón nắng tự nhiên, view nhìn ra đường Trần Phú thoáng đãng, trang bị sẵn máy giặt riêng và rèm cửa chống nắng.', 'assets/images/rooms/photo-1522708323590-d24dbb6b0267.jpg', 3),
(10, 'Phòng 302', 3, 24.50, 2950000, 'available', 'Phòng mới sơn sửa sạch sẽ, trang bị khóa cửa vân tay bảo mật, wifi cáp quang riêng từng phòng, giờ giấc tự do không chung chủ.', 'assets/images/rooms/photo-1502672260266-1c1ef2d93688.jpg', 2),
(11, 'Phòng 303', 3, 28.00, 2550000, 'available', 'Phòng đôi cao cấp diện tích lớn, bàn học/làm việc đôi, ban công phơi đồ riêng biệt, thiết bị vệ sinh Inax hiện đại.', 'assets/images/rooms/photo-1560448204-e02f11c3d0e2.jpg', 3),
(12, 'Phòng 304', 3, 25.00, 2750000, 'maintenance', 'Căn hộ studio tầng cao thoáng mát, gió tự nhiên, nội thất gỗ ấm cúng, tủ lạnh mini và bếp từ an toàn tiết kiệm điện.', 'assets/images/rooms/photo-1598928506311-c55ded91a20c.jpg', 2),
(13, 'Phòng 401', 4, 22.00, 2800000, 'occupied', 'Phòng khép kín đầy đủ tiện nghi: Điều hòa Daikin, bình nóng lạnh, giường nệm cao cấp, tủ quần áo 3 cánh, ban công thoáng mát.', 'assets/images/rooms/placeholder.jpg', 2),
(14, 'Phòng 402', 4, 25.50, 3000000, 'available', 'Căn hộ mini gác lửng đúc cao 2m, không gian rộng rãi tách biệt nơi ngủ và tiếp khách, kệ bếp nấu ăn riêng tiện lợi.', 'assets/images/rooms/photo-1505691938895-1758d7feb511.jpg', 2),
(15, 'Phòng 403', 4, 22.50, 2600000, 'available', 'Phòng studio đón nắng tự nhiên, view nhìn ra đường Trần Phú thoáng đãng, trang bị sẵn máy giặt riêng và rèm cửa chống nắng.', 'assets/images/rooms/placeholder.jpg', 2),
(16, 'Phòng 404', 4, 26.00, 2800000, 'occupied', 'Phòng mới sơn sửa sạch sẽ, trang bị khóa cửa vân tay bảo mật, wifi cáp quang riêng từng phòng, giờ giấc tự do không chung chủ.', 'assets/images/rooms/photo-1493809842364-78817add7ffb.jpg', 3),
(17, 'Phòng 501', 5, 23.00, 2850000, 'occupied', 'Phòng đôi cao cấp diện tích lớn, bàn học/làm việc đôi, ban công phơi đồ riêng biệt, thiết bị vệ sinh Inax hiện đại.', 'assets/images/rooms/photo-1522708323590-d24dbb6b0267.jpg', 2),
(18, 'Phòng 502', 5, 26.50, 3050000, 'available', 'Căn hộ studio tầng cao thoáng mát, gió tự nhiên, nội thất gỗ ấm cúng, tủ lạnh mini và bếp từ an toàn tiết kiệm điện.', 'assets/images/rooms/photo-1502672260266-1c1ef2d93688.jpg', 3),
(19, 'Phòng 503', 5, 23.50, 2650000, 'available', 'Phòng khép kín đầy đủ tiện nghi: Điều hòa Daikin, bình nóng lạnh, giường nệm cao cấp, tủ quần áo 3 cánh, ban công thoáng mát.', 'assets/images/rooms/photo-1560448204-e02f11c3d0e2.jpg', 2),
(20, 'Phòng 504', 5, 27.00, 2850000, 'occupied', 'Căn hộ mini gác lửng đúc cao 2m, không gian rộng rãi tách biệt nơi ngủ và tiếp khách, kệ bếp nấu ăn riêng tiện lợi.', 'assets/images/rooms/photo-1598928506311-c55ded91a20c.jpg', 3),
(21, 'Phòng 601', 6, 24.00, 2900000, 'available', 'Phòng studio đón nắng tự nhiên, view nhìn ra đường Trần Phú thoáng đãng, trang bị sẵn máy giặt riêng và rèm cửa chống nắng.', 'assets/images/rooms/placeholder.jpg', 2),
(22, 'Phòng 602', 6, 27.50, 3100000, 'available', 'Phòng mới sơn sửa sạch sẽ, trang bị khóa cửa vân tay bảo mật, wifi cáp quang riêng từng phòng, giờ giấc tự do không chung chủ.', 'assets/images/rooms/photo-1505691938895-1758d7feb511.jpg', 3),
(23, 'Phòng 603', 6, 24.50, 2700000, 'available', 'Phòng đôi cao cấp diện tích lớn, bàn học/làm việc đôi, ban công phơi đồ riêng biệt, thiết bị vệ sinh Inax hiện đại.', 'assets/images/rooms/placeholder.jpg', 2),
(24, 'Phòng 604', 6, 28.00, 2900000, 'maintenance', 'Căn hộ studio tầng cao thoáng mát, gió tự nhiên, nội thất gỗ ấm cúng, tủ lạnh mini và bếp từ an toàn tiết kiệm điện.', 'assets/images/rooms/photo-1493809842364-78817add7ffb.jpg', 3),
(25, 'Phòng 701', 7, 25.00, 2950000, 'occupied', 'Phòng khép kín đầy đủ tiện nghi: Điều hòa Daikin, bình nóng lạnh, giường nệm cao cấp, tủ quần áo 3 cánh, ban công thoáng mát.', 'assets/images/rooms/photo-1522708323590-d24dbb6b0267.jpg', 2),
(26, 'Phòng 702', 7, 22.00, 3150000, 'available', 'Căn hộ mini gác lửng đúc cao 2m, không gian rộng rãi tách biệt nơi ngủ và tiếp khách, kệ bếp nấu ăn riêng tiện lợi.', 'assets/images/rooms/photo-1502672260266-1c1ef2d93688.jpg', 2),
(27, 'Phòng 703', 7, 25.50, 2750000, 'available', 'Phòng studio đón nắng tự nhiên, view nhìn ra đường Trần Phú thoáng đãng, trang bị sẵn máy giặt riêng và rèm cửa chống nắng.', 'assets/images/rooms/photo-1560448204-e02f11c3d0e2.jpg', 2),
(28, 'Phòng 704', 7, 22.50, 2950000, 'occupied', 'Phòng mới sơn sửa sạch sẽ, trang bị khóa cửa vân tay bảo mật, wifi cáp quang riêng từng phòng, giờ giấc tự do không chung chủ.', 'assets/images/rooms/photo-1598928506311-c55ded91a20c.jpg', 2),
(29, 'Phòng 801', 8, 26.00, 3000000, 'occupied', 'Phòng đôi cao cấp diện tích lớn, bàn học/làm việc đôi, ban công phơi đồ riêng biệt, thiết bị vệ sinh Inax hiện đại.', 'assets/images/rooms/placeholder.jpg', 3),
(30, 'Phòng 802', 8, 23.00, 3200000, 'available', 'Căn hộ studio tầng cao thoáng mát, gió tự nhiên, nội thất gỗ ấm cúng, tủ lạnh mini và bếp từ an toàn tiết kiệm điện.', 'assets/images/rooms/photo-1505691938895-1758d7feb511.jpg', 2),
(31, 'Phòng 803', 8, 26.50, 2800000, 'available', 'Phòng khép kín đầy đủ tiện nghi: Điều hòa Daikin, bình nóng lạnh, giường nệm cao cấp, tủ quần áo 3 cánh, ban công thoáng mát.', 'assets/images/rooms/placeholder.jpg', 3),
(32, 'Phòng 804', 8, 23.50, 3000000, 'occupied', 'Căn hộ mini gác lửng đúc cao 2m, không gian rộng rãi tách biệt nơi ngủ và tiếp khách, kệ bếp nấu ăn riêng tiện lợi.', 'assets/images/rooms/photo-1493809842364-78817add7ffb.jpg', 2),
(33, 'Phòng 901', 9, 27.00, 3050000, 'available', 'Phòng studio đón nắng tự nhiên, view nhìn ra đường Trần Phú thoáng đãng, trang bị sẵn máy giặt riêng và rèm cửa chống nắng.', 'assets/images/rooms/photo-1522708323590-d24dbb6b0267.jpg', 3),
(34, 'Phòng 902', 9, 24.00, 3250000, 'available', 'Phòng mới sơn sửa sạch sẽ, trang bị khóa cửa vân tay bảo mật, wifi cáp quang riêng từng phòng, giờ giấc tự do không chung chủ.', 'assets/images/rooms/photo-1502672260266-1c1ef2d93688.jpg', 2),
(35, 'Phòng 903', 9, 27.50, 2850000, 'available', 'Phòng đôi cao cấp diện tích lớn, bàn học/làm việc đôi, ban công phơi đồ riêng biệt, thiết bị vệ sinh Inax hiện đại.', 'assets/images/rooms/photo-1560448204-e02f11c3d0e2.jpg', 3),
(36, 'Phòng 904', 9, 24.50, 3050000, 'available', 'Căn hộ studio tầng cao thoáng mát, gió tự nhiên, nội thất gỗ ấm cúng, tủ lạnh mini và bếp từ an toàn tiết kiệm điện.', 'assets/images/rooms/photo-1598928506311-c55ded91a20c.jpg', 2),
(37, 'Phòng 1001', 10, 28.00, 3100000, 'occupied', 'Phòng khép kín đầy đủ tiện nghi: Điều hòa Daikin, bình nóng lạnh, giường nệm cao cấp, tủ quần áo 3 cánh, ban công thoáng mát.', 'assets/images/rooms/placeholder.jpg', 3),
(38, 'Phòng 1002', 10, 25.00, 3300000, 'available', 'Căn hộ mini gác lửng đúc cao 2m, không gian rộng rãi tách biệt nơi ngủ và tiếp khách, kệ bếp nấu ăn riêng tiện lợi.', 'assets/images/rooms/photo-1505691938895-1758d7feb511.jpg', 2),
(39, 'Phòng 1003', 10, 22.00, 2900000, 'available', 'Phòng studio đón nắng tự nhiên, view nhìn ra đường Trần Phú thoáng đãng, trang bị sẵn máy giặt riêng và rèm cửa chống nắng.', 'assets/images/rooms/placeholder.jpg', 2),
(40, 'Phòng 1004', 10, 25.50, 3100000, 'occupied', 'Phòng mới sơn sửa sạch sẽ, trang bị khóa cửa vân tay bảo mật, wifi cáp quang riêng từng phòng, giờ giấc tự do không chung chủ.', 'assets/images/rooms/photo-1493809842364-78817add7ffb.jpg', 2)
ON DUPLICATE KEY UPDATE `room_name` = VALUES(`room_name`), `floor` = VALUES(`floor`), `area` = VALUES(`area`), `price` = VALUES(`price`), `status` = VALUES(`status`), `description` = VALUES(`description`), `image` = VALUES(`image`), `max_tenants` = VALUES(`max_tenants`);

-- 3. Thông tin người thuê (16 khách thuê chân thực)
INSERT INTO `tenants` (`id`, `user_id`, `full_name`, `phone`, `email`, `cccd`, `gender`, `date_of_birth`, `address`) VALUES
(1, 2, 'Nguyễn Văn An', '0912345678', 'an.nguyen@gmail.com', '001201004567', 'male', '2001-05-15', 'Phủ Lý, Hà Nam'),
(2, 3, 'Trần Thị Mai', '0987654321', 'maitt@gmail.com', '001202023456', 'female', '2002-08-20', 'Ý Yên, Nam Định'),
(3, 4, 'Lê Hoàng Long', '0934567890', 'longlh@gmail.com', '001203034567', 'male', '1999-11-10', 'Lê Chân, Hải Phòng'),
(4, 5, 'Phạm Thị Thu Trang', '0978123456', 'trangptt@gmail.com', '001204045678', 'female', '2003-03-25', 'Đông Hưng, Thái Bình'),
(5, 6, 'Vũ Minh Đức', '0965234567', 'ducvm@gmail.com', '001205056789', 'male', '2000-09-18', 'Kim Sơn, Ninh Bình'),
(6, NULL, 'Đặng Thùy Linh', '0943890123', 'linhdt@gmail.com', '001206067890', 'female', '2002-12-05', 'Thuận Thành, Bắc Ninh'),
(7, NULL, 'Hoàng Quốc Việt', '0915678901', 'viethq@gmail.com', '001207078901', 'male', '2001-07-22', 'Sầm Sơn, Thanh Hóa'),
(8, NULL, 'Bùi Thanh Hương', '0982345678', 'huongbt@gmail.com', '001208089012', 'female', '2003-01-30', 'Cẩm Phả, Quảng Ninh'),
(9, NULL, 'Ngô Quang Huy', '0971234567', 'huyngq@gmail.com', '001209090123', 'male', '1998-04-14', 'Vinh, Nghệ An'),
(10, NULL, 'Đỗ Ngọc Ánh', '0936789012', 'anhdn@gmail.com', '001200001234', 'female', '2002-06-11', 'Văn Giang, Hưng Yên'),
(11, NULL, 'Trịnh Đình Trọng', '0968456789', 'trongtd@gmail.com', '001201012345', 'male', '2000-10-08', 'Vĩnh Yên, Vĩnh Phúc'),
(12, NULL, 'Lương Mỹ Duyên', '0947123789', 'duyenlm@gmail.com', '001202023457', 'female', '2003-08-19', 'Việt Trì, Phú Thọ'),
(13, NULL, 'Nguyễn Tiến Đạt', '0918234567', 'datnt@gmail.com', '001203034568', 'male', '2001-02-03', 'Đống Đa, Hà Nội'),
(14, NULL, 'Phan Hồng Nhung', '0989012345', 'nhungph@gmail.com', '001204045679', 'female', '2002-11-28', 'Chí Linh, Hải Dương'),
(15, NULL, 'Đào Văn Quân', '0923456789', 'quandv@gmail.com', '001205056790', 'male', '2001-09-12', 'Đại Từ, Thái Nguyên'),
(16, NULL, 'Lâm Thảo Vy', '0948765432', 'vylt@gmail.com', '001206067891', 'female', '2003-04-18', 'Lương Sơn, Hòa Bình')
ON DUPLICATE KEY UPDATE `full_name` = VALUES(`full_name`);

-- 4. Hợp đồng thuê phòng (14 hợp đồng cho 14 phòng occupied)
INSERT INTO `contracts` (`id`, `tenant_id`, `room_id`, `start_date`, `end_date`, `deposit`, `rent_price`, `status`, `note`) VALUES
(1, 1, 1, '2024-01-01', '2024-12-31', 2650000, 2650000, 'active', 'Hợp đồng 1 năm, đóng tiền từ ngày 1-5 hàng tháng.'),
(2, 2, 4, '2024-01-01', '2024-12-31', 2650000, 2650000, 'active', 'Hợp đồng 1 năm, đóng tiền từ ngày 1-5 hàng tháng.'),
(3, 3, 5, '2024-01-01', '2024-12-31', 2700000, 2700000, 'active', 'Hợp đồng 1 năm, đóng tiền từ ngày 1-5 hàng tháng.'),
(4, 4, 8, '2024-01-01', '2024-12-31', 2700000, 2700000, 'active', 'Hợp đồng 1 năm, đóng tiền từ ngày 1-5 hàng tháng.'),
(5, 5, 13, '2024-01-01', '2024-12-31', 2800000, 2800000, 'active', 'Hợp đồng 1 năm, đóng tiền từ ngày 1-5 hàng tháng.'),
(6, 6, 16, '2024-01-01', '2024-12-31', 2800000, 2800000, 'active', 'Hợp đồng 1 năm, đóng tiền từ ngày 1-5 hàng tháng.'),
(7, 7, 17, '2024-01-01', '2024-12-31', 2850000, 2850000, 'active', 'Hợp đồng 1 năm, đóng tiền từ ngày 1-5 hàng tháng.'),
(8, 8, 20, '2024-01-01', '2024-12-31', 2850000, 2850000, 'active', 'Hợp đồng 1 năm, đóng tiền từ ngày 1-5 hàng tháng.'),
(9, 9, 25, '2024-01-01', '2024-12-31', 2950000, 2950000, 'active', 'Hợp đồng 1 năm, đóng tiền từ ngày 1-5 hàng tháng.'),
(10, 10, 28, '2024-01-01', '2024-12-31', 2950000, 2950000, 'active', 'Hợp đồng 1 năm, đóng tiền từ ngày 1-5 hàng tháng.'),
(11, 11, 29, '2024-01-01', '2024-12-31', 3000000, 3000000, 'active', 'Hợp đồng 1 năm, đóng tiền từ ngày 1-5 hàng tháng.'),
(12, 12, 32, '2024-01-01', '2024-12-31', 3000000, 3000000, 'active', 'Hợp đồng 1 năm, đóng tiền từ ngày 1-5 hàng tháng.'),
(13, 13, 37, '2024-01-01', '2024-12-31', 3100000, 3100000, 'active', 'Hợp đồng 1 năm, đóng tiền từ ngày 1-5 hàng tháng.'),
(14, 14, 40, '2024-01-01', '2024-12-31', 3100000, 3100000, 'active', 'Hợp đồng 1 năm, đóng tiền từ ngày 1-5 hàng tháng.')
ON DUPLICATE KEY UPDATE `rent_price` = VALUES(`rent_price`);

-- 5. Bảng giá dịch vụ
INSERT INTO `services` (`id`, `service_name`, `unit`, `unit_price`, `is_metered`, `is_active`) VALUES
(1, 'Điện sinh hoạt', 'kWh', 3500, 1, 1),
(2, 'Nước máy sinh hoạt', 'm3', 15000, 1, 1),
(3, 'Internet / Wifi cáp quang', 'phòng/tháng', 80000, 0, 1),
(4, 'Chỗ gửi xe máy thứ 2', 'xe/tháng', 100000, 0, 1),
(5, 'Vệ sinh hành lang & rác', 'phòng/tháng', 30000, 0, 1),
(6, 'Dịch vụ giặt sấy trọn gói', 'người/tháng', 150000, 0, 1),
(7, 'Dọn dẹp phòng định kỳ', 'lần (theo tuần)', 120000, 0, 1),
(8, 'Nước uống Lavie đóng bình', 'bình 20L', 50000, 0, 1)
ON DUPLICATE KEY UPDATE `unit_price` = VALUES(`unit_price`);

-- 6. Dịch vụ người thuê đăng ký theo từng hợp đồng
INSERT IGNORE INTO `contract_services` (`contract_id`, `service_id`, `status`) VALUES
(1, 3, 'active'), (1, 5, 'active'), (1, 6, 'active'), (1, 8, 'active'),
(2, 3, 'active'), (2, 4, 'active'), (2, 5, 'active'),
(3, 3, 'active'), (3, 5, 'active'), (3, 7, 'active'),
(4, 3, 'active'), (4, 5, 'active'), (4, 6, 'active'), (4, 8, 'active'),
(5, 3, 'active'), (5, 4, 'active'), (5, 5, 'active'), (5, 6, 'active'),
(6, 3, 'active'), (6, 5, 'active'),
(7, 3, 'active'), (7, 4, 'active'), (7, 5, 'active'), (7, 8, 'active'),
(8, 3, 'active'), (8, 5, 'active'), (8, 6, 'active'),
(9, 3, 'active'), (9, 5, 'active'), (9, 7, 'active'),
(10, 3, 'active'), (10, 4, 'active'), (10, 5, 'active'),
(11, 3, 'active'), (11, 5, 'active'), (11, 6, 'active'), (11, 8, 'active'),
(12, 3, 'active'), (12, 5, 'active'),
(13, 3, 'active'), (13, 4, 'active'), (13, 5, 'active'), (13, 6, 'active'),
(14, 3, 'active'), (14, 5, 'active'), (14, 8, 'active');

-- 7. Hóa đơn mẫu cho các hợp đồng
INSERT INTO `invoices` (`id`, `contract_id`, `billing_month`, `room_price`, `old_electric`, `new_electric`, `electric_price`, `old_water`, `new_water`, `water_price`, `service_total`, `total_amount`, `payment_status`, `payment_date`, `note`) VALUES
(1, 1, '2024-10', 2650000, 140, 215, 3500, 32, 38, 15000, 310000, 3312500, 'paid', '2024-10-04', 'Hóa đơn tiền phòng & dịch vụ tháng 10'),
(2, 2, '2024-10', 2650000, 110, 195, 3500, 25, 31, 15000, 210000, 3247500, 'paid', '2024-10-03', 'Hóa đơn tiền phòng & dịch vụ tháng 10'),
(3, 3, '2024-10', 2700000, 180, 260, 3500, 40, 47, 15000, 230000, 3315000, 'unpaid', NULL, 'Hóa đơn tiền phòng & dịch vụ tháng 10'),
(4, 4, '2024-10', 2700000, 155, 240, 3500, 36, 42, 15000, 310000, 3397500, 'paid', '2024-10-05', 'Hóa đơn tiền phòng & dịch vụ tháng 10'),
(5, 5, '2024-10', 2800000, 190, 290, 3500, 42, 50, 15000, 360000, 3630000, 'paid', '2024-10-04', 'Hóa đơn tiền phòng & dịch vụ tháng 10'),
(6, 6, '2024-10', 2800000, 130, 205, 3500, 28, 34, 15000, 110000, 3262500, 'unpaid', NULL, 'Hóa đơn tiền phòng & dịch vụ tháng 10'),
(7, 7, '2024-10', 2850000, 165, 255, 3500, 35, 43, 15000, 260000, 3545000, 'paid', '2024-10-05', 'Hóa đơn tiền phòng & dịch vụ tháng 10'),
(8, 8, '2024-10', 2850000, 145, 230, 3500, 30, 37, 15000, 260000, 3512500, 'paid', '2024-10-02', 'Hóa đơn tiền phòng & dịch vụ tháng 10'),
(9, 9, '2024-10', 2950000, 175, 265, 3500, 38, 46, 15000, 230000, 3615000, 'unpaid', NULL, 'Hóa đơn tiền phòng & dịch vụ tháng 10'),
(10, 10, '2024-10', 2950000, 160, 245, 3500, 34, 41, 15000, 210000, 3562500, 'paid', '2024-10-04', 'Hóa đơn tiền phòng & dịch vụ tháng 10'),
(11, 11, '2024-10', 3000000, 200, 305, 3500, 44, 52, 15000, 310000, 3797500, 'paid', '2024-10-03', 'Hóa đơn tiền phòng & dịch vụ tháng 10'),
(12, 12, '2024-10', 3000000, 150, 225, 3500, 30, 36, 15000, 110000, 3462500, 'unpaid', NULL, 'Hóa đơn tiền phòng & dịch vụ tháng 10'),
(13, 13, '2024-10', 3100000, 210, 320, 3500, 48, 57, 15000, 360000, 3965000, 'paid', '2024-10-05', 'Hóa đơn tiền phòng & dịch vụ tháng 10'),
(14, 14, '2024-10', 3100000, 170, 255, 3500, 36, 43, 15000, 160000, 3672500, 'paid', '2024-10-04', 'Hóa đơn tiền phòng & dịch vụ tháng 10')
ON DUPLICATE KEY UPDATE `total_amount` = VALUES(`total_amount`);
