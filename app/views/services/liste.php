<?php require __DIR__ . '/../partials/header.php'; ?>

<!-- BANNIÈRE -->
<section class="page-banner">
    <div class="page-banner-overlay"></div>
    <div class="container">
        <div class="page-banner-content">
            <nav class="breadcrumb">
                <a href="<?= BASE_PATH ?>/public/">Accueil</a>
                <span>/</span>
                <span>Nos Services</span>
            </nav>
            <h1>Notre Expertise</h1>
            <p>Un accompagnement sur-mesure pour tous vos projets immobiliers à Agadir.</p>
        </div>
    </div>
</section>

<!-- LISTE SERVICES -->
<section class="section section-light">
    <div class="container">
        <div class="section-header">
            <span class="eyebrow">Ce que nous faisons</span>
            <h2>Des solutions complètes</h2>
            <p>De la recherche de votre bien à sa gestion quotidienne, nous sommes à vos côtés.</p>
        </div>

        <div class="services-grid">
            <?php if (empty($services)): ?>
                <p style="grid-column: 1 / -1; text-align: center; color: var(--gray);">Aucun service n'est disponible pour le moment.</p>
            <?php else: ?>
                <?php foreach ($services as $s): ?>
                    <article class="service-card">
                        <!-- Icône (on met une icône par défaut si vous n'en avez pas) -->
                        <?php if (!empty($s['icone'])): ?>
                            <i class="<?= e($s['icone']) ?>"></i>
                        <?php else: ?>
                            <i class="fas fa-building"></i>
                        <?php endif; ?>
                        
                        <h3><?= e($s['titre']) ?></h3>
                        <p><?= e($s['description_courte'] ?? $s['description'] ?? '') ?></p>
                        
                        <a href="<?= BASE_PATH ?>/public/service/<?= e($s['slug']) ?>" class="btn-details" style="margin-top: auto;">En savoir plus <i class="fas fa-arrow-right"></i></a>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../partials/chatbot-widget.php'; ?>
<?php require __DIR__ . '/../partials/footer.php'; ?>