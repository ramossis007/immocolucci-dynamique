<?php
require_once __DIR__ . '/includes/auth.php';
$pdo = Database::getInstance()->getPdo();

$id = (int)($_GET['id'] ?? 0);
$avis = ['nom' => '', 'ville' => '', 'texte' => '', 'note' => 5];

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM avis WHERE id = ?");
    $stmt->execute([$id]);
    $avis = $stmt->fetch();
    if (!$avis) redirect(BASE_PATH . '/admin/avis.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierCsrf($_POST['csrf_token'] ?? '')) die("Erreur CSRF.");
    
    $nom = trim($_POST['nom'] ?? '');
    $ville = trim($_POST['ville'] ?? '');
    $texte = trim($_POST['texte'] ?? '');
    $note = (int)($_POST['note'] ?? 5);

    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE avis SET nom=?, ville=?, texte=?, note=? WHERE id=?");
        $stmt->execute([$nom, $ville, $texte, $note, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO avis (nom, ville, texte, note) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $ville, $texte, $note]);
    }
    redirect(BASE_PATH . '/admin/avis.php?msg=ok');
}

$csrf = genererCsrf();
require __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <h1><?= $id > 0 ? 'Modifier' : 'Ajouter' ?> un avis</h1>
    <a href="<?= BASE_PATH ?>/admin/avis.php" class="btn-primary">← Retour</a>
</div>

<form method="POST" style="background:#fff; padding:30px; border-radius:8px; max-width:600px;">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
    
    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:15px; margin-bottom:15px;">
        <div>
            <label style="display:block; font-weight:bold; margin-bottom:5px;">Nom du client</label>
            <input type="text" name="nom" value="<?= e($avis['nom']) ?>" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px;">
        </div>
        <div>
            <label style="display:block; font-weight:bold; margin-bottom:5px;">Ville</label>
            <input type="text" name="ville" value="<?= e($avis['ville']) ?>" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px;">
        </div>
    </div>

    <div style="margin-bottom:15px;">
        <label style="display:block; font-weight:bold; margin-bottom:5px;">Note (Étoiles)</label>
        <select name="note" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px;">
            <option value="5" <?= $avis['note'] == 5 ? 'selected' : '' ?>>5 étoiles ⭐⭐⭐⭐⭐</option>
            <option value="4" <?= $avis['note'] == 4 ? 'selected' : '' ?>>4 étoiles ⭐⭐⭐⭐</option>
            <option value="3" <?= $avis['note'] == 3 ? 'selected' : '' ?>>3 étoiles ⭐⭐⭐</option>
        </select>
    </div>

    <div style="margin-bottom:20px;">
        <label style="display:block; font-weight:bold; margin-bottom:5px;">Texte de l'avis</label>
        <textarea name="texte" rows="5" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px;"><?= e($avis['texte']) ?></textarea>
    </div>

    <button type="submit" class="btn-primary">Enregistrer</button>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>