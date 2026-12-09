<?php
require_once __DIR__ . '/includes/auth.php';
$pdo = Database::getInstance()->getPdo();

// Gestion de la suppression
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifierCsrf($_POST['csrf_token'] ?? '')) {
    if (($_POST['action'] ?? '') === 'delete') {
        $pdo->prepare("DELETE FROM avis WHERE id = ?")->execute([(int)$_POST['id']]);
        redirect(BASE_PATH . '/admin/avis.php?msg=supprime');
    }
}

$avis = $pdo->query("SELECT * FROM avis ORDER BY date_creation DESC")->fetchAll();
$csrf = genererCsrf();
require __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <h1>Gestion des Avis Clients</h1>
    <a href="avis-form.php" class="btn-primary">+ Ajouter un avis</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert-success">Opération effectuée.</div>
<?php endif; ?>

<table class="admin-table" style="width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <thead>
        <tr style="background: #f8f9fa; text-align: left;">
            <th style="padding: 15px; border-bottom: 1px solid #ddd;">Client</th>
            <th style="padding: 15px; border-bottom: 1px solid #ddd;">Note</th>
            <th style="padding: 15px; border-bottom: 1px solid #ddd;">Avis</th>
            <th style="padding: 15px; border-bottom: 1px solid #ddd;">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($avis)): ?>
            <tr><td colspan="4" style="padding: 15px; text-align: center;">Aucun avis pour le moment.</td></tr>
        <?php else: ?>
            <?php foreach ($avis as $a): ?>
                <tr>
                    <td style="padding: 15px; border-bottom: 1px solid #eee;">
                        <strong><?= e($a['nom']) ?></strong><br>
                        <small style="color:#888;"><?= e($a['ville']) ?></small>
                    </td>
                    <td style="padding: 15px; border-bottom: 1px solid #eee;">
                        <?= str_repeat('⭐', (int)$a['note']) ?>
                    </td>
                    <td style="padding: 15px; border-bottom: 1px solid #eee; font-style: italic; color:#555;">
                        "<?= e(mb_substr($a['texte'], 0, 80)) ?>..."
                    </td>
                    <td style="padding: 15px; border-bottom: 1px solid #eee;">
                        <a href="avis-form.php?id=<?= (int)$a['id'] ?>" style="color: #C8A86E; margin-right: 15px;">Éditer</a>
                        
                        <form method="POST" style="display:inline" onsubmit="return confirm('Supprimer cet avis ?')">
                            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                            <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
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