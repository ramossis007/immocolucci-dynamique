<?php require __DIR__ . '/../partials/header.php'; ?>

<!-- 1. HERO SECTION (Pas d'animation ici pour un chargement immédiat) -->
<section class="hero" style="background-image: url('<?= e($heroImage ?? 'https://images.unsplash.com/photo-1613490493576-7fde63acd811') ?>');">
    <div class="hero-overlay"></div>
    <div class="container hero-container">
        <div class="hero-text">
            <span class="eyebrow">Agence Immobilière & Conciergerie — Agadir</span>
            <h1>L'art de vivre<br>sur la côte atlantique</h1>
            <p>Villas contemporaines, riads authentiques et services sur-mesure pour une expérience d'exception.</p>
        </div>
        <form action="<?= BASE_PATH ?>/public/biens" method="GET" class="hero-search-bar">
            <div class="search-group">
                <label>Transaction</label>
                <select name="transaction">
                    <option value="">Tout</option>
                    <option value="vente">Achat</option>
                    <option value="location">Location</option>
                </select>
            </div>
            <div class="search-group">
                <label>Type de bien</label>
                <select name="type">
                    <option value="">Tous</option>
                    <option value="villa">Villa</option>
                    <option value="appartement">Appartement</option>
                    <option value="riad">Riad</option>
                </select>
            </div>
            <button type="submit" class="btn-search-hero"><i class="fas fa-search"></i> Rechercher</button>
        </form>
        <?php if (!empty($bienVedette)): ?>
            <a href="<?= BASE_PATH ?>/public/bien/<?= e($bienVedette['slug']) ?>" class="hero-vedette-card">
                <?php 
                    $nomImage = $bienVedette['image_principale'] ?? null;
                    if (!empty($nomImage) && file_exists(__DIR__ . '/../../../public/assets/img/uploads/biens/' . $nomImage)) {
                        $imgVedette = BASE_PATH . '/public/assets/img/uploads/biens/' . $nomImage;
                    } else {
                        $imgVedette = BASE_PATH . '/public/assets/img/placeholder.png';
                    }
                ?>
                <div class="vedette-image" style="background-image: url('<?= e($imgVedette) ?>');"></div>
                <div class="vedette-content">
                    <span class="badge-vedette"><i class="fas fa-star"></i> Coup de Cœur</span>
                    <h3><?= e(ucwords($bienVedette['titre'])) ?></h3>
                    <p class="price"><?= number_format((float)$bienVedette['prix'], 0, ',', ' ') ?> DH</p>
                    <span class="btn-details">Découvrir ce bien <i class="fas fa-arrow-right"></i></span>
                </div>
            </a>
        <?php endif; ?>
    </div>
    <div class="scroll-indicator">
        <span></span>
        <span></span>
    </div>
</section>

<!-- 2. STATS (Apparition simple) -->
<section class="stats-band reveal">
    <div class="container">
        <div class="stat"><div class="stat-number">15<span>+</span></div><div class="stat-label">Années d'expérience</div></div>
        <div class="stat"><div class="stat-number">320</div><div class="stat-label">Biens gérés</div></div>
        <div class="stat"><div class="stat-number">99<span>%</span></div><div class="stat-label">Satisfaction</div></div>
        <div class="stat"><div class="stat-number">4</div><div class="stat-label">Quartiers d'exception</div></div>
    </div>
</section>

<!-- 3. BIENS AGENCE (Titre et grille) -->
<section class="section section-light" id="properties">
    <div class="container">
        <div class="section-header reveal">
            <span class="eyebrow">Nos sélections</span>
            <h2>Biens d'exception</h2>
            <p>Des propriétés uniques à l'achat ou à la location longue durée.</p>
        </div>
        <div class="properties-grid reveal">
            <?php if (empty($biens)): ?>
                <p>Aucun bien disponible.</p>
            <?php else: ?>
                <?php foreach ($biens as $b): ?>
                    <?php require __DIR__ . '/../biens/carte.php'; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="section-footer reveal">
            <a href="<?= BASE_PATH ?>/public/biens" class="btn-ghost">Voir tous les biens <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- 4. CTA CONCIERGERIE (Effet Split-Screen : Image gauche, Texte droite) -->
<section class="section-conciergerie-cta">
    <div class="cta-split">
        <!-- 👇 L'image glisse depuis la gauche -->
        <div class="cta-image reveal-left" style="background-image: url('https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1000&q=80');"></div>
        <!-- 👇 Le texte glisse depuis la droite -->
        <div class="cta-content reveal-right">
            <span class="eyebrow" style="color: var(--argent);">Location courte durée</span>
            <h2 style="color: var(--breeze);">Vivez l'expérience Agadir</h2>
            <p style="color: rgba(255,255,255,0.8);">Envie d'évasion ? Découvrez notre collection exclusive de villas et riads en location saisonnière. Un service de conciergerie sur-mesure pour des vacances inoubliables.</p>
            <a href="<?= BASE_PATH ?>/public/conciergerie" class="btn-primary" style="margin-top: 20px;">Explorer les locations <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- 5. SERVICES (Titre et grille) -->
<section class="section" id="services">
    <div class="container">
        <div class="section-header reveal">
            <span class="eyebrow">Notre expertise</span>
            <h2>Un service sur-mesure</h2>
            <p>Au-delà de l'immobilier, nous prenons soin de votre patrimoine.</p>
        </div>
        <div class="services-grid reveal">
            <article class="service-card">
                <i class="fas fa-handshake"></i>
                <h3>Transaction</h3>
                <p>Vente et acquisition de biens d'exception.</p>
            </article>
            <article class="service-card">
                <i class="fas fa-key"></i>
                <h3>Gestion Locative</h3>
                <p>Nous gérons votre bien et vos locataires en toute sérénité.</p>
            </article>
            <article class="service-card">
                <i class="fas fa-building"></i>
                <h3>Syndic</h3>
                <p>Gestion complète de votre copropriété.</p>
            </article>
        </div>
        <div class="section-footer reveal">
            <a href="<?= BASE_PATH ?>/public/services" class="btn-ghost">Découvrir tous nos services <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- SECTION À PROPOS (Fond clair pour séparer) -->
<section class="section section-light" id="about">
    <div class="container about-content reveal">
        <span class="eyebrow" style="color: var(--foret);">À propos</span>
        <h2 style="color: var(--nuit);">Une vision, une passion</h2>
        <p style="color: var(--gray);"><strong>Immo Colucci</strong> vous accompagne dans la recherche de biens d'exception à Agadir, avec un service discret et exigeant. Nous croyons en une relation de confiance durable avec nos clients, qu'ils soient à la recherche de leur résidence principale ou d'un investissement locatif.</p>
    </div>
</section>

<!-- 6. CONTACT (Fond sombre) -->
<section class="section section-dark" id="contact">
    <div class="container">
        <div class="contact-wrapper">
            <!-- Colonne gauche : Texte -->
            <div class="reveal-left" style="display: flex; flex-direction: column; justify-content: center;">
                <span class="eyebrow" style="color: var(--argent);">Contact</span>
                <h2 style="color: var(--breeze); font-size: 2.5rem; margin-bottom: 20px;">Parlons de votre projet</h2>
                <p style="color: rgba(248,255,251,0.8); margin-bottom: 30px;">
                    Une question sur un bien, un projet d'achat ou une demande de conciergerie ? Notre équipe vous répond sous 24h.
                </p>
                
                <h4 style="color:var(--breeze); margin-bottom:15px; font-size: 1.1rem;">Coordonnées</h4>
                <p style="color: rgba(248,255,251,0.8); margin-bottom: 10px;"><i class="fas fa-map-marker-alt" style="color: var(--argent); margin-right: 10px;"></i> 123, Boulevard Mohammed V, Gueliz, Agadir</p>
                <p style="color: rgba(248,255,251,0.8); margin-bottom: 10px;"><i class="fas fa-phone-alt" style="color: var(--argent); margin-right: 10px;"></i> +212 5 28 XX XX XX</p>
                <p style="color: rgba(248,255,251,0.8);"><i class="fas fa-envelope" style="color: var(--argent); margin-right: 10px;"></i> contact@immocolucci.ma</p>
            </div>
            
            <!-- Colonne droite : Formulaire -->
            <div class="contact-form-container reveal-right" style="background: var(--white); padding: 40px; border-radius: 12px; box-shadow: 0 20px 40px rgba(0,0,0,0.2);">
                <?php $csrf = genererCsrf(); ?>
                <form class="contact-form" action="<?= BASE_PATH ?>/public/contact" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off">
                    
                    <div class="form-row-2">
                        <div class="form-field">
                            <label for="name">Nom complet</label>
                            <input type="text" id="name" name="name" placeholder="Votre nom" required>
                        </div>
                        <div class="form-field">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="Votre email" required>
                        </div>
                    </div>
                    
                    <div class="form-row-2">
                        <div class="form-field">
                            <label for="phone">Téléphone</label>
                            <input type="tel" id="phone" name="phone" placeholder="Votre téléphone">
                        </div>
                        <div class="form-field">
                            <label for="subject">Sujet</label>
                            <select id="subject" name="subject" required>
                                <option value="">Choisir un sujet</option>
                                <option>Achat immobilier</option>
                                <option>Location</option>
                                <option>Conciergerie</option>
                                <option>Autre</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="4" placeholder="Votre message..." required></textarea>
                    </div>
                    
                    <button type="submit" class="btn-primary" style="width: 100%;">Envoyer le message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../partials/chatbot-widget.php'; ?>
<?php require __DIR__ . '/../partials/footer.php'; ?>