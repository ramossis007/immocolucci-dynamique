<?php
/**
 * Vue : Détail d'un bien
 * Variables : $bien, $medias, $equipements, $proximites
 */
$transactionType = $bien['transaction_type'] ?? $bien['transaction'] ?? '';
$typeBien        = $bien['type_bien']        ?? $bien['type']        ?? '';
$surface         = $bien['surface_habitable'] ?? $bien['surface']    ?? null;
$isLocation      = $transactionType === 'location';
$prixFormate     = number_format((float)$bien['prix'], 0, ',', ' ');
$photoPrincipal  = $medias[0]['chemin'] ?? (BASE_PATH . '/public/assets/img/placeholder.png');
$altTitre        = $bien['titre'] ?? 'Bien immobilier';

// Métadonnées pour le <head> (header.php doit les rendre)
$pageTitle       = $bien['titre'] ?? 'Détail du bien';
$pageDescription = mb_substr(strip_tags($bien['description'] ?? ''), 0, 160);
$pageCanonical   = url('bien/' . $bien['slug']);

// URL absolue pour JSON-LD
$absoluteUrl = fn(string $p) => preg_match('#^https?://#i', $p) ? $p : url(ltrim($p, '/'));

$css = 'detail';
require __DIR__ . '/../partials/header.php';
?>

<script type="application/ld+json">
<?= json_encode([
    '@context'    => 'https://schema.org',
    '@type'       => 'RealEstateListing',
    'name'        => $altTitre,
    'url'         => $pageCanonical,
    'image'       => array_map($absoluteUrl, array_slice(array_column($medias ?? [], 'chemin'), 0, 5)),
    'description' => mb_substr(strip_tags($bien['description'] ?? ''), 0, 500),
    'offers'      => [
        '@type'         => 'Offer',
        'price'         => (float)($bien['prix'] ?? 0),
        'priceCurrency' => 'MAD',
        'availability'  => 'https://schema.org/InStock',
        'url'           => $pageCanonical,
    ],
    'address'     => [
        '@type'           => 'PostalAddress',
        'addressLocality' => $bien['ville'] ?? 'Agadir',
        'addressRegion'   => 'Souss-Massa',
        'addressCountry'  => 'MA',
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
</script>

<section class="page-banner-detail">
    <div class="container">
        <nav class="breadcrumb" aria-label="Fil d'Ariane">
            <a href="<?= e(url('')) ?>">Accueil</a>
            <span aria-hidden="true">/</span>
            <a href="<?= e(url('biens')) ?>">Nos biens</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page"><?= e($altTitre) ?></span>
        </nav>
    </div>
</section>

<section class="detail-bien">
    <div class="container">
        <div class="detail-grid">
            <div class="detail-gallery">
                <?php if (!empty($medias)): ?>
                    <div class="gallery-main">
                        <img id="mainImage"
                             src="<?= e($photoPrincipal) ?>"
                             alt="<?= e($altTitre) ?>"
                             width="800" height="600"
                             loading="eager" fetchpriority="high" decoding="async">
                    </div>
                    <?php if (count($medias) > 1): ?>
                        <div class="gallery-thumbs" data-gallery>
                            <?php foreach ($medias as $i => $m): ?>
                                <button type="button"
                                        class="gallery-thumb <?= $i === 0 ? 'active' : '' ?>"
                                        data-src="<?= e($m['chemin']) ?>"
                                        aria-label="Voir la photo <?= $i + 1 ?>">
                                    <img src="<?= e($m['chemin']) ?>"
                                         alt="Photo <?= $i + 1 ?> de <?= e($altTitre) ?>"
                                         width="120" height="90"
                                         loading="lazy" decoding="async">
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="gallery-main">
                        <img src="<?= e($photoPrincipal) ?>" alt="<?= e($altTitre) ?>" width="800" height="600">
                    </div>
                <?php endif; ?>
            </div>

            <div class="detail-info">
                <span class="badge badge-<?= $transactionType === 'vente' ? 'sale' : 'rent' ?>">
                    <?= $transactionType === 'vente' ? 'Vente' : 'Location' ?>
                </span>
                <?php if (!empty($bien['vedette'])): ?>
                    <span class="badge-vedette"><i class="fas fa-star" aria-hidden="true"></i> Coup de cœur</span>
                <?php endif; ?>

                <h1><?= e($altTitre) ?></h1>
                <p class="detail-location">
                    <i class="fas fa-map-pin" aria-hidden="true"></i>
                    <?= e($bien['quartier'] ?? '') ?>, <?= e($bien['ville'] ?? '') ?>
                </p>
                <p class="detail-price">
                    <?= $prixFormate ?> DH<?= $isLocation ? ' / mois' : '' ?>
                </p>

                <div class="detail-features">
                    <?php if (!empty($bien['chambres'])): ?>
                        <div><i class="fas fa-bed" aria-hidden="true"></i> <strong><?= (int)$bien['chambres'] ?></strong> chambres</div>
                    <?php endif; ?>
                    <?php if (!empty($bien['salles_bain'])): ?>
                        <div><i class="fas fa-bath" aria-hidden="true"></i> <strong><?= (int)$bien['salles_bain'] ?></strong> salles de bain</div>
                    <?php endif; ?>
                    <?php if ($surface): ?>
                        <div><i class="fas fa-vector-square" aria-hidden="true"></i> <strong><?= (int)$surface ?></strong> m² habitables</div>
                    <?php endif; ?>
                    <?php if ($typeBien !== ''): ?>
                        <div><i class="fas fa-tag" aria-hidden="true"></i> Type : <strong><?= e($typeBien) ?></strong></div>
                    <?php endif; ?>
                </div>

                <div class="detail-actions">
                    <a href="#contact-bien" class="btn-primary">
                        <i class="fas fa-phone-alt" aria-hidden="true"></i> Demander une visite
                    </a>
                </div>
            </div>
        </div>

        <div class="detail-section">
            <h2>Présentation de la propriété</h2>
            <div class="detail-description">
                <?= nl2br(e($bien['description'] ?? 'Aucune description disponible.')) ?>
            </div>
        </div>

        <?php if (!empty($equipements)): ?>
        <div class="detail-section">
            <h2><i class="fas fa-list-ul" aria-hidden="true"></i> Équipements</h2>
            <ul class="equipements-list">
                <?php foreach ($equipements as $equip): ?>
                    <li><i class="fas fa-check-circle" aria-hidden="true"></i> <?= e((string)$equip) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <?php if (!empty($proximites)): ?>
        <div class="detail-section">
            <h2><i class="fas fa-location-dot" aria-hidden="true"></i> À proximité</h2>
            <ul class="equipements-list">
                <?php foreach ($proximites as $p): ?>
                    <li><i class="fas fa-map-marker-alt" aria-hidden="true"></i> <?= e((string)$p) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <div class="detail-section contact-bien" id="contact-bien">
            <h2><i class="fas fa-pen" aria-hidden="true"></i> Vous souhaitez visiter ce bien ?</h2>
            <p>Laissez-nous vos coordonnées, nous vous recontactons dans l'heure.</p>

            <form class="contact-form" id="contactBienForm"
                  action="<?= e(url('contact')) ?>" method="post" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(genererCsrf()) ?>">
                <input type="hidden" name="bien_id" value="<?= (int)$bien['id'] ?>">
                <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">

                <div class="form-row-2">
                    <div class="form-field">
                        <label for="contact-name">Nom complet</label>
                        <input id="contact-name" type="text" name="name" autocomplete="name" required>
                    </div>
                    <div class="form-field">
                        <label for="contact-email">Email</label>
                        <input id="contact-email" type="email" name="email" autocomplete="email" required>
                    </div>
                </div>
                <div class="form-row-2">
                    <div class="form-field">
                        <label for="contact-phone">Téléphone</label>
                        <input id="contact-phone" type="tel" name="phone" autocomplete="tel" inputmode="tel">
                    </div>
                    <div class="form-field">
                        <label for="contact-subject">Disponibilité pour visite</label>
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
                    <label for="contact-message">Message (optionnel)</label>
                    <textarea id="contact-message" name="message" rows="3"
                              placeholder="Bonjour, je souhaite visiter « <?= e($altTitre) ?> »."></textarea>
                </div>

                <button type="submit" class="btn-primary">
                    <i class="fas fa-paper-plane" aria-hidden="true"></i> Envoyer ma demande
                </button>
            </form>
        </div>

        <div class="detail-back">
            <a href="<?= e(url('biens')) ?>" class="btn-details">
                <i class="fas fa-arrow-left" aria-hidden="true"></i> Retour à nos biens
            </a>
        </div>
    </div>
</section>

<div class="mobile-cta" role="region" aria-label="Actions rapides">
    <a href="tel:+212XXXXXXXXX" class="btn-call">
        <i class="fas fa-phone-alt" aria-hidden="true"></i> Appeler
    </a>
    <a href="#contact-bien" class="btn-visit">
        <i class="fas fa-envelope" aria-hidden="true"></i> Demander une visite
    </a>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var main   = document.getElementById('mainImage');
    var thumbs = document.querySelector('[data-gallery]');
    if (!main || !thumbs) return;
    thumbs.addEventListener('click', function (e) {
        var btn = e.target.closest('.gallery-thumb');
        if (!btn) return;
        main.src = btn.dataset.src;
        thumbs.querySelectorAll('.gallery-thumb').forEach(function (b) {
            b.classList.toggle('active', b === btn);
        });
    });
});
</script>

<?php require __DIR__ . '/../partials/chatbot-widget.php'; ?>
<?php require __DIR__ . '/../partials/footer.php'; ?>