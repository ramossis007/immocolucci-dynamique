<?php
require_once __DIR__ . '/includes/auth.php';
$pdo = Database::getInstance()->getPdo();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$article = ['titre' => '', 'extrait' => '', 'contenu' => '', 'statut' => 'brouillon', 'image' => ''];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$id]);
    $article = $stmt->fetch();
    if (!$article) { die("Article introuvable."); }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierCsrf($_POST['csrf_token'] ?? '')) { die("Erreur CSRF."); }
    
    $titre = trim($_POST['titre']);
    $extrait = trim($_POST['extrait']);
    $contenu = trim($_POST['contenu']);
    $statut = $_POST['statut'] === 'publie' ? 'publie' : 'brouillon';
    $slug = slugify($titre);
    
    // Gestion de l'image uploadée
    $imagePath = $article['image']; // Garde l'ancienne image par défaut
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../public/assets/img/uploads/articles/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true); // Crée le dossier s'il n'existe pas
        
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = uniqid('art_') . '.' . $ext; // Nom unique
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
            $imagePath = $filename;
        }
    }

    if ($id) {
        $stmt = $pdo->prepare("UPDATE articles SET titre=?, slug=?, extrait=?, contenu=?, statut=?, image=? WHERE id=?");
        $stmt->execute([$titre, $slug, $extrait, $contenu, $statut, $imagePath, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO articles (titre, slug, extrait, contenu, statut, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$titre, $slug, $extrait, $contenu, $statut, $imagePath]);
    }
    redirect(BASE_PATH . '/admin/articles.php?msg=saved');
}

$csrf = genererCsrf();
require __DIR__ . '/includes/header.php';
?>

<h1><?= $id ? 'Modifier' : 'Ajouter' ?> un article</h1>

<!-- ATTENTION : enctype="multipart/form-data" est OBLIGATOIRE pour les fichiers -->
<form method="POST" enctype="multipart/form-data" style="background:#fff; padding:20px; border-radius:8px; max-width:600px; margin-top:20px;">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
    
    <div style="margin-bottom:15px;">
        <label style="display:block; font-weight:bold; margin-bottom:5px;">Image de couverture (JPG, PNG)</label>
        <?php if (!empty($article['image'])): ?>
            <img src="<?= BASE_PATH ?>/public/assets/img/uploads/<?= e($article['image']) ?>" style="width:100px; margin-bottom:10px; border-radius:4px;">
        <?php endif; ?>
        <input type="file" name="image" accept="image/*" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;">
    </div>

    <div style="margin-bottom:15px;">
        <label style="display:block; font-weight:bold; margin-bottom:5px;">Titre</label>
        <input type="text" name="titre" value="<?= e($article['titre']) ?>" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;">
    </div>

    <div style="margin-bottom:15px;">
        <label style="display:block; font-weight:bold; margin-bottom:5px;">Extrait (résumé)</label>
        <textarea name="extrait" rows="2" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;"><?= e($article['extrait']) ?></textarea>
    </div>
    
    <div style="margin-bottom:15px;">
        <label style="display:block; font-weight:bold; margin-bottom:5px;">Contenu</label>
        <textarea name="contenu" rows="8" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;"><?= e($article['contenu']) ?></textarea>
    </div>

    <div style="margin-bottom:20px;">
        <label style="display:block; font-weight:bold; margin-bottom:5px;">Statut</label>
        <select name="statut" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;">
            <option value="brouillon" <?= $article['statut'] === 'brouillon' ? 'selected' : '' ?>>Brouillon</option>
            <option value="publie" <?= $article['statut'] === 'publie' ? 'selected' : '' ?>>Publié</option>
        </select>
    </div>

    <button type="submit" class="btn-primary">Enregistrer</button>
    <a href="articles.php" style="margin-left:10px;">Annuler</a>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>