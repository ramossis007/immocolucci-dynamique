<?php

function slugify(string $text): string {
    // ... (votre code slugify existant)
    $accents = [
        'à'=>'a','â'=>'a','ä'=>'a','á'=>'a','ã'=>'a','å'=>'a',
        'è'=>'e','é'=>'e','ê'=>'e','ë'=>'e',
        'ì'=>'i','í'=>'i','î'=>'i','ï'=>'i',
        'ò'=>'o','ó'=>'o','ô'=>'o','ö'=>'o','õ'=>'o',
        'ù'=>'u','ú'=>'u','û'=>'u','ü'=>'u',
        'ý'=>'y','ÿ'=>'y',
        'ç'=>'c','ñ'=>'n',
        'À'=>'a','Â'=>'a','Ä'=>'a','Á'=>'a','Ã'=>'a','Å'=>'a',
        'È'=>'e','É'=>'e','Ê'=>'e','Ë'=>'e',
        'Ì'=>'i','Í'=>'i','Î'=>'i','Ï'=>'i',
        'Ò'=>'o','Ó'=>'o','Ô'=>'o','Ö'=>'o','Õ'=>'o',
        'Ù'=>'u','Ú'=>'u','Û'=>'u','Ü'=>'u',
        'Ý'=>'y','Ç'=>'c','Ñ'=>'n',
    ];
    $text = strtr($text, $accents);
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

function formatPrix(float $prix): string {
    return number_format($prix, 0, ',', ' ') . ' DH';
}

// ⚠️ UNE SEULE FONCTION REDIRECT
function redirect(string $url, int $code = 302): void {
    if (!headers_sent()) {
        http_response_code($code);
        header('Location: ' . $url);
    }
    exit;
}

function jsonResponse(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string {
    // On ajoute /public/ pour que les liens fonctionnent avec XAMPP
    return rtrim(BASE_PATH, '/') . '/public/' . ltrim($path, '/');
}

function asset(string $path): string {
    return url('assets/' . ltrim($path, '/'));
}

function img(string $src, string $alt, bool $priority = false, ?int $width = null, ?int $height = null): string {
    $attrs = sprintf(
        'loading="%s" fetchpriority="%s" decoding="async"',
        $priority ? 'eager' : 'lazy',
        $priority ? 'high'  : 'auto'
    );
    if ($width !== null && $height !== null) {
        $attrs .= sprintf(' width="%d" height="%d"', $width, $height);
    }
    return sprintf('<img src="%s" alt="%s" %s>', e(asset($src)), e($alt), $attrs);
}
function security_headers(): void {
    if (headers_sent()) return;
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
}

function imageUrl(?string $filename): string {
    // Image par défaut si la base de données est vide
    $placeholder = BASE_PATH . '/public/assets/img/placeholder.png';
    
    if (empty($filename)) {
        return $placeholder;
    }

    // Si c'est déjà un lien internet complet (ex: https://...)
    if (preg_match('#^https?://#i', $filename)) {
        return $filename;
    }

    // Si le chemin commence par un slash, on l'utilise tel quel
    if (strpos($filename, '/') === 0) {
        return BASE_PATH . '/public' . $filename;
    }

    // Sinon, on ajoute le chemin de base du dossier d'upload défini dans config.php
    return BASE_PATH . '/public/assets/img/uploads/' . ltrim($filename, '/');
}

/**
 * Gère les messages flash (messages d'une seule fois, ex: "Message envoyé !")
 */
function flash(string $key, ?string $message = null): ?string {
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    $msg = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $msg;
}