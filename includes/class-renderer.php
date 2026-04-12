<?php
/**
 * HTML Renderer Sınıfı
 * Kod blokları ve konsol çıktılarını HTML olarak render eder.
 */

if (!defined('ABSPATH')) {
    exit;
}

class MCE_Renderer {

    /**
     * Unique ID sayacı
     */
    private static $counter = 0;

    /**
     * Benzersiz ID oluştur
     */
    private function generate_id($prefix = 'mce') {
        self::$counter++;
        return $prefix . '-' . self::$counter . '-' . wp_rand(1000, 9999);
    }

    /**
     * Yalnızca baştaki/sondaki boş satırları temizle, içerik satırlarını koru.
     */
    private function trim_outer_newlines($text) {
        $text = str_replace(["\r\n", "\r"], "\n", (string) $text);
        return preg_replace('/^\n+|\n+$/', '', $text);
    }

    /**
     * Dil etiketini güzel formata çevir
     */
    private function format_language_label($language) {
        $labels = [
            'java'       => 'Java',
            'python'     => 'Python',
            'javascript' => 'JavaScript',
            'typescript' => 'TypeScript',
            'csharp'     => 'C#',
            'cpp'        => 'C++',
            'c'          => 'C',
            'php'        => 'PHP',
            'sql'        => 'SQL',
            'html'       => 'HTML',
            'css'        => 'CSS',
            'bash'       => 'Bash',
            'powershell' => 'PowerShell',
            'json'       => 'JSON',
            'xml'        => 'XML',
            'yaml'       => 'YAML',
            'markdown'   => 'Markdown',
            'ruby'       => 'Ruby',
            'go'         => 'Go',
            'rust'       => 'Rust',
            'swift'      => 'Swift',
            'kotlin'     => 'Kotlin',
            'dart'       => 'Dart',
            'r'          => 'R',
            'matlab'     => 'MATLAB',
            'scala'      => 'Scala',
            'perl'       => 'Perl',
            'lua'        => 'Lua',
            'docker'     => 'Dockerfile',
            'nginx'      => 'Nginx',
            'graphql'    => 'GraphQL',
            'scss'       => 'SCSS',
            'sass'       => 'Sass',
            'less'       => 'Less',
        ];

        return $labels[$language] ?? strtoupper($language);
    }

    /**
     * Prism.js dil sınıfını al
     */
    private function get_prism_class($language) {
        $map = [
            'csharp' => 'csharp',
            'cpp'    => 'cpp',
            'html'   => 'markup',
            'xml'    => 'markup',
        ];

        return $map[$language] ?? $language;
    }

    /**
     * Kod bloğunu render et
     */
    public function render_code($code, $language = 'javascript', $show_line_numbers = true, $filename = '', $max_width = 750) {
        $code_id     = $this->generate_id('code');
        $lang_label  = $this->format_language_label($language);
        $prism_class = $this->get_prism_class($language);
        $code        = $this->trim_outer_newlines($code);
        $escaped     = esc_html($code);
        // Prism line-numbers, isActive() ile code üzerinde bu sınıfı arar; ayrıca pre'de language-* Prism varsayılan CSS ile uyumludur.
        $code_classes = 'language-' . $prism_class;
        if ($show_line_numbers) {
            $code_classes .= ' line-numbers';
        }

        ob_start();
        ?>
        <div class="mce-code-window" style="max-width: <?php echo intval($max_width); ?>px;">
            <div class="mce-toolbar">
                <div class="mce-toolbar-left">
                    <span class="mce-dots">
                        <span class="mce-dot-red"></span>
                        <span class="mce-dot-yellow"></span>
                        <span class="mce-dot-green"></span>
                    </span>
                    <?php if (!empty($filename)) : ?>
                        <span class="mce-filename"><?php echo esc_html($filename); ?></span>
                    <?php endif; ?>
                </div>
                <div class="mce-toolbar-right">
                    <span class="mce-lang-label"><?php echo esc_html($lang_label); ?></span>
                    <button class="mce-copy-btn" data-target="<?php echo esc_attr($code_id); ?>" title="<?php esc_attr_e('Kopyala', 'wp-code-block'); ?>">
                        <svg class="mce-icon-copy" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                        <svg class="mce-icon-check" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span class="mce-copy-text"><?php esc_html_e('Kopyala', 'wp-code-block'); ?></span>
                    </button>
                </div>
            </div>
            <pre class="<?php echo esc_attr('language-' . $prism_class); ?>"><code id="<?php echo esc_attr($code_id); ?>" class="<?php echo esc_attr($code_classes); ?>"><?php echo $escaped; ?></code></pre>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Konsol çıktısını render et
     */
    public function render_console($output, $title = 'Console Output', $max_width = 750) {
        $console_id = $this->generate_id('console');
        $output     = $this->trim_outer_newlines($output);
        $escaped    = esc_html($output);

        ob_start();
        ?>
        <div class="mce-console-window" style="max-width: <?php echo intval($max_width); ?>px;">
            <div class="mce-toolbar">
                <div class="mce-toolbar-left">
                    <span class="mce-dots">
                        <span class="mce-dot-red"></span>
                        <span class="mce-dot-yellow"></span>
                        <span class="mce-dot-green"></span>
                    </span>
                </div>
                <div class="mce-toolbar-right">
                    <span class="mce-console-label">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 17 10 11 4 5"></polyline><line x1="12" y1="19" x2="20" y2="19"></line></svg>
                        <?php echo esc_html($title); ?>
                    </span>
                    <button class="mce-copy-btn" data-target="<?php echo esc_attr($console_id); ?>" title="<?php esc_attr_e('Kopyala', 'wp-code-block'); ?>">
                        <svg class="mce-icon-copy" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                        <svg class="mce-icon-check" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span class="mce-copy-text"><?php esc_html_e('Kopyala', 'wp-code-block'); ?></span>
                    </button>
                </div>
            </div>
            <pre><code id="<?php echo esc_attr($console_id); ?>"><?php echo $escaped; ?></code></pre>
        </div>
        <?php
        return ob_get_clean();
    }
}
