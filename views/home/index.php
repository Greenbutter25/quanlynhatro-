<?php
// views/home/index.php
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth_check.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thuê Phòng Trọ Tiện Nghi, Giá Tốt - <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">
    <link href="assets/vendor/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar Công Khai -->
<nav class="navbar navbar-expand-lg landing-nav py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-primary" href="index.php?page=home">
            <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle" style="width: 40px; height: 40px;">
                <i class="bi bi-houses-fill fs-5"></i>
            </div>
            <span class="fs-5 tracking-tight"><?= APP_NAME ?></span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublic">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarPublic">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-semibold">
                <li class="nav-item"><a class="nav-link px-3 text-dark" href="#hero">Trang chủ</a></li>
                <li class="nav-item"><a class="nav-link px-3 text-dark" href="#rooms">Phòng đang trống <span class="badge bg-success ms-1"><?= $roomCounts['available'] ?></span></a></li>
                <li class="nav-item"><a class="nav-link px-3 text-dark" href="#features">Tiện ích & Dịch vụ</a></li>
                <li class="nav-item"><a class="nav-link px-3 text-dark" href="#contact">Liên hệ</a></li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <?php if (isAuthenticated()): ?>
                    <?php if (currentUserRole() === 'admin'): ?>
                        <a href="index.php?page=rooms" class="btn btn-primary btn-sm">
                            <i class="bi bi-speedometer2 me-1"></i> Trang Quản Trị
                        </a>
                    <?php else: ?>
                        <a href="index.php?page=my_room" class="btn btn-primary btn-sm">
                            <i class="bi bi-person me-1"></i> Phòng Của Tôi
                        </a>
                    <?php endif; ?>
                    <a href="index.php?page=logout" class="btn btn-outline-danger btn-sm" title="Đăng xuất">
                        <i class="bi bi-box-arrow-right"></i>
                    </a>
                <?php else: ?>
                    <a href="index.php?page=login" class="btn btn-outline-primary btn-sm fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Đăng nhập hệ thống
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<header id="hero" class="landing-hero text-center text-lg-start">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 bg-white bg-opacity-10 text-white rounded-pill mb-3 small fw-semibold border border-white border-opacity-25">
                    <span class="badge bg-success rounded-pill">Đang còn <?= $roomCounts['available'] ?> phòng trống</span>
                    <span>Cập nhật thời gian thực</span>
                </div>
                <h1 class="display-4 fw-bold text-white mb-3" style="letter-spacing: -0.03em; line-height: 1.15;">
                    Phòng Trọ Tiện Nghi, Giờ Giấc Tự Do & An Ninh Tuyệt Đối
                </h1>
                <p class="lead text-white-50 mb-4 fs-6 pe-lg-4">
                    Hệ thống căn hộ dịch vụ và phòng trọ cao cấp khép kín. Full nội thất điều hòa, nóng lạnh, máy giặt, khóa cửa vân tay thông minh. Minh bạch điện nước theo công tơ riêng từng phòng.
                </p>
                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
                    <a href="#rooms" class="btn btn-light btn-lg px-4 py-2 fw-bold text-primary shadow">
                        <i class="bi bi-search me-2"></i> Khám phá phòng trống
                    </a>
                    <a href="tel:0901234567" class="btn btn-outline-light btn-lg px-4 py-2 fw-semibold">
                        <i class="bi bi-telephone me-2"></i> Hotline: 0901 234 567
                    </a>
                </div>
            </div>

            <div class="col-lg-5 d-none d-lg-block">
                <div class="position-relative">
                    <img src="assets/images/rooms/placeholder.jpg"
                         alt="Phòng trọ mẫu"
                         class="img-fluid rounded-4 shadow-lg border border-white border-opacity-25"
                         style="height: 380px; width: 100%; object-fit: cover;">
                    <div class="position-absolute bottom-0 start-0 m-3 p-3 bg-dark bg-opacity-75 backdrop-blur rounded-3 text-white small">
                        <div class="fw-bold"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Vị trí đắc địa</div>
                        <div class="text-white-50">Gần các trường Đại học, chợ & trạm xe buýt</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Thanh Lọc Phòng Nhanh (Interactive Filter) -->
<section class="container">
    <div class="landing-filter-bar">
        <div class="row g-3 align-items-center">
            <div class="col-12 col-md-4">
                <label class="form-label small fw-semibold text-muted mb-1"><i class="bi bi-currency-dollar me-1"></i>Khoảng giá thuê</label>
                <select id="filterPrice" class="form-select border-0 bg-light" onchange="filterAvailableRooms()">
                    <option value="all">Tất cả mức giá</option>
                    <option value="under_25">Dưới 2.500.000 đ/tháng</option>
                    <option value="25_30">2.500.000 đ - 3.000.000 đ</option>
                    <option value="over_30">Trên 3.000.000 đ/tháng</option>
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label small fw-semibold text-muted mb-1"><i class="bi bi-building me-1"></i>Chọn vị trí tầng (10 tầng)</label>
                <select id="filterFloor" class="form-select border-0 bg-light" onchange="filterAvailableRooms()">
                    <option value="all">Tất cả các tầng (Tầng 1 - 10)</option>
                    <?php for ($fl = 1; $fl <= 10; $fl++): ?>
                        <option value="<?= $fl ?>">Tầng <?= $fl ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label small fw-semibold text-muted mb-1"><i class="bi bi-search me-1"></i>Tìm theo tên phòng / tiện nghi</label>
                <input type="text" id="filterKeyword" class="form-control border-0 bg-light" placeholder="Vd: 102, gác lửng, ban công..." oninput="filterAvailableRooms()">
            </div>
        </div>
    </div>
</section>

<!-- Danh Sách Phòng Đang Còn Trống -->
<section id="rooms" class="container py-5">
    <div class="text-center mb-5">
        <span class="text-primary fw-bold text-uppercase small letter-spacing-1">Danh sách phòng trống</span>
        <h2 class="fw-bold mt-1">Phòng Đang Sẵn Sàng Đón Khách</h2>
        <p class="text-muted">Các phòng được vệ sinh sạch sẽ, trang bị sẵn thiết bị, dọn vào ở ngay</p>
    </div>

    <div class="row g-4" id="availableRoomsContainer">
        <?php if (empty($availableRooms)): ?>
            <div class="col-12 text-center py-5">
                <div class="display-1 text-muted"><i class="bi bi-emoji-smile"></i></div>
                <h4 class="fw-bold mt-3">Hiện tại tất cả các phòng đều đã kín khách thuê!</h4>
                <p class="text-muted">Vui lòng để lại liên hệ qua hotline <strong>0901 234 567</strong> để được thông báo ngay khi có phòng mới.</p>
            </div>
        <?php else: ?>
            <?php foreach ($availableRooms as $r): ?>
                <?php
                    $roomImg = !empty($r['image']) ? $r['image'] : 'assets/images/rooms/placeholder.jpg';
                ?>
                <div class="col-12 col-md-6 col-lg-4 room-item"
                     data-price="<?= $r['price'] ?>"
                     data-floor="<?= $r['floor'] ?>"
                     data-text="<?= strtolower($r['room_name'] . ' ' . $r['description']) ?>">
                    <div class="room-card">
                        <div class="room-card-img-wrapper">
                            <img src="<?= htmlspecialchars($roomImg) ?>"
                                 alt="<?= htmlspecialchars($r['room_name']) ?>"
                                 class="room-card-img"
                                 loading="lazy"
                                 onerror="this.onerror=null;this.src='assets/images/rooms/placeholder.jpg'">
                            <span class="badge bg-success room-card-badge">
                                <i class="bi bi-check-circle-fill me-1"></i> Còn trống
                            </span>
                            <div class="room-card-price">
                                <?= formatVND($r['price']) ?> <span class="small fw-normal">/tháng</span>
                            </div>
                        </div>

                        <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="fw-bold text-dark mb-0"><?= htmlspecialchars($r['room_name']) ?></h5>
                                    <span class="text-muted small"><i class="bi bi-layer-backward me-1"></i>Tầng <?= $r['floor'] ?></span>
                                </div>

                                <div class="d-flex gap-3 text-muted small mb-3 pb-2 border-bottom">
                                    <span><i class="bi bi-arrows-fullscreen me-1 text-primary"></i><?= $r['area'] ?> m²</span>
                                    <span><i class="bi bi-people me-1 text-primary"></i>Tối đa <?= $r['max_tenants'] ?> người</span>
                                </div>

                                <p class="text-muted small mb-3" style="min-height: 40px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    <?= htmlspecialchars($r['description'] ?? 'Phòng đầy đủ tiện nghi khép kín, an ninh trật tự đảm bảo.') ?>
                                </p>

                                <div class="mb-3">
                                    <span class="room-amenity-tag"><i class="bi bi-snow text-info"></i> Điều hòa</span>
                                    <span class="room-amenity-tag"><i class="bi bi-wifi text-primary"></i> Wifi</span>
                                    <span class="room-amenity-tag"><i class="bi bi-water text-primary"></i> Nóng lạnh</span>
                                    <?php if ($r['floor'] >= 2): ?>
                                        <span class="room-amenity-tag"><i class="bi bi-sun text-warning"></i> Ban công</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <button class="btn btn-primary w-100 py-2 mt-auto"
                                    onclick="openBookingModal('<?= htmlspecialchars($r['room_name']) ?>', '<?= formatVND($r['price']) ?>', '<?= $r['area'] ?> m²', 'Tầng <?= $r['floor'] ?>', '<?= htmlspecialchars($roomImg) ?>')">
                                <i class="bi bi-calendar-check me-1"></i> Xem chi tiết & Đặt phòng
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- Tiện Ích & Bảng Giá Dịch Vụ Minh Bạch -->
<section id="features" class="bg-white py-5 border-top border-bottom">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="text-primary fw-bold text-uppercase small letter-spacing-1">Tiêu chuẩn sống</span>
            <h2 class="fw-bold mt-1">Tiện Nghi Vượt Trội Tại Khu Trọ</h2>
            <p class="text-muted">Được thiết kế tối ưu cho sinh viên và người đi làm cần không gian yên tĩnh, an ninh</p>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="feature-box">
                    <div class="feature-box-icon">
                        <i class="bi bi-fingerprint"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Khóa Cửa Vân Tay</h5>
                    <p class="text-muted small mb-0">Cổng ra vào bảo mật bằng vân tay, giờ giấc hoàn toàn tự do, không chung chủ.</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="feature-box">
                    <div class="feature-box-icon text-danger" style="background: #FEE2E2;">
                        <i class="bi bi-camera-video"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Camera An Ninh 24/7</h5>
                    <p class="text-muted small mb-0">Hệ thống camera giám sát toàn bộ hành lang, nhà để xe đảm bảo an toàn tuyệt đối.</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="feature-box">
                    <div class="feature-box-icon text-success" style="background: #DCFCE7;">
                        <i class="bi bi-lightning-charge"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Công Tơ Điện Riêng</h5>
                    <p class="text-muted small mb-0">Mỗi phòng đều có đồng hồ điện nước riêng biệt, chốt số minh bạch hàng tháng qua ứng dụng.</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="feature-box">
                    <div class="feature-box-icon text-warning" style="background: #FEF3C7;">
                        <i class="bi bi-headset"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Hỗ Trợ Nhanh Chóng</h5>
                    <p class="text-muted small mb-0">Ban quản lý trực tiếp hỗ trợ xử lý sự cố kỹ thuật điện, nước trong vòng 30 phút.</p>
                </div>
            </div>
        </div>

        <!-- Bảng Giá Dịch Vụ Minh Bạch -->
        <div class="card border-0 shadow-sm p-4 bg-light">
            <div class="row align-items-center g-4">
                <div class="col-lg-5">
                    <h4 class="fw-bold mb-2">Biểu Phí Dịch Vụ Minh Bạch</h4>
                    <p class="text-muted small mb-3">Tất cả chi phí dịch vụ đều được niêm yết rõ ràng và cập nhật chi tiết trên hóa đơn điện tử hàng tháng.</p>
                    <div class="d-flex gap-2">
                        <span class="badge bg-primary-subtle text-primary p-2"><i class="bi bi-check2-circle me-1"></i> Không phụ phí ẩn</span>
                        <span class="badge bg-success-subtle text-success p-2"><i class="bi bi-check2-circle me-1"></i> Hóa đơn có mã tra cứu</span>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="row g-2">
                        <?php foreach ($services as $srv): ?>
                            <div class="col-sm-6">
                                <div class="p-3 bg-white rounded border d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-semibold text-dark small"><?= htmlspecialchars($srv['service_name']) ?></div>
                                        <div class="text-muted" style="font-size: 0.75rem;">Đơn vị: <?= htmlspecialchars($srv['unit']) ?></div>
                                    </div>
                                    <div class="fw-bold text-primary"><?= formatVND($srv['unit_price']) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Phần Liên Hệ & Bản Đồ Vị Trí PTIT (Iframe Thu Nhỏ) -->
<section id="contact" class="container py-5">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="background: linear-gradient(135deg, #1E3A8A 0%, #2563EB 50%, #3B82F6 100%); color: #fff;">
        <div class="card-body p-4 p-md-5">
            <div class="row g-4 align-items-center">
                <!-- Cột thông tin liên hệ & Địa chỉ -->
                <div class="col-lg-7">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-white text-primary px-3 py-2 fw-bold shadow-sm">
                            <i class="bi bi-headset me-1"></i> Tư vấn trực tiếp 24/7
                        </span>
                        <span class="badge bg-success text-white px-3 py-2 fw-bold shadow-sm">
                            <i class="bi bi-check-circle-fill me-1"></i> Xem phòng miễn phí
                        </span>
                    </div>
                    <h3 class="fw-bold mb-2 text-white">Bạn Muốn Đến Xem Phòng Trực Tiếp?</h3>
                    <p class="text-white-50 mb-3 small" style="color: rgba(255, 255, 255, 0.85) !important;">
                        Tòa nhà 10 tầng hiện đại (4 phòng/tầng, thang máy tốc độ cao) nằm ngay sát Học viện Công nghệ Bưu chính Viễn thông (PTIT). Thuận tiện đi bộ tới giảng đường và các trường lân cận.
                    </p>

                    <!-- Khối thông tin địa chỉ & hotline -->
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 h-100" style="background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.2); backdrop-filter: blur(4px);">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <i class="bi bi-geo-alt-fill text-warning fs-5"></i>
                                    <span class="text-white-50 small" style="color: rgba(255, 255, 255, 0.8) !important;">Địa chỉ tòa nhà:</span>
                                </div>
                                <div class="fw-bold text-white small">Số 10 Trần Phú, Mộ Lao, Hà Đông</div>
                                <div class="mt-1" style="font-size: 0.75rem; color: rgba(255, 255, 255, 0.85);"><i class="bi bi-mortarboard me-1 text-warning"></i>Sát cổng Học viện PTIT (đi bộ 2 phút)</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 h-100" style="background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.2); backdrop-filter: blur(4px);">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <i class="bi bi-telephone-fill text-warning fs-5"></i>
                                    <span class="text-white-50 small" style="color: rgba(255, 255, 255, 0.8) !important;">Hotline & Zalo:</span>
                                </div>
                                <div class="fw-bold text-white fs-6">0901 234 567</div>
                                <div class="mt-1" style="font-size: 0.75rem; color: rgba(255, 255, 255, 0.85);"><i class="bi bi-clock me-1 text-warning"></i>Tiếp khách xem phòng: 08:00 - 21:00</div>
                            </div>
                        </div>
                    </div>

                    <!-- Tiện ích di chuyển vắn tắt -->
                    <div class="d-flex flex-wrap gap-2 mb-4 small">
                        <span class="badge py-2 px-3 fw-normal" style="background: rgba(255, 255, 255, 0.15); border: 1px solid rgba(255, 255, 255, 0.25); color: #fff;">
                            <i class="bi bi-train-front text-warning me-1"></i> Ga Metro Phùng Khoang 300m
                        </span>
                        <span class="badge py-2 px-3 fw-normal" style="background: rgba(255, 255, 255, 0.15); border: 1px solid rgba(255, 255, 255, 0.25); color: #fff;">
                            <i class="bi bi-bus-front text-warning me-1"></i> Bus Trần Phú 50m
                        </span>
                        <span class="badge py-2 px-3 fw-normal" style="background: rgba(255, 255, 255, 0.15); border: 1px solid rgba(255, 255, 255, 0.25); color: #fff;">
                            <i class="bi bi-cart3 text-warning me-1"></i> Co.opmart & Big C 200m
                        </span>
                    </div>

                    <!-- Nút bấm hành động -->
                    <div class="d-flex flex-wrap gap-2">
                        <a href="tel:0901234567" class="btn btn-light text-primary px-3 py-2 fw-bold btn-sm shadow-sm">
                            <i class="bi bi-telephone-fill me-1"></i> Gọi hotline ngay
                        </a>
                        <a href="https://zalo.me/0901234567" target="_blank" class="btn btn-outline-light px-3 py-2 fw-semibold btn-sm">
                            <i class="bi bi-chat-dots-fill me-1"></i> Nhắn tin Zalo
                        </a>
                        <a href="https://maps.google.com/?q=H%E1%BB%8Dc+vi%E1%BB%87n+C%C3%B4ng+ngh%E1%BB%87+B%C6%B0u+ch%C3%ADnh+Vi%E1%BB%85n+th%C3%B4ng,+S%E1%BB%91+10+Tr%E1%BA%A7n+Ph%C3%BA,+M%E1%BB%99+Lao,+H%C3%A0+%C4%90%C3%B4ng,+H%C3%A0+N%E1%BB%99i" target="_blank" class="btn btn-warning text-dark px-3 py-2 fw-bold btn-sm shadow-sm">
                            <i class="bi bi-cursor-fill me-1"></i> Chỉ đường Google Maps
                        </a>
                    </div>
                </div>

                <!-- Cột Bản đồ Google Maps thu nhỏ (nhỏ gọn, chiều cao 200px) -->
                <div class="col-lg-5">
                    <div class="card border-0 rounded-3 overflow-hidden shadow" style="background: #ffffff;">
                        <div class="card-header bg-white py-2 px-3 d-flex justify-content-between align-items-center border-bottom" style="font-size: 0.8rem;">
                            <span class="fw-bold text-dark"><i class="bi bi-pin-map-fill text-danger me-1"></i>Vị trí PTIT (Số 10 Trần Phú)</span>
                            <span class="badge bg-primary-subtle text-primary">Bản đồ thu nhỏ</span>
                        </div>
                        <div class="card-body p-0" style="height: 200px;">
                            <iframe
                                title="Bản đồ PTIT Số 10 Trần Phú thu nhỏ"
                                src="https://maps.google.com/maps?q=H%E1%BB%8Dc+vi%E1%BB%87n+C%C3%B4ng+ngh%E1%BB%87+B%C6%B0u+ch%C3%ADnh+Vi%E1%BB%85n+th%C3%B4ng,+S%E1%BB%91+10+%C4%90%C6%B0%E1%BB%9Dng+Tr%E1%BA%A7n+Ph%C3%BA,+M%E1%BB%99+Lao,+H%C3%A0+%C4%90%C3%B4ng,+H%C3%A0+N%E1%BB%99i&t=&z=16&ie=UTF8&iwloc=&output=embed"
                                width="100%"
                                height="200"
                                style="border:0; display: block;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                        <div class="card-footer bg-light py-1 px-3 d-flex justify-content-between align-items-center" style="font-size: 0.72rem;">
                            <span class="text-muted"><i class="bi bi-geo-alt me-1"></i>Hà Đông, Hà Nội</span>
                            <a href="https://maps.google.com/?q=H%E1%BB%8Dc+vi%E1%BB%87n+C%C3%B4ng+ngh%E1%BB%87+B%C6%B0u+ch%C3%ADnh+Vi%E1%BB%85n+th%C3%B4ng,+S%E1%BB%91+10+Tr%E1%BA%A7n+Ph%C3%BA,+M%E1%BB%99+Lao,+H%C3%A0+%C4%90%C3%B4ng,+H%C3%A0+N%E1%BB%99i" target="_blank" class="text-primary fw-semibold text-decoration-none">
                                Xem bản đồ lớn <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white-50 py-4 mt-5">
    <div class="container text-center small">
        <p class="mb-1 text-white fw-semibold"><?= APP_NAME ?> &bull; Dự án Môn Lập trình Web (LTW) &bull; Sinh viên B23DCAT013</p>
        <p class="mb-1"><i class="bi bi-geo-alt me-1 text-danger"></i> Địa chỉ: Số 10 Trần Phú, P. Mộ Lao, Q. Hà Đông, Hà Nội (Học viện Công nghệ Bưu chính Viễn thông - PTIT)</p>
        <p class="mb-0 text-white-50">Hệ thống quản lý phòng trọ hiện đại chạy trên môi trường XAMPP PHP & MySQL.</p>
    </div>
</footer>

<!-- Modal Chi Tiết Phòng & Đặt Hẹn Xem Phòng -->
<div class="modal fade" id="bookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalRoomName">Chi Tiết Phòng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <img id="modalRoomImg" src="" alt="Ảnh phòng" class="w-100" style="height: 280px; object-fit: cover;">
                <div class="p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <span class="badge bg-success me-2">Sẵn sàng dọn vào</span>
                            <span id="modalRoomFloor" class="text-muted small"></span>
                        </div>
                        <div class="fs-4 fw-bold text-primary" id="modalRoomPrice"></div>
                    </div>

                    <div class="row g-2 p-3 bg-light rounded mb-4 text-center">
                        <div class="col-4">
                            <span class="text-muted small">Diện tích:</span>
                            <div class="fw-bold" id="modalRoomArea"></div>
                        </div>
                        <div class="col-4">
                            <span class="text-muted small">Khóa cửa:</span>
                            <div class="fw-bold text-success">Vân tay</div>
                        </div>
                        <div class="col-4">
                            <span class="text-muted small">Tiện nghi:</span>
                            <div class="fw-bold text-primary">Full nội thất</div>
                        </div>
                    </div>

                    <div class="p-3 bg-light rounded-3 mb-3 border">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-chat-quote-fill text-primary fs-5"></i>
                            <h6 class="fw-bold mb-0 text-dark">Đặt Lịch Hẹn Đến Xem Phòng Trực Tiếp</h6>
                        </div>
                        <p class="text-muted small mb-0">
                            Điền thông tin dưới đây để tạo tin nhắn đặt lịch gửi thẳng qua <strong>Zalo</strong> hoặc gọi trực tiếp tới chủ trọ (xem phòng hoàn toàn miễn phí, hỗ trợ 08:00 - 21:00 hàng ngày).
                        </p>
                    </div>

                    <form id="bookingForm" onsubmit="handleBookingZalo(event)">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="bookName" class="form-label small fw-semibold">Họ và tên của bạn <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="bookName" placeholder="Vd: Nguyễn Văn A" required>
                            </div>
                            <div class="col-md-6">
                                <label for="bookPhone" class="form-label small fw-semibold">Số điện thoại Zalo của bạn <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" id="bookPhone" placeholder="Vd: 0912 345 678" required>
                            </div>
                            <div class="col-md-6">
                                <label for="bookDate" class="form-label small fw-semibold">Ngày dự kiến đến xem <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="bookDate" value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="bookNote" class="form-label small fw-semibold">Ghi chú (khung giờ mong muốn)</label>
                                <input type="text" class="form-control" id="bookNote" placeholder="Vd: Xem phòng sau 18h tối...">
                            </div>
                        </div>

                        <div class="mt-4 p-3 bg-primary-subtle rounded-3 border border-primary-subtle">
                            <div class="small fw-semibold text-primary mb-1"><i class="bi bi-info-circle me-1"></i>Chủ trọ tiếp nhận đặt lịch:</div>
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                                <div><strong>Ban Quản Lý:</strong> Số 10 Trần Phú, Hà Đông (Sát PTIT)</div>
                                <div><strong>Hotline / Zalo:</strong> <span class="badge bg-primary">0901 234 567</span></div>
                            </div>
                        </div>

                        <div class="mt-4 d-flex flex-wrap justify-content-end gap-2">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                            <a href="tel:0901234567" class="btn btn-outline-primary fw-semibold">
                                <i class="bi bi-telephone me-1"></i> Gọi Hotline
                            </a>
                            <button type="submit" class="btn btn-success fw-bold px-4 shadow-sm">
                                <i class="bi bi-chat-dots-fill me-1"></i> Nhắn tin Zalo đặt hẹn ngay
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="assets/vendor/bootstrap.bundle.min.js"></script>
<script>
let bookingModalInstance = null;
let currentBookingRoom = { name: '', price: '', area: '', floor: '' };

document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('bookingModal');
    if (el) bookingModalInstance = new bootstrap.Modal(el);
});

function openBookingModal(name, price, area, floor, img) {
    currentBookingRoom = { name, price, area, floor };
    document.getElementById('modalRoomName').textContent = name;
    document.getElementById('modalRoomPrice').textContent = price;
    document.getElementById('modalRoomArea').textContent = area;
    document.getElementById('modalRoomFloor').textContent = floor;

    const imgEl = document.getElementById('modalRoomImg');
    imgEl.src = img;
    imgEl.onerror = function() {
        this.onerror = null;
        this.src = 'assets/images/rooms/placeholder.jpg';
    };
    bookingModalInstance.show();
}

function handleBookingZalo(e) {
    e.preventDefault();
    const name = document.getElementById('bookName').value.trim();
    const phone = document.getElementById('bookPhone').value.trim();
    const date = document.getElementById('bookDate').value;
    const note = document.getElementById('bookNote').value.trim();

    const message = `Chào Ban Quản Lý Khu Trọ PTIT!\nTôi là: ${name} (SĐT: ${phone}).\nTôi muốn đặt lịch đến xem trực tiếp: ${currentBookingRoom.name} (${currentBookingRoom.area}, ${currentBookingRoom.floor}, Giá thuê: ${currentBookingRoom.price}/tháng).\nNgày dự kiến xem: ${date}${note ? '\nGhi chú: ' + note : ''}.\nNhờ Ban Quản Lý tư vấn và xác nhận lịch hẹn giúp tôi nhé!`;

    // Sao chép nội dung vào clipboard
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(message);
    }

    alert(`✅ Đã chuẩn bị xong nội dung đặt lịch xem ${currentBookingRoom.name}!\n\nNội dung đã được sao chép vào bộ nhớ tạm. Hệ thống sẽ mở Zalo chủ trọ (0901 234 567) để bạn dán và gửi tin nhắn ngay.`);

    // Mở trang Zalo chủ trọ
    window.open('https://zalo.me/0901234567', '_blank');
    bookingModalInstance.hide();
    document.getElementById('bookingForm').reset();
}

function filterAvailableRooms() {
    const priceFilter = document.getElementById('filterPrice').value;
    const floorFilter = document.getElementById('filterFloor').value;
    const keyword = document.getElementById('filterKeyword').value.toLowerCase().trim();

    const items = document.querySelectorAll('.room-item');
    items.forEach(item => {
        const price = parseFloat(item.getAttribute('data-price') || 0);
        const floor = item.getAttribute('data-floor');
        const text = item.getAttribute('data-text') || '';

        let matchPrice = true;
        if (priceFilter === 'under_25') matchPrice = (price < 2500000);
        else if (priceFilter === '25_30') matchPrice = (price >= 2500000 && price <= 3000000);
        else if (priceFilter === 'over_30') matchPrice = (price > 3000000);

        let matchFloor = true;
        if (floorFilter !== 'all') matchFloor = (floor === floorFilter);

        let matchKeyword = true;
        if (keyword !== '') matchKeyword = text.includes(keyword);

        if (matchPrice && matchFloor && matchKeyword) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
}
</script>
</body>
</html>
