<?php
$transactionType = $bien['transaction_type'] ?? '';
$isVente = ($transactionType === 'vente');
$isLocation = ($transactionType === 'location');

// Gestion de l'image principale
$photoPrincipale = null;
if (!empty($medias)) {
    $photoPrincipale = BASE_PATH . '/public/assets/img/uploads/biens/' . ltrim($medias[0]['chemin'], '/');
} else {
    // Si pas d'image, on met un placeholder
    $photoPrincipale = BASE_PATH . '/public/assets/img/placeholder.png';
}

$css = 'detail';
require __DIR__ . '/../partials/header.php';
?>

<!-- BANNIERE -->
<section class="page-banner-detail">
    <div class="container">
        <nav class="breadcrumb" aria-label="Fil d'Ariane">
            <a href="<?= BASE_PATH ?>/public/">Accueil</a>
            <span>/</span>
            <a href="<?= BASE_PATH ?>/public/biens">Nos biens</a>
            <span>/</span>
            <span><?= e($bien['titre']) ?></span>
        </nav>
    </div>
</section>

<!-- DETAIL BIEN -->
<section class="detail-bien">
    <div class="container">
        <div class="detail-grid">
            
            <!-- GALERIE PHOTOS -->
            <div class="detail-gallery">
                <?php if (!empty($medias)): ?>
                    <div class="gallery-main">
                        <img id="mainImage" src="<?= e($photoPrincipale) ?>" alt="<?= e($bien['titre']) ?>" width="800" height="600" loading="eager" style="width:100%; height:100%; object-fit:cover;">
                    </div>
                    <?php if (count($medias) > 1): ?>
                        <div class="gallery-thumbs">
                            <?php foreach ($medias as $i => $m): ?>
                                <button type="button" class="gallery-thumb <?= $i === 0 ? 'active' : '' ?>" data-src="<?= BASE_PATH ?>/public/assets/img/uploads/biens/<?= e($m['chemin']) ?>">
                                    <img src="<?= BASE_PATH ?>/public/assets/img/uploads/biens/<?= e($m['chemin']) ?>" alt="Photo <?= $i + 1 ?>" width="120" height="90" loading="lazy">
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="gallery-main" style="background:#eee; display:flex; align-items:center; justify-content:center; height:450px; border-radius:12px;">
                        <p style="color:#888;">Aucune photo disponible</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- INFOS BIEN -->
            <div class="detail-info">
                <!-- BADGE : VENTE ou LOCATION -->
                <span class="status-badge <?= $isVente ? 'badge-vente' : 'badge-location' ?>">
                        <i class="fas <?= $isVente ? 'fa-tag' : 'fa-key' ?>"></i>
                        <?= $isVente ? 'À Vendre' : 'À Louer' ?>
                    </span>
                    
                    <?php if (!empty($bien['vedette'])): ?>
                        <span class="status-badge badge-coup-de-coeur">
                            <i class="fas fa-star"></i> Coup de Cœur
                        </span>
                    <?php endif; ?>

                <h1><?= e($bien['titre']) ?></h1>
                <p class="detail-location">
                    <i class="fas fa-map-pin"></i>
                    <?= e($bien['quartier'] ?? '') ?>, <?= e($bien['ville'] ?? 'Agadir') ?>
                </p>
                
                <!-- PRIX : Sans "/ mois" si c'est une vente -->
                <p class="detail-price">
                    <?= number_format((float)$bien['prix'], 0, ',', ' ') ?> DH
                    <?= $isLocation ? ' / mois' : '' ?>
                </p>

                <div class="detail-features">
                    <?php if (!empty($bien['chambres'])): ?>
                        <div><i class="fas fa-bed"></i> <strong><?= (int)$bien['chambres'] ?></strong> chambres</div>
                    <?php endif; ?>
                    <?php if (!empty($bien['salles_bain'])): ?>
                        <div><i class="fas fa-bath"></i> <strong><?= (int)$bien['salles_bain'] ?></strong> salles de bain</div>
                    <?php endif; ?>
                    <?php if (!empty($bien['surface_habitable'])): ?>
                        <div><i class="fas fa-vector-square"></i> <strong><?= (int)$bien['surface_habitable'] ?></strong> m²</div>
                    <?php endif; ?>
                    <div><i class="fas fa-tag"></i> Type : <strong><?= e($bien['type_bien'] ?? '') ?></strong></div>
                </div>

                <div class="detail-actions">
                    <a href="#contact-bien" class="btn-primary">
                        <i class="fas fa-phone-alt"></i> Demander une visite
                    </a>
                </div>
            </div>
        </div>

        <!-- DESCRIPTION -->
        <div class="detail-section">
            <h2>Présentation de la propriété</h2>
            <div class="detail-description">
                <?= nl2br(e($bien['description'] ?? 'Aucune description disponible.')) ?>
            </div>
        </div>

                <!-- LOCALISATION (CARTE) -->
        <div class="detail-section">
            <h2><i class="fas fa-map-marked-alt"></i> Localisation</h2>
            <p style="color: var(--gray); margin-bottom: 15px;">
                Le bien se situe à <strong><?= e($bien['quartier']) ?>, <?= e($bien['ville']) ?></strong>.
            </p>
            <div class="map-container">
                <?php 
                    // On crée la recherche basée sur le quartier et la ville
                    $adresseMap = urlencode($bien['quartier'] . ', ' . $bien['ville'] . ', Maroc');
                ?>
                <iframe 
                    width="100%" 
                    height="350" 
                    frameborder="0" 
                    style="border:0; border-radius: 8px;" 
                    src="https://maps.google.com/maps?q=<?= $adresseMap ?>&t=&z=14&ie=UTF8&iwloc=&output=embed" 
                    allowfullscreen>
                </iframe>
            </div>
        </div>

        <!-- EQUIPEMENTS -->
        <?php if (!empty($equipements)): ?>
        <div class="detail-section">
            <h2><i class="fas fa-list-ul"></i> Équipements</h2>
            <ul class="equipements-list">
                <?php foreach ($equipements as $equip): ?>
                    <li><i class="fas fa-check-circle"></i> <?= e((string)$equip) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <!-- FORMULAIRE CONTACT -->
                <!-- FORMULAIRE CONTACT -->
        <div class="detail-section" id="contact-bien" style="background: transparent; padding: 0;">
            
            <div class="contact-bien-card">
                <div style="text-align: center; margin-bottom: 30px;">
                    <h2 style="color: var(--nuit); font-size: 1.8rem; margin-bottom: 10px;">
                        <i class="fas fa-pen" style="color: var(--foret);"></i> Vous souhaitez visiter ce bien ?
                    </h2>
                    <p style="color: var(--gray);">Laissez-nous vos coordonnées, nous vous recontactons dans l'heure.</p>
                </div>

                <form class="contact-form" id="contactBienForm" action="<?= BASE_PATH ?>/public/contact" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= e(genererCsrf()) ?>">
                    <input type="hidden" name="bien_id" value="<?= (int)$bien['id'] ?>">
                    <input type="hidden" name="bien_slug" value="<?= e($bien['slug'] ?? '') ?>">
                    <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off">
                    
                    <div class="form-row-2">
                        <div class="form-field">
                            <label for="contact-name" style="color: var(--nuit);">Nom complet</label>
                            <input id="contact-name" type="text" name="name" autocomplete="name" required placeholder="Votre nom">
                        </div>
                        <div class="form-field">
                            <label for="contact-email" style="color: var(--nuit);">Email</label>
                            <input id="contact-email" type="email" name="email" autocomplete="email" required placeholder="Votre email">
                        </div>
                    </div>
                    
                    <div class="form-row-2">
                        <div class="form-field">
                            <label for="contact-phone" style="color: var(--nuit);">Téléphone</label>
                            <input id="contact-phone" type="tel" name="phone" autocomplete="tel" inputmode="tel" placeholder="Votre téléphone">
                        </div>
                        <div class="form-field">
                            <label for="contact-subject" style="color: var(--nuit);">Disponibilité</label>
                            <select id="contact-subject" name="subject" required>
                                <option value="">Choisir…</option>
                                <option>Cette semaine</option>
                                <option>La semaine prochaine</option>
                                <option>Dans les 15 jours</option>
                                <option>À définir</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-field">
                        <label for="contact-message" style="color: var(--nuit);">Message (optionnel)</label>
                        <textarea id="contact-message" name="message" rows="3" placeholder="Bonjour, je souhaite visiter « <?= e($bien['titre']) ?> »."></textarea>
                    </div>

                    <button type="submit" class="btn-primary" style="width: 100%; margin-top: 10px; padding: 16px;">
                        <i class="fas fa-paper-plane"></i> Envoyer ma demande
                    </button>
                </form>
            </div>
            
        </div>
</section>

<!-- Barre CTA Mobile -->
<div class="mobile-cta">
    <a href="tel:+212528000000" class="btn-call">
        <i class="fas fa-phone-alt"></i> Appeler
    </a>
    <a href="#contact-bien" class="btn-visit">
        <i class="fas fa-envelope"></i> Demander une visite
    </a>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var main = document.getElementById('mainImage');
    var thumbs = document.querySelector('.gallery-thumbs');
    if (main && thumbs) {
        thumbs.addEventListener('click', function (e) {
            var btn = e.target.closest('.gallery-thumb');
            if (!btn) return;
            main.src = btn.dataset.src;
            thumbs.querySelectorAll('.gallery-thumb').forEach(function (b) {
                b.classList.toggle('active', b === btn);
            });
        });
    }
});
</script>

<?php require __DIR__ . '/../partials/chatbot-widget.php'; ?>
<?php require __DIR__ . '/../partials/footer.php'; ?>