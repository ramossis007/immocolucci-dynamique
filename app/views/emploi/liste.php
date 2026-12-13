<?php require __DIR__ . '/../partials/header.php'; ?>

<section class="page-banner">
    <div class="page-banner-overlay"></div>
    <div class="container">
        <div class="page-banner-content">
            <nav class="breadcrumb">
                <a href="<?= BASE_PATH ?>/public/">Accueil</a> <span>/</span> <span>Carrières</span>
            </nav>
            <h1>Rejoignez notre équipe</h1>
            <p>Participez à l'aventure Immo Colucci et offrez un service d'exception à Agadir.</p>
        </div>
    </div>
</section>

<section class="section section-light">
    <div class="container">
        
        <!-- LISTE DES OFFRES -->
        <div class="services-grid">
            <?php if (empty($offres)): ?>
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <i class="fas fa-briefcase"></i>
                    <h3>Aucune offre disponible</h3>
                    <p>Nous n'avons pas de poste ouvert en ce moment, mais n'hésitez pas à nous envoyer une candidature spontanée ci-dessous.</p>
                </div>
            <?php else: ?>
                <?php foreach ($offres as $o): ?>
                    <article class="service-card reveal">
                        <i class="fas fa-briefcase"></i>
                        <h3><?= e($o['titre']) ?></h3>
                        <div style="margin-bottom: 15px;">
                            <span style="background: var(--foret); color: var(--white); padding: 4px 10px; border-radius: 4px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase;">
                                <?= e($o['type_contrat']) ?>
                            </span>
                            <!-- 👇 Ajout du badge Saisonnier si besoin -->
                            <?php if (!empty($o['statut_saisonnier']) && $o['statut_saisonnier'] === 'saisonnier'): ?>
                                <span style="background: var(--nuit); color: var(--white); padding: 4px 10px; border-radius: 4px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; margin-left: 5px;">
                                    Saisonnier
                                </span>
                            <?php endif; ?>
                            <span style="color: var(--gray); font-size: 0.85rem; margin-left: 10px;">
                                <i class="fas fa-map-marker-alt"></i> <?= e($o['lieu']) ?>
                            </span>
                        </div>
                        <p style="flex-grow: 1;"><?= e(mb_substr(strip_tags($o['description']), 0, 120)) ?>...</p>
                        <a href="<?= BASE_PATH ?>/public/emploi-detail/<?= e($o['slug']) ?>" class="btn-details">Voir l'offre <i class="fas fa-arrow-right"></i></a>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

                <!-- SECTION CANDIDATURE SPONTANÉE -->
        <div class="section-header reveal" style="margin-top: 80px;">
            <span class="eyebrow">Candidature Spontanée</span>
            <h2>Pas d'offre qui vous correspond ?</h2>
            <p>Envoyez-nous votre CV, nous gardons les meilleurs profils dans notre base de données.</p>
        </div>

        <div class="reveal" style="max-width: 700px; margin: 0 auto; background: var(--white); padding: 40px; border-radius: 12px; box-shadow: var(--shadow-hover); border: 1px solid var(--border-light);">
            <form action="<?= BASE_PATH ?>/public/emploi-candidature" method="POST" enctype="multipart/form-data" class="contact-form">
                <input type="hidden" name="csrf_token" value="<?= e(genererCsrf()) ?>">
                
                <div class="form-row-2">
                    <div class="form-field">
                        <label for="nom_cand">Nom complet *</label>
                        <input type="text" id="nom_cand" name="nom" required placeholder="Ex: Rachid El Amrani">
                    </div>
                    <div class="form-field">
                        <label for="email_cand">Email *</label>
                        <input type="email" id="email_cand" name="email" required placeholder="Ex: rachid@email.com">
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="form-field">
                        <label for="tel_cand">Téléphone</label>
                        <input type="tel" id="tel_cand" name="telephone" placeholder="Ex: +212 6 12 34 56 78">
                    </div>
                    
                    <!-- 👇 ZONE D'UPLOAD STYLISÉE 👇 -->
                    <div class="form-field">
                        <label>Votre CV (PDF, DOC, DOCX) *</label>
                        <div class="file-upload-wrapper">
                            <input type="file" id="cv_cand" name="cv" accept=".pdf,.doc,.docx" required class="file-input-hidden">
                            <label for="cv_cand" class="file-upload-label">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span id="file-name-display">Cliquez pour joindre votre CV</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-field" style="margin-bottom: 20px;">
                    <label for="msg_cand">Message / Motivation (optionnel)</label>
                    <textarea id="msg_cand" name="message" rows="4" placeholder="Dites-nous pourquoi vous souhaitez rejoindre Immo Colucci..."></textarea>
                </div>

                <button type="submit" class="btn-primary" style="width: 100%;">
                    <i class="fas fa-paper-plane"></i> Envoyer ma candidature
                </button>
            </form>
        </div>

    </div>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>