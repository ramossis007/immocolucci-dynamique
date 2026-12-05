<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../app/models/Bien.php';
require_once __DIR__ . '/../app/helpers/upload.php';
$pdo = Database::getInstance()->getPdo();

$id = (int)($_GET['id'] ?? 0);
$bien = null;
$erreur = '';
$mediasAssocies = [];

// Tout en haut du fichier, après la vérification de l'ID :
$categorieDefaut = ($_GET['categorie'] ?? '') === 'conciergerie' ? 'conciergerie' : 'immobilier';

// Si c'est une modification, on garde la catégorie existante
$categorieActuelle = $bien['categorie'] ?? $categorieDefaut;

// Charger le bien si modification
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM biens WHERE id = ?");
    $stmt->execute([$id]);
    $bien = $stmt->fetch();
    if (!$bien) redirect(BASE_PATH . '/admin/biens.php');
    
    $stmt = $pdo->prepare("
        SELECT m.*, bm.est_principale, bm.ordre
        FROM medias m
        JOIN biens_medias bm ON m.id = bm.media_id
        WHERE bm.bien_id = ?
        ORDER BY bm.est_principale DESC, bm.ordre ASC
    ");
    $stmt->execute([$id]);
    $mediasAssocies = $stmt->fetchAll();
}

// Pré-remplissage catégorie
$categorieDefaut = ($_GET['categorie'] ?? '') === 'conciergerie' ? 'conciergerie' : 'immobilier';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierCsrf($_POST['csrf_token'] ?? '')) {
        $erreur = 'Session expirée.';
    } else {
        $titre = trim($_POST['titre'] ?? '');
        if ($titre === '') {
            $erreur = 'Le titre est obligatoire.';
        } else {
            $equipStr = trim($_POST['equipements'] ?? '');
            $equipArr = array_filter(array_map('trim', explode(',', $equipStr)));
            $equipementsJson = json_encode(array_values($equipArr));

            $data = [
                'titre'             => $titre,
                'description_courte'=> trim($_POST['description_courte'] ?? ''),
                'description'       => trim($_POST['description'] ?? ''),
                'type_bien'         => $_POST['type_bien'] ?? 'villa',
                'transaction_type'  => $_POST['transaction_type'] ?? 'location',
                'categorie'         => $_POST['categorie'] ?? 'immobilier',
                'statut'            => $_POST['statut'] ?? 'disponible',
                'prix'              => (float)($_POST['prix'] ?? 0),
                'surface_habitable' => (int)($_POST['surface_habitable'] ?? 0),
                'chambres'          => (int)($_POST['chambres'] ?? 0),
                'salles_bain'       => (int)($_POST['salles_bain'] ?? 0),
                'quartier'          => trim($_POST['quartier'] ?? ''),
                'ville'             => trim($_POST['ville'] ?? 'Agadir'),
                'equipements'       => $equipementsJson,
                'vedette'           => isset($_POST['vedette']) ? 1 : 0,
                'publie'            => isset($_POST['publie']) ? 1 : 0,
                'meta_title'        => trim($_POST['meta_title'] ?? ''),
                'meta_description'  => trim($_POST['meta_description'] ?? ''),
            ];

            $bienModel = new Bien();

            if ($id > 0) {
                $data['slug'] = $bien['slug']; // On garde le slug pour le SEO
                $data['id'] = $id;
                $sql = "UPDATE biens SET
                    titre = :titre, slug = :slug, description = :description, description_courte = :description_courte,
                    type_bien = :type_bien, transaction_type = :transaction_type, categorie = :categorie,
                    statut = :statut, prix = :prix, surface_habitable = :surface_habitable,
                    chambres = :chambres, salles_bain = :salles_bain,
                    quartier = :quartier, ville = :ville, equipements = :equipements,
                    vedette = :vedette, publie = :publie,
                    meta_title = :meta_title, meta_description = :meta_description
                    WHERE id = :id";
                $pdo->prepare($sql)->execute($data);
            } else {
                $data['slug'] = $bienModel->genererSlug($data['titre']);
                $sql = "INSERT INTO biens
                    (titre, slug, description, description_courte, type_bien, transaction_type, categorie,
                     statut, prix, surface_habitable, chambres, salles_bain,
                     quartier, ville, equipements, vedette, publie, meta_title, meta_description, created_at)
                    VALUES
                    (:titre, :slug, :description, :description_courte, :type_bien, :transaction_type, :categorie,
                     :statut, :prix, :surface_habitable, :chambres, :salles_bain,
                     :quartier, :ville, :equipements, :vedette, :publie, :meta_title, :meta_description, NOW())";
                $pdo->prepare($sql)->execute($data);
                $id = (int)$pdo->lastInsertId();
            }

            // 👇 MODIFICATION 1 : Upload photos avec Alt SEO
            if (!empty($_FILES['photos']['name'][0])) {
                $resultats = uploadMultiple($_FILES['photos'], 'biens');
                $altTexts = $_POST['alt_texts'] ?? []; // Récupération des textes alt
                
                foreach ($resultats as $index => $r) {
                    if (!empty($r['success'])) {
                        // On prend le texte alt envoyé, sinon on met le titre par défaut
                        $alt = !empty($altTexts[$index]) ? trim($altTexts[$index]) : $titre;
                        
                        $stmt = $pdo->prepare("INSERT INTO medias (nom_fichier, chemin, type_mime, taille, alt_text, dossier, uploade_par) VALUES (?, ?, ?, ?, ?, ?, ?)");
                        $stmt->execute([$r['nom'], $r['chemin'], $r['type'], $r['taille'], $alt, 'biens', $_SESSION['utilisateur_id']]);
                        $mediaId = (int)$pdo->lastInsertId();
                        $maxOrdre = (int)$pdo->query("SELECT MAX(ordre) FROM biens_medias WHERE bien_id = $id")->fetchColumn();
                        $stmt = $pdo->prepare("INSERT INTO biens_medias (bien_id, media_id, est_principale, ordre) VALUES (?, ?, 0, ?)");
                        $stmt->execute([$id, $mediaId, $maxOrdre + 1]);
                    }
                }
            }

            // 👇 MODIFICATION 2 : Mise à jour des médias existants (Alt SEO)
                       // Gérer les médias existants (mise à jour Alt, Principale, et SUPPRESSION)
            $keptMedias = $_POST['medias_existants'] ?? [];
            $keptMedias = array_map('intval', $keptMedias);

            // 1. Récupérer tous les médias actuellement liés à ce bien
            $stmt = $pdo->prepare("SELECT media_id FROM biens_medias WHERE bien_id = ?");
            $stmt->execute([$id]);
            $currentMedias = $stmt->fetchAll(PDO::FETCH_COLUMN);

            // 2. Identifier ceux qui ont été décochés (présents avant, absents maintenant)
            $deletedMedias = array_diff($currentMedias, $keptMedias);

            // 3. Supprimer les liens et les fichiers physiques pour les médias décochés
            foreach ($deletedMedias as $delId) {
                // Supprimer le lien avec le bien
                $pdo->prepare("DELETE FROM biens_medias WHERE bien_id = ? AND media_id = ?")->execute([$id, $delId]);
                
                // Récupérer le chemin du fichier pour le supprimer du serveur
                $stmt = $pdo->prepare("SELECT chemin FROM medias WHERE id = ?");
                $stmt->execute([$delId]);
                $chemin = $stmt->fetchColumn();
                
                if ($chemin) {
                    $filePath = __DIR__ . '/../public/assets/img/uploads/' . $chemin;
                    if (file_exists($filePath)) unlink($filePath); // Supprime le fichier
                }
                
                // Supprimer l'entrée dans la table medias
                $pdo->prepare("DELETE FROM medias WHERE id = ?")->execute([$delId]);
            }

            // 4. Mettre à jour les médias conservés (Votre ancien code)
            if (!empty($keptMedias)) {
                $altExistants = $_POST['alt_existants'] ?? [];
                foreach ($keptMedias as $mediaId) {
                    $estPrincipale = ((int)($_POST['media_principale'] ?? 0) === $mediaId) ? 1 : 0;
                    
                    $stmt = $pdo->prepare("UPDATE biens_medias SET est_principale = ? WHERE bien_id = ? AND media_id = ?");
                    $stmt->execute([$estPrincipale, $id, $mediaId]);
                    
                    if (isset($altExistants[$mediaId])) {
                        $alt = trim($altExistants[$mediaId]);
                        $stmt = $pdo->prepare("UPDATE medias SET alt_text = ? WHERE id = ?");
                        $stmt->execute([$alt, $mediaId]);
                    }
                }
            }

            redirect(BASE_PATH . '/admin/bien-edit.php?id=' . $id . '&msg=ok');
        }
    }
}

$csrf = genererCsrf();
require __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <h1><?= $id > 0 ? 'Modifier' : 'Publier' ?> une annonce</h1>
    <a href="<?= BASE_PATH ?>/admin/biens.php" class="btn-primary">← Retour</a>
</div>

<?php if ($erreur): ?><div class="alert-error"><?= e($erreur) ?></div><?php endif; ?>
<?php if (!empty($_GET['msg'])): ?><div class="alert-success">Annonce enregistrée.</div><?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="form-bien" id="annonceForm">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

    <!-- ===== 1. DESCRIPTION & CONTENU ===== -->
    <div class="form-section">
        <h3>📝 1. Description & Contenu</h3>

        <div class="form-row">
            <label>Titre de l'annonce * (max 65 car.)</label>
            <input type="text" name="titre" id="titre" value="<?= e($bien['titre'] ?? '') ?>" maxlength="65" required oninput="updateCounters()">
            <small class="char-count"><span id="titreCount">0</span>/65</small>
        </div>

        <div class="form-row">
            <label>Accroche courte (max 160 car.)</label>
            <textarea name="description_courte" id="description_courte" rows="2" maxlength="160" oninput="updateCounters()"><?= e($bien['description_courte'] ?? '') ?></textarea>
            <small class="char-count"><span id="courteCount">0</span>/160</small>
        </div>

        <div class="form-row">
            <label>Description complète</label>
            <textarea name="description" id="description" rows="8"><?= e($bien['description'] ?? '') ?></textarea>
        </div>
    </div>

    <!-- ===== 2. GALERIE PHOTOS ===== -->
    <div class="form-section">
        <h3>📸 2. Galerie Photos</h3>

        <?php if (!empty($mediasAssocies)): ?>
        <div class="medias-associes">
            <?php foreach ($mediasAssocies as $m): ?>
            <div class="media-item-select">
                <img src="<?= BASE_PATH ?>/public/assets/img/uploads/<?= e($m['chemin']) ?>" alt="">
                <label><input type="checkbox" name="medias_existants[]" value="<?= (int)$m['id'] ?>" checked> Garder</label>
                <label><input type="radio" name="media_principale" value="<?= (int)$m['id'] ?>" <?= $m['est_principale'] ? 'checked' : '' ?>> Principale</label>
                <!-- 👇 AJOUT : Champ Alt SEO pour photos existantes -->
                <input type="text" name="alt_existants[<?= (int)$m['id'] ?>]" value="<?= e($m['alt_text'] ?? '') ?>" placeholder="Texte Alt SEO" style="width: 100%; margin-top: 5px; font-size: 0.8rem; padding: 4px;">
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="upload-photos">
            <label>Ajouter de nouvelles photos</label>
            <input type="file" name="photos[]" id="photosInput" multiple accept="image/*">
            <small>JPG, PNG, WebP — max 20 images</small>
            <!-- 👇 AJOUT : Zone d'aperçu pour les nouvelles photos -->
            <div id="preview-alt-container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px; margin-top: 15px;"></div>
        </div>
    </div>

    <!-- ===== 3. SEO & MÉTADONNÉES ===== -->
    <div class="form-section">
        <h3>🔍 3. SEO & Métadonnées</h3>

        <div class="form-row">
            <label>Slug URL (auto-généré)</label>
            <input type="text" name="slug_preview" id="slug_preview" value="<?= e($bien['slug'] ?? '') ?>" readonly>
            <small>Le slug est généré automatiquement et préservé pour le SEO.</small>
        </div>

        <div class="form-row">
            <label>Meta Title (max 60 car.)</label>
            <input type="text" name="meta_title" id="meta_title" value="<?= e($bien['meta_title'] ?? '') ?>" maxlength="60" oninput="updateCounters()">
            <small class="char-count"><span id="metaTitleCount">0</span>/60</small>
        </div>

        <div class="form-row">
            <label>Meta Description (max 160 car.)</label>
            <textarea name="meta_description" id="meta_description" rows="2" maxlength="160" oninput="updateCounters()"><?= e($bien['meta_description'] ?? '') ?></textarea>
            <small class="char-count"><span id="metaDescCount">0</span>/160</small>
        </div>

        <!-- APERÇU GOOGLE (SERP) -->
        <div class="form-row">
            <label>Aperçu Google</label>
            <div class="serp-preview">
                <div class="serp-url" id="serpUrl">https://immocolucci.ma/bien/...</div>
                <div class="serp-title" id="serpTitle">Titre de l'annonce</div>
                <div class="serp-desc" id="serpDesc">Description de l'annonce...</div>
            </div>
        </div>
    </div>

    <!-- ===== INFOS COMPLÉMENTAIRES ===== -->
    <div class="form-section">
        <h3>ℹ️ Informations complémentaires</h3>
        
        <!-- J'ai laissé votre double bloc tel quel pour ne pas vous perturber, 
             mais sachez que le champ caché "categorie" écrase le select en dessous. 
             Vous pouvez supprimer le bloc <select name="categorie"> si vous voulez nettoyer. -->
        <div class="form-row-2">
            <input type="hidden" name="categorie" value="<?= e($categorieActuelle) ?>">
            <div>
                <label>Type d'annonce</label>
                <p style="background:#f0f0f0; padding:10px; border-radius:5px; margin:0; font-weight:600;">
                    <?= $categorieActuelle === 'conciergerie' ? '🏖️ Conciergerie (Location saisonnière)' : '🏢 Agence (Immobilier)' ?>
                </p>
            </div>
            <div>
                <label>Statut</label>
                <select name="statut">
                    <?php foreach (['disponible','reserve','vendu','loue'] as $s): ?>
                        <option value="<?= $s ?>" <?= ($bien['statut'] ?? '') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row-2">
            <div>
                <label>Catégorie</label>
                <select name="categorie">
                    <option value="immobilier" <?= ($bien['categorie'] ?? $categorieDefaut) === 'immobilier' ? 'selected' : '' ?>>Agence (Immobilier)</option>
                    <option value="conciergerie" <?= ($bien['categorie'] ?? $categorieDefaut) === 'conciergerie' ? 'selected' : '' ?>>Conciergerie (Location saisonnière)</option>
                </select>
            </div>
            <div>
                <label>Statut</label>
                <select name="statut">
                    <?php foreach (['disponible','reserve','vendu','loue'] as $s): ?>
                        <option value="<?= $s ?>" <?= ($bien['statut'] ?? '') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row-4">
            <div><label>Prix (DH / nuit)</label><input type="number" name="prix" value="<?= e($bien['prix'] ?? '0') ?>"></div>
            <div><label>Surface (m²)</label><input type="number" name="surface_habitable" value="<?= e($bien['surface_habitable'] ?? '0') ?>"></div>
            <div><label>Chambres</label><input type="number" name="chambres" value="<?= e($bien['chambres'] ?? '0') ?>"></div>
            <div><label>Salles de bain</label><input type="number" name="salles_bain" value="<?= e($bien['salles_bain'] ?? '0') ?>"></div>
        </div>

        <div class="form-row-2">
            <div><label>Quartier</label><input type="text" name="quartier" value="<?= e($bien['quartier'] ?? '') ?>"></div>
            <div><label>Ville</label><input type="text" name="ville" value="<?= e($bien['ville'] ?? 'Agadir') ?>"></div>
        </div>

        <div class="form-row">
            <label>Équipements (séparés par virgules)</label>
            <textarea name="equipements" rows="2"><?php
                $equip = $bien['equipements'] ?? '';
                $equipArr = json_decode($equip, true);
                echo e(is_array($equipArr) ? implode(', ', $equipArr) : $equip);
            ?></textarea>
        </div>

        <div class="form-row-checkbox">
            <label><input type="checkbox" name="publie" <?= ($bien['publie'] ?? 1) ? 'checked' : '' ?>> Publier l'annonce</label>
            <label><input type="checkbox" name="vedette" <?= ($bien['vedette'] ?? 0) ? 'checked' : '' ?>> Mettre en vedette</label>
        </div>
    </div>

    <button type="submit" class="btn-primary">💾 Enregistrer l'annonce</button>
</form>

<!-- 👇 AJOUT : JAVASCRIPT POUR L'APERÇU DES NOUVELLES PHOTOS -->
<script>
document.getElementById('photosInput').addEventListener('change', function(e) {
    const container = document.getElementById('preview-alt-container');
    container.innerHTML = ''; 

    Array.from(this.files).forEach((file, index) => {
        if (!file.type.startsWith('image/')) return;

        const reader = new FileReader();
        reader.onload = function(event) {
            const div = document.createElement('div');
            div.style.cssText = 'border: 1px solid #ddd; padding: 10px; border-radius: 8px; background: #fff;';
            
            const img = document.createElement('img');
            img.src = event.target.result;
            img.style.cssText = 'width: 100%; height: 100px; object-fit: cover; border-radius: 4px; margin-bottom: 8px;';
            
            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'alt_texts[]'; 
            input.placeholder = 'Alt SEO';
            input.style.cssText = 'width: 100%; padding: 4px; font-size: 0.8rem; border: 1px solid #ccc; border-radius: 4px;';

            div.appendChild(img);
            div.appendChild(input);
            container.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
});

// JAVASCRIPT EXISTANT POUR LES COMPTEURS ET L'APERÇU GOOGLE
function updateCounters() {
    const titre = document.getElementById('titre');
    const courte = document.getElementById('description_courte');
    const metaTitle = document.getElementById('meta_title');
    const metaDesc = document.getElementById('meta_description');

    document.getElementById('titreCount').textContent = titre.value.length;
    document.getElementById('courteCount').textContent = courte.value.length;
    document.getElementById('metaTitleCount').textContent = metaTitle.value.length;
    document.getElementById('metaDescCount').textContent = metaDesc.value.length;

    document.getElementById('serpTitle').textContent = metaTitle.value || titre.value || 'Titre de l\'annonce';
    document.getElementById('serpDesc').textContent = metaDesc.value || courte.value || 'Description de l\'annonce...';
    
    const slug = (titre.value || '')
        .toLowerCase()
        .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-|-$/g, '');
    document.getElementById('serpUrl').textContent = 'https://immocolucci.ma/bien/' + (slug || '...');
    document.getElementById('slug_preview').value = slug;
}

document.addEventListener('DOMContentLoaded', updateCounters);
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>