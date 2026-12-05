<?php
require_once __DIR__ . '/includes/auth.php'; // La même sécurité que biens.php
$pdo = Database::getInstance()->getPdo();

// Récupération des articles
$articles = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC")->fetchAll();

require __DIR__ . '/includes/header.php'; // Le même menu que biens.php
?>

<div class="page-header">
    <h1>Gestion des Articles (Blog)</h1>
    <a href="article-form.php" class="btn-primary">+ Nouvel article</a>
</div>

<?php if (empty($articles)): ?>
    <p>Aucun article pour le moment.</p>
<?php else: ?>
<table class="admin-table">
    <thead>
        <tr>
            <th>Titre</th>
            <th>Date</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($articles as $a): ?>
        <tr>
            <td><?= e($a['titre'] ?? 'Sans titre') ?></td>
            <td><?= date('d/m/Y', strtotime($a['created_at'])) ?></td>
            <td><span class="badge"><?= ($a['statut'] === 'publie') ? 'Publié' : 'Brouillon' ?></span></td>
            <td>
                <a href="article-form.php?id=<?= (int)$a['id'] ?>" class="link-btn">Éditer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>