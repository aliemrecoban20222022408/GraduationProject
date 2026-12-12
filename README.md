# Graduation Project

Ali Emre Çoban — 20222022408

Laravel e-ticaret uygulaması. Docker ile paketlenir, GitHub Actions ile test edilir, imaj GitHub Container Registry’ye gönderilir ve VPS üzerinde çalıştırılır.

## Yerel çalıştırma

Gereksinimler: Docker Engine ve Docker Compose.

```bash
docker compose up --build
```

Uygulama: [http://localhost:8080/homepage](http://localhost:8080/homepage)

Sağlık kontrolü: [http://localhost:8080/up](http://localhost:8080/up)

MySQL, host üzerinde `3307` portundan erişilebilir. Uygulama ilk açılışta migration çalıştırır ve ürün tablosu boşsa katalog verisini yükler.

Durdurmak için:

```bash
docker compose down
```

Veritabanını da silmek için `docker compose down -v` kullanın.

## Testler

```bash
composer install
php artisan test --compact
```

## GitHub Actions

`.github/workflows/deploy.yml` dosyası `main` dalına her push’ta çalışır:

1. **Test** — PHP 8.2 ile bağımlılıklar kurulur ve testler çalışır.
2. **Package** — Docker imajı derlenir ve `ghcr.io/aliemrecoban20222022408/graduationproject` adresine `latest` ve commit SHA etiketiyle gönderilir.
3. **Deploy** — VPS’e SSH ile bağlanılır, Docker kurulur, yeni imaj çekilir ve `docker-compose.prod.yml` ile uygulama ayağa kaldırılır.

Testler başarısız olursa imaj yayınlanmaz ve sunucuya dokunulmaz.

## Gerekli GitHub Secrets

Depo → Settings → Secrets and variables → Actions:

| Secret | Açıklama |
| --- | --- |
| `VPS_HOST` | Sunucu IP adresi |
| `VPS_USER` | SSH kullanıcısı |
| `VPS_SSH_KEY` | Deploy özel anahtarının tamamı |
| `VPS_PORT` | SSH portu. Boşsa `22667` kullanılır |
| `APP_KEY` | İsteğe bağlı. İlk kurulumda yoksa sunucuda üretilir ve `.env` içinde saklanır |
| `APP_URL` | İsteğe bağlı. Varsayılan: `http://178.210.178.37` |

`.env` dosyası, parolalar ve SSH özel anahtarı depoya eklenmez.

## Sunucu

Üretim dosyası `docker-compose.prod.yml` imajı GHCR’den çeker. MySQL verisi ve yüklenen dosyalar volume içinde kalır.

Yayın sonrası kontrol:

- [http://178.210.178.37/homepage](http://178.210.178.37/homepage)
- [http://178.210.178.37/up](http://178.210.178.37/up)
- [http://178.210.178.37:8080/homepage](http://178.210.178.37:8080/homepage)

Sunucuda durum:

```bash
cd /opt/graduationproject
docker compose --env-file .env -f docker-compose.prod.yml ps
```
