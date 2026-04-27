# Tài liệu Chi tiết Cấu trúc Database (Local Booking Platform - v2.0)

> Cập nhật lần cuối: 2026-04-27

---

## Nhóm 1: Người dùng & Phân quyền

### `users` — Khách hàng
| Field | Ý nghĩa |
|---|---|
| `full_name` | Họ tên đầy đủ |
| `email` | Email đăng nhập (duy nhất) |
| `phone` | Số điện thoại (dùng cho OTP) |
| `avatar_url` | Đường dẫn ảnh đại diện |
| `address` | Địa chỉ chi tiết (số nhà, đường) |
| `ward/district/city` | Phường/Quận/Thành phố |
| `latitude/longitude` | Tọa độ GPS để gợi ý sân gần nhất |
| `loyalty_points` | Điểm tích lũy khi đặt sân |
| `is_active` | Tài khoản đang hoạt động/bị khóa |

### `admins` — Quản trị viên
| Field | Ý nghĩa |
|---|---|
| `role` | SUPER_ADMIN / MODERATOR / SUPPORT |
| `last_login` | Thời điểm đăng nhập cuối |

### `partner_profiles` — Hồ sơ đối tác (chủ sân)
| Field | Ý nghĩa |
|---|---|
| `user_id` | Liên kết 1-1 với bảng users |
| `commission_rate` | % hoa hồng sàn thu trên mỗi đơn |
| `balance` | Số dư ví tiền của đối tác |
| `status` | PENDING / ACTIVE / REJECTED / SUSPENDED |

---

## Nhóm 2: Cơ sở & Dịch vụ

### `locations` — Chi nhánh kinh doanh
| Field | Ý nghĩa |
|---|---|
| `latitude/longitude` | Tọa độ GPS để hiển thị bản đồ |
| `ward/district/city` | Phân cấp hành chính để lọc nhanh |

### `services` — Dịch vụ cụ thể (Sân 1, Studio A...)
| Field | Ý nghĩa |
|---|---|
| `category` | BADMINTON / SOCCER / STUDIO / BOARDGAME |
| `base_price_per_hour` | Giá thuê gốc mỗi giờ |
| `image_urls` | Danh sách ảnh (JSON array) |

### `amenities` + `location_amenities` — Tiện ích
Quan hệ Many-to-Many giữa `locations` và `amenities` (Wifi, bãi xe...).

### `products` — Đồ ăn/Nước uống tại sân *(Mới)*
| Field | Ý nghĩa |
|---|---|
| `location_id` | Sản phẩm của chi nhánh nào |
| `category` | DRINK / FOOD / SNACK / EQUIPMENT |
| `price` | Giá bán |
| `is_available` | Còn hàng / Hết hàng |

---

## Nhóm 3: Lịch & Giá

### `time_slots` — Khung giờ lặp lại hàng tuần
| Field | Ý nghĩa |
|---|---|
| `day_of_week` | 0 (Chủ nhật) → 6 (Thứ 7) |
| `price_modifier` | Hệ số giá: x1.5 = giờ vàng, x0.8 = giờ vắng |

### `slot_overrides` — Ghi đè cho ngày đặc biệt
| Field | Ý nghĩa |
|---|---|
| `override_date` | Ngày cụ thể áp dụng (ví dụ: 30/4, Tết) |
| `is_closed` | TRUE = Đóng sân ngày đó |

---

## Nhóm 4: Đặt chỗ & Thanh toán

### `bookings` — Đơn đặt chỗ
| Field | Ý nghĩa |
|---|---|
| `booking_code` | Mã QR check-in (ví dụ: BKG-ABCD123) |
| `base_price` | Giá gốc tại thời điểm đặt (snapshot) |
| `discount_amount` | Số tiền được giảm |
| `final_price` | Số tiền khách thực trả |
| `status` | PENDING / CONFIRMED / COMPLETED / CANCELLED |
| `payment_status` | UNPAID / DEPOSIT_PAID / FULLY_PAID / REFUNDED |

### `booking_details` — Sản phẩm đặt kèm *(Mới)*
| Field | Ý nghĩa |
|---|---|
| `booking_id` | Thuộc đơn đặt nào |
| `product_id` | Sản phẩm đặt kèm |
| `quantity` | Số lượng |
| `price` | Giá tại thời điểm đặt (snapshot) |

### `payments` — Giao dịch thanh toán
| Field | Ý nghĩa |
|---|---|
| `transaction_id` | Mã từ cổng thanh toán (MoMo/VNPAY) |
| `payment_type` | DEPOSIT (cọc) / FULL_PAYMENT / REFUND |

### `promotions` + `user_promotions` — Khuyến mãi
`partner_id = null` → mã của sàn. Có ID → mã riêng của đối tác.

---

## Nhóm 5: Ghép đội & Cộng đồng *(Mới)*

### `match_posts` — Bài đăng tìm người chơi
| Field | Ý nghĩa |
|---|---|
| `service_id` | Sân dự kiến chơi |
| `booking_id` | Gắn với booking nếu đã đặt trước |
| `skill_level` | ANY / BEGINNER / INTERMEDIATE / ADVANCED |
| `max_players` | Tổng số người cần |
| `current_players` | Số người đã tham gia |
| `status` | OPEN / FULL / CANCELLED / EXPIRED |

### `match_participants` — Danh sách tham gia bài đăng
| Field | Ý nghĩa |
|---|---|
| `match_post_id` | Bài đăng muốn tham gia |
| `status` | PENDING (chờ duyệt) / JOINED / REJECTED |

---

## Nhóm 6: Chat *(Mới)*

### `chat_rooms` — Phòng chat
| Field | Ý nghĩa |
|---|---|
| `type` | INDIVIDUAL (chat 1-1) / MATCH (chat nhóm theo trận) |
| `match_post_id` | Gắn với bài đăng (nếu là phòng MATCH) |

### `chat_room_members` — Thành viên phòng chat
| Field | Ý nghĩa |
|---|---|
| `last_read_at` | Thời điểm đọc tin nhắn cuối (để tính unread count) |

### `messages` — Tin nhắn
| Field | Ý nghĩa |
|---|---|
| `type` | TEXT / IMAGE / SYSTEM (thông báo tự động) |
| `attachments` | Ảnh đính kèm (JSON array URL) |

---

## Nhóm 7: Hỗ trợ & Tài chính

### `disputes` — Tranh chấp/Khiếu nại
`category`: QUALITY / CANCELLATION / OVERCHARGE / NO_SHOW / OTHER

### `partner_payouts` — Chi trả cho đối tác
| Field | Ý nghĩa |
|---|---|
| `amount` | Tổng doanh thu trong kỳ |
| `commission_deducted` | Hoa hồng sàn giữ lại |
| `net_amount` | Số tiền thực chuyển cho đối tác |

### `notifications` — Thông báo
`type`: BOOKING / PAYMENT / PROMOTION / SYSTEM / DISPUTE
