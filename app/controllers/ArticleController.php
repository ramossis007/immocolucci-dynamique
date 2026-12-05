<?php
declare(strict_types=1);

class ArticleController {
    private Article $articleModel;

    public function __construct() {
        $this->articleModel = new Article();
    }

    public function liste(): void {
        $articles = $this->articleModel->getAll();

        // 👇 AJOUTEZ CES LIGNES ICI (avant le require)
        $pageTitle = "Blog Immobilier - Conseils et Actualités à Agadir | Immo Colucci";
        $pageDescription = "Retrouvez nos conseils, actualités et tendances de l'immobilier à Agadir. Achat, vente, location et gestion de biens.";

        require __DIR__ . '/../views/articles/liste.php';
    }

    public function detail($slug): void {
        $article = $this->articleModel->getBySlug($slug);
        if (!$article) {
            http_response_code(404);
            require __DIR__ . '/../views/pages/404.php';
            return;
        }

        // 👇 AJOUTEZ CES LIGNES ICI (avant le require)
        $pageTitle = e($article['titre']) . " | Blog Immo Colucci";
        $pageDescription = mb_substr(strip_tags($article['extrait'] ?? $article['contenu'] ?? ''), 0, 160);

        require __DIR__ . '/../views/articles/detail.php';
    }
}