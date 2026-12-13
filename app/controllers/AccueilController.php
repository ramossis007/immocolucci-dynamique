<?php
class AccueilController {
    public function index(): void {
        $bienModel = new Bien();
        
        // On ne prend QUE les biens de l'agence
        $biens = $bienModel->getAll(['categorie' => 'immobilier'], 3, 0); 
        $bienVedette = $bienModel->getVedette(); 
        
        // 👇 RÉCUPÉRATION DE L'IMAGE DE FOND DEPUIS LA BDD
        $pdo = Database::getInstance()->getPdo();
        $heroImage = $pdo->query("SELECT setting_value FROM settings WHERE setting_key = 'hero_image'")->fetchColumn();
        
        // Si jamais l'image n'est pas définie, on met une image par défaut
        if (!$heroImage) {
            $heroImage = 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=1920&q=80';
        }

        require __DIR__ . '/../views/pages/accueil.php';
    }
}