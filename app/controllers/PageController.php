<?php
class PageController {
    public function mentionsLegales(): void {
        $pageTitle = "Mentions Légales | Immo Colucci";
        $pageDescription = "Mentions légales du site Immo Colucci, agence immobilière à Agadir.";
        require __DIR__ . '/../views/pages/mentions-legales.php';
    }

    public function politiqueConfidentialite(): void {
        $pageTitle = "Politique de Confidentialité | Immo Colucci";
        $pageDescription = "Politique de confidentialité et traitement des données personnelles.";
        require __DIR__ . '/../views/pages/politique-confidentialite.php';
    }
}