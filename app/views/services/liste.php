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
            <!-- Service 1 : Transaction -->
            <article class="service-card">
                <i class="fas fa-handshake"></i>
                <h3>Transaction Immobilière</h3>
                <p>Vente et acquisition de biens d'exception. Nous vous accompagnons de l'estimation à la signature chez le notaire.</p>
            </article>

            <!-- Service 2 : Gestion Locative -->
            <article class="service-card">
                <i class="fas fa-key"></i>
                <h3>Gestion Locative</h3>
                <p>Recherche de locataires, rédaction des baux, encaissement des loyers et suivi de l'entretien de votre bien.</p>
            </article>

            <!-- Service 3 : Syndic de Copropriété -->
            <article class="service-card">
                <i class="fas fa-building"></i>
                <h3>Syndic de Copropriété</h3>
                <p>Gestion administrative et financière de votre immeuble, organisation des assemblées générales et suivi des charges.</p>
            </article>

            <!-- Service 4 : Conseil en Investissement -->
            <article class="service-card">
                <i class="fas fa-chart-line"></i>
                <h3>Conseil en Investissement</h3>
                <p>Accompagnement des investisseurs (MRE, nationaux) pour maximiser la rentabilité de leur patrimoine immobilier.</p>
            </article>

            <!-- Service 5 : Conciergerie (Lien vers la page dédiée) -->
            <article class="service-card">
                <i class="fas fa-concierge-bell"></i>
                <h3>Conciergerie de Luxe</h3>
                <p>Gestion complète de votre résidence secondaire ou de votre bien en location courte durée (type Airbnb).</p>
                <a href="<?= BASE_PATH ?>/public/conciergerie" class="btn-details">Voir nos biens en location <i class="fas fa-arrow-right"></i></a>
            </article>
            
            <!-- Service 6 : Estimation -->
            <article class="service-card">
                <i class="fas fa-search-dollar"></i>
                <h3>Estimation de Biens</h3>
                <p>Vous souhaitez vendre ou louer ? Nous réalisons une estimation gratuite et précise de votre propriété.</p>
            </article>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../partials/chatbot-widget.php'; ?>
<?php require __DIR__ . '/../partials/footer.php'; ?>