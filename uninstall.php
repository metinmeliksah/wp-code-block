<?php
/**
 * WP Code Block by Metin Melikşah — kaldırma betiği.
 *
 * @link https://metinmeliksah.com/
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('mce_settings');
