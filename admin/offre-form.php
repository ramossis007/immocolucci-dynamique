<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../app/models/OffreEmploi.php';
$pdo = Database::getInstance()->getPdo();

$id = (int)($_GET['id'] ?? 0);
// On ajoute les nouvelles valeurs par défaut
$offre = [
    'titre' => '', 
    'reference' => '', 
    'type_contrat' => 'CDI', 
    'statut_saisonnier' => 'permanent', 
    'lieu' => 'Agadir', 
    'description' => '', 
    'statut' => 'ouvert'
];
$erreur = '';

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM offres_emploi WHERE id = ?");
    $stmt->execute([$id]);
    $offre = $stmt->fetch();
    if (!$offre) redirect(BASE_PATH . '/admin/offres.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierCsrf($_POST['csrf_token'] ?? '')) {
        $erreur = 'Session expirée.';
    } else {
        $titre = trim($_POST['titre'] ?? '');
        if ($titre === '') {
            $erreur = 'Le titre est obligatoire.';
        } else {
            $data = [
                'titre'             => $titre,
                'reference'         => trim($_POST['reference'] ?? ''),
                'type_contrat'      => $_POST['type_contrat'] ?? 'CDI',
                'statut_saisonnier' => $_POST['statut_saisonnier'] ?? 'permanent',
                'lieu'              => trim($_POST['lieu'] ?? 'Agadir'),
                'description'       => trim($_POST['description'] ?? ''),
                'statut'            => $_POST['statut'] ?? 'ouvert',
            ];

            $offreModel = new OffreEmploi();

            if ($id > 0) {
                // Mise à jour
                $data['slug'] = $offre['slug']; 
                $data['id'] = $id;
                $sql = "UPDATE offres_emploi SET titre=:titre, reference=:reference, slug=:slug, type_contrat=:type_contrat, statut_saisonnier=:statut_saisonnier, lieu=:lieu, description=:description, statut=:statut WHERE id=:id";
                $pdo->prepare($sql)->execute($data);
            } else {
                // Création
                $data['slug'] = $offreModel->genererSlug($data['titre']);
                $sql = "INSERT INTO offres_emploi (titre, reference, slug, type_contrat, statut_saisonnier, lieu, description, statut) VALUES (:titre, :reference, :slug, :type_contrat, :statut_saisonnier, :lieu, :description, :statut)";
                $pdo->prepare($sql)->execute($data);
            }
            redirect(BASE_PATH . '/admin/offres.php?msg=ok');
        }
    }
}

$csrf = genererCsrf();
require __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <h1><?= $id > 0 ? 'Modifier' : 'Publier' ?> une offre d'emploi</h1>
    <a href="<?= BASE_PATH ?>/admin/offres.php" class="btn-primary">← Retour</a>
</div>

<?php if ($erreur): ?><div class="alert-error"><?= e($erreur) ?></div><?php endif; ?>

<form method="POST" style="background: #fff; padding: 30px; border-radius: 8px; max-width: 700px;">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

    <!-- TITRE ET RÉFÉRENCE -->
    <div class="form-row-2" style="display:grid; grid-template-columns: 2fr 1fr; gap:15px; margin-bottom: 15px;">
        <div>
            <label style="display:block; font-weight:bold; margin-bottom:5px;">Titre du poste *</label>
            <input type="text" name="titre" value="<?= e($offre['titre']) ?>" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px;">
        </div>
        <div>
            <label style="display:block; font-weight:bold; margin-bottom:5px;">Référence</label>
            <input type="text" name="reference" value="<?= e($offre['reference'] ?? '') ?>" placeholder="Ex: REF-2026-01" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px;">
        </div>
    </div>

    <!-- CONTRAT, STATUT SAISONNIER ET LIEU -->
    <div class="form-row-3" style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:15px; margin-bottom: 15px;">
        <div>
            <label style="display:block; font-weight:bold; margin-bottom:5px;">Type de contrat</label>
            <select name="type_contrat" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px;">
                <?php foreach (['CDI', 'CDD', 'Freelance', 'Stage'] as $tc): ?>
                    <option value="<?= $tc ?>" <?= ($offre['type_contrat'] ?? '') === $tc ? 'selected' : '' ?>><?= $tc ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <!-- 👇 NOUVEAU CHAMP ICI 👇 -->
            <label style="display:block; font-weight:bold; margin-bottom:5px;">Statut du poste</label>
            <select name="statut_saisonnier" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px;">
                <option value="permanent" <?= ($offre['statut_saisonnier'] ?? 'permanent') === 'permanent' ? 'selected' : '' ?>>Permanent</option>
                <option value="saisonnier" <?= ($offre['statut_saisonnier'] ?? '') === 'saisonnier' ? 'selected' : '' ?>>Saisonnier (Étudiant)</option>
            </select>
        </div>
        <div>
            <label style="display:block; font-weight:bold; margin-bottom:5px;">Lieu</label>
            <input type="text" name="lieu" value="<?= e($offre['lieu']) ?>" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px;">
        </div>
    </div>

    <div class="form-row" style="margin-bottom: 15px;">
        <label style="display:block; font-weight:bold; margin-bottom:5px;">Description du poste</label>
        <textarea name="description" rows="8" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px;"><?= e($offre['description']) ?></textarea>
    </div>

    <div class="form-row" style="margin-bottom: 20px;">
        <label style="display:block; font-weight:bold; margin-bottom:5px;">Statut de l'annonce</label>
        <select name="statut" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px;">
            <option value="ouvert" <?= $offre['statut'] === 'ouvert' ? 'selected' : '' ?>>Ouvert (Visible sur le site)</option>
            <option value="ferme" <?= $offre['statut'] === 'ferme' ? 'selected' : '' ?>>Fermé (Masqué)</option>
        </select>
    </div>

    <button type="submit" class="btn-primary">💾 Enregistrer l'offre</button>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>