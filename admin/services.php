<?php
require_once __DIR__ . '/includes/auth.php'; // La même sécurité que biens.php
$pdo = Database::getInstance()->getPdo();

// Récupération des services
$services = $pdo->query("SELECT * FROM services ORDER BY ordre ASC, id ASC")->fetchAll();

require __DIR__ . '/includes/header.php'; // Le même menu que biens.php
?>

<div class="page-header">
    <h1>Gestion des Services</h1>
    <a href="service-form.php" class="btn-primary">+ Ajouter un service</a>
</div>

<?php if (empty($services)): ?>
    <p>Aucun service pour le moment.</p>
<?php else: ?>
<table class="admin-table">
    <thead>
        <tr>
            <th>Titre</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($services as $s): ?>
        <tr>
            <td><?= e($s['titre'] ?? 'Sans titre') ?></td>
            <td><span class="badge"><?= !empty($s['publie']) ? 'Publié' : 'Brouillon' ?></span></td>
            <td>
                <a href="service-form.php?id=<?= (int)$s['id'] ?>" class="link-btn">Éditer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>