<?php
if (!isset($b) || !is_array($b)) return;

$titre       = (string)($b['titre'] ?? 'Bien immobilier');
$slug        = (string)($b['slug'] ?? '');
$transaction = (string)($b['transaction_type'] ?? '');
$isLocation  = $transaction === 'location';
$quartier    = (string)($b['quartier'] ?? '');
$ville       = (string)($b['ville'] ?? '');
$prix        = (float)($b['prix'] ?? 0);
$chambres    = (int)($b['chambres'] ?? 0);
$sallesBain  = (int)($b['salles_bain'] ?? 0);
$surface     = (int)($b['surface_habitable'] ?? 0);
$isVedette   = !empty($b['vedette']);

// Lien sécurisé
$urlBien = $slug !== '' ? BASE_PATH . '/public/bien/' . $slug : '#';

// Image sécurisée (avec vérification du fichier)
$imageNom = $b['image_principale'] ?? null;
$imageUrl = BASE_PATH . '/public/assets/img/placeholder.png'; // Placeholder par défaut
if (!empty($imageNom)) {
    $cheminPhysique = __DIR__ . '/../../../public/assets/img/uploads/biens/' . $imageNom;
    if (file_exists($cheminPhysique)) {
        $imageUrl = BASE_PATH . '/public/assets/img/uploads/biens/' . $imageNom;
    }
}

$loc = trim(implode(', ', array_filter([$quartier, $ville])));
?>

<div class="property-card">
    <a href="<?= e($urlBien) ?>" class="card-link">
        <div class="card-image">
            <!-- On force la hauteur à 250px via le style inline au cas où le CSS saute -->
            <img src="<?= e($imageUrl) ?>" alt="<?= e($titre) ?>" style="width: 100%; height: 250px; object-fit: cover; display: block;">
            
            <?php if ($transaction !== ''): ?>
                <span class="badge badge-<?= $isLocation ? 'rent' : 'sale' ?>">
                    <?= $isLocation ? 'Location' : 'Vente' ?>
                </span>
            <?php endif; ?>
            
            <?php if ($isVedette): ?>
                <span class="badge-vedette"><i class="fas fa-star" aria-hidden="true"></i> Coup de cœur</span>
            <?php endif; ?>
        </div>
        <div class="card-body" style="padding: 20px;">
            <h3 style="font-size: 1.3rem; margin-bottom: 5px;"><?= e($titre) ?></h3>
            <?php if ($loc !== ''): ?>
                <p class="location" style="font-size: 0.85rem; color: var(--gray); margin-bottom: 10px;">
                    <i class="fas fa-map-pin" aria-hidden="true"></i> <?= e($loc) ?>
                </p>
            <?php endif; ?>
            
            <p class="price" style="font-size: 1.4rem; color: var(--foret); font-weight: bold; margin-bottom: 15px;">
                <?= number_format($prix, 0, ',', ' ') ?> DH
                <?php if ($isLocation): ?> / mois <?php endif; ?>
            </p>
            
            <?php if ($chambres > 0 || $sallesBain > 0 || $surface > 0): ?>
                <div class="features" style="display: flex; gap: 15px; font-size: 0.8rem; color: var(--gray);">
                    <?php if ($chambres > 0): ?><span><i class="fas fa-bed"></i> <?= $chambres ?> ch.</span><?php endif; ?>
                    <?php if ($sallesBain > 0): ?><span><i class="fas fa-bath"></i> <?= $sallesBain ?> sdb</span><?php endif; ?>
                    <?php if ($surface > 0): ?><span><i class="fas fa-vector-square"></i> <?= $surface ?> m²</span><?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </a>
</div>