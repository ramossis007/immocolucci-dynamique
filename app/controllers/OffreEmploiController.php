<?php
class OffreEmploiController {
    private OffreEmploi $offreModel;

    public function __construct() {
        $this->offreModel = new OffreEmploi();
    }

    /** Affiche la liste des offres d'emploi */
    public function liste(): void {
        $offres = $this->offreModel->getAll();
        
        $pageTitle = "Offres d'emploi & Recrutement | Immo Colucci";
        $pageDescription = "Rejoignez l'équipe Immo Colucci à Agadir. Découvrez nos offres d'emploi en conciergerie et gestion immobilière.";
        
        require __DIR__ . '/../views/emploi/liste.php';
    }

    /** Affiche le détail d'une offre */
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

    /** Traite l'envoi d'une candidature spontanée */
    public function candidature(): void {
        exigerPost();

        // Vérification CSRF
        if (!verifierCsrf($_POST['csrf_token'] ?? '')) {
            flash('error', 'Session expirée, veuillez réessayer.');
            redirect(BASE_PATH . '/public/emploi');
        }

        $nom = trim($_POST['nom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $message = trim($_POST['message'] ?? '');

        // Validation basique
        if ($nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Veuillez remplir correctement votre nom et votre email.');
            redirect(BASE_PATH . '/public/emploi');
        }

        // Gestion de l'upload du CV
        if (isset($_FILES['cv']) && $_FILES['cv']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/assets/uploads/cv/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $ext = strtolower(pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION));
            $allowed = ['pdf', 'doc', 'docx'];

            if (!in_array($ext, $allowed)) {
                flash('error', 'Format de CV non autorisé (PDF, DOC, DOCX uniquement).');
                redirect(BASE_PATH . '/public/emploi');
            }

            $filename = 'cv_' . uniqid() . '.' . $ext;
            
            if (move_uploaded_file($_FILES['cv']['tmp_name'], $uploadDir . $filename)) {
                // Insertion en BDD
                $pdo = Database::getInstance()->getPdo();
                $stmt = $pdo->prepare("INSERT INTO candidatures (nom, email, telephone, message, cv_path) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$nom, $email, $telephone, $message, $filename]);
                
                flash('success', 'Votre candidature a bien été envoyée ! Nous vous contacterons si votre profil correspond.');
            } else {
                flash('error', 'Erreur lors de l\'envoi du fichier. Veuillez réessayer.');
            }
        } else {
            flash('error', 'Veuillez joindre votre CV au format PDF ou Word.');
        }

        redirect(BASE_PATH . '/public/emploi');
    }
}