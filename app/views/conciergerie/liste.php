<?php require __DIR__ . '/../partials/header.php'; ?>

<!-- BANNIÈRE CONCIERGERIE -->
<section class="page-banner">
    <div class="page-banner-overlay"></div>
    <div class="container">
        <div class="page-banner-content">
            <nav class="breadcrumb" aria-label="Fil d'Ariane">
                <a href="<?= e(url('')) ?>">Accueil</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Conciergerie</span>
            </nav>
            <h1>Nos locations d'exception</h1>
            <p>Séjours de rêve dans nos villas et riads gérés par notre conciergerie.</p>
        </div>
    </div>
</section>

<!-- LISTE DES BIENS -->
<section class="properties-page page-conciergerie">
    <div class="container">
        <div class="results-count" role="status" aria-live="polite">
            <strong><?= (int)$total ?></strong> bien<?= $total > 1 ? 's' : '' ?> disponible<?= $total > 1 ? 's' : '' ?>
        </div>

        <?php if (empty($biens)): ?>
            <div class="empty-state">
                <i class="fas fa-search" aria-hidden="true"></i>
                <h3>Aucun bien disponible</h3>
                <p>De nouveaux biens arrivent bientôt pour vos vacances.</p>
                <a href="<?= e(url('')) ?>" class="btn-primary">Retour à l'accueil</a>
            </div>
        <?php else: ?>
            <div class="properties-grid reveal">
                <?php foreach ($biens as $b): ?>
                    <?php require __DIR__ . '/../biens/carte.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- 👇 SECTION TÉMOIGNAGES AIRBNB (Déplacée ici) -->
<!-- SECTION TÉMOIGNAGES AIRBNB (Dynamique) -->
<?php 
    // On va chercher les avis dans la base de données
    $pdo = Database::getInstance()->getPdo();
    $avisClients = $pdo->query("SELECT * FROM avis ORDER BY date_creation DESC LIMIT 6")->fetchAll();
?>
<?php if (!empty($avisClients)): ?>
<section class="section section-light" id="avis">
    <div class="container">
        <div class="section-header reveal">
            <span class="eyebrow">Témoignages</span>
            <h2>Ce que disent nos voyageurs</h2>
            <p>Plus de 99% d'avis positifs sur Airbnb.</p>
        </div>
        <div class="avis-grid reveal">
            <?php foreach ($avisClients as $a): ?>
            <div class="avis-card">
                <div class="avis-stars">
                    <?= str_repeat('<i class="fas fa-star"></i>', (int)$a['note']) ?>
                </div>
                <p class="avis-text">"<?= e($a['texte']) ?>"</p>
                <div class="avis-author">
                    <!-- On utilise un avatar générique basé sur le nom (optionnel) -->
                    <div style="width:44px; height:44px; border-radius:50%; background:var(--breeze); display:flex; align-items:center; justify-content:center; font-weight:bold; color:var(--foret);">
                        <?= strtoupper(substr($a['nom'], 0, 1)) ?>
                    </div>
                    <div>
                        <strong><?= e($a['nom']) ?></strong>
                        <span><?= e($a['ville']) ?></span>
                    </div>
                    <a href="https://www.airbnb.fr" target="_blank" style="margin-left:auto;">
                        <i class="fab fa-airbnb" style="color: #FF5A5F; font-size: 1.5rem;"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/../partials/chatbot-widget.php'; ?>
<?php require __DIR__ . '/../partials/footer.php'; ?>