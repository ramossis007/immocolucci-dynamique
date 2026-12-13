<?php require __DIR__ . '/../partials/header.php'; ?>

<!-- BANNIÈRE -->
<section class="page-banner" style="padding: 150px 0 60px;">
    <div class="page-banner-overlay"></div>
    <div class="container">
        <div class="page-banner-content">
            <nav class="breadcrumb">
                <a href="<?= BASE_PATH ?>/public/">Accueil</a> <span>/</span>
                <a href="<?= BASE_PATH ?>/public/emploi">Carrières</a> <span>/</span>
                <span><?= e($offre['titre']) ?></span>
            </nav>
            <h1><?= e($offre['titre']) ?></h1>
            <div style="margin-top: 15px; display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                <span style="background: var(--foret); color: var(--white); padding: 6px 14px; border-radius: 4px; font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">
                    <i class="fas fa-file-contract"></i> <?= e($offre['type_contrat']) ?>
                </span>
                <span style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.3); color: var(--white); padding: 6px 14px; border-radius: 4px; font-size: 0.85rem;">
                    <i class="fas fa-map-marker-alt"></i> <?= e($offre['lieu']) ?>
                </span>
            </div>
        </div>
    </div>
</section>

<!-- DÉTAIL DE L'OFFRE -->
<section class="section section-light">
    <div class="container">
        <div class="detail-section" style="background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); max-width: 800px; margin: 0 auto;">
            
            <h2 style="font-size: 1.8rem; margin-bottom: 20px; color: var(--nuit); border-bottom: 2px solid var(--border-light); padding-bottom: 10px;">
                Description du poste
            </h2>
            
            <div class="description" style="font-size: 1.05rem; line-height: 1.8; color: #444; margin-bottom: 40px;">
                <?= nl2br(e($offre['description'])) ?>
            </div>

            <!-- BOUTON POSTULER -->
            <div style="background: var(--breeze); padding: 25px; border-radius: 8px; text-align: center; border: 1px solid var(--border-light);">
                <h3 style="font-size: 1.3rem; margin-bottom: 10px; color: var(--nuit);">Intéressé(e) par cette offre ?</h3>
                <p style="color: var(--gray); margin-bottom: 20px;">Envoyez-nous votre CV et votre lettre de motivation.</p>
                
                <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                    <a href="<?= BASE_PATH ?>/public/contact" class="btn-primary">
                        <i class="fas fa-envelope"></i> Postuler par email
                    </a>
                    <a href="https://wa.me/212600000000?text=Bonjour,%20je%20souhaite%20postuler%20pour%20le%20poste%20de%20<?= urlencode($offre['titre']) ?>" target="_blank" class="btn-whatsapp-inquiry" style="background: #25D366; color: #fff; padding: 14px 30px; border-radius: 6px; font-weight: 500; text-transform: uppercase; font-size: 0.82rem;">
                        <i class="fab fa-whatsapp"></i> Postuler via WhatsApp
                    </a>
                </div>
            </div>

        </div>
        
        <div class="detail-back" style="text-align: center; margin-top: 30px;">
            <a href="<?= BASE_PATH ?>/public/emploi" class="btn-details">
                <i class="fas fa-arrow-left"></i> Retour aux offres d'emploi
            </a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>