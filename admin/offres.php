<?php
require_once __DIR__ . '/includes/auth.php';
$pdo = Database::getInstance()->getPdo();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifierCsrf($_POST['csrf_token'] ?? '')) {
    if (($_POST['action'] ?? '') === 'delete') {
        $pdo->prepare("DELETE FROM offres_emploi WHERE id = ?")->execute([(int)$_POST['id']]);
        redirect(BASE_PATH . '/admin/offres.php?msg=supprime');
    }
}

$offres = $pdo->query("SELECT * FROM offres_emploi ORDER BY date_creation DESC")->fetchAll();
$csrf = genererCsrf();
require __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <h1>Gestion des Offres d'emploi</h1>
    <a href="offre-form.php" class="btn-primary">+ Publier une offre</a>
</div>

<?php if (isset($_GET['msg'])): ?><div class="alert-success">Opération effectuée.</div><?php endif; ?>

<table class="admin-table" style="width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <thead>
        <tr style="background: #f8f9fa; text-align: left;">
            <th style="padding: 15px; border-bottom: 1px solid #ddd;">Titre</th>
            <th style="padding: 15px; border-bottom: 1px solid #ddd;">Type</th>
            <th style="padding: 15px; border-bottom: 1px solid #ddd;">Statut</th>
            <th style="padding: 15px; border-bottom: 1px solid #ddd;">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($offres)): ?>
            <tr><td colspan="4" style="padding: 15px; text-align: center;">Aucune offre pour le moment.</td></tr>
        <?php else: ?>
            <?php foreach ($offres as $o): ?>
                <tr>
                    <td style="padding: 15px; border-bottom: 1px solid #eee;"><?= e($o['titre']) ?></td>
                    <td style="padding: 15px; border-bottom: 1px solid #eee;"><?= e($o['type_contrat']) ?></td>
                    <td style="padding: 15px; border-bottom: 1px solid #eee;">
                        <span class="badge" style="background: <?= $o['statut'] === 'ouvert' ? '#2F593E' : '#c00' ?>; color: #fff; padding: 3px 8px; border-radius: 4px;">
                            <?= $o['statut'] === 'ouvert' ? 'Ouvert' : 'Fermé' ?>
                        </span>
                    </td>
                    <td style="padding: 15px; border-bottom: 1px solid #eee;">
                        <a href="offre-form.php?id=<?= (int)$o['id'] ?>" style="color: #C8A86E; margin-right: 15px;">Éditer</a>
                        <form method="POST" style="display:inline" onsubmit="return confirm('Supprimer cette offre ?')">
                            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                            <input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
                            <input type="hidden" name="action" value="delete">
                            <button type="submit" style="background:none; border:none; color:#c00; cursor:pointer;">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require __DIR__ . '/includes/footer.php'; ?>