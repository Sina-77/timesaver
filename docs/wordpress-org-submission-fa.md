# 📝 راهنمای ثبت افزونه TimeSaver در WordPress.org

> آخرین بررسی: ۲۰۲۶-۱۲-۳۰ | نسخه افزونه: 1.0.0 | وضعیت: آماده برای ارسال ✅

این راهنما مراحل ثبت افزونه در مخزن رسمی وردپرس ([fa.wordpress.org/plugins](https://fa.wordpress.org/plugins/)) را گام‌به‌گام توضیح می‌دهد. این کار فقط با حساب کاربری خود شما انجام می‌شود؛ اما همه پیش‌نیازها و فایل‌ها آماده شده‌اند.

## ✅ چک‌لیست انطباق با دستورالعمل‌های رسمی

| الزام دستورالعمل ([Detailed Guidelines](https://developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/)) | وضعیت TimeSaver |
| --- | --- |
| مجوز GPL-2.0 یا جدیدتر + متن مجوز | ✅ `GPLv2 or later` در هدر و `LICENSE` |
| کد خوانا و بدون obfuscation | ✅ همه کد باز و مستند |
| بدون Tracking / درخواست به سرور خارجی / CDN | ✅ افزونه هیچ درخواست خارجی ندارد |
| بدون Trialware / قفل قابلیت پشت پرداخت | ✅ همه قابلیت‌ها رایگان |
| بدون لینک Affiliates / تبلیغ / نویز در پیشخوان | ✅ هیچ‌کدام وجود ندارد |
| استفاده از کتابخانه‌های پیش‌فرض وردپرس | ✅ فقط APIهای هسته (WP-Cron, Settings API, admin-post) |
| `readme.txt` استاندارد وردپرس | ✅ فیلد `Tested up to: 7.2` (آخرین نسخه وردپرس، ۸ دسامبر ۲۰۲۶) |
| نام منحصربه‌فرد و بدون نقض Trademark | ✅ نام `timesaver` و `time-saver` آزاد است (استعلام از API رسمی وردپرس) |
| امنیت: Nonce + بررسی سطح دسترسی + Escape/Sanitize | ✅ در تمام عملیات |

**حداقل‌های فنی:** `Requires at least: 5.8` | `Requires PHP: 7.4` (حداقل رسمی وردپرس ۷.x نیز 7.4 است) — هر دو منطبق.

## مرحله ۱ — حساب کاربری وردپرس.org

1. در [login.wordpress.org/register](https://login.wordpress.org/register) ثبت‌نام کنید.
2. ⚠️ نام کاربری را **`sina-77`** انتخاب کنید تا با فیلد `Contributors: sina-77` در `readme.txt` یکسان باشد. اگر نام کاربری دیگری دارید، همان را در `readme.txt` جایگزین کنید و یک خط بالای فایل را ویرایش کنید.

## مرحله ۲ — (توصیه‌شده) اجرای Plugin Check پیش از ارسال

روی یک سایت تستی، افزونه [Plugin Check (PCP)](https://wordpress.org/plugins/plugin-check/) را نصب و روی TimeSaver اجرا کنید. این همان ابزاری است که تیم بررسی وردپرس استفاده می‌کند؛ رفع هشدارها قبل از ارسال، شانس تأیید را بالا می‌برد.

## مرحله ۳ — ارسال برای بررسی

1. با حساب وردپرس.org وارد شوید و فرم رسمی را باز کنید: **[wordpress.org/plugins/developers/add/](https://wordpress.org/plugins/developers/add/)**
2. فایل **`timesaver.zip`** را بارگذاری کنید و فرم را ارسال کنید.
3. بررسی دستی است و معمولاً چند روز تا دو هفته طول می‌کشد (به ترتیب صف بستگی دارد). پاسخ از `plugins@wordpress.org` می‌آید — اگر تغییری خواستند، اعمال کنید و پاسخ دهید.

> 💡 قبل از ارسال، `readme.txt` را در [Readme Validator](https://wordpress.org/plugins/developers/readme-validator/) چک کنید.

## مرحله ۴ — پس از تأیید: آپلود در مخزن SVN

پس از تأیید، ایمیلی دریافت می‌کنید که مخزن Subversion افزونه را اعلام می‌کند:
`https://plugins.svn.wordpress.org/timesaver/`

ساختار مخزن: **`trunk/`** = نسخه جاری | **`tags/1.0.0/`** = نسخه پایدار (باید با `Stable tag` در readme یکی باشد) | **`assets/`** = بنر و آیکون (خارج از trunk)

### لینوکس / مک

```bash
# ۱) دریافت مخزن
svn co https://plugins.svn.wordpress.org/timesaver/ timesaver-svn
cd timesaver-svn

# ۲) کپی فایل‌های افزونه به trunk
cp -r /path/to/timesaver/* trunk/
cd trunk && svn add --force . -q && cd ..

# ۳) بنر و آیکون‌ها به assets  (فایل‌های پوشه wporg-assets)
cp /path/to/wporg-assets/*.png assets/
cd assets && svn add --force . -q && cd ..

# ۴) برچسب نسخه ۱.۰.۰
svn cp trunk tags/1.0.0

# ۵) ارسال نهایی (رمز = رمز حساب وردپرس.org)
svn ci -m "TimeSaver 1.0.0 — initial release" --username sina-77
```

### ویندوز (TortoiseSVN)

1. [TortoiseSVN](https://tortoisesvn.net/) را نصب کنید.
2. روی پوشه‌ای خالی: **SVN Checkout** → آدرس مخزن بالا.
3. فایل‌های افزونه را در `trunk` و PNGها را در `assets` کپی کنید → روی هر دو پوشه: **TortoiseSVN → Add…**
4. راست‌کلیک روی ریشه → **SVN Commit** (پیام: `TimeSaver 1.0.0 — initial release`)؛ رمز همان حساب وردپرس.org است.
5. برای تگ: کپی `trunk` را داخل `tags/1.0.0` بریزید (SVN copy) و Commit کنید.

## مرحله ۵ — انتشار و صفحه افزونه

چند دقیقه بعد از Commit، صفحه عمومی افزونه فعال می‌شود:
**[wordpress.org/plugins/timesaver/](https://wordpress.org/plugins/timesaver/)**

فایل‌های `assets/` به‌صورت خودکار به‌عنوان بنر و آیکون صفحه نمایش داده می‌شوند:
`banner-772x250.png` + `banner-1544x500.png` (رتینا) | `icon-128x128.png` + `icon-256x256.png` (رتینا)

## نکات نگهداری بعدی

- برای نسخه‌های بعدی: هدر افزونه و `Stable tag` را افزایش دهید، کد را در `trunk` به‌روز کنید، و یک `tags/x.y.z` جدید بسازید — هر سه در یک Commit.
- در SVN فقط نسخه‌های منتشرشده را نگه دارید؛ این مخزن «مخزن انتشار» است نه توسعه (توسعه در گیت‌هاب: [github.com/Sina-77/timesaver](https://github.com/Sina-77/timesaver)).
- به هر Commit نیاز نیست ولی یک توضیح کوتاه بنویسید.
- بر اساس دستورالعمل‌ها: هرگز نسخه حاوی قابلیت قفل‌شده یا Tracking اضافه نکنید؛ موجب حذف افزونه می‌شود.

## خلاصه زمان‌بندی

| گام | مسئول | زمان |
| --- | --- | --- |
| ثبت‌نام و ارسال فرم | شما | ~۵ دقیقه |
| بررسی تیم وردپرس | وردپرس.org | چند روز تا ~۲ هفته |
| Commit در SVN | شما (با دستورات بالا) | ~۱۰ دقیقه |
| ظاهر شدن در مخزن عمومی | خودکار | چند دقیقه |
