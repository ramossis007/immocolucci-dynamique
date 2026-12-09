<?php
declare(strict_types=1);

class BienController {
    private Bien $bienModel;

    public function __construct() {
        $this->bienModel = new Bien();
    }

    public function liste(): void {
        // 👇 FILTRE STRICT POUR L'AGENCE
        $filtres = array_filter([
            'categorie'   => 'immobilier',
            'transaction' => $_GET['transaction'] ?? null,
            'type'        => $_GET['type']        ?? null,
            'quartier'    => $_GET['quartier']    ?? null,
            'prix_max'    => $_GET['prix_max']    ?? null,
        ]);

        $page    = max(1, (int)($_GET['page'] ?? 1));
        $limit   = BIENS_PAR_PAGE;
        $total   = $this->bienModel->countAll($filtres);
        $nbPages = max(1, (int)ceil($total / $limit));
        $page    = min($page, $nbPages);
        $offset  = ($page - 1) * $limit;

        $biens = $this->bienModel->getAll($filtres, $limit, $offset);

        $pageTitle = "Nos Biens Immobiliers à Agadir | Immo Colucci";
        $pageDescription = "Parcourez notre catalogue de biens à vendre et à louer à Agadir.";

        require __DIR__ . '/../views/biens/liste.php';
    }

    public function detail($slug): void {
        $bien = $this->bienModel->getBySlug($slug);
        if (!$bien) {
            http_response_code(404);
            require __DIR__ . '/../views/pages/404.php';
            return;
        }
        
        $medias      = $this->bienModel->getMedias((int)$bien['id']);
        $equipements = json_decode($bien['equipements'] ?? '[]', true);
        $proximites  = json_decode($bien['proximites']  ?? '[]', true);

        // 👇 AJOUT ICI : Préparation de l'image pour le partage (Open Graph)
        $ogImage = BASE_PATH . '/public/assets/img/placeholder.png'; // Image par défaut
        if (!empty($medias) && !empty($medias[0]['chemin'])) {
            // On prend la première photo du bien
            $ogImage = BASE_PATH . '/public/assets/img/uploads/biens/' . $medias[0]['chemin'];
        }

        // 👇 LE TRI SE FAIT ICI : Si c'est une conciergerie
        if (isset($bien['categorie']) && $bien['categorie'] === 'conciergerie') {
            $pageTitle = e($bien['titre']) . " | Conciergerie Immo Colucci";
            $pageDescription = mb_substr(strip_tags($bien['description'] ?? ''), 0, 160);
            
            // On affiche la page de réservation
            require __DIR__ . '/../views/conciergerie/detail.php';
            return; 
        }

        // Sinon, c'est un bien classique de l'agence
        $pageTitle = e($bien['titre']) . " | Immo Colucci";
        $pageDescription = mb_substr(strip_tags($bien['description'] ?? ''), 0, 160);

        require __DIR__ . '/../views/biens/detail.php';
    }

    public function conciergerie(): void {
        $filtres = ['categorie' => 'conciergerie'];
        $biens = $this->bienModel->getAll($filtres, 20, 0);
        $total = $this->bienModel->countAll($filtres);
        
        $pageTitle = "Nos Locations Saisonnières à Agadir | Immo Colucci";
        $pageDescription = "Découvrez notre sélection de villas et riads en gestion locative à Agadir pour vos vacances.";

        // On charge la vue dédiée à la liste
        require __DIR__ . '/../views/conciergerie/liste.php';
    }
}