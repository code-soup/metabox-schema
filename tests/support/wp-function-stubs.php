<?php
/**
 * Minimal WordPress function stubs for unit and integration tests.
 *
 * @package CodeSoup\MetaboxSchema\Tests
 */

declare(strict_types=1);

if (! function_exists('apply_filters')) {
    /**
     * @param mixed ...$args
     */
    function apply_filters(string $hook, mixed $value, mixed ...$args): mixed
    {
        if (isset($GLOBALS['wp_test_filters'][$hook]) && is_array($GLOBALS['wp_test_filters'][$hook])) {
            foreach ($GLOBALS['wp_test_filters'][$hook] as $callback) {
                if (is_callable($callback)) {
                    $value = $callback($value, ...$args);
                }
            }
        }

        return $value;
    }
}

if (! function_exists('add_filter')) {
    /**
     * @param callable $callback
     */
    function add_filter(string $hook, callable $callback, int $priority = 10, int $accepted_args = 1): true
    {
        $GLOBALS['wp_test_filters'][$hook][] = $callback;

        return true;
    }
}

if (! function_exists('wp_test_reset_hooks')) {
    function wp_test_reset_hooks(): void
    {
        $GLOBALS['wp_test_actions_done']    = array();
        $GLOBALS['wp_test_actions_doing']     = array();
        $GLOBALS['wp_test_action_callbacks'] = array();
        $GLOBALS['wp_test_filters']           = array();
        $GLOBALS['wp_test_enqueued']          = array(
            'media'   => false,
            'styles'  => array(),
            'scripts' => array(),
        );
    }
}

if (! isset($GLOBALS['wp_test_actions_done'])) {
    wp_test_reset_hooks();
}

if (! function_exists('__')) {
    function __(string $text, ?string $domain = null): string
    {
        return $text;
    }
}

if (! function_exists('sanitize_key')) {
    function sanitize_key(string $key): string
    {
        $key = strtolower($key);
        return (string) preg_replace('/[^a-z0-9_\-]/', '', $key);
    }
}

if (! function_exists('sanitize_text_field')) {
    function sanitize_text_field(string $str): string
    {
        return trim(strip_tags($str));
    }
}

if (! function_exists('sanitize_textarea_field')) {
    function sanitize_textarea_field(string $str): string
    {
        return sanitize_text_field($str);
    }
}

if (! function_exists('sanitize_email')) {
    function sanitize_email(string $email): string
    {
        $email = trim($email);
        return filter_var($email, FILTER_SANITIZE_EMAIL) ?: '';
    }
}

if (! function_exists('is_email')) {
    function is_email(string $email): string|false
    {
        $filtered = filter_var($email, FILTER_VALIDATE_EMAIL);
        return false !== $filtered ? (string) $filtered : false;
    }
}

if (! function_exists('esc_url_raw')) {
    function esc_url_raw(string $url): string
    {
        return filter_var($url, FILTER_SANITIZE_URL) ?: '';
    }
}

if (! function_exists('wp_http_validate_url')) {
    function wp_http_validate_url(string $url): string|false
    {
        $url = trim($url);
        if ('' === $url) {
            return false;
        }
        if (! preg_match('#^https?://#i', $url)) {
            return false;
        }
        return filter_var($url, FILTER_VALIDATE_URL) ?: false;
    }
}

if (! function_exists('sanitize_html_class')) {
    function sanitize_html_class(string $class): string
    {
        return (string) preg_replace('/[^a-zA-Z0-9_-]/', '', $class);
    }
}

if (! function_exists('absint')) {
    function absint($maybeint): int
    {
        return abs((int) $maybeint);
    }
}

if (! function_exists('esc_attr')) {
    function esc_attr(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
}

if (! function_exists('esc_html')) {
    function esc_html(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
}

if (! function_exists('esc_textarea')) {
    function esc_textarea(string $text): string
    {
        return esc_html($text);
    }
}

if (! function_exists('checked')) {
    function checked(mixed $checked, mixed $current = true, bool $echo = true): string
    {
        $result = $checked === $current ? ' checked="checked"' : '';
        if ($echo) {
            echo $result;
        }
        return $result;
    }
}

if (! function_exists('selected')) {
    function selected(mixed $selected, mixed $current = true, bool $echo = true): string
    {
        $result = (string) $selected === (string) $current ? ' selected="selected"' : '';
        if ($echo) {
            echo $result;
        }
        return $result;
    }
}

if (! function_exists('wp_kses')) {
    /**
     * @param array<string, array<string, bool>> $allowed_html
     */
    function wp_kses(string $content, array $allowed_html): string
    {
        return strip_tags($content);
    }
}

if (! function_exists('did_action')) {
    function did_action(string $hook): int
    {
        return ! empty($GLOBALS['wp_test_actions_done'][$hook]) ? 1 : 0;
    }
}

if (! function_exists('doing_action')) {
    function doing_action(?string $hook = null): bool
    {
        if (null === $hook) {
            return ! empty($GLOBALS['wp_test_actions_doing']);
        }

        return ! empty($GLOBALS['wp_test_actions_doing'][$hook]);
    }
}

if (! function_exists('add_action')) {
    function add_action(string $hook, callable $callback, int $priority = 10, int $accepted_args = 1): true
    {
        $GLOBALS['wp_test_action_callbacks'][$hook][] = $callback;

        return true;
    }
}

if (! function_exists('wp_test_fire_action')) {
    function wp_test_fire_action(string $hook): void
    {
        $GLOBALS['wp_test_actions_doing'][$hook] = true;
        if (! empty($GLOBALS['wp_test_action_callbacks'][$hook])) {
            foreach ($GLOBALS['wp_test_action_callbacks'][$hook] as $callback) {
                $callback($hook);
            }
        }
        $GLOBALS['wp_test_actions_done'][$hook] = true;
        unset($GLOBALS['wp_test_actions_doing'][$hook]);
    }
}

if (! function_exists('wp_enqueue_media')) {
    function wp_enqueue_media(): void
    {
        $GLOBALS['wp_test_enqueued']['media'] = true;
    }
}

if (! function_exists('wp_enqueue_style')) {
    function wp_enqueue_style(string $handle, string $src = '', array $deps = array(), $ver = false, string $media = 'all'): void
    {
        $GLOBALS['wp_test_enqueued']['styles'][$handle] = $src;
    }
}

if (! function_exists('wp_enqueue_script')) {
    function wp_enqueue_script(string $handle, string $src = '', array $deps = array(), $ver = false, bool $in_footer = false): void
    {
        $GLOBALS['wp_test_enqueued']['scripts'][$handle] = $src;
    }
}

if (! function_exists('wp_normalize_path')) {
    function wp_normalize_path(string $path): string
    {
        $path = str_replace('\\', '/', $path);
        $path = preg_replace('|/+|', '/', $path);

        return (string) $path;
    }
}

if (! function_exists('plugins_url')) {
    function plugins_url(string $path = '', string $plugin = ''): string
    {
        $file = '' !== $plugin ? $plugin : ($GLOBALS['wp_test_plugin_file'] ?? __FILE__);

        return 'http://plugins.example/' . ltrim(dirname($path !== '' ? $path : $file), '/');
    }
}

if (! function_exists('plugin_dir_url')) {
    function plugin_dir_url(string $file): string
    {
        return trailingslashit(plugins_url('', $file));
    }
}

if (! function_exists('content_url')) {
    function content_url(string $path = ''): string
    {
        return 'http://content.example/wp-content' . ('' !== $path ? $path : '');
    }
}

if (! function_exists('trailingslashit')) {
    function trailingslashit(string $string): string
    {
        return rtrim($string, '/\\') . '/';
    }
}

if (! function_exists('get_template_directory')) {
    function get_template_directory(): string
    {
        return $GLOBALS['wp_test_template_directory'] ?? '/wp-content/themes/parent';
    }
}

if (! function_exists('get_stylesheet_directory')) {
    function get_stylesheet_directory(): string
    {
        return $GLOBALS['wp_test_stylesheet_directory'] ?? get_template_directory();
    }
}

if (! function_exists('get_template_directory_uri')) {
    function get_template_directory_uri(): string
    {
        return $GLOBALS['wp_test_template_directory_uri'] ?? 'http://content.example/wp-content/themes/parent';
    }
}

if (! function_exists('get_stylesheet_directory_uri')) {
    function get_stylesheet_directory_uri(): string
    {
        return $GLOBALS['wp_test_stylesheet_directory_uri'] ?? get_template_directory_uri();
    }
}

if (! function_exists('wp_editor')) {
    function wp_editor(string $content, string $editor_id, array $settings = array()): void
    {
        printf(
            '<textarea id="%s" name="%s" rows="%d">%s</textarea>',
            esc_attr($editor_id),
            esc_attr((string) ($settings['textarea_name'] ?? $editor_id)),
            (int) ($settings['textarea_rows'] ?? 5),
            esc_textarea($content)
        );
    }
}