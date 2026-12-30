<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Máy chủ riêng cho WHMCS"></p>

# Showcase: HiTechCloud Máy chủ riêng cho WHMCS

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Máy chủ riêng của HiTechCloud thành sản phẩm WHMCS: đặt đơn, gia hạn, khách tự quản lý.

Tải về: [PowerPoint](hitechcloud-whmcs-dedicated-vi.pptx) · [PDF](hitechcloud-whmcs-dedicated-vi.pdf)

## Bán máy chủ vật lý như mọi gói dịch vụ khác

| Trước đây | Với dự án này |
| --- | --- |
| Đơn máy chủ vật lý phải gõ lại bằng tay ở cổng nhà cung cấp | CreateAccount tự đặt đơn và trả bằng số dư của bạn |
| Thanh toán lỗi dễ thành đặt trùng đơn | Chạy lại chỉ trả đúng hoá đơn đó, không đặt đơn thứ hai |
| Muốn tắt bật nguồn phải gửi ticket và chờ kỹ thuật | Nguồn, cài lại, cứu hộ và cổng PDU nằm ở trang dịch vụ |

## Module WHMCS làm được gì

<img src="images/features-vi.png" alt="Đặt đơn khi khách trả tiền; Nguồn và cổng PDU; Cài lại và cứu hộ; Gia hạn và nâng cấp; Tạm ngưng kèm tắt máy; Tab quản trị">

## Từ hoá đơn đã trả đến máy chủ vật lý

<img src="images/flow-vi.png" alt="Khách trả tiền → Module đặt đơn → Trả hoá đơn → Bàn giao máy chủ">

## Gói zip có gì và cần gì

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud_dedicated.php | Các hàm WHMCS: tạo, tạm ngưng, gia hạn, huỷ, đổi gói, trang khách và trang quản trị |
| lib/DedicatedGroup.php | Thao tác, từ khoá nhận sản phẩm và phần tổng quan của nhóm này |
| templates/clientarea.tpl | Trang dịch vụ khách nhìn thấy |
| hitechcloud-whmcs-core | Addon bắt buộc: thông tin đăng nhập, HTTP client dùng SDK PHP, nhập sản phẩm, đồng bộ hằng ngày |

## Cài lên WHMCS

1. Cài và cấu hình hitechcloud-whmcs-core
2. Giải nén module vào thư mục gốc WHMCS
3. Nhập sản phẩm của nhóm này ở Addons, HiTechCloud Reseller
4. Kiểm giá và mô tả rồi bỏ ẩn sản phẩm

```bash
unzip hitechcloud-whmcs-dedicated-<version>.zip \
  -d /path/to/whmcs

# Addons > HiTechCloud Reseller > Import
#   module: hitechcloud_dedicated
# optional: System Settings > Servers
#   type: hitechcloud_dedicated
#   hostname: ote.hitechcloud.vn (test)
#   password: your API token
```

## Cần kiểm tra trước khi bán

- **Bắt buộc có addon lõi.** Module không chạy nếu thiếu hitechcloud-whmcs-core: WHMCS 8.x, PHP 8.1 đến 8.4
- **Terminate là yêu cầu huỷ.** Yêu cầu huỷ cuối kỳ hoặc ngay; module báo là đã gửi yêu cầu, không báo là đã xoá xong
- **Thử trên OTE trước.** Test tự động dùng WHMCS thay thế và API giả lập. OTE mô phỏng thao tác ghi, không cấp phát, không tính tiền
- **Tắt máy là tuỳ chọn.** Nếu On suspend = local thì máy vẫn chạy và tính tiền; chọn poweroff để tắt máy

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-whmcs-dedicated-vi.pdf)
