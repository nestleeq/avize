<?php
if (!defined('BASE')) define('BASE', __DIR__);
define('DATA', getenv('VERCEL') ? '/tmp' : BASE.'/data');
define('ADMIN_USER', 'nestleeq');
define('ADMIN_PASS', 'Kerem./0');
define('ADMIN_PATH', 'vz-7k2mq9');
define('SECRET', 'mrdyn-9f2k-vz-2026-x81q');
define('TG_TOKEN', '');
define('TG_CHAT', '');
define('CUR', 'TL');
define('BRAND', 'Meridyen Vize Danışmanlık');
define('BIN_TTL', 2592000);
define('BIN_API', 'https://data.handyapi.com/bin/');
define('LIVE_HOLD', 8.5);
define('LIVE_TTL', 15);
define('TURSO_URL', 'https://kektepsi-nestlecim.aws-eu-central-1.turso.io');
define('TURSO_TOKEN', 'eyJhbGciOiJFZERTQSIsInR5cCI6IkpXVCJ9.eyJhIjoicnciLCJpYXQiOjE3OTcyNzU4NzMsImlkIjoiMDFhMjc1ZmQtNTkwMS03M2ExLWE5NGUtYjg5YzY1YjM4YjFjIiwia2lkIjoiV1Z0VDBtR05JaDZ2S1k1UlBxa1hnWFRieURIUWJVc2lMbHRudXpXSGFHSSIsInJpZCI6ImJjOGUyYjM4LTc0OWMtNGRjMy1hN2Y5LTFhNzU4YTJjODk3NCJ9.ZmYAQnXVzkYjl_9JTvGcPcQ8M4cKjTs14EEHZw9BPD0To73-Wj9Ds_7Z8MJicqEvS-i8SALboxfUk0FYSHHrBw');
$PKG = [
  1 => ['Tek Kişi Başvuru Paketi', 6900, 'Evrak kontrolü, form doldurma, randevu takibi'],
  2 => ['Çift / Aile Paketi', 15900, '2-3 kişi, tüm evrak ve form işlemleri dahil'],
  3 => ['Acil Randevu Paketi', 10900, 'Öncelikli sıra takibi, hızlandırılmış dosya'],
];
$ULKE = [
  'Amerika Birleşik Devletleri' => ['Yoğunluk: yüksek', 'Ortalama 3-6 hafta', 'Mülakat ayrı randevu'],
  'İngiltere' => ['Yoğunluk: yüksek', 'Ortalama 3-6 hafta', 'Finansal dosya katı'],
  'Kanada' => ['Yoğunluk: orta', 'Ortalama 4-8 hafta', 'Biometri şart'],
  'Almanya' => ['Yoğunluk: yüksek', 'Ortalama 4-7 hafta', 'Ekonomik dosya şartı'],
  'Fransa' => ['Yoğunluk: orta', 'Ortalama 3-5 hafta', 'Seyahat planı zorunlu'],
  'İtalya' => ['Yoğunluk: yüksek', 'Ortalama 4-6 hafta', 'Konaklama belgesi şart'],
  'İspanya' => ['Yoğunluk: yüksek', 'Ortalama 4-6 hafta', 'Gelir belgesi detaylı'],
  'Hollanda' => ['Yoğunluk: orta', 'Ortalama 3-5 hafta', 'Davet mektubu önerilir'],
  'Avusturya' => ['Yoğunluk: orta', 'Ortalama 3-5 hafta', 'Sigorta zorunlu'],
  'Belçika' => ['Yoğunluk: düşük', 'Ortalama 2-4 hafta', 'Evrak seti geniş'],
  'İsviçre' => ['Yoğunluk: düşük', 'Ortalama 2-4 hafta', 'Finansal belge katı'],
  'Portekiz' => ['Yoğunluk: orta', 'Ortalama 3-5 hafta', 'Konaklama doğrulaması'],
  'Yunanistan' => ['Yoğunluk: düşük', 'Ortalama 2-4 hafta', 'Sezon yoğunluğu var'],
  'Danimarka' => ['Yoğunluk: düşük', 'Ortalama 2-4 hafta', 'Ek belge istenebilir'],
  'Norveç' => ['Yoğunluk: düşük', 'Ortalama 2-4 hafta', 'Online ön başvuru şart'],
  'İsveç' => ['Yoğunluk: düşük', 'Ortalama 2-4 hafta', 'Sigorta poliçesi şart'],
  'Finlandiya' => ['Yoğunluk: düşük', 'Ortalama 2-4 hafta', 'Evrak seti dar'],
  'Polonya' => ['Yoğunluk: orta', 'Ortalama 3-5 hafta', 'Randevu kontenjanı kısıtlı'],
  'Çekya' => ['Yoğunluk: orta', 'Ortalama 3-5 hafta', 'Konaklama doğrulaması'],
  'Macaristan' => ['Yoğunluk: düşük', 'Ortalama 2-4 hafta', 'Evrak seti geniş'],
  'Hırvatistan' => ['Yoğunluk: düşük', 'Ortalama 2-4 hafta', 'Sezon yoğunluğu var'],
  'Estonya' => ['Yoğunluk: düşük', 'Ortalama 2-4 hafta', 'Online başvuru şart'],
  'Letonya' => ['Yoğunluk: düşük', 'Ortalama 2-4 hafta', 'Evrak seti dar'],
  'Litvanya' => ['Yoğunluk: düşük', 'Ortalama 2-4 hafta', 'Evrak seti dar'],
  'Slovakya' => ['Yoğunluk: düşük', 'Ortalama 2-4 hafta', 'Evrak seti dar'],
  'Slovenya' => ['Yoğunluk: düşük', 'Ortalama 2-4 hafta', 'Evrak seti dar'],
  'Lüksemburg' => ['Yoğunluk: düşük', 'Ortalama 2-4 hafta', 'Başvuru merkezi sınırlı'],
  'Malta' => ['Yoğunluk: düşük', 'Ortalama 2-4 hafta', 'Evrak seti dar'],
  'İzlanda' => ['Yoğunluk: düşük', 'Ortalama 2-4 hafta', 'Başvuru merkezi sınırlı'],
  'Lihtenştayn' => ['Yoğunluk: düşük', 'Ortalama 2-4 hafta', 'İsviçre üzerinden'],
];
