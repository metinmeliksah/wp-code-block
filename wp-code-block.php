<?php
/**
 * Plugin Name: WP Code Block by Metin Melikşah
 * Plugin URI: https://metinmeliksah.com/
 * Description: Yazılara güzel kod blokları ve konsol çıktısı ekleyin. Programlama dili seçimi, sözdizimi renklendirme, kopyalama butonu, satır numaraları ve koyu/açık mod desteği. Metin Melikşah Dermencioğlu tarafından geliştirilmiştir.
 * Version: 1.0.0
 * Author: Metin Melikşah Dermencioğlu
 * Author URI: https://metinmeliksah.com/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wp-code-block
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Tested up to: 6.7
 */

// Doğrudan erişimi engelle
if (!defined('ABSPATH')) {
    exit;
}

// Eklenti sabitleri
define('MCE_VERSION', '1.1.0');
define('MCE_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('MCE_PLUGIN_URL', plugin_dir_url(__FILE__));
define('MCE_PLUGIN_BASENAME', plugin_basename(__FILE__));
define('MCE_AUTHOR_WEB', 'https://metinmeliksah.com/');

/**
 * Ana eklenti sınıfı
 */
final class WP_Code_Block {

    /**
     * Singleton instance
     */
    private static $instance = null;

    /**
     * Desteklenen programlama dilleri
     */
    private $supported_languages = [];

    /**
     * Singleton pattern
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        $this->supported_languages = $this->get_supported_languages();
        $this->init_hooks();
    }

    /**
     * Desteklenen diller listesi
     */
    private function get_supported_languages() {
        return [
            'java'       => ['label' => 'Java',       'prism' => 'java'],
            'python'     => ['label' => 'Python',     'prism' => 'python'],
            'javascript' => ['label' => 'JavaScript', 'prism' => 'javascript'],
            'typescript' => ['label' => 'TypeScript', 'prism' => 'typescript'],
            'csharp'     => ['label' => 'C#',         'prism' => 'csharp'],
            'cpp'        => ['label' => 'C++',        'prism' => 'cpp'],
            'c'          => ['label' => 'C',          'prism' => 'c'],
            'php'        => ['label' => 'PHP',        'prism' => 'php'],
            'sql'        => ['label' => 'SQL',        'prism' => 'sql'],
            'html'       => ['label' => 'HTML',       'prism' => 'markup'],
            'css'        => ['label' => 'CSS',        'prism' => 'css'],
            'bash'       => ['label' => 'Bash',       'prism' => 'bash'],
            'powershell' => ['label' => 'PowerShell', 'prism' => 'powershell'],
            'json'       => ['label' => 'JSON',       'prism' => 'json'],
            'xml'        => ['label' => 'XML',        'prism' => 'markup'],
            'yaml'       => ['label' => 'YAML',       'prism' => 'yaml'],
            'markdown'   => ['label' => 'Markdown',   'prism' => 'markdown'],
            'ruby'       => ['label' => 'Ruby',       'prism' => 'ruby'],
            'go'         => ['label' => 'Go',         'prism' => 'go'],
            'rust'       => ['label' => 'Rust',       'prism' => 'rust'],
            'swift'      => ['label' => 'Swift',      'prism' => 'swift'],
            'kotlin'     => ['label' => 'Kotlin',     'prism' => 'kotlin'],
            'dart'       => ['label' => 'Dart',       'prism' => 'dart'],
            'r'          => ['label' => 'R',          'prism' => 'r'],
            'matlab'     => ['label' => 'MATLAB',     'prism' => 'matlab'],
            'scala'      => ['label' => 'Scala',      'prism' => 'scala'],
            'perl'       => ['label' => 'Perl',       'prism' => 'perl'],
            'lua'        => ['label' => 'Lua',        'prism' => 'lua'],
            'docker'     => ['label' => 'Dockerfile', 'prism' => 'docker'],
            'nginx'      => ['label' => 'Nginx',      'prism' => 'nginx'],
            'graphql'    => ['label' => 'GraphQL',    'prism' => 'graphql'],
            'scss'       => ['label' => 'SCSS',       'prism' => 'scss'],
            'sass'       => ['label' => 'Sass',       'prism' => 'sass'],
            'less'       => ['label' => 'Less',       'prism' => 'less'],
        ];
    }

    /**
     * Hook'ları başlat
     */
    private function init_hooks() {
        // Dosyaları dahil et
        add_action('init', [$this, 'load_includes']);

        // Frontend asset'leri
        add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_assets']);

        // Admin/Editör asset'leri
        add_action('enqueue_block_editor_assets', [$this, 'enqueue_editor_assets']);

        // Gutenberg blok kaydı
        add_action('init', [$this, 'register_blocks']);

        // Shortcode desteği
        add_shortcode('mce_code', [$this, 'shortcode_code']);
        add_shortcode('mce_output', [$this, 'shortcode_output']);

        // Eklenti ayarları
        add_action('admin_menu', [$this, 'add_settings_page']);
        add_action('admin_init', [$this, 'register_settings']);

        // Eklenti aktivasyon/deaktivasyon
        register_activation_hook(__FILE__, [$this, 'activate']);

        // Eklenti bağlantıları
        add_filter('plugin_action_links_' . MCE_PLUGIN_BASENAME, [$this, 'plugin_action_links']);

        // Dil dosyalarını yükle
        add_action('plugins_loaded', [$this, 'load_textdomain']);
    }

    /**
     * Dil dosyalarını yükle
     */
    public function load_textdomain() {
        load_plugin_textdomain('wp-code-block', false, dirname(MCE_PLUGIN_BASENAME) . '/languages');
    }

    /**
     * Include dosyaları
     */
    public function load_includes() {
        require_once MCE_PLUGIN_DIR . 'includes/class-renderer.php';
    }

    /**
     * Frontend CSS ve JS
     */
    public function enqueue_frontend_assets() {
        if (!$this->should_enqueue_frontend_assets()) {
            return;
        }

        $vendor = MCE_PLUGIN_URL . 'assets/vendor/prism/';

        // Prism.js CSS - Temel tema (yerel dosya)
        wp_enqueue_style(
            'prismjs-theme',
            $vendor . 'prism-tomorrow.min.css',
            [],
            '1.29.0'
        );

        // Prism.js Line Numbers eklentisi CSS (yerel dosya)
        wp_enqueue_style(
            'prismjs-line-numbers',
            $vendor . 'prism-line-numbers.min.css',
            ['prismjs-theme'],
            '1.29.0'
        );

        // Ana CSS - Prism CSS'den SONRA yüklenmeli ki override çalışsın
        wp_enqueue_style(
            'mce-frontend',
            MCE_PLUGIN_URL . 'assets/css/mce-frontend.css',
            ['prismjs-theme', 'prismjs-line-numbers'],
            MCE_VERSION
        );

        // Prism.js Core (yerel dosya)
        wp_enqueue_script(
            'prismjs-core',
            $vendor . 'prism.min.js',
            [],
            '1.29.0',
            true
        );

        // Prism.js Line Numbers eklentisi JS (yerel dosya)
        wp_enqueue_script(
            'prismjs-line-numbers',
            $vendor . 'prism-line-numbers.min.js',
            ['prismjs-core'],
            '1.29.0',
            true
        );

        // Prism.js dil bileşenlerini yalnızca gereken diller için yükle
        $this->enqueue_prism_languages($this->get_required_languages_for_current_post());

        // Frontend JS
        wp_enqueue_script(
            'mce-frontend',
            MCE_PLUGIN_URL . 'assets/js/mce-frontend.js',
            ['prismjs-core'],
            MCE_VERSION,
            true
        );

        // JS'e veri gönder
        wp_localize_script('mce-frontend', 'mceData', [
            'copyText'   => __('Kopyala', 'wp-code-block'),
            'copiedText' => __('Kopyalandı!', 'wp-code-block'),
        ]);
    }

    /**
     * Kod bloğu kaynakları yalnızca ihtiyaç varsa yüklenir.
     */
    private function should_enqueue_frontend_assets() {
        if (is_admin()) {
            return false;
        }

        if (!is_singular()) {
            return false;
        }

        $post = get_post();
        if (!$post instanceof WP_Post) {
            return false;
        }

        if (has_block('meliksah/code-block', $post) || has_block('meliksah/console-output', $post)) {
            return true;
        }

        if (has_shortcode($post->post_content, 'mce_code') || has_shortcode($post->post_content, 'mce_output')) {
            return true;
        }

        return false;
    }

    /**
     * Prism.js dil bileşenlerini yükle
     */
    private function enqueue_prism_languages($language_keys = []) {
        $vendor = MCE_PLUGIN_URL . 'assets/vendor/prism/';

        if (empty($language_keys)) {
            $settings = get_option('mce_settings', $this->get_default_settings());
            $default_language = sanitize_key($settings['default_language'] ?? 'javascript');
            $language_keys = [$default_language];
        }

        $prism_ids = [];
        foreach ($language_keys as $key) {
            if (!isset($this->supported_languages[$key])) {
                continue;
            }
            $prism_ids[] = $this->supported_languages[$key]['prism'];
        }

        $prism_ids = array_values(array_unique($prism_ids));
        $loaded = [];

        if (in_array('php', $prism_ids, true)) {
            wp_enqueue_script(
                'prismjs-markup-templating',
                $vendor . 'prism-markup-templating.min.js',
                ['prismjs-core'],
                '1.29.0',
                true
            );
        }

        if (in_array('cpp', $prism_ids, true) || in_array('c', $prism_ids, true)) {
            wp_enqueue_script(
                'prismjs-c',
                $vendor . 'prism-c.min.js',
                ['prismjs-core'],
                '1.29.0',
                true
            );
            $loaded[] = 'c';
        }

        foreach ($prism_ids as $prism_id) {
            if (in_array($prism_id, $loaded, true) || in_array($prism_id, ['markup', 'css', 'javascript'], true)) {
                continue;
            }

            $deps = ['prismjs-core'];
            if ('php' === $prism_id) {
                $deps[] = 'prismjs-markup-templating';
            }
            if ('cpp' === $prism_id) {
                $deps[] = 'prismjs-c';
            }

            wp_enqueue_script(
                'prismjs-' . $prism_id,
                $vendor . 'prism-' . $prism_id . '.min.js',
                $deps,
                '1.29.0',
                true
            );
            $loaded[] = $prism_id;
        }
    }

    /**
     * Geçerli içerikte kullanılan dilleri çıkarır.
     */
    private function get_required_languages_for_current_post() {
        $post = get_post();
        if (!$post instanceof WP_Post) {
            return [];
        }

        $content = (string) $post->post_content;
        $languages = [];

        if (preg_match_all('/\\[mce_code[^\\]]*lang=["\']?([a-z0-9_-]+)["\']?/i', $content, $matches)) {
            foreach ($matches[1] as $lang) {
                $key = sanitize_key($lang);
                if (isset($this->supported_languages[$key])) {
                    $languages[] = $key;
                }
            }
        }

        if (preg_match_all('/"language"\s*:\s*"([a-z0-9_-]+)"/i', $content, $matches)) {
            foreach ($matches[1] as $lang) {
                $key = sanitize_key($lang);
                if (isset($this->supported_languages[$key])) {
                    $languages[] = $key;
                }
            }
        }

        return array_values(array_unique($languages));
    }

    /**
     * Gutenberg editör asset'leri
     */
    public function enqueue_editor_assets() {
        // Editör CSS
        wp_enqueue_style(
            'mce-editor',
            MCE_PLUGIN_URL . 'assets/css/mce-editor.css',
            ['wp-edit-blocks'],
            MCE_VERSION
        );

        // Editör JS (Gutenberg blokları)
        wp_enqueue_script(
            'mce-editor',
            MCE_PLUGIN_URL . 'assets/js/mce-editor.js',
            ['wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-data'],
            MCE_VERSION,
            true
        );

        // Dil listesini editöre gönder
        $lang_options = [];
        foreach ($this->supported_languages as $key => $lang) {
            $lang_options[] = [
                'value' => $key,
                'label' => $lang['label'],
            ];
        }

        wp_localize_script('mce-editor', 'mceEditorData', [
            'languages'  => $lang_options,
            'pluginUrl'  => MCE_PLUGIN_URL,
            'copyText'   => __('Kopyala', 'wp-code-block'),
            'copiedText' => __('Kopyalandı!', 'wp-code-block'),
        ]);
    }

    /**
     * Gutenberg bloklarını kaydet
     */
    public function register_blocks() {
        // Kod Bloğu
        register_block_type('meliksah/code-block', [
            'editor_script'   => 'mce-editor',
            'editor_style'    => 'mce-editor',
            'style'           => 'mce-frontend',
            'render_callback' => [$this, 'render_code_block'],
            'attributes'      => [
                'code' => [
                    'type'    => 'string',
                    'default' => '',
                ],
                'language' => [
                    'type'    => 'string',
                    'default' => 'javascript',
                ],
                'showLineNumbers' => [
                    'type'    => 'boolean',
                    'default' => true,
                ],
                'fileName' => [
                    'type'    => 'string',
                    'default' => '',
                ],
                'maxWidth' => [
                    'type'    => 'number',
                    'default' => 750,
                ],
            ],
        ]);

        // Konsol Çıktısı Bloğu
        register_block_type('meliksah/console-output', [
            'editor_script'   => 'mce-editor',
            'editor_style'    => 'mce-editor',
            'style'           => 'mce-frontend',
            'render_callback' => [$this, 'render_console_block'],
            'attributes'      => [
                'output' => [
                    'type'    => 'string',
                    'default' => '',
                ],
                'title' => [
                    'type'    => 'string',
                    'default' => 'Console Output',
                ],
                'maxWidth' => [
                    'type'    => 'number',
                    'default' => 750,
                ],
            ],
        ]);
    }

    /**
     * Kod bloğu render
     */
    public function render_code_block($attributes) {
        $code     = $attributes['code'] ?? '';
        $language = $attributes['language'] ?? 'javascript';
        $show_ln  = $attributes['showLineNumbers'] ?? true;
        $filename = $attributes['fileName'] ?? '';
        $max_w    = $attributes['maxWidth'] ?? 750;

        if (empty(trim($code))) {
            return '';
        }

        $renderer = new MCE_Renderer();
        return $renderer->render_code($code, $language, $show_ln, $filename, $max_w);
    }

    /**
     * Konsol çıktısı render
     */
    public function render_console_block($attributes) {
        $output = $attributes['output'] ?? '';
        $title  = $attributes['title'] ?? 'Console Output';
        $max_w  = $attributes['maxWidth'] ?? 750;

        if (empty(trim($output))) {
            return '';
        }

        $renderer = new MCE_Renderer();
        return $renderer->render_console($output, $title, $max_w);
    }

    /**
     * Shortcode: [mce_code lang="java" line_numbers="true" filename="Main.java"]kod[/mce_code]
     */
    public function shortcode_code($atts, $content = null) {
        $atts = shortcode_atts([
            'lang'         => 'javascript',
            'line_numbers' => 'true',
            'filename'     => '',
            'max_width'    => 750,
        ], $atts, 'mce_code');

        if (empty(trim($content))) {
            return '';
        }

        // HTML entity decode
        $code = html_entity_decode($content, ENT_QUOTES, 'UTF-8');
        // Shortcode sarmalayıcı <p> etiketlerini temizle
        $code = trim(preg_replace('/^<p>|<\/p>$/i', '', trim($code)));

        $renderer = new MCE_Renderer();
        return $renderer->render_code(
            $code,
            sanitize_text_field($atts['lang']),
            filter_var($atts['line_numbers'], FILTER_VALIDATE_BOOLEAN),
            sanitize_text_field($atts['filename']),
            intval($atts['max_width'])
        );
    }

    /**
     * Shortcode: [mce_output title="Console Output"]çıktı[/mce_output]
     */
    public function shortcode_output($atts, $content = null) {
        $atts = shortcode_atts([
            'title'     => 'Console Output',
            'max_width' => 750,
        ], $atts, 'mce_output');

        if (empty(trim($content))) {
            return '';
        }

        $output = html_entity_decode($content, ENT_QUOTES, 'UTF-8');
        $output = trim(preg_replace('/^<p>|<\/p>$/i', '', trim($output)));

        $renderer = new MCE_Renderer();
        return $renderer->render_console(
            $output,
            sanitize_text_field($atts['title']),
            intval($atts['max_width'])
        );
    }

    /**
     * Ayarlar sayfası ekle
     */
    public function add_settings_page() {
        add_options_page(
            __('WP Code Block — Ayarlar', 'wp-code-block'),
            __('WP Code Block', 'wp-code-block'),
            'manage_options',
            'wp-code-block',
            [$this, 'settings_page_html']
        );
    }

    /**
     * Ayarları kaydet
     */
    public function register_settings() {
        register_setting('mce_settings_group', 'mce_settings', [
            'type'              => 'array',
            'sanitize_callback' => [$this, 'sanitize_settings'],
            'default'           => $this->get_default_settings(),
        ]);

        // Genel ayarlar bölümü
        add_settings_section(
            'mce_general_section',
            __('Genel Ayarlar', 'wp-code-block'),
            function() {
                echo '<p>' . esc_html__('Kod editörünün genel ayarlarını buradan yapılandırabilirsiniz.', 'wp-code-block') . '</p>';
            },
            'wp-code-block'
        );

        // Varsayılan dil
        add_settings_field(
            'mce_default_language',
            __('Varsayılan Dil', 'wp-code-block'),
            [$this, 'field_default_language'],
            'wp-code-block',
            'mce_general_section'
        );

        // Satır numaraları
        add_settings_field(
            'mce_show_line_numbers',
            __('Satır Numaraları', 'wp-code-block'),
            [$this, 'field_show_line_numbers'],
            'wp-code-block',
            'mce_general_section'
        );

        // Maksimum genişlik
        add_settings_field(
            'mce_max_width',
            __('Maksimum Genişlik (px)', 'wp-code-block'),
            [$this, 'field_max_width'],
            'wp-code-block',
            'mce_general_section'
        );

        // Koyu mod desteği
        add_settings_field(
            'mce_dark_mode',
            __('Koyu Mod Desteği', 'wp-code-block'),
            [$this, 'field_dark_mode'],
            'wp-code-block',
            'mce_general_section'
        );
    }

    /**
     * Varsayılan ayarlar
     */
    private function get_default_settings() {
        return [
            'default_language'   => 'javascript',
            'show_line_numbers'  => true,
            'max_width'          => 750,
            'dark_mode_selector' => 'auto',
        ];
    }

    /**
     * Ayarları temizle
     */
    public function sanitize_settings($input) {
        $sanitized = [];
        $sanitized['default_language']   = sanitize_text_field($input['default_language'] ?? 'javascript');
        $sanitized['show_line_numbers']  = !empty($input['show_line_numbers']);
        $sanitized['max_width']          = intval($input['max_width'] ?? 750);
        $sanitized['dark_mode_selector'] = sanitize_text_field($input['dark_mode_selector'] ?? 'auto');
        return $sanitized;
    }

    /**
     * Alan: Varsayılan dil
     */
    public function field_default_language() {
        $settings = get_option('mce_settings', $this->get_default_settings());
        $current  = $settings['default_language'] ?? 'javascript';
        echo '<select name="mce_settings[default_language]">';
        foreach ($this->supported_languages as $key => $lang) {
            $selected = selected($current, $key, false);
            echo '<option value="' . esc_attr($key) . '"' . $selected . '>' . esc_html($lang['label']) . '</option>';
        }
        echo '</select>';
    }

    /**
     * Alan: Satır numaraları
     */
    public function field_show_line_numbers() {
        $settings = get_option('mce_settings', $this->get_default_settings());
        $checked  = !empty($settings['show_line_numbers']);
        echo '<label><input type="checkbox" name="mce_settings[show_line_numbers]" value="1" ' . checked($checked, true, false) . '> ';
        echo esc_html__('Varsayılan olarak satır numaralarını göster', 'wp-code-block') . '</label>';
    }

    /**
     * Alan: Maksimum genişlik
     */
    public function field_max_width() {
        $settings = get_option('mce_settings', $this->get_default_settings());
        $value    = $settings['max_width'] ?? 750;
        echo '<input type="number" name="mce_settings[max_width]" value="' . esc_attr($value) . '" min="300" max="1200" step="50">';
        echo '<p class="description">' . esc_html__('Kod bloğunun maksimum genişliği (piksel cinsinden).', 'wp-code-block') . '</p>';
    }

    /**
     * Alan: Koyu mod desteği
     */
    public function field_dark_mode() {
        $settings = get_option('mce_settings', $this->get_default_settings());
        $current  = $settings['dark_mode_selector'] ?? 'auto';
        $options  = [
            'auto'                     => __('Otomatik (prefers-color-scheme)', 'wp-code-block'),
            'data-bs-theme'            => __('Bootstrap (data-bs-theme="dark")', 'wp-code-block'),
            'class-dark'               => __('CSS Sınıfı (.dark-mode veya .dark)', 'wp-code-block'),
            'data-theme'               => __('data-theme="dark"', 'wp-code-block'),
        ];
        echo '<select name="mce_settings[dark_mode_selector]">';
        foreach ($options as $key => $label) {
            $selected = selected($current, $key, false);
            echo '<option value="' . esc_attr($key) . '"' . $selected . '>' . esc_html($label) . '</option>';
        }
        echo '</select>';
        echo '<p class="description">' . esc_html__('Temanızın koyu mod algılama yöntemini seçin.', 'wp-code-block') . '</p>';
    }

    /**
     * Ayarlar sayfası HTML
     */
    public function settings_page_html() {
        if (!current_user_can('manage_options')) {
            return;
        }
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

            <div style="background: #fff; border: 1px solid #ccd0d4; border-radius: 4px; padding: 20px; margin: 20px 0; max-width: 800px;">
                <h2 style="margin-top: 0;"><?php esc_html_e('Kullanım', 'wp-code-block'); ?></h2>

                <h3><?php esc_html_e('Gutenberg Blokları', 'wp-code-block'); ?></h3>
                <p><?php esc_html_e('Editörde blok ekle menüsünden «Kod Bloğu» veya «Konsol Çıktısı» arayın; açıklamada «WP Code Block by Metin Melikşah» ibaresi görünür.', 'wp-code-block'); ?></p>

                <h3><?php esc_html_e('Shortcode Kullanımı', 'wp-code-block'); ?></h3>
                <p><strong><?php esc_html_e('Kod bloğu:', 'wp-code-block'); ?></strong></p>
                <pre style="background: #f1f1f1; padding: 10px; border-radius: 4px; overflow-x: auto;">[mce_code lang="java" line_numbers="true" filename="Main.java"]
public class Main {
    public static void main(String[] args) {
        System.out.println("Merhaba Dünya!");
    }
}
[/mce_code]</pre>

                <p><strong><?php esc_html_e('Konsol çıktısı:', 'wp-code-block'); ?></strong></p>
                <pre style="background: #f1f1f1; padding: 10px; border-radius: 4px; overflow-x: auto;">[mce_output title="Program Çıktısı"]
Merhaba Dünya!
[/mce_output]</pre>

                <h3><?php esc_html_e('Desteklenen Diller', 'wp-code-block'); ?></h3>
                <p>
                <?php
                $langs = [];
                foreach ($this->supported_languages as $key => $lang) {
                    $langs[] = $lang['label'] . ' (<code>' . $key . '</code>)';
                }
                echo implode(', ', $langs);
                ?>
                </p>
            </div>

            <form action="options.php" method="post">
                <?php
                settings_fields('mce_settings_group');
                do_settings_sections('wp-code-block');
                submit_button(__('Ayarları Kaydet', 'wp-code-block'));
                ?>
            </form>

            <p class="description" style="margin-top: 2em;">
                <?php
                printf(
                    wp_kses(
                        /* translators: %s: author website URL */
                        __('Bu eklenti Metin Melikşah Dermencioğlu tarafından geliştirilmiştir. <a href="%s" target="_blank" rel="noopener noreferrer">metinmeliksah.com</a>', 'wp-code-block'),
                        [
                            'a' => [
                                'href'   => [],
                                'target' => [],
                                'rel'    => [],
                            ],
                        ]
                    ),
                    esc_url(MCE_AUTHOR_WEB)
                );
                ?>
            </p>
        </div>
        <?php
    }

    /**
     * Eklenti aktivasyonu
     */
    public function activate() {
        if (!get_option('mce_settings')) {
            add_option('mce_settings', $this->get_default_settings());
        }
    }

    /**
     * Eklenti bağlantıları
     */
    public function plugin_action_links($links) {
        $settings_link = '<a href="' . admin_url('options-general.php?page=wp-code-block') . '">' . esc_html__('Ayarlar', 'wp-code-block') . '</a>';
        $web_link      = '<a href="' . esc_url(MCE_AUTHOR_WEB) . '" target="_blank" rel="noopener noreferrer">' . esc_html__('metinmeliksah.com', 'wp-code-block') . '</a>';
        array_unshift($links, $web_link);
        array_unshift($links, $settings_link);
        return $links;
    }
}

// Eklentiyi başlat
WP_Code_Block::get_instance();
