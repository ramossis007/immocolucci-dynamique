<?php
class AccueilController {
    public function index(): void {
        $bienModel = new Bien();
        
        // 👇 LE FILTRE MAGIQUE : On ne prend QUE les biens de l'agence
        $biens = $bienModel->getAll(['categorie' => 'immobilier'], 3, 0); 
        
        $bienVedette = $bienModel->getVedette(); 
        
        // Récupération de l'image de fond (si configurée)
        $pdo = Database::getInstance()->getPdo();
        $heroImage = $pdo->query("SELECT setting_value FROM settings WHERE setting_key = 'hero_image'")->fetchColumn();
        
        require __DIR__ . '/../views/pages/accueil.php';
    }
}