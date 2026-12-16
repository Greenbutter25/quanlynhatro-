# HỆ THỐNG QUẢN LÝ PHÒNG TRỌ (SMART RENTAL MANAGEMENT)
> **Môn học:** Lập trình Web (LTW)  
> **Sinh viên thực hiện:** B23DCAT013  
> **Môi trường chạy:** XAMPP (Apache + MySQL + PHP 8+)  
> **Kiến trúc:** Pure PHP MVC + AJAX (Fetch API) + Bootstrap 5  

---

## 1. Giới thiệu Dự án

Ứng dụng web Quản lý phòng trọ được xây dựng nhằm đáp ứng nhu cầu quản trị phòng trọ, căn hộ dịch vụ dành cho cả **Chủ trọ (Admin)**, **Người thuê trọ (Tenant)** và **Khách vãng lai tìm thuê phòng (Public Landing Page)**. Hệ thống tuân thủ chặt chẽ các nguyên tắc thiết kế hiện đại (Card-based, 3 tông màu chủ đạo hài hòa, phản hồi thời gian thực qua AJAX không cần tải lại trang).

### Các công nghệ cốt lõi:
- **Frontend:** HTML5, CSS3, Google Fonts `Be Vietnam Pro` (tối ưu hóa 100% tiếng Việt có dấu), Bootstrap 5.3, Bootstrap Icons, Vanilla JavaScript Fetch API (AJAX).
- **Backend:** PHP 8+ thuần (không dùng framework ngoài), mô hình MVC (Model - View - Controller), Front Controller `index.php`.
- **Database:** MySQL (InnoDB, UTF-8 mb4 unicode) gồm các bảng chuẩn hóa 3NF.
- **Bảo mật:** Kết nối PDO Prepared Statements (chống 100% SQL Injection), mã hóa mật khẩu bcrypt một chiều (`password_hash`, `password_verify`), phân quyền Session Guard nghiêm ngặt theo từng vai trò.

---

## 2. Phân quyền & Chức năng

### 2.1. Trang Chủ Công Khai (Public Landing Page)
- **Xem phòng đang còn trống:** Khách tìm trọ có thể xem danh sách các phòng còn trống (`available`) kèm hình ảnh thực tế chất lượng cao, diện tích, giá thuê, tầng và tiện nghi bàn giao.
- **Bộ lọc phòng thông minh:** Lọc theo khoảng giá (Dưới 2.5tr, 2.5tr - 3tr, Trên 3tr), theo tầng (Tầng 1, 2, 3), tìm kiếm theo từ khóa tức thì không tải lại trang.
- **Tiêu chuẩn tiện ích:** Giới thiệu hệ thống khóa cửa vân tay, camera an ninh 24/7, giờ giấc tự do không chung chủ.
- **Biểu phí dịch vụ minh bạch:** Niêm yết công khai đơn giá điện, nước, internet, giặt sấy, gửi xe.
- **Đặt lịch xem phòng:** Modal xem chi tiết và form gửi yêu cầu đặt hẹn đến xem phòng trực tiếp hoặc kết nối nhanh qua Zalo / Hotline chủ trọ.

### 2.2. Chủ trọ (Admin)
1. **Bảng điều khiển (Dashboard):**
   - 4 Thẻ KPI: Tổng số phòng, Phòng đang cho thuê, Phòng còn trống, Tổng số khách thuê.
   - Thẻ tài chính: Doanh thu tháng, Số tiền đã thu về, Số tiền còn nợ.
   - Bảng xem nhanh tình trạng phòng và danh sách hóa đơn mới nhất.
2. **Quản lý phòng trọ sinh động có ảnh:**
   - Xem danh sách phòng kèm thumbnail ảnh thực tế, tầng, diện tích, giá thuê, người đang ở, trạng thái.
   - Thêm phòng mới, sửa thông tin, xóa phòng (tương tác hoàn toàn qua AJAX Modal).
   - Tùy chọn URL ảnh phòng và hỗ trợ các nút mẫu ảnh nhanh (Ảnh Studio, Gác lửng, Ban công).
   - Tìm kiếm theo tên phòng và lọc theo trạng thái (Trống / Đang thuê / Bảo trì).
3. **Quản lý khách thuê:**
   - Quản lý hồ sơ khách: Họ tên, SĐT, CCCD/CMND, Giới tính, Quê quán.
   - Tùy chọn cấp tài khoản đăng nhập portal cho khách thuê ngay khi tạo hồ sơ.
   - Tìm kiếm tức thì theo họ tên, SĐT, CCCD.
4. **Quản lý hợp đồng:**
   - Tạo hợp đồng thuê: Chọn khách thuê chưa có phòng + Chọn phòng đang trống.
   - Tự động chuyển trạng thái phòng sang "Đang thuê" (`occupied`).
   - Kết thúc hợp đồng (Trả phòng): Tự động chuyển trạng thái phòng về "Trống" (`available`).
5. **Quản lý hóa đơn hàng tháng:**
   - Lập hóa đơn theo tháng (YYYY-MM).
   - Tự động lấy số điện/nước cũ của tháng trước làm mốc.
   - Tự động tính toán tổng tiền realtime qua JavaScript khi nhập chỉ số mới:
     $$\text{Tổng tiền} = \text{Tiền phòng} + (\text{Số điện mới} - \text{Số điện cũ}) \times \text{Đơn giá điện} + (\text{Số nước mới} - \text{Số nước cũ}) \times \text{Đơn giá nước} + \text{Dịch vụ cố định}$$
   - Đánh dấu đã thanh toán / chưa thanh toán chỉ với 1 click AJAX.
   - Xem chi tiết từng khoản mục trong hóa đơn và xóa hóa đơn.
6. **Cài đặt dịch vụ:**
   - Cấu hình đơn giá Điện (kWh), Nước (m³), Wifi, Rác, Gửi xe, Giặt sấy, Dọn dẹp phòng định kỳ, Nước bình.

### 2.3. Người thuê trọ (Tenant)
1. **Phòng của tôi:** Xem thông tin phòng đang thuê kèm ảnh chụp phòng sinh động, diện tích, giá phòng, tiền cọc, hotline liên hệ chủ trọ.
2. **Đăng ký dịch vụ theo tháng:** Khách thuê tự do đăng ký thêm hoặc hủy các dịch vụ tiện ích (Wifi tốc độ cao, giặt sấy đồ trọn gói, gửi thêm xe máy, dọn phòng định kỳ, nước uống đóng bình) chỉ với 1 click AJAX, tự động cập nhật tổng chi phí hàng tháng mà không cần tải lại trang.
3. **Hợp đồng thuê:** Xem toàn văn hợp đồng điện tử, điều khoản thuê nhà và hỗ trợ in ấn.
4. **Lịch sử hóa đơn:** Theo dõi chi tiết hóa đơn từng tháng, tiền điện, tiền nước, trạng thái thanh toán và thông tin số tài khoản ngân hàng chuyển khoản.
5. **Bảo mật:** Đổi mật khẩu tài khoản cá nhân.

---

## 3. Cấu trúc Thư mục

```
quanlynhatro/
├── index.php                         # Front controller & Router chính
├── .htaccess                         # Bảo mật & cấu hình UTF-8
├── README.md                         # Tài liệu hướng dẫn & Changelog các phiên
│
├── config/
│   ├── database.php                  # Kết nối PDO Singleton Pattern
│   └── constants.php                 # Hằng số hệ thống, DB credentials
│
├── models/                           # Tầng xử lý CSDL (PDO Prepared)
│   ├── User.php                      # Đăng nhập & quản lý User
│   ├── Room.php                      # Truy vấn & cập nhật phòng kèm ảnh
│   ├── Tenant.php                    # Quản lý hồ sơ khách
│   ├── Contract.php                  # Logic hợp đồng & tự động đổi trạng thái phòng
│   ├── ContractService.php           # Quản lý đăng ký dịch vụ của khách thuê
│   ├── Invoice.php                   # Tính toán & thanh toán hóa đơn
│   └── Service.php                   # Đơn giá điện, nước, dịch vụ
│
├── controllers/                      # Điều hướng nghiệp vụ
│   ├── HomeController.php            # Xử lý Landing Page xem phòng trống
│   ├── AuthController.php
│   ├── DashboardController.php
│   ├── RoomController.php
│   ├── TenantController.php
│   ├── ContractController.php
│   ├── InvoiceController.php
│   └── ServiceController.php
│
├── views/                            # Giao diện người dùng
│   ├── home/index.php                # Landing Page công khai xem phòng trống
│   ├── auth/login.php                # Trang đăng nhập
│   ├── admin/                        # Giao diện Chủ trọ
│   │   ├── dashboard.php
│   │   ├── rooms.php                 # Quản lý phòng có ảnh sinh động
│   │   ├── tenants.php
│   │   ├── contracts.php
│   │   ├── invoices.php
│   │   └── services.php
│   └── tenant/                       # Giao diện Khách thuê
│       ├── dashboard.php             # Phòng của tôi kèm ảnh thực tế
│       ├── services.php              # Đăng ký dịch vụ wifi, giặt là theo tháng
│       ├── contract.php
│       ├── invoices.php
│       └── change_password.php
│
├── ajax/                             # API Endpoints xử lý async (Fetch API)
│   ├── auth_handler.php
│   ├── room_handler.php
│   ├── tenant_handler.php
│   ├── contract_handler.php
│   ├── contract_service_handler.php  # Xử lý đăng ký / hủy dịch vụ AJAX
│   ├── invoice_handler.php
│   └── service_handler.php
│
├── includes/                         # Layouts & Helpers
│   ├── header.php                    # CDN Bootstrap 5, font Plus Jakarta Sans
│   ├── footer.php                    # Toast container, bundle scripts
│   ├── sidebar_admin.php             # Sidebar chủ trọ
│   ├── sidebar_tenant.php            # Sidebar người thuê (thêm link Đăng ký dịch vụ)
│   ├── auth_check.php                # Middleware kiểm tra Session & Phân quyền
│   └── functions.php                 # Helpers: jsonResponse(), formatVND(), sanitize()
│
├── assets/
│   ├── css/style.css                 # Typography hiện đại, Card phòng sinh động
│   └── js/                           # Script AJAX xử lý DOM không reload trang
│       ├── main.php                  # Trả JavaScript: Toast, formatVND, debounce
│       ├── auth.php                  # Trả JavaScript: AJAX Login
│       ├── rooms.php                 # Trả JavaScript: AJAX CRUD & Filter Phòng
│       ├── tenants.php               # Trả JavaScript: AJAX CRUD Khách thuê
│       ├── contracts.php             # Trả JavaScript: AJAX Hợp đồng & Trả phòng
│       ├── invoices.php              # Trả JavaScript: Tính tiền & Thanh toán
│       └── services.php              # Trả JavaScript: Cập nhật giá dịch vụ
│
└── database/
    └── schema.sql                    # Kịch bản khởi tạo DB và dữ liệu mẫu có ảnh
```

---

## 4. Hướng dẫn Cài đặt & Chạy trên XAMPP

### Bước 1: Khởi động XAMPP
- Mở **XAMPP Control Panel**.
- Bấm **Start** cả hai module **Apache** và **MySQL** (màu xanh lá).

### Bước 2: Import Cơ sở Dữ liệu
1. Mở trình duyệt web, truy cập: `http://localhost/phpmyadmin`
2. Chọn tab **Nhập (Import)** (hoặc chọn tab SQL).
3. Bấm **Choose File** và chọn file:
   `database/schema.sql` nằm trong thư mục dự án.
4. Bấm **Thực hiện (Go)**. Cơ sở dữ liệu `quanlynhatro` cùng toàn bộ bảng và dữ liệu mẫu sẽ được nạp tự động.

### Bước 3: Truy cập Ứng dụng
- Mở trình duyệt và truy cập:
  👉 **`http://localhost/quanlynhatro`** (mặc định mở Landing Page công khai xem phòng trống).
- Đăng nhập hệ thống: `http://localhost/quanlynhatro/index.php?page=login`

### Tài khoản Mẫu để Đăng nhập Thử nghiệm:
| Vai trò | Tên đăng nhập | Mật khẩu | Chức năng chính |
| :--- | :--- | :--- | :--- |
| **Chủ trọ (Admin)** | `admin` | `admin123` | Quản lý toàn quyền hệ thống, phòng kèm ảnh, hợp đồng, hóa đơn, doanh thu |
| **Khách thuê (Tenant)** | `tenant1` | `123456` | Xem phòng 101 có ảnh, đăng ký dịch vụ wifi/giặt là, xem hợp đồng, xem hóa đơn tháng, đổi mật khẩu |

---

## 5. Nhật Ký Cập Nhật Theo Phiên (Session Changelog)

### [Phiên 1 - 2026-10-28] - Khởi tạo Hệ thống Toàn diện
- **Kiến trúc & Cấu hình:**
  - Thiết lập kiến trúc Pure PHP 8+ MVC không phụ thuộc framework bên ngoài.
  - Thiết kế Singleton PDO Database Connection với chế độ báo lỗi ngoại lệ và UTF-8 mb4.
  - Thiết lập Windows NTFS Directory Junction giữa thư mục phát triển OneDrive và thư mục web root của XAMPP (`C:\xampp\htdocs\quanlynhatro`).
- **Cơ sở Dữ liệu (MySQL):**
  - Tạo cấu trúc 6 bảng chuẩn hóa 3NF: `users`, `rooms`, `tenants`, `contracts`, `invoices`, `services`.
  - Thiết lập khóa ngoại quan hệ (`ON DELETE CASCADE` / `ON DELETE RESTRICT`) và cột ảo tính số điện/nước tiêu thụ (`STORED GENERATED ALWAYS`).
  - Khởi tạo dữ liệu mẫu sẵn sàng: 2 tài khoản mã hóa bcrypt, 5 phòng trọ, 3 khách thuê, 2 hợp đồng đang hoạt động, 5 dịch vụ chuẩn, 2 hóa đơn tháng.
- **Backend & Bảo mật:**
  - Viết đầy đủ 6 Models với các câu truy vấn an toàn Prepared Statements.
  - Viết 7 Controllers phục vụ điều hướng theo vai trò người dùng.
  - Viết 6 AJAX Handlers trả dữ liệu JSON chuẩn mực (`success`, `message`, `data`).
  - Middleware xác thực đăng nhập và bảo vệ vai trò (`requireRole('admin')`, `requireRole('tenant')`).
- **Frontend & Giao diện:**
  - Thiết kế hệ thống nhận diện màu sắc chuẩn 3 tone: Primary Blue (`#2563EB`), Neutral Slate (`#F8FAFC`), Accent Green (`#10B981`).
  - Xây dựng 2 giao diện Sidebar chuyên biệt cho Admin và Khách thuê.
  - Xây dựng 10 View templates hoàn chỉnh cho Admin (Dashboard, Phòng, Khách thuê, Hợp đồng, Hóa đơn, Dịch vụ) và Khách thuê (Phòng của tôi, Hợp đồng, Lịch sử hóa đơn, Đổi mật khẩu).
  - Tích hợp Fetch API và Bootstrap Toast thông báo trạng thái tức thì không cần tải lại trang.
  - Viết công thức JavaScript tự động tính tiền phòng + điện + nước + dịch vụ theo thời gian thực khi nhập số công tơ.

### [Phiên 2 - 2026-10-28] - Nâng cấp Giao diện Chuyên nghiệp, Landing Page Xem Phòng Trống & Đăng ký Dịch vụ
- **Thiết kế & Typography:**
  - Tích hợp Google Font `Plus Jakarta Sans` mang lại nét chữ sắc sảo, hiện đại chuẩn SaaS cao cấp.
  - Nâng cấp bảng màu sắc, bo góc viền chuẩn mực (`border-radius`, `box-shadow` nhẹ nhàng), hiệu ứng hover thẻ mượt mà.
- **Hình ảnh Phòng Trọ Sinh động:**
  - Bổ sung trường `image` vào bảng `rooms` và cập nhật hình ảnh nội thất căn hộ/phòng trọ sắc nét từ Unsplash.
  - Hiển thị thumbnail ảnh trong bảng quản lý phòng Admin và bổ sung công cụ nhập URL ảnh kèm 3 preset mẫu ảnh nhanh (Studio, Gác lửng, Ban công).
  - Hiển thị ảnh phòng chất lượng cao trong cổng khách thuê "Phòng của tôi".
- **Trang Chủ Công Khai (Public Landing Page):**
  - Xây dựng trang chủ công khai tại `index.php?page=home` (mặc định khi chưa đăng nhập).
  - Hiển thị danh sách phòng trống thực tế (`status = 'available'`) kèm ảnh, giá thuê, diện tích, tầng và tiện nghi bàn giao.
  - Tích hợp thanh lọc phòng thời gian thực qua JS theo khoảng giá (dưới 2.5tr, 2.5-3tr, trên 3tr), theo tầng và từ khóa tìm kiếm.
  - Bổ sung Modal xem chi tiết và form gửi yêu cầu đặt hẹn xem phòng trực tiếp.
  - Giới thiệu các tiện ích: Khóa cửa vân tay, camera 24/7, giờ giấc tự do, công tơ riêng, bảng giá dịch vụ niêm yết.
- **Tính năng Đăng Ký Dịch Vụ Cho Khách Thuê (Tenant Service Subscriptions):**
  - Tạo bảng `contract_services` lưu trữ các dịch vụ khách thuê tự chọn đăng ký theo tháng.
  - Bổ sung model `ContractService.php` và endpoint AJAX `ajax/contract_service_handler.php`.
  - Xây dựng giao diện `views/tenant/services.php`: Khách thuê có thể bấm Đăng ký / Hủy đăng ký các dịch vụ (Wifi riêng, giặt sấy đồ, gửi xe thứ 2, dọn phòng định kỳ, nước uống đóng bình).
  - Tự động cộng tổng tiền dịch vụ và hiển thị ngay lập tức qua AJAX không cần tải lại trang.
- **Kiểm thử Hoàn tất:**
  - Xác nhận 100% file PHP đạt chuẩn cú pháp (0 lỗi cú pháp).
  - Kiểm thử thành công các luồng AJAX Đăng nhập, Lọc phòng Landing Page, Đăng ký dịch vụ và Hủy dịch vụ.

### [Phiên 3 - 2026-10-28] - Nhúng Bản Đồ PTIT Số 10 Trần Phú & Sửa Lỗi Hiển Thị Font Tiếng Việt
- **Sửa Lỗi Hiển Thị Font Chữ Tiếng Việt (Typography Fix):**
  - Khắc phục triệt để hiện tượng chữ tiếng Việt có dấu bị gãy nét, lệch font hoặc rơi về font hệ thống mặc định (Arial/Times New Roman) do bộ font cũ thiếu glyphs tiếng Việt.
  - Chuyển đổi toàn bộ hệ thống sang bộ font tiêu chuẩn quốc tế **`Be Vietnam Pro`** (thiết kế chuyên biệt cho tiếng Việt với đầy đủ 89 ký tự có dấu, dấu hỏi ngã sắc huyền nặng đồng đều và cân đối).
  - Tích hợp thẻ `preconnect` tới máy chủ Google Fonts trong `includes/header.php`, `views/home/index.php` và `views/auth/login.php` giúp tăng tốc độ tải trang, chống giật font (FOUT/FOIT).
  - Bổ sung các thuộc tính `-webkit-font-smoothing: antialiased`, `-moz-osx-font-smoothing: grayscale` và `text-rendering: optimizeLegibility` cho văn bản hiển thị sắc nét trên cả màn hình Windows và Retina.
- **Nhúng Bản Đồ Google Maps Iframe PTIT Số 10 Trần Phú:**
  - Cập nhật địa chỉ chính xác của khu trọ: **Số 10 Trần Phú, Phường Mộ Lao, Quận Hà Đông, TP. Hà Nội** (sát cổng Học viện Công nghệ Bưu chính Viễn thông - PTIT).
  - Nhúng trực tiếp bản đồ Google Maps tương tác (`iframe`) vào Landing Page tại mục `#contact`, cho phép người xem phóng to, thu nhỏ, chuyển đổi chế độ xem vệ tinh và xem đường đi trực quan.
  - Bổ sung nút bấm **"Mở chỉ đường Google Maps"** dẫn thẳng tới tọa độ PTIT trên ứng dụng Google Maps.
  - Liệt kê các lợi thế kết nối giao thông đắc địa dành cho sinh viên và người đi làm:
    - Đi bộ 2 phút tới giảng đường PTIT, Đại học Kiến Trúc, Học viện An Ninh.
    - Cách Ga Tàu điện trên cao Cát Linh - Hà Đông (Ga Phùng Khoang & Ga Văn Quán) 300m.
    - Trạm xe buýt Trần Phú (01, 02, 19, 21A, 22, 27, 39, 68...) ngay trước cổng.
    - Cách siêu thị Co.opmart Hà Đông, Big C Hồ Gươm Plaza 200m.
  - Đồng bộ địa chỉ cơ sở vào Hợp đồng thuê điện tử và bảng liên hệ của Khách thuê trọ.

### [Phiên 4 - 2026-10-28] - Thu Nhỏ Bản Đồ Google Maps & Mở Rộng Quy Mô 10 Tầng (40 Phòng)
- **Thu Nhỏ Khung Bản Đồ Google Maps Iframe:**
  - Thiết kế lại mục Liên hệ & Bản đồ theo bố cục thẻ ngang nhỏ gọn, cân đối và thẩm mỹ.
  - Thu nhỏ chiều cao của `iframe` từ 480px xuống còn 200px, đặt gọn gàng ở cột bên phải thẻ liên hệ (không chiếm diện tích quá lớn làm người xem bị ngợp).
  - Giữ nguyên tính năng tương tác trực tiếp, nút phóng to bản đồ lớn và chỉ đường trên Google Maps.
- **Mở Rộng Quy Mô Toàn Bộ Tòa Nhà Thành 10 Tầng (Mỗi Tầng 4 Phòng):**
  - Khởi tạo đầy đủ danh sách **40 phòng trọ** được đánh số chuẩn xác theo từng tầng:
    - **Tầng 1:** Phòng 101, 102, 103, 104
    - **Tầng 2:** Phòng 201, 202, 203, 204
    - **Tầng 3:** Phòng 301, 302, 303, 304
    - **Tầng 4:** Phòng 401, 402, 403, 404
    - **Tầng 5:** Phòng 501, 502, 503, 504
    - **Tầng 6:** Phòng 601, 602, 603, 604
    - **Tầng 7:** Phòng 701, 702, 703, 704
    - **Tầng 8:** Phòng 801, 802, 803, 804
    - **Tầng 9:** Phòng 901, 902, 903, 904
    - **Tầng 10:** Phòng 1001, 1002, 1003, 1004
  - Phân bổ trạng thái phòng chân thực: 24 phòng còn trống (`available`), 14 phòng đang cho thuê (`occupied`), 2 phòng đang bảo dưỡng (`maintenance`).
  - Gán đầy đủ ảnh nội thất thực tế chất lượng cao, diện tích (22m² - 32m²), đơn giá hợp lý theo từng tầng và mô tả tiện nghi khép kín.
  - Nâng cấp bộ lọc tầng (`filterFloor`) hỗ trợ chọn từ Tầng 1 đến Tầng 10 trên cả Public Landing Page và Bảng điều khiển Quản lý phòng của Chủ trọ (Admin) qua AJAX.
  - Cập nhật kịch bản nạp CSDL đầy đủ 40 phòng vào file `database/schema.sql` và đồng bộ vào MySQL.

### [Phiên 5 - 2026-10-29] - Xem Chi Tiết Dịch Vụ Khách Thuê, Đồng Bộ Màu Xanh & Mở Rộng Dữ Liệu
- **Hiển Thị Dịch Vụ Khách Thuê Cho Admin (Admin Service Visibility):**
  - **Quản lý hợp đồng (`views/admin/contracts.php`):** Thêm nút "Dịch vụ" kèm Modal xem chi tiết danh sách tất cả các dịch vụ (Wifi, giặt sấy, gửi xe, dọn phòng, nước bình...) mà khách của từng hợp đồng đã đăng ký cùng tổng tiền hàng tháng.
  - **Lập hóa đơn thông minh (`views/admin/invoices.php`):** Khi chọn phòng/hợp đồng, hệ thống tự động gọi AJAX kéo danh sách dịch vụ riêng của khách đó, tự tính và điền chính xác số tiền dịch vụ (`service_total`), đồng thời hiển thị danh sách các thẻ badge dịch vụ trực quan bên dưới để Admin kiểm tra.
  - **Xem chi tiết hóa đơn:** Tách riêng và liệt kê chi tiết từng khoản dịch vụ gia tăng khách đang dùng thay vì gom 1 dòng chung.
- **Đồng Bộ Màu Xanh Khối "Tư Vấn Trực Tiếp 24/7" (`views/home/index.php`):**
  - Chuyển đổi màu nền khối Liên hệ & Bản đồ từ nền tối (`#0F172A`) sang **gradient xanh thương hiệu (`#1E3A8A → #2563EB → #3B82F6`)** đồng nhất với thanh Header và Hero.
  - Tinh chỉnh các thẻ tiện ích và nút bấm với màu sắc nổi bật, dễ nhìn, chuẩn phong cách thiết kế hiện đại.
- **Tích Hợp Đặt Lịch Xem Phòng Chuyển Thẳng Zalo / Hotline:**
  - Nâng cấp Modal Đặt hẹn xem phòng trên Landing Page: khách nhập thông tin (Tên, SĐT Zalo, Ngày hẹn, Ghi chú) → tự động tạo tin nhắn đặt lịch chỉn chu, sao chép vào bộ nhớ tạm và mở thẳng trang Zalo chat của chủ trọ (`zalo.me/0901234567`).
  - Tích hợp thêm nút gọi trực tiếp Hotline `0901 234 567`, không phát sinh bảng rườm rà trong cơ sở dữ liệu.
- **Mở Rộng Dữ Liệu Khách Thuê & Hợp Đồng Đầy Đủ (Rich Sample Data):**
  - Khởi tạo đầy đủ **16 hồ sơ khách thuê** (14 khách cho 14 phòng đang thuê + 2 khách tiềm năng chưa có phòng) với thông tin phong phú (SĐT, CCCD 12 số, Email, ngày sinh, quê quán đa dạng).
  - Cung cấp sẵn 5 tài khoản đăng nhập cho khách thuê (`tenant1` đến `tenant5`, mật khẩu `123456`).
  - Gán đầy đủ **14 hợp đồng** đang hoạt động và **46 bản ghi dịch vụ đăng ký** (`contract_services`) với các gói dịch vụ đa dạng cho từng phòng.
  - Nạp sẵn 14 hóa đơn tháng cho các hợp đồng (gồm cả trạng thái đã thanh toán và chưa thanh toán).
- **Khung Xem Trước Ảnh Phòng Trực Quan:**
  - Bổ sung khung Live Image Preview ngay trong modal Thêm/Sửa phòng khi nhập URL hoặc bấm các nút ảnh mẫu nhanh.
  - Bổ sung cơ chế `onerror` fallback; ở phiên này ảnh dự phòng vẫn dùng Unsplash nên chưa xử lý được URL hỏng hoặc mất kết nối với dịch vụ ảnh.

### [Phiên 6 - 2026-11-05] - Lưu Ảnh Minh Họa Phòng Trong Dự Án
- Tải 6 ảnh mẫu còn hoạt động về `assets/images/rooms/` dưới dạng JPEG và thêm `placeholder.jpg` nội bộ. Đây là ảnh minh họa, **không phải ảnh chụp thực tế của từng phòng**; nhiều phòng sử dụng chung ảnh.
- Hai URL Unsplash trả 404 được thay bằng ảnh dự phòng; 40 đường dẫn ảnh phòng trong CSDL đang chạy được chuyển sang file nội bộ theo giao dịch, giữ nguyên các bảng dữ liệu khác. Bản sao các đường dẫn cũ được lưu bên ngoài dự án tại `C:\Users\Admin\.claude\room-image-before-20261105.json`.
- `database/schema.sql` dùng đường dẫn ảnh nội bộ cho những lần import mới; các giao diện trang chủ, Admin và khách thuê dùng dự phòng nội bộ khi ảnh thiếu. Ô URL trong modal Admin chấp nhận cả đường dẫn nội bộ lẫn URL bên ngoài; ảnh bên ngoài do người dùng thêm về sau vẫn có thể không ổn định.
- Kiểm tra bằng `C:\xampp\php\php.exe tests\room_images.php`: 40 ảnh phòng trỏ đến JPEG nội bộ và HTML trang chủ không gọi ảnh Unsplash; 7 file JPEG được Apache phục vụ với HTTP 200.

### [Phiên 7 - 2026-11-16] - Đổi File Script Trình Duyệt Sang Đuôi PHP
- Chuyển 7 file trong `assets/js/` từ `.js` thành `.php`; mỗi file đặt `Content-Type: application/javascript; charset=UTF-8` và trả về nguyên nội dung JavaScript cũ. Các thẻ `<script>` trong trang đăng nhập, footer và controller đã trỏ sang URL mới.
- JavaScript vẫn chạy ở trình duyệt, còn PHP phục vụ nội dung script. CSS, AJAX handler và cơ sở dữ liệu không thay đổi. Thư mục `assets/js/` tiếp tục mang tên cũ để giữ các URL tương đối và phân nhóm chức năng.
- Sao lưu 7 file `.js` trước khi bỏ khỏi dự án tại `C:\Users\Admin\.claude\quanlynhatro-js-backup-20261116\`. Kiểm tra các URL `.php` trả đúng JavaScript và được tải từ các trang sử dụng.

### [Phiên 8 - 2026-11-16] - Tối Giản Theo Phương Án A (Giữ Hai Vai Trò)
- Sao lưu **trước chỉnh sửa**: mã nguồn `C:\Users\Admin\.claude\20261116-qlnt-a\source-before.tar`, CSDL `C:\Users\Admin\.claude\20261116-qlnt-a\database-before.sql`. Đây là bản cũ, không phải dự án đã cập nhật.
- Menu Admin bỏ trang Tổng quan, chuyển mặc định sau đăng nhập sang Quản lý phòng. Menu khách rút còn Phòng của tôi, Đăng ký dịch vụ, Hóa đơn; thông tin hợp đồng tóm tắt và form đổi mật khẩu nằm trên Phòng của tôi. URL hợp đồng đầy đủ vẫn có thể mở từ trang này để xem/in; các đường dẫn cũ chưa bị xóa.
- Sửa tìm kiếm phòng, khách, hợp đồng và hóa đơn với PDO prepared statement không lặp tên placeholder trong một truy vấn. Test `tests/admin_search.php` kiểm tra cả bốn luồng.
- Chỉ tạo hồ sơ ở trang Khách. Khi lập hợp đồng, Admin phải xác nhận hai bên đã ký, có thể cấp tên đăng nhập/mật khẩu mới trong cùng giao dịch; khách đã có tài khoản thì không cấp trùng. **Không tự động cấp tài khoản cho hợp đồng mẫu cũ; việc có checkbox chưa phải chữ ký điện tử.**
- Thêm `invoices.service_details` (JSON nullable) để chốt tên, đơn vị, đơn giá dịch vụ tại lúc lập hóa đơn. `service_total` của hóa đơn mới được máy chủ tính từ dịch vụ đang đăng ký, không tin tổng gửi từ trình duyệt; hóa đơn cũ giữ `NULL` vì không thể xác định lại lịch sử chính xác. Trang chi tiết hóa đơn cũ hiển thị chỉ tổng tiền và ghi rõ không có chi tiết tháng đó. Không thêm bảng CSDL.
- Có thêm các bài kiểm tra tại `tests/`: `admin_search.php`, `invoice_services_snapshot.php`, `invoice_create_snapshot.php`, `contract_account_guard.php`, `contract_create_account.php`, `simple_navigation.php`, `tenant_my_room_sections.php`; các bài kiểm tra tạo dữ liệu thử dùng rollback. Lưu ý các luồng CRUD khác chưa được kiểm chứng toàn diện bằng trình duyệt ở phiên này.

### [Phiên 9 - 2026-12-16] - Chuẩn Hóa AJAX CRUD / Tìm Kiếm & Chế Độ Zero-Config (Clone Chạy Ngay)
- **Gom logic AJAX dùng chung (`assets/js/main.php`):** Bổ sung `callApi(handler, payload, extraFields, options)` và `escapeHtml(value)` dùng chung cho toàn bộ ứng dụng. Rút gọn hàng trăm dòng `FormData` + `fetch().then().catch()` lặp lại trên 6 tệp `assets/js/{rooms,tenants,services,contracts,invoices,auth}.php` và các view `views/tenant/{services,change_password}.php`.
- **Xóa bỏ render trùng lặp (Single Source of Truth):** Các trang quản trị động (`views/admin/rooms.php`, `views/admin/tenants.php`, `views/admin/services.php`) chỉ render danh sách tại một nơi duy nhất thông qua `loadRooms()`, `loadTenants()` và `loadServices()`, đồng thời bỏ `window.location.reload()` trên trang Dịch vụ và bọc `escapeHtml` chống XSS cho dữ liệu hiển thị.
- **Hoàn thiện thanh Tìm kiếm & Lọc trên Hợp đồng / Hóa đơn:** Bổ sung thanh lọc `GET` thuần PHP trực quan trên `views/admin/contracts.php` và `views/admin/invoices.php` khớp với tham số `search`, `status`, `month` đã có sẵn ở Controller và Model.
- **Tích hợp Zero-Config portable & trình khởi chạy 1-click (`CHAY_HE_THONG.bat`) cho máy phòng thi:**
  - Bổ sung `CHAY_HE_THONG.bat`: chỉ cần kích đúp ở bất kỳ thư mục nào (Desktop, Downloads hoặc `htdocs`), script tự tìm XAMPP (`C:\xampp`, `D:\xampp`...), tự bật MySQL & Apache nếu đang tắt, tự liên kết/copy code vào `htdocs\quanlynhatro`, tự dựng CSDL, tự mở trình duyệt (và tự fallback sang PHP Built-in Server `localhost:8000` nếu Apache máy trường bị kẹt cổng 80).
  - `config/database.php` tự động dò cổng MySQL (`3306`, `3307`, `3308`) và tự động tạo database `quanlynhatro` + nạp toàn bộ bảng và dữ liệu mẫu từ `database/schema.sql` ngay ở lần truy cập đầu tiên (không cần mở phpMyAdmin import thủ công).
  - Đóng gói sẵn Bootstrap 5.3.3 và Bootstrap Icons (kèm woff/woff2) tại `assets/vendor/` để giao diện hiển thị hoàn chỉnh ngay cả khi phòng thi ngắt kết nối Internet.
  - Gỡ `RewriteBase` cứng trong `.htaccess`, chuẩn hóa cú pháp tương thích cả PHP 7.4 lẫn PHP 8+, bổ sung `.gitignore`.
- **Kiểm thử:** 63/63 tệp PHP pass `php -l` và 11/11 bài test tích hợp trong `tests/` (bao gồm `tests/zero_config_bootstrap.php`) đều pass.


