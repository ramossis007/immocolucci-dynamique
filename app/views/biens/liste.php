<?php
/**
 * Vue : Liste des biens
 */
require __DIR__ . '/../partials/header.php';

$filtres     = $filtresActifs ?? [];
$currentPage = max(1, (int)($page ?? 1));
$totalPages  = max(1, (int)($nbPages ?? 1));
$totalCount  = (int)($total ?? 0);
$hasFilters  = !empty(array_filter($filtres, fn($v) => $v !== null && $v !== ''));

// Valeurs par défaut si non définies par le contrôleur
$pageBannerTitle = $pageBannerTitle ?? "Nos biens d'exception";
$pageBannerSubtitle = $pageBannerSubtitle ?? "Villas, riads et appartements soigneusement sélectionnés à Agadir.";
$pageBreadcrumb = $pageBreadcrumb ?? "Nos biens";

// URL de pagination qui conserve les filtres
$pageUrl = fn(int $n) => e(url('biens?' . http_build_query(array_merge(
    array_filter($filtres, fn($v) => $v !== null && $v !== ''),
    ['page' => $n]
))));

// Fenêtre de pagination avec ellipses
$pageWindow = function (int $cur, int $tot, int $radius = 2): array {
    $out = [];
    for ($i = 1; $i <= $tot; $i++) {
        if ($i === 1 || $i === $tot || abs($i - $cur) <= $radius) $out[] = $i;
    }
    return $out;
};
?>

<section class="page-banner">
    <div class="page-banner-overlay"></div>
    <div class="container">
        <div class="page-banner-content">
            <nav class="breadcrumb" aria-label="Fil d'Ariane">
                <a href="<?= e(url('')) ?>">Accueil</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Nos biens</span>
            </nav>
            <h1>Nos biens d'exception</h1>
            <p>Villas, riads et appartements soigneusement sélectionnés à Agadir.</p>
        </div>
    </div>
</section>

<section class="properties-page">
    <div class="container">
        <form method="GET" action="<?= e(url('biens')) ?>" class="filters-bar" role="search" aria-label="Filtrer les biens">
            <div class="filter-group">
                <label for="filter-transaction">Transaction</label>
                <select id="filter-transaction" name="transaction">
                    <option value="">Toutes</option>
                    <option value="vente"    <?= ($filtres['transaction'] ?? '') === 'vente'    ? 'selected' : '' ?>>Vente</option>
                    <option value="location" <?= ($filtres['transaction'] ?? '') === 'location' ? 'selected' : '' ?>>Location</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="filter-type">Type</label>
                <select id="filter-type" name="type">
                    <option value="">Tous</option>
                    <?php foreach (['villa','riad','appartement','terrain','local'] as $t): ?>
                        <option value="<?= e($t) ?>" <?= ($filtres['type'] ?? '') === $t ? 'selected' : '' ?>><?= e(ucfirst($t)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-group">
                <label for="filter-prix">Prix max (DH)</label>
                <input type="number" id="filter-prix" name="prix_max" min="0" step="1000"
                       inputmode="numeric"
                       value="<?= e((string)($filtres['prix_max'] ?? '')) ?>"
                       placeholder="Ex : 5 000 000">
            </div>
            <div class="filter-group">
                <label for="filter-quartier">Quartier</label>
                <input type="search" id="filter-quartier" name="quartier" maxlength="100"
                       value="<?= e((string)($filtres['quartier'] ?? '')) ?>"
                       placeholder="Ex : Founty">
            </div>
            <button type="submit" class="btn-search">
                <i class="fas fa-search" aria-hidden="true"></i> Filtrer
            </button>
            <?php if ($hasFilters): ?>
                <a href="<?= e(url('biens')) ?>" class="btn-reset">Réinitialiser</a>
            <?php endif; ?>
        </form>

        <div class="results-count" role="status" aria-live="polite">
            <strong><?= $totalCount ?></strong> bien<?= $totalCount > 1 ? 's' : '' ?> trouvé<?= $totalCount > 1 ? 's' : '' ?>
            <?php if ($totalPages > 1): ?> — page <?= $currentPage ?> / <?= $totalPages ?><?php endif; ?>
        </div>

        <?php if (empty($biens)): ?>
            <div class="empty-state">
                <i class="fas fa-search" aria-hidden="true"></i>
                <h3>Aucun bien trouvé</h3>
                <p>Essayez de modifier vos critères de recherche.</p>
                <a href="<?= e(url('biens')) ?>" class="btn-primary">Voir tous les biens</a>
            </div>
        <?php else: ?>
            <div class="properties-grid">
                <?php foreach ($biens as $b): ?>
                    <?php require __DIR__ . '/carte.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($totalPages > 1): ?>
            <?php $window = $pageWindow($currentPage, $totalPages); $last = 0; ?>
            <nav class="pagination" aria-label="Pagination des résultats">
                <?php if ($currentPage > 1): ?>
                    <a class="page-link page-prev" href="<?= $pageUrl($currentPage - 1) ?>" rel="prev">
                        <i class="fas fa-chevron-left" aria-hidden="true"></i> Précédent
                    </a>
                <?php endif; ?>
                <?php foreach ($window as $n): ?>
                    <?php if ($last && $n - $last > 1): ?>
                        <span class="page-ellipsis" aria-hidden="true">…</span>
                    <?php endif; ?>
                    <?php if ($n === $currentPage): ?>
                        <span class="page-link active" aria-current="page"><?= $n ?></span>
                    <?php else: ?>
                        <a class="page-link" href="<?= $pageUrl($n) ?>"><?= $n ?></a>
                    <?php endif; ?>
                    <?php $last = $n; ?>
                <?php endforeach; ?>
                <?php if ($currentPage < $totalPages): ?>
                    <a class="page-link page-next" href="<?= $pageUrl($currentPage + 1) ?>" rel="next">
                        Suivant <i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/../partials/chatbot-widget.php'; ?>
<?php require __DIR__ . '/../partials/footer.php'; ?>