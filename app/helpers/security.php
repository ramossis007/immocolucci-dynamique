<?php
/**
 * Module de sécurité — CSRF, autorisation, rate limiting.
 * ⚠️ NE PAS définir e() ici : il est déjà dans helpers/functions.php.
 */

function verifierConnexion(): void {
    if (empty($_SESSION['utilisateur_id'])) {
        redirect(BASE_PATH . '/admin/login.php');
    }
}

function verifierRole(array $rolesAutorises = []): void {
    verifierConnexion();
    $role = $_SESSION['utilisateur_role'] ?? '';
    if ($rolesAutorises && !in_array($role, $rolesAutorises, true)) {
        error_log('[SECU] Accès refusé — rôle=' . $role);
        http_response_code(403);
        $view = dirname(__DIR__) . '/views/pages/403.php';
        is_file($view) ? require $view : print('<h1>403 — Accès refusé</h1>');
        exit;
    }
}

function genererCsrf(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifierCsrf(?string $token): bool {
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function exigerPost(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        print('<h1>405 — Méthode non autorisée</h1>');
        exit;
    }
}

// ===== Rate limiting (par IP, stockage fichier) =====
// ⚠️ Protège storage/throttle/ contre l'accès web :
//    ajoute un .htaccess contenant « Require all denied » dans storage/throttle/

function _throttleFichier(string $cle): string {
    $dir = dirname(__DIR__) . '/storage/throttle';
    if (!is_dir($dir)) @mkdir($dir, 0775, true);
    return $dir . '/' . hash('sha256', $cle) . '.json';
}

function _throttleLire(string $fichier): array {
    $defaut = ['tentatives' => 0, 'premiere' => 0, 'bloque_jusqu' => 0];
    if (!is_file($fichier)) return $defaut;
    $j = json_decode((string)@file_get_contents($fichier), true);
    return is_array($j) ? array_merge($defaut, $j) : $defaut;
}

/**
 * Secondes restantes de blocage, 0 si non bloqué.
 * @param int $max     Ignoré (conservé pour compat. ascendante)
 * @param int $fenetre Ignoré (conservé pour compat. ascendante)
 */
function throttleRestant(string $cle, int $max = 5, int $fenetre = 900): int {
    $d = _throttleLire(_throttleFichier($cle));
    return max(0, (int)($d['bloque_jusqu'] - time()));
}

function throttleEchec(string $cle, int $max = 5, int $fenetre = 900): void {
    $f = _throttleFichier($cle);
    $d = _throttleLire($f);
    if ($d['premiere'] > 0 && (time() - $d['premiere']) > $fenetre) {
        $d = ['tentatives' => 0, 'premiere' => 0, 'bloque_jusqu' => 0];
    }
    $d['tentatives']++;
    if ($d['premiere'] === 0) $d['premiere'] = time();
    if ($d['tentatives'] >= $max) {
        $d['bloque_jusqu'] = time() + $fenetre;
        $d['tentatives'] = 0;
        $d['premiere'] = 0;
    }
    file_put_contents($f, json_encode($d), LOCK_EX);
}

function throttleSucces(string $cle): void {
    $f = _throttleFichier($cle);
    if (is_file($f)) @unlink($f);
}