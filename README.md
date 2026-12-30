# ⚡ TimeSaver

> افزونه صرفه‌جویی در زمان برای وردپرس — پاک‌سازی سریع با یک کلیک + پاک‌سازی خودکار هفتگی
> A WordPress productivity plugin: one-click cleanup & weekly auto-maintenance, with a Persian (RTL) admin UI.

[![Version](https://img.shields.io/badge/version-1.0.0-blue)](../../releases)
[![WordPress](https://img.shields.io/badge/WordPress-5.8%2B-21759B)](https://wordpress.org)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4)](https://www.php.net)
[![License](https://img.shields.io/badge/License-GPL--2.0-green)](LICENSE)

**📥 دانلود سریع:** [`timesaver.zip` از صفحه Releases](https://github.com/Sina-77/timesaver/releases/latest)

## ✨ ویژگی‌ها (Features)

| ویژگی | توضیح |
| --- | --- |
| 🎛 ویجت پیشخوان | ۶ عملیات یک‌کلیکی به همراه آمار لحظه‌ای اسپم / زباله‌دون / پیش‌نویس |
| 🗑 حذف اسپم و زباله‌دون | پاک‌سازی کامل دیدگاه‌ها + متادیتای یتیم |
| 💬 بستن دیدگاه‌های قدیمی | نوشته‌های قدیمی‌تر از N روز، دستی یا خودکار بسته می‌شوند |
| 📄 حذف پیش‌نویس‌ها | Revisions قدیمی‌تر از N روز |
| 🧹 ترنزینت‌ها | حذف ترنزینت‌های منقضی‌شده (مطابق منطق هسته وردپرس) |
| 🚀 بهینه‌سازی DB | اجرای OPTIMIZE TABLE روی جدول‌های پایگاه‌داده |
| ⏰ پاک‌سازی خودکار هفتگی | زمان‌بندی WP-Cron با کنترل کامل از صفحه تنظیمات |
| 🇮🇷 فارسی | رابط RTL، پیام‌های فارسی، اعداد فارسی |

## 📦 نصب (Installation)

**روش ۱ — پیشخوان وردپرس**
1. فایل `timesaver.zip` را از [صفحه Releases](https://github.com/Sina-77/timesaver/releases/latest) دانلود کنید.
2. پیشخوان → افزونه‌ها → افزودن → **بارگذاری افزونه** → انتخاب zip → نصب.
3. افزونه را **فعال** کنید.
4. ویجت «TimeSaver» را در پیشخوان ببینید.

**روش ۲ — WP-CLI**
```bash
wp plugin install timesaver.zip --activate
```

**روش ۳ — Git**
```bash
cd wp-content/plugins/
git clone https://github.com/Sina-77/timesaver.git
```

## ⚙️ تنظیمات (Settings)

مسیر: **تنظیمات → TimeSaver** (Settings → TimeSaver)

- فعال/غیرفعال‌کردن هر مورد از پاک‌سازی خودکار هفتگی
- تعیین آستانه «N روز» برای بستن دیدگاه‌ها و حذف پیش‌نویس‌ها

## 🗂 ساختار پروژه (Project structure)

```
timesaver/
├── timesaver.php                        # فایل اصلی افزونه
├── uninstall.php                        # پاک‌سازی هنگام حذف افزونه
├── includes/
│   ├── class-timesaver-actions.php      # عملیات پاک‌سازی + کرون هفتگی
│   ├── class-timesaver-widget.php       # ویجت پیشخوان
│   └── class-timesaver-admin.php        # صفحه تنظیمات
├── assets/
│   ├── css/admin.css
│   └── js/admin.js
├── docs/
│   └── video-script-fa.md               # اسکریپت ویدیوی ۶۰ ثانیه‌ای معرفی
├── readme.txt                           # متادیتای استاندارد وردپرس
├── LICENSE
└── README.md
```

## 🎬 بازاریابی (Marketing)

اسکریپت آماده‌ی ویدیوی ۶۰ ثانیه‌ای معرفی افزونه (استوری‌بورد + متن narration): [`docs/video-script-fa.md`](docs/video-script-fa.md)

## 🛡 نکات امنیتی (Security)

- همه عملیات محدود به مدیران سایت (`manage_options`)
- Nonce + `check_admin_referer` برای هر عملیات
- Escape و Sanitize در تمام ورودی‌ها و خروجی‌ها

## 📄 مجوز (License)

GPL-2.0-or-later — مطابق استاندارد افزونه‌های وردپرس.
