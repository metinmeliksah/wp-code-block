# WP Code Block by Metin Melikşah

WordPress için kod blokları ve konsol çıktısı. **Metin Melikşah Dermencioğlu** tarafından geliştirilmiştir — [metinmeliksah.com](https://metinmeliksah.com/).

## Özellikler

- Çok sayıda programlama dili (Prism.js)
- Koyu / açık mod uyumu
- Kopyalama, satır numaraları, Gutenberg blokları, shortcode

## Dosya yapısı

```
wp-code-block/
├── wp-code-block.php      # Ana eklenti dosyası
├── uninstall.php
├── readme.txt
├── assets/
│   ├── css/
│   ├── js/
│   └── vendor/prism/
└── includes/
    └── class-renderer.php
```

## Kurulum

`wp-code-block` klasörünü `wp-content/plugins/` altına kopyalayın ve eklentiyi etkinleştirin. Ayarlar: **Ayarlar → WP Code Block**.

## Bloklar

Gutenberg’de **Kod Bloğu** ve **Konsol Çıktısı**; açıklama alanında eklenti adı görünür. Kayıtlı içerikte blok adı `meliksah/code-block` ve `meliksah/console-output` olarak kalır (geri uyumluluk).

## Lisans

GPL v2 or later
