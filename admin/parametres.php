<?php
require_once __DIR__ . '/includes/auth.php';
$pdo = Database::getInstance()->getPdo();
$message = '';

// Traitement de l'upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['hero_image'])) {
    if (verifierCsrf($_POST['csrf_token'] ?? '')) {
        if ($_FILES['hero_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../public/assets/img/uploads/hero/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            
            $ext = pathinfo($_FILES['hero_image']['name'], PATHINFO_EXTENSION);
            $filename = 'hero_' . uniqid() . '.' . $ext;
            
            if (move_uploaded_file($_FILES['hero_image']['tmp_name'], $uploadDir . $filename)) {
                $url = BASE_PATH . '/public/assets/img/uploads/hero/' . $filename;
                // Mise à jour BDD
                $stmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'hero_image'");
                $stmt->execute([$url]);
                $message = "Image de fond mise à jour !";
            }
        } else {
            $message = "Erreur lors de l'upload.";
        }
    }
}

// Récupération de l'image actuelle
$heroImage = $pdo->query("SELECT setting_value FROM settings WHERE setting_key = 'hero_image'")->fetchColumn();

$csrf = genererCsrf();
require __DIR__ . '/includes/header.php';
?>

<h1>Paramètres de la page d'accueil</h1>
<?php if ($message): ?><div class="alert-success"><?= e($message) ?></div><?php endif; ?>

<form method="POST" enctype="multipart/form-data" style="background:#fff; padding:20px; border-radius:8px; max-width:600px; margin-top:20px;">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
    
    <h3 style="margin-bottom:10px;">Image de fond (Hero)</h3>
    <img src="<?= e($heroImage) ?>" style="width:100%; max-height:200px; object-fit:cover; border-radius:4px; margin-bottom:15px;">
    
    <input type="file" name="hero_image" accept="image/*" required style="margin-bottom:15px; display:block;">
    
    <button type="submit" class="btn-primary">Remplacer l'image de fond</button>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>