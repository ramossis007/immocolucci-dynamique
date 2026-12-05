<?php require __DIR__ . '/../partials/header.php'; ?>

<div class="conciergerie-detail" style="padding-top: 120px;">
    <div class="container">
        
        <!-- EN-TÊTE -->
        <h1 class="titre-conciergerie"><?= e($bien['titre']) ?></h1>
        <div class="meta-infos">
            <span>★ Coup de Cœur</span>
            <span><i class="fas fa-map-marker-alt"></i> <?= e($bien['quartier']) ?>, <?= e($bien['ville']) ?></span>
            <span>👥 <?= (int)$bien['chambres'] * 2 ?> voyageurs</span>
            <span>🛏️ <?= (int)$bien['chambres'] ?> chambres</span>
            <span>🚿 <?= (int)$bien['salles_bain'] ?> sdb</span>
        </div>

        <!-- GALERIE PHOTOS (Mosaïque) -->
        <div class="galerie-mosaique">
            <?php if (!empty($medias)): ?>
                <?php 
                // On construit l'URL de la première image
                $imgPrincipale = BASE_PATH . '/public/assets/img/uploads/' . ltrim($medias[0]['chemin'], '/');
                ?>
                <div class="photo-principale" style="background-image: url('<?= e($imgPrincipale) ?>');"></div>
                
                <div class="photos-secondaires">
                    <?php for ($i = 1; $i <= 4; $i++): ?>
                        <?php if (isset($medias[$i])): 
                            $imgSecondaire = BASE_PATH . '/public/assets/img/uploads/' . ltrim($medias[$i]['chemin'], '/');
                        ?>
                            <div class="photo" style="background-image: url('<?= e($imgSecondaire) ?>');"></div>
                        <?php else: ?>
                            <!-- Placeholder si pas assez de photos -->
                            <div class="photo" style="background-color: #eee;"></div>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
            <?php else: ?>
                <div class="photo-principale" style="background-color: #eee;"></div>
            <?php endif; ?>
        </div>
        <button class="btn-voir-photos">Voir les <?= count($medias) ?> photos</button>

        <!-- CONTENU (2 colonnes) -->
        <div class="detail-contenu">
            <!-- COLONNE GAUCHE -->
            <div class="col-gauche">
                <h2>À propos de ce logement</h2>
                <div class="description">
                    <?= nl2br(e($bien['description'])) ?>
                </div>

                <h2>Équipements</h2>
                <div class="equipements">
                    <?php if (!empty($equipements)): ?>
                        <?php foreach ($equipements as $equip): ?>
                            <span>✅ <?= e($equip) ?></span>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <span>✅ Wi-Fi</span>
                        <span>✅ Climatisation</span>
                    <?php endif; ?>
                </div>

                <h2>Règles de la maison</h2>
                <ul class="regles">
                    <li>Arrivée : à partir de 15h00</li>
                    <li>Départ : avant 11h00</li>
                    <li>Non-fumeur</li>
                </ul>
            </div>

            <!-- COLONNE DROITE : Réservation -->
            <div class="col-droite">
                <div class="card-reservation">
                    <div class="prix">
                        <strong><?= number_format((float)$bien['prix'], 0, ',', ' ') ?> DH</strong> / nuit
                    </div>
                    
                    <div class="form-reservation">
                        <div class="row">
                            <div><label>Arrivée</label><input type="date" name="arrivee"></div>
                            <div><label>Départ</label><input type="date" name="depart"></div>
                        </div>
                        <div class="row">
                            <div>
                                <label>Voyageurs</label>
                                <select name="voyageurs">
                                    <option>1 voyageur</option>
                                    <option>2 voyageurs</option>
                                    <option>3 voyageurs</option>
                                    <option>4 voyageurs</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- BOUTON AIRBNB -->
                    <a href="https://www.airbnb.fr/rooms/VOTRE_ID_AIRBNB" target="_blank" class="btn-airbnb">
                        <i class="fab fa-airbnb"></i> Réserver sur Airbnb
                    </a>

                    <!-- BOUTON WHATSAPP -->
                    <a href="https://wa.me/212600000000?text=Bonjour,%20je%20souhaite%20des%20renseignements%20sur%20la%20<?= urlencode($bien['titre']) ?>" target="_blank" class="btn-whatsapp-inquiry">
                        <i class="fab fa-whatsapp"></i> Demander des renseignements
                    </a>

                    <p class="no-fees">💡 Réservation sécurisée via Airbnb. Contact direct par WhatsApp.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>