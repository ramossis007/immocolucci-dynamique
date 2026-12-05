<?php
declare(strict_types=1);

class ServiceController {
    private Service $serviceModel;

    public function __construct() {
        $this->serviceModel = new Service();
    }

    public function liste(): void {
        $services = $this->serviceModel->getAll();

        // 👇 AJOUTEZ CES LIGNES ICI (avant le require)
        $pageTitle = "Nos Services Immobiliers et Conciergerie | Immo Colucci";
        $pageDescription = "Découvrez nos services de conciergerie, gestion locative et transaction immobilière à Agadir.";

        require __DIR__ . '/../views/services/liste.php';
    }

    public function detail($slug): void {
        $service = $this->serviceModel->getBySlug($slug);
        if (!$service) {
            http_response_code(404);
            require __DIR__ . '/../views/pages/404.php';
            return;
        }

        // 👇 AJOUTEZ CES LIGNES ICI (avant le require)
        $pageTitle = e($service['titre']) . " | Immo Colucci";
        $pageDescription = mb_substr(strip_tags($service['description'] ?? $service['description_courte'] ?? ''), 0, 160);

        require __DIR__ . '/../views/services/detail.php';
    }
}