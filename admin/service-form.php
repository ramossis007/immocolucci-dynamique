<?php
require_once __DIR__ . '/includes/auth.php';
$pdo = Database::getInstance()->getPdo();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$service = ['titre' => '', 'description' => '', 'icone' => '', 'publie' => 1, 'image' => ''];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$id]);
    $service = $stmt->fetch();
    if (!$service) { die("Service introuvable."); }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierCsrf($_POST['csrf_token'] ?? '')) { die("Erreur CSRF."); }
    
    $titre = trim($_POST['titre']);
    $desc = trim($_POST['description']);
    $icone = trim($_POST['icone']);
    $publie = isset($_POST['publie']) ? 1 : 0;
    $slug = slugify($titre);

    // Gestion de l'image
    $imagePath = $service['image']; 
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
       $uploadDir = __DIR__ . '/../public/assets/img/uploads/services/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = uniqid('srv_') . '.' . $ext;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
            $imagePath = $filename;
        }
    }

    if ($id) {
        $stmt = $pdo->prepare("UPDATE services SET titre=?, slug=?, description=?, icone=?, image=?, publie=? WHERE id=?");
        $stmt->execute([$titre, $slug, $desc, $icone, $imagePath, $publie, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO services (titre, slug, description, icone, image, publie) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$titre, $slug, $desc, $icone, $imagePath, $publie]);
    }
    redirect(BASE_PATH . '/admin/services.php?msg=saved');
}

$csrf = genererCsrf();
require __DIR__ . '/includes/header.php';
?>

<h1><?= $id ? 'Modifier' : 'Ajouter' ?> un service</h1>

<!-- N'oubliez pas l'attribut enctype ! -->
<form method="POST" enctype="multipart/form-data" style="background:#fff; padding:20px; border-radius:8px; max-width:600px; margin-top:20px;">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
    
    <div style="margin-bottom:15px;">
        <label style="display:block; font-weight:bold; margin-bottom:5px;">Image du service (JPG, PNG)</label>
        <?php if (!empty($service['image'])): ?>
            <img src="<?= BASE_PATH ?>/public/assets/img/uploads/<?= e($service['image']) ?>" style="width:100px; margin-bottom:10px; border-radius:4px;">
        <?php endif; ?>
        <input type="file" name="image" accept="image/*" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;">
    </div>

    <div style="margin-bottom:15px;">
        <label style="display:block; font-weight:bold; margin-bottom:5px;">Titre</label>
        <input type="text" name="titre" value="<?= e($service['titre']) ?>" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;">
    </div>
    
    <div style="margin-bottom:15px;">
        <label style="display:block; font-weight:bold; margin-bottom:5px;">Description</label>
        <textarea name="description" rows="5" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;"><?= e($service['description']) ?></textarea>
    </div>

    <div style="margin-bottom:15px;">
        <label style="display:block; font-weight:bold; margin-bottom:5px;">Icône (ex: fas fa-building)</label>
        <input type="text" name="icone" value="<?= e($service['icone']) ?>" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;">
    </div>

    <div style="margin-bottom:20px;">
        <label><input type="checkbox" name="publie" <?= $service['publie'] ? 'checked' : '' ?>> Publier ce service</label>
    </div>

    <button type="submit" class="btn-primary">Enregistrer</button>
    <a href="services.php" style="margin-left:10px;">Annuler</a>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>