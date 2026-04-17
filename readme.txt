=== WP Code Block by Metin Melikşah ===
Contributors: metinmeliksah
Tags: code, syntax highlighting, code block, developer, programming, dark mode
Requires at least: 5.8
Tested up to: 6.7
Stable tag: 1.0.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Yazılara güzel kod blokları ve konsol çıktısı ekleyin. Metin Melikşah Dermencioğlu tarafından geliştirilmiştir.

== Description ==

**WP Code Block by Metin Melikşah**, WordPress yazılarınıza profesyonel görünümlü kod blokları ve konsol çıktısı eklemenizi sağlar.

Geliştirici ve bilgi: [metinmeliksah.com](https://metinmeliksah.com/)

* **35+ programlama dili** — Java, Python, JavaScript, C#, PHP, SQL ve daha fazlası
* **Koyu / açık mod** — Temanızın karanlık moduna uyum
* **Tek tıkla kopyalama**
* **Satır numaraları** (isteğe bağlı)
* **Konsol çıktısı** bloğu
* **Gutenberg** ve **shortcode** desteği

### Koyu mod yöntemleri

* `prefers-color-scheme: dark` (otomatik)
* `data-bs-theme="dark"` (Bootstrap 5)
* `.dark-mode` veya `.dark` sınıfı
* `data-theme="dark"`

### Kullanım

**Gutenberg:** Blok ekle menüsünden «Kod Bloğu» veya «Konsol Çıktısı» arayın; blok açıklamasında eklenti adı yer alır.

**Shortcode:**

`[mce_code lang="java" line_numbers="true" filename="Main.java"]` … `[/mce_code]`

`[mce_output title="Program Çıktısı"]` … `[/mce_output]`

== Installation ==

1. Eklenti klasörünü `/wp-content/plugins/` altına yükleyin (ör. `wp-code-block`).
2. **Eklentiler** sayfasından etkinleştirin.
3. **Ayarlar > WP Code Block** üzerinden yapılandırın.

== Frequently Asked Questions ==

= Hangi diller destekleniyor? =

Java, Python, JavaScript, TypeScript, C#, C++, C, PHP, SQL, HTML, CSS, Bash, PowerShell, JSON, XML, YAML, Markdown, Ruby, Go, Rust, Swift, Kotlin, Dart, R, MATLAB, Scala, Perl, Lua, Dockerfile, Nginx, GraphQL, SCSS, Sass, Less.

= Koyu mod? =

Ayarlar sayfasından temanıza uygun algılama yöntemini seçin. Varsayılan: `prefers-color-scheme`.

= Klasik editör? =

Shortcode ile kullanılabilir.

== Changelog ==

= 1.1.0 =
* Yeniden markalama: WP Code Block by Metin Melikşah
* Metin Melikşah Dermencioğlu geliştirici bilgisi
* Kullanılmayan ayarlar sınıfı kaldırıldı; gereksiz rewrite flush kaldırıldı
* Ana dosya: `wp-code-block.php`, metin alanı: `wp-code-block`

= 1.0.0 =
* İlk sürüm (önceki ad: Meliksah Code Editor)

== Upgrade Notice ==

= 1.1.0 =
Eklenti ana dosyası `wp-code-block.php` olarak değişti; klasörü `wp-code-block` olarak tutup yeniden etkinleştirmeniz gerekebilir. Kayıtlı içerikteki blok adları (`meliksah/code-block`) aynı kaldı.
