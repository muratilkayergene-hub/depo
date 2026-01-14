# Laravel ERP Starter

Bu depo, Laravel ile temel bir ERP (müşteri, ürün, sipariş, fatura) modüllerini kurmak için örnek bir başlangıç yapısı sunar.

## Kurulum (özet)

```bash
composer create-project laravel/laravel erp
cp -r app database routes ./erp/
```

Ardından Laravel projenizde aşağıdaki adımları izleyin:

1. `.env` dosyasındaki veritabanı bilgilerini düzenleyin.
2. Migration ve seed komutlarını çalıştırın:

```bash
php artisan migrate
php artisan db:seed
```

## Modüller

- Müşteriler (customers)
- Ürünler (products)
- Siparişler (orders) ve Sipariş Kalemleri (order_items)
- Faturalar (invoices)

## Notlar

Bu repo, Laravel projenize kopyalayabileceğiniz temel model, migration, controller ve route örnekleri içerir.
