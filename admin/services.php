<?php
require_once __DIR__ . '/includes/auth.php';
$pdo = Database::getInstance()->getPdo();

// 👇 GESTION DE LA SUPPRESSION
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifierCsrf($_POST['csrf_token'] ?? '')) {
    if (($_POST['action'] ?? '') === 'delete') {
        $pdo->prepare("DELETE FROM services WHERE id = ?")->execute([(int)$_POST['id']]);
        redirect(BASE_PATH . '/admin/services.php?msg=supprime');
    }
}

// Récupération des services
$services = $pdo->query("SELECT * FROM services ORDER BY ordre ASC, id ASC")->fetchAll();
$csrf = genererCsrf();
require __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <h1>Gestion des Services</h1>
    <a href="service-form.php" class="btn-primary">+ Ajouter un service</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert-success">Opération effectuée.</div>
<?php endif; ?>

<table class="admin-table" style="width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <thead>
        <tr style="background: #f8f9fa; text-align: left;">
            <th style="padding: 15px; border-bottom: 1px solid #ddd;">Titre</th>
            <th style="padding: 15px; border-bottom: 1px solid #ddd;">Statut</th>
            <th style="padding: 15px; border-bottom: 1px solid #ddd;">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($services)): ?>
            <tr><td colspan="3" style="padding: 15px; text-align: center;">Aucun service trouvé.</td></tr>
        <?php else: ?>
            <?php foreach ($services as $s): ?>
                <tr>
                    <td style="padding: 15px; border-bottom: 1px solid #eee;"><?= e($s['titre'] ?? 'Sans titre') ?></td>
                    <td style="padding: 15px; border-bottom: 1px solid #eee;">
                        <?= !empty($s['publie']) ? '✅ Publié' : '❌ Brouillon' ?>
                    </td>
                    <td style="padding: 15px; border-bottom: 1px solid #eee;">
                        <!-- Lien Éditer -->
                        <a href="service-form.php?id=<?= (int)$s['id'] ?>" style="color: #C8A86E; margin-right: 15px;">Éditer</a>
                        
                        <!-- 👇 BOUTON SUPPRIMER AJOUTÉ ICI -->
                        <form method="POST" style="display:inline" onsubmit="return confirm('Supprimer ce service ?')">
                            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                            <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                            <input type="hidden" name="action" value="delete">
                            <button type="submit" style="background:none; border:none; color:#c00; cursor:pointer; font-family:inherit; font-size:inherit; padding:0;">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require __DIR__ . '/includes/footer.php'; ?>