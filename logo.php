<?php
// logo.php - Centralized logo generation

// Load color palettes
require_once SHARED_ROOT . '/color_palettes.php';
// $color_palettes is now defined from the included file

// --- ЛОГИКА ВЫБОРА ЦВЕТА (СИНХРОНИЗИРОВАНА С INDEX.PHP) ---
// Use global variables from bootstrap
$theme_index = $GLOBALS['theme_index'] ?? 0;
$color_palettes_global = $GLOBALS['color_palettes'] ?? $color_palettes;
$current_palette = $color_palettes_global[$theme_index] ?? $color_palettes_global[0];

// Get site root for cache
$site_root = defined('SITE_ROOT') ? SITE_ROOT : (__DIR__ . '/../..');
// --- КОНЕЦ ЛОГИКИ ВЫБОРА ЦВЕТА ---


// --- НАСТРОЙКИ НА ОСНОВЕ ПАЛИТРЫ ---
$logo_width = 200;
$logo_height = 60;
$font_path = (defined('TEMPLATES_ROOT') ? TEMPLATES_ROOT : __DIR__ . '/../templates') . '/default/assets/fonts/FunnelDisplay-VariableFont_wght.ttf';
$font_size = 20;
$gradient_color_1 = $current_palette['grad1'] ?? '#6366f1';
$gradient_color_2 = $current_palette['grad2'] ?? '#8b5cf6';
$text_color = $current_palette['text'] ?? '#ffffff';
$shadow_color = '#000000';
$cache_dir = $site_root . '/cache';


// --- Функции-помощники ---
function hex_to_rgb($hex) {
    $hex = str_replace('#', '', $hex);
    if (strlen($hex) == 3) {
        $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
        $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
        $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
    } else {
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
    }
    return ['r' => $r, 'g' => $g, 'b' => $b];
}

// --- ОСНОВНАЯ ЛОГИКА ---

$domain = $_SERVER['HTTP_HOST'] ?? 'localhost';
if (!is_dir($cache_dir)) {
    @mkdir($cache_dir, 0775, true);
}

// Ключ кэша теперь зависит от домена и выбранной палитры
$cache_key = md5($domain . $gradient_color_1 . $gradient_color_2 . $text_color);
$cache_file = $cache_dir . '/logo_' . $cache_key . '.png';

if (file_exists($cache_file)) {
    header('Content-Type: image/png');
    readfile($cache_file);
    exit;
}

if (!file_exists($font_path)) {
    header("HTTP/1.1 500 Internal Server Error");
    die('Error: Font file not found at ' . $font_path);
}

// Создаем изображение
$image = imagecreatetruecolor($logo_width, $logo_height);
imagesavealpha($image, true);
imagealphablending($image, false);

// Рисуем градиентный фон
$start_rgb = hex_to_rgb($gradient_color_1);
$end_rgb = hex_to_rgb($gradient_color_2);
for ($i = 0; $i < $logo_height; $i++) {
    $r = (int)($start_rgb['r'] + ($i * ($end_rgb['r'] - $start_rgb['r']) / $logo_height));
    $g = (int)($start_rgb['g'] + ($i * ($end_rgb['g'] - $start_rgb['g']) / $logo_height));
    $b = (int)($start_rgb['b'] + ($i * ($end_rgb['b'] - $start_rgb['b']) / $logo_height));
    $color = imagecolorallocate($image, $r, $g, $b);
    imageline($image, 0, $i, $logo_width, $i, $color);
}

// Рисуем текст
$text = ucfirst(explode('.', $domain)[0]);
$text_rgb = hex_to_rgb($text_color);
$shadow_rgb = hex_to_rgb($shadow_color);
$text_color_gd = imagecolorallocatealpha($image, $text_rgb['r'], $text_rgb['g'], $text_rgb['b'], 0);
$shadow_color_gd = imagecolorallocatealpha($image, $shadow_rgb['r'], $shadow_rgb['g'], $shadow_rgb['b'], 60);
imagealphablending($image, true);
$bbox = imagettfbbox($font_size, 0, $font_path, $text);
$text_width = $bbox[2] - $bbox[0];
$text_height = $bbox[1] - $bbox[7];
$x = ($logo_width - $text_width) / 2;
$y = ($logo_height + $text_height) / 2;
imagettftext($image, $font_size, 0, $x + 1, $y + 1, $shadow_color_gd, $font_path, $text);
imagettftext($image, $font_size, 0, $x, $y, $text_color_gd, $font_path, $text);

// Сохраняем изображение в кэш
imagepng($image, $cache_file);

header('Content-Type: image/png');
imagepng($image);

imagedestroy($image);
exit;