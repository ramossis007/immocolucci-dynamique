<?php
require_once __DIR__ . '/includes/auth.php';
$pdo = Database::getInstance()->getPdo();

// Suppression
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifierCsrf($_POST['csrf_token'] ?? '')) {
    if (($_POST['action'] ?? '') === 'delete') {
        $stmt = $pdo->prepare("SELECT cv_path FROM candidatures WHERE id = ?");
        $stmt->execute([(int)$_POST['id']]);
        $cv = $stmt->fetchColumn();
        if ($cv) unlink(__DIR__ . '/../public/assets/uploads/cv/' . $cv); // Supprime le fichier physique
        
        $pdo->prepare("DELETE FROM candidatures WHERE id = ?")->execute([(int)$_POST['id']]);
        redirect(BASE_PATH . '/admin/candidatures.php?msg=supprime');
    }
}

$candidatures = $pdo->query("SELECT * FROM candidatures ORDER BY created_at DESC")->fetchAll();
$csrf = genererCsrf();
require __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <h1>Candidatures Spontanées</h1>
</div>

<?php if (isset($_GET['msg'])): ?><div class="alert-success">Opération effectuée.</div><?php endif; ?>

<table class="admin-table" style="width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <thead>
        <tr style="background: #f8f9fa; text-align: left;">
            <th style="padding: 15px; border-bottom: 1px solid #ddd;">Candidat</th>
            <th style="padding: 15px; border-bottom: 1px solid #ddd;">Contact</th>
            <th style="padding: 15px; border-bottom: 1px solid #ddd;">CV</th>
            <th style="padding: 15px; border-bottom: 1px solid #ddd;">Date</th>
            <th style="padding: 15px; border-bottom: 1px solid #ddd;">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($candidatures)): ?>
            <tr><td colspan="5" style="padding: 15px; text-align: center;">Aucune candidature pour le moment.</td></tr>
        <?php else: ?>
            <?php foreach ($candidatures as $c): ?>
                <tr>
                    <td style="padding: 15px; border-bottom: 1px solid #eee;">
                        <strong><?= e($c['nom']) ?></strong><br>
                        <small style="color:#888;"><?= date('d/m/Y', strtotime($c['created_at'])) ?></small>
                    </td>
                    <td style="padding: 15px; border-bottom: 1px solid #eee;">
                        <?= e($c['email']) ?><br>
                        <?= e($c['telephone']) ?>
                    </td>
                    <td style="padding: 15px; border-bottom: 1px solid #eee;">
                        <a href="<?= BASE_PATH ?>/public/assets/uploads/cv/<?= e($c['cv_path']) ?>" target="_blank" class="btn-primary" style="padding: 5px 10px; font-size: 0.8rem;">
                            <i class="fas fa-download"></i> Télécharger
                        </a>
                    </td>
                    <td style="padding: 15px; border-bottom: 1px solid #eee; font-size: 0.9rem;">
                        <?= nl2br(e($c['message'])) ?>
                    </td>
                    <td style="padding: 15px; border-bottom: 1px solid #eee;">
                        <form method="POST" onsubmit="return confirm('Supprimer cette candidature ?')">
                            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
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