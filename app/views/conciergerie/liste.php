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
            <div class="properties-grid">
                <?php foreach ($biens as $b): ?>
                    <?php require __DIR__ . '/../biens/carte.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- 👇 SECTION TÉMOIGNAGES AIRBNB (Déplacée ici) -->
<section class="section section-light" id="avis">
    <div class="container">
        <div class="section-header">
            <span class="eyebrow">Témoignages</span>
            <h2>Ce que disent nos voyageurs</h2>
            <p>Plus de 99% d'avis positifs sur Airbnb.</p>
        </div>
        <div class="avis-grid">
            <div class="avis-card">
                <div class="avis-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="avis-text">"Un séjour magique ! La villa est encore plus belle que sur les photos. Le service de conciergerie est aux petits soins."</p>
                <div class="avis-author">
                    <img src="https://i.pravatar.cc/150?img=1" alt="Sophie L.">
                    <div><strong>Sophie L.</strong><span>Paris, France</span></div>
                    <a href="https://www.airbnb.fr" target="_blank"><i class="fab fa-airbnb" style="color: #FF5A5F; font-size: 1.5rem; margin-left: auto;"></i></a>
                </div>
            </div>
            <div class="avis-card">
                <div class="avis-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="avis-text">"Le riad est splendide, un vrai havre de paix au cœur d'Agadir. L'équipe a géré notre arrivée et nos excursions à la perfection."</p>
                <div class="avis-author">
                    <img src="https://i.pravatar.cc/150?img=3" alt="Marc D.">
                    <div><strong>Marc D.</strong><span>Lyon, France</span></div>
                    <a href="https://www.airbnb.fr" target="_blank"><i class="fab fa-airbnb" style="color: #FF5A5F; font-size: 1.5rem; margin-left: auto;"></i></a>
                </div>
            </div>
            <div class="avis-card">
                <div class="avis-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="avis-text">"Appartement moderne, très bien situé à Marina d'Agadir. La propreté était irréprochable."</p>
                <div class="avis-author">
                    <img src="https://i.pravatar.cc/150?img=5" alt="Amina B.">
                    <div><strong>Amina B.</strong><span>Casablanca, Maroc</span></div>
                    <a href="https://www.airbnb.fr" target="_blank"><i class="fab fa-airbnb" style="color: #FF5A5F; font-size: 1.5rem; margin-left: auto;"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../partials/chatbot-widget.php'; ?>
<?php require __DIR__ . '/../partials/footer.php'; ?>