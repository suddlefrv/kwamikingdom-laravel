# ✦ Kwami Kingdom — Altyapı

> Kwami Kingdom’un içerik, yayın, üyelik ve yönetim deneyimini tek bir modern Laravel altyapısında buluşturan özel platform.

Kwami Kingdom; sezonları, bölümleri, özel içerikleri, altyazıları, canlı yayınları ve topluluk özelliklerini tek merkezden yöneten, performans ve güvenlik odaklı bir web uygulamasıdır.

## ✨ Neler Var?

### 🎬 İçerik ve izleme deneyimi

- Sezon, bölüm ve özel içerik yönetimi
- HLS tabanlı VideoJS oynatıcı
- Çoklu ses dili ve WebVTT altyazı desteği
- Bölüm ilerleme kaydı ve kaldığın yerden devam
- Aynı sezon içinde hızlı bölüm geçişi
- Shorts / kısa video sistemi
- Canlı yayın sayfası
- Yorumlar, yanıtlar ve beğeniler

### 🛡️ Üyelik ve güvenlik

- Kayıt, giriş, e-posta doğrulama ve parola sıfırlama
- İki faktörlü kimlik doğrulama
- Discord OAuth entegrasyonu
- Hesap güvenlik ayarları
- Oturum ve cihaz yönetimi
- API token’ları ve süreli erişim
- Bakım modu ve personel bypass akışı
- Cloudflare Turnstile desteği

### ⚙️ Yönetim altyapısı

- Admin paneli
- Kullanıcı, sezon, bölüm ve çeviri yönetimi
- Ana sayfa yayın takvimi
- Shorts CRUD ve medya yükleme
- Yorum moderasyonu ve e-posta bildirimleri
- Site ayarları ve bakım modu yönetimi
- İçerik erişilebilirlik / yayın durumu kontrolleri

### 🚀 SEO ve performans

- Standartlaştırılmış title ve description yapısı
- Canonical, Open Graph ve Twitter metadata
- WebSite, BreadcrumbList ve VideoObject JSON-LD
- Dinamik `robots.txt` ve `sitemap.xml`
- Lazy loading, responsive görseller ve fetch optimizasyonları
- Toplu veri yükleme ve cache destekli SEO yardımcıları

### 📱 Mobil API

Mobil uygulamalar için içerik, kimlik doğrulama, profil, ilerleme, yorum, güvenlik ve yayın uç noktaları sunulur.

Örnek public uç noktalar:

```text
GET /api/home
GET /api/seasons
GET /api/episodes
GET /api/specials
GET /api/schedule
GET /api/episodes/{episode}/stream
```

## 🧱 Teknoloji

| Katman | Teknoloji |
| --- | --- |
| Backend | PHP 8.2+, Laravel 12 |
| Frontend | Blade, Vite, JavaScript, Tailwind yardımcıları |
| Video | VideoJS, HLS / M3U8, WebVTT |
| Kimlik | Laravel auth akışı, 2FA, Discord OAuth |
| Veritabanı | MySQL veya SQLite |
| Test | Pest, PHPUnit |
| Kod kalitesi | Laravel Pint, Composer ve npm script’leri |

## 🛠️ Kurulum

### Gereksinimler

- PHP 8.2 veya üzeri
- Composer
- Node.js ve npm
- MySQL veya SQLite
- Git

### Projeyi indir

```bash
git clone https://github.com/suddlefrv/kwamikingdom-laravel.git
cd kwamikingdom-laravel
```

### Bağımlılıkları kur

```bash
composer install
npm install
```

### Ortam dosyasını hazırla

```bash
cp .env.example .env
php artisan key:generate
```

Windows PowerShell için:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

`.env` içinde veritabanı, mail, Discord, Turnstile, CDN ve uygulama URL’si değerlerini kendi ortamına göre düzenle.

### Veritabanını hazırla

```bash
php artisan migrate
```

> Production veritabanında migration’ları çalıştırmadan önce mevcut şema ve migration geçmişini kontrol et.

### Storage ve frontend

```bash
php artisan storage:link
npm run build
php artisan optimize:clear
```

### Geliştirme sunucusu

Basit kullanım:

```bash
php artisan serve
```

Vite ile birlikte:

```bash
npm run dev
```

Laravel’in tüm geliştirme süreçlerini birlikte çalıştırmak için:

```bash
composer run dev
```

## 🔐 Ortam değişkenleri

Gerçek `.env` dosyası hiçbir zaman repository’ye gönderilmez. Her cihaz kendi `.env` dosyasını kullanmalıdır.

Özellikle production’da:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://alan-adiniz.com
```

Gizli anahtarları, veritabanı parolalarını, OAuth secret’larını ve CDN bilgilerini GitHub’a eklemeyin.

## 🧪 Test ve kalite

```bash
php artisan test
```

```bash
vendor/bin/pint --test
```

Frontend derlemesini doğrulamak için:

```bash
npm run build
```

## 🔄 Farklı cihazlarda çalışma düzeni

Çalışmaya başlamadan önce:

```bash
git pull --rebase
```

Değişiklikleri kaydetmek için:

```bash
git add -A
git commit -m "Describe the change"
git push
```

Her cihazda `.env` ayrı tutulmalı; kod ve migration değişiklikleri Git üzerinden paylaşılmalıdır.

## 📁 Ana klasörler

```text
app/                 Uygulama kodu, controller, model ve middleware’ler
database/            Migration, factory ve seed dosyaları
public/              CSS, JavaScript, görseller ve public medya
resources/views/     Blade şablonları
routes/              Web, API ve auth route’ları
tests/               Feature ve unit testleri
```

## 📌 Proje notu

Kwami Kingdom altyapısı, platformun içerik ve topluluk ihtiyaçlarına göre özelleştirilmiştir. Kaynak kodu private repository’de tutulur; production ortamı için ayrı `.env`, medya/CDN yapılandırması ve veritabanı erişimi gerekir.

---

<p align="center">
  <strong>Built for the Kwami Kingdom experience.</strong><br>
  <sub>Content • Community • Streaming • Security</sub>
</p>
