<?php
function config(string $key, $default = null) {
    static $cfg = null;
    $cfg ??= require BASE_PATH . '/app/config.php';
    $v = $cfg;
    foreach (explode('.', $key) as $k) {
        if (!is_array($v) || !array_key_exists($k, $v)) return $default;
        $v = $v[$k];
    }
    return $v;
}
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url(string $p = ''): string { return BASE_URL . '/' . ltrim($p, '/'); }
function asset(string $p): string { return url('assets/' . $p); }
function rupiah($n): string { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function wa_link(string $text = ''): string {
    return 'https://wa.me/' . config('shop.wa') . ($text !== '' ? '?text=' . rawurlencode($text) : '');
}
function product_image(array $p, string $cls = 'thumb'): string {
    $rel = 'assets/img/products/' . ($p['image'] ?? '');
    if (!empty($p['image']) && is_file(BASE_PATH . '/' . $rel)) {
        return '<img class="' . $cls . '" src="' . e(url($rel)) . '" alt="' . e($p['name']) . '" loading="lazy">';
    }
    $initial = mb_strtoupper(mb_substr(preg_replace('/^Es\s+/i', '', $p['name']), 0, 1));
    return '<div class="' . $cls . ' ph ph-' . e($p['category_slug'] ?? 'x') . '" aria-hidden="true"><span>' . e($initial) . '</span></div>';
}
