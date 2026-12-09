<?php require __DIR__ . '/../partials/header.php'; ?>

<!-- BANNIÈRE -->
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

<!-- LISTE -->
<section class="properties-page">
    <div class="container">
        <form method="GET" action="<?= e(url('biens')) ?>" class="filters-bar" role="search">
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
                <input type="number" id="filter-prix" name="prix_max" min="0" step="1000" value="<?= e((string)($filtres['prix_max'] ?? '')) ?>" placeholder="Ex : 5 000 000">
            </div>
            <div class="filter-group">
                <label for="filter-quartier">Quartier</label>
                <input type="search" id="filter-quartier" name="quartier" value="<?= e((string)($filtres['quartier'] ?? '')) ?>" placeholder="Ex : Founty">
            </div>
            <button type="submit" class="btn-search"><i class="fas fa-search"></i> Filtrer</button>
            <?php if ($hasFilters): ?>
                <a href="<?= e(url('biens')) ?>" class="btn-reset">Réinitialiser</a>
            <?php endif; ?>
        </form>

        <div class="results-count">
            <strong><?= $totalCount ?></strong> bien<?= $totalCount > 1 ? 's' : '' ?> trouvé<?= $totalCount > 1 ? 's' : '' ?>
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

        <!-- Pagination (laissée telle quelle si vous l'avez) -->
    </div>
</section>

<?php require __DIR__ . '/../partials/chatbot-widget.php'; ?>
<?php require __DIR__ . '/../partials/footer.php'; ?>