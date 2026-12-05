<?php
if (!isset($b) || !is_array($b)) return;

$titre       = (string)($b['titre'] ?? 'Bien immobilier');
$slug        = (string)($b['slug'] ?? '');
$transaction = (string)($b['transaction_type'] ?? $b['transaction'] ?? '');
$isLocation  = $transaction === 'location';
$quartier    = (string)($b['quartier'] ?? '');
$ville       = (string)($b['ville'] ?? '');
$prix        = (float)($b['prix'] ?? 0);
$chambres    = (int)($b['chambres'] ?? 0);
$sallesBain  = (int)($b['salles_bain'] ?? 0);
$surface     = (int)($b['surface_habitable'] ?? $b['surface'] ?? 0);
$isVedette   = !empty($b['vedette']);
$categorie   = (string)($b['categorie'] ?? 'immobilier');

// 👇 LA CORRECTION EST ICI : On choisit la bonne URL selon la catégorie
if ($categorie === 'conciergerie') {
    $urlBien = BASE_PATH . '/public/bien/' . $slug;
}

// Image (on vérifie si le nom est en BDD, sinon on met un placeholder)
$imageNom = $b['image_principale'] ?? $b['photo_principale'] ?? $b['image'] ?? null;
if (!empty($imageNom)) {
    $imageUrl = BASE_PATH . '/public/assets/img/uploads/' . ltrim($imageNom, '/');
} else {
    $imageUrl = BASE_PATH . '/public/assets/img/placeholder.png';
}

$loc = trim(implode(', ', array_filter([$quartier, $ville])));
?>

<div class="property-card" data-type="<?= e($transaction) ?>">
    <a href="<?= e($urlBien) ?>" class="card-link">
        <div class="card-image">
            <img src="<?= e($imageUrl) ?>" alt="<?= e($titre) ?>" width="400" height="300" loading="lazy" style="width:100%; height:100%; object-fit:cover;">
            
            <?php if ($transaction !== ''): ?>
                <span class="badge badge-<?= $isLocation ? 'rent' : 'sale' ?>">
                    <?= $isLocation ? 'Location' : 'Vente' ?>
                </span>
            <?php endif; ?>
            
            <?php if ($isVedette): ?>
                <span class="badge-vedette"><i class="fas fa-star" aria-hidden="true"></i> Coup de cœur</span>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <h3><?= e($titre) ?></h3>
            <?php if ($loc !== ''): ?>
                <p class="location"><i class="fas fa-map-pin" aria-hidden="true"></i> <?= e($loc) ?></p>
            <?php endif; ?>
            <p class="price">
                <?= number_format($prix, 0, ',', ' ') ?> DH
                <?php if ($categorie === 'conciergerie'): ?>
                    / nuit
                <?php elseif ($isLocation): ?>
                    / mois
                <?php endif; ?>
            </p>
            <?php if ($chambres > 0 || $sallesBain > 0 || $surface > 0): ?>
                <div class="features">
                    <?php if ($chambres > 0): ?><span><i class="fas fa-bed" aria-hidden="true"></i> <?= $chambres ?> ch.</span><?php endif; ?>
                    <?php if ($sallesBain > 0): ?><span><i class="fas fa-bath" aria-hidden="true"></i> <?= $sallesBain ?> sdb</span><?php endif; ?>
                    <?php if ($surface > 0): ?><span><i class="fas fa-vector-square" aria-hidden="true"></i> <?= $surface ?> m²</span><?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </a>
</div>