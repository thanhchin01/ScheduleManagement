# 🏟️ Tài Liệu Luồng Nghiệp Vụ - Hệ Thống SportBook

Tài liệu này mô tả 3 luồng hoạt động chính của dự án sau khi đã được dọn dẹp sạch sẽ. Đây là hướng dẫn để xây dựng lại Controller và Service.

---

## 1. 🤝 Luồng Đối Tác (Partner Flow) - Đăng ký & Vận hành

Đối tác là người cung cấp sân bãi (Bóng đá, Cầu lông, Bi-da...).

### Bước 1: Đăng ký (Onboarding)

- **Người dùng** gửi yêu cầu đăng ký đối tác (Gửi `PartnerRegisterRequest`).
- **Hệ thống** tạo bản ghi trong bảng `partner_profiles` với trạng thái `PENDING`.
- **Thông tin**: Tên doanh nghiệp, mã số thuế, địa chỉ cơ sở chính (tạo bản ghi đầu tiên trong `locations`).

### Bước 2: Thiết lập hệ thống (Setup)

- Sau khi được Admin duyệt, Đối tác vào trang quản lý:
    - **Quản lý Cơ sở (Locations)**: Thêm/Sửa/Xóa các chi nhánh sân.
    - **Quản lý Dịch vụ (Services)**: Tạo các sân cụ thể (Sân 5, Sân 7, Bàn Bi-da loại A...).
    - **Thiết lập Giá (Pricing)**: Cấu hình giá theo khung giờ (Vàng/Bạc) hoặc ngày lễ.

### Bước 3: Quản lý vận hành

- Theo dõi danh sách `bookings` đổ về.
- Xác nhận hoặc từ chối lịch đặt (nếu có sự cố sân).

---

## 2. ⚽ Luồng Khách Hàng (Client Flow) - Tìm kiếm & Đặt lịch

Khách hàng là người tìm sân và thực hiện thanh toán.

### Bước 1: Tìm kiếm & Lọc

- Khách hàng xem danh sách sân theo: Loại môn thể thao, Khu vực (Thành phố/Quận), Giá cả.
- Hệ thống gọi `AvailabilityService` để kiểm tra lịch trống theo ngày/giờ khách chọn.

### Bước 2: Đặt lịch (Booking Process)

- Khách hàng chọn khung giờ -> Nhấn đặt sân.
- **Backend**:
    1. Tính toán giá (`PricingService`).
    2. Kiểm tra lại lần cuối xem sân có bị ai đặt trước đó 1 giây không (Race condition check).
    3. Tạo bản ghi `bookings` với trạng thái `PENDING`.
- **Thanh toán**: Chuyển hướng sang cổng thanh toán (nếu có).

### Bước 3: Hoàn tất

- Thanh toán thành công -> Cập nhật `payment_status = FULLY_PAID` và `status = CONFIRMED`.
- Gửi thông báo (Notification) cho cả Khách hàng và Đối tác.

---

## 3. 🛡️ Luồng Quản Trị (Admin Flow) - Kiểm soát & Điều phối

Admin là người vận hành sàn giao dịch.

### Bước 1: Phê duyệt (Moderation)

- Kiểm duyệt hồ sơ đối tác mới.
- Khóa tài khoản đối tác/người dùng nếu vi phạm chính sách.

### Bước 2: Tài chính (Financials)

- Theo dõi doanh thu tổng.
- Xử lý các yêu cầu rút tiền (Payouts) từ ví của đối tác.

### Bước 3: Cộng đồng (Community)

- Kiểm duyệt các bài đăng tìm đối thủ (`match_posts`).
- Xử lý khiếu nại (`disputes`) giữa khách và chủ sân.

---

## 🛠️ Kiến Trúc Mã Nguồn Đề Xuất

Để dự án sạch và dễ bảo trì, hãy tuân thủ cấu trúc:

1. **Controller**: Chỉ nhận Request và trả về Response.
2. **Request Class**: Validate dữ liệu đầu vào (Ví dụ: `PartnerRegisterRequest`).
3. **Service Layer**: Nơi chứa logic tính toán (Ví dụ: `BookingService`, `PricingService`).
4. **DTO (Data Transfer Object)**: Dùng để chuyển dữ liệu an toàn giữa các lớp.

---
