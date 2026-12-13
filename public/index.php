<?php
declare(strict_types=1);

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ---- Session sécurisée ----
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

// ---- Bootstrap ----
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/helpers/security.php';

// ---- Gestion d'erreurs ----
error_reporting(E_ALL);
if (defined('DEBUG') && DEBUG) {
    ini_set('display_errors', '1');
} else {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}

if (!headers_sent()) {
    header('Content-Type: text/html; charset=utf-8');
    security_headers();
}

// ---- Autoload ----
spl_autoload_register(function (string $class): void {
    foreach ([
        __DIR__ . '/../app/models/',
        __DIR__ . '/../app/controllers/',
    ] as $path) {
        $file = $path . $class . '.php';
        if (is_file($file)) { require_once $file; return; }
    }
});

// ---- Résolution de l'URI ----
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$uri = urldecode($uri);

if (defined('BASE_PATH') && BASE_PATH && strpos($uri, BASE_PATH) === 0) {
    $uri = substr($uri, strlen(BASE_PATH));
}
if (strpos($uri, '/public') === 0) {
    $uri = substr($uri, strlen('/public'));
}

$uri   = trim($uri, '/');
$parts = $uri === '' ? [] : explode('/', $uri);
$route = $parts[0] ?? '';
$httpMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// ---- Table de routage : route => [MÉTHODE => [Controller, action, nb_args]] ----
$routes = [
    ''         => ['GET'  => ['AccueilController', 'index',    0]],

    'biens'    => ['GET'  => ['BienController',    'liste',    0]],
    'bien'     => ['GET'  => ['BienController',    'detail',   1]],

    'services' => ['GET'  => ['ServiceController', 'liste',    0]],
    'service'  => ['GET'  => ['ServiceController', 'detail',   1]],

    'blog'     => ['GET'  => ['ArticleController', 'liste',    0]],
    'article'  => ['GET'  => ['ArticleController', 'detail',   1]],

    'contact'  => [
        'GET'  => ['ContactController', 'index', 0],
        'POST' => ['ContactController', 'send',  0],
    ],

    'mentions-legales' => ['GET' => ['PageController', 'mentionsLegales', 0]],
    'politique-confidentialite' => ['GET' => ['PageController', 'politiqueConfidentialite', 0]],

    'chatbot'  => [
        'GET'  => ['ChatbotController', 'index',    0],
        'POST' => ['ChatbotController', 'repondre', 0],
    ],

    'conciergerie' => ['GET' => ['BienController', 'conciergerie', 0]],
    'conciergerie/bien' => ['GET' => ['BienController', 'detailConciergerie', 1]],

    'emploi'        => ['GET' => ['OffreEmploiController', 'liste',  0]],
    'emploi-detail' => ['GET' => ['OffreEmploiController', 'detail', 1]],
    'emploi-candidature' => ['POST' => ['OffreEmploiController', 'candidature', 0]],];

// ---- Helpers locaux (fermetures pour rester dans le scope) ----
$render404 = function (): void {
    http_response_code(404);
    $view = __DIR__ . '/../app/views/pages/404.php';
    is_file($view) ? require $view : print('<h1>404 — Page introuvable</h1>');
};

$render405 = function (array $allowed): void {
    http_response_code(405);
    header('Allow: ' . implode(', ', $allowed));
    $view = __DIR__ . '/../app/views/pages/405.php';
    is_file($view) ? require $view : print('<h1>405 — Méthode non autorisée</h1>');
};

// ---- Résolution de la route ----
if (!isset($routes[$route])) {
    $render404(); exit;
}

$byMethod = $routes[$route];

if (!isset($byMethod[$httpMethod])) {
    $render405(array_keys($byMethod)); exit;
}

[$class, $action, $argCount] = $byMethod[$httpMethod];
$args = array_slice($parts, 1);

// Vérification du nombre d'arguments attendus (ex : /bien/slug → 1 arg)
if (count($args) !== $argCount) {
    $render404(); exit;
}

// ---- Exécution protégée ----
try {
    if (!class_exists($class) || !method_exists($class, $action)) {
        throw new RuntimeException("Route invalide : $class::$action");
    }
    (new $class())->$action(...$args);
} catch (Throwable $e) {
    error_log('[APP] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    if (defined('DEBUG') && DEBUG) {
        echo '<pre>' . e((string)$e) . '</pre>';
    } else {
        $view = __DIR__ . '/../app/views/pages/500.php';
        is_file($view) ? require $view : print('<h1>Erreur interne du serveur</h1>');
    }
}