<?php
// On indique au navigateur que c'est du XML
header('Content-Type: application/xml; charset=utf-8');

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/config/database.php';

$pdo = Database::getInstance()->getPdo();

// On définit l'URL de base de votre site (à remplacer par le vrai domaine en production)
$baseUrl = 'http://localhost:8080/immocolucci_dynamique';

echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

// --- 1. Pages Statiques ---
$staticPages = [
    '/public/' => '1.0',
    '/public/biens' => '0.9',
    '/public/conciergerie' => '0.9',
    '/public/services' => '0.8',
    '/public/blog' => '0.8',
    '/public/contact' => '0.7',
];

foreach ($staticPages as $path => $priority) {
    echo '<url>';
    echo '<loc>' . $baseUrl . $path . '</loc>';
    echo '<priority>' . $priority . '</priority>';
    echo '<changefreq>weekly</changefreq>';
    echo '</url>';
}

// --- 2. Les Biens (Agence & Conciergerie) ---
$biens = $pdo->query("SELECT slug, created_at FROM biens WHERE publie = 1")->fetchAll();
foreach ($biens as $b) {
    echo '<url>';
    echo '<loc>' . $baseUrl . '/public/bien/' . htmlspecialchars($b['slug']) . '</loc>';
    echo '<lastmod>' . date('Y-m-d', strtotime($b['created_at'])) . '</lastmod>';
    echo '<priority>0.9</priority>';
    echo '<changefreq>weekly</changefreq>';
    echo '</url>';
}

// --- 3. Les Services ---
$services = $pdo->query("SELECT slug FROM services WHERE publie = 1")->fetchAll();
foreach ($services as $s) {
    echo '<url>';
    echo '<loc>' . $baseUrl . '/public/service/' . htmlspecialchars($s['slug']) . '</loc>';
    echo '<priority>0.8</priority>';
    echo '<changefreq>monthly</changefreq>';
    echo '</url>';
}

// --- 4. Les Articles de Blog ---
$articles = $pdo->query("SELECT slug, created_at FROM articles WHERE statut = 'publie'")->fetchAll();
foreach ($articles as $a) {
    echo '<url>';
    echo '<loc>' . $baseUrl . '/public/article/' . htmlspecialchars($a['slug']) . '</loc>';
    echo '<lastmod>' . date('Y-m-d', strtotime($a['created_at'])) . '</lastmod>';
    echo '<priority>0.7</priority>';
    echo '<changefreq>monthly</changefreq>';
    echo '</url>';
}

echo '</urlset>';