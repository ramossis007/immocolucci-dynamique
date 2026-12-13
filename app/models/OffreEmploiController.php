<?php
class OffreEmploiController {
    private OffreEmploi $offreModel;

    public function __construct() {
        $this->offreModel = new OffreEmploi();
    }

    public function liste(): void {
        $offres = $this->offreModel->getAll();
        
        $pageTitle = "Offres d'emploi & Recrutement | Immo Colucci";
        $pageDescription = "Rejoignez l'équipe Immo Colucci à Agadir. Découvrez nos offres d'emploi en conciergerie et gestion immobilière.";
        
        require __DIR__ . '/../views/emploi/liste.php';
    }

    public function detail($slug): void {
        $offre = $this->offreModel->getBySlug($slug);
        if (!$offre) {
            http_response_code(404);
            require __DIR__ . '/../views/pages/404.php';
            return;
        }

        $pageTitle = e($offre['titre']) . " | Recrutement Immo Colucci";
        $pageDescription = mb_substr(strip_tags($offre['description']), 0, 160);

        require __DIR__ . '/../views/emploi/detail.php';
    }
}