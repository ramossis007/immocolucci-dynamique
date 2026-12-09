<?php require __DIR__ . '/../partials/header.php'; ?>

<section class="page-banner">
    <div class="page-banner-overlay"></div>
    <div class="container">
        <div class="page-banner-content">
            <nav class="breadcrumb">
                <a href="<?= BASE_PATH ?>/public/">Accueil</a> <span>/</span> <span>Contact</span>
            </nav>
            <h1>Contactez-nous</h1>
            <p>Notre équipe est à votre écoute pour concrétiser votre projet.</p>
        </div>
    </div>
</section>

<section class="section section-light">
    <div class="container">
        <div class="contact-wrapper">
            <div class="contact-infos reveal-left">
                <div class="info-item">
                    <h4><i class="fas fa-map-marker-alt"></i> Adresse</h4>
                    <p>123, Boulevard Mohammed V, Gueliz, Agadir</p>
                </div>
                <div class="info-item">
                    <h4><i class="fas fa-phone-alt"></i> Téléphone</h4>
                    <p>+212 5 28 XX XX XX</p>
                </div>
                <div class="info-item">
                    <h4><i class="fas fa-envelope"></i> Email</h4>
                    <p>contact@immocolucci.ma</p>
                </div>
            </div>
                        <!-- CARTE GOOGLE MAPS -->
            <div class="contact-map reveal">
                <iframe 
                    width="100%" 
                    height="400" 
                    frameborder="0" 
                    style="border:0; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);" 
                    src="https://maps.google.com/maps?q=Gueliz,%20Agadir,%20Maroc&t=&z=14&ie=UTF8&iwloc=&output=embed" 
                    allowfullscreen>
                </iframe>
            </div>
            
                        <!-- Formulaire -->
            <div class="contact-form-container reveal-right">
                <?php $csrf = genererCsrf(); ?>
                <form class="contact-form" id="contactForm" action="<?= BASE_PATH ?>/public/contact" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off">
                    
                    <!-- Champ Nom -->
                    <div style="position: relative;">
                        <i class="fas fa-user" style="position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: var(--argent);"></i>
                        <input type="text" name="name" placeholder="Votre nom complet" required style="padding-left: 50px !important;">
                    </div>

                    <!-- Champ Email -->
                    <div style="position: relative;">
                        <i class="fas fa-envelope" style="position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: var(--argent);"></i>
                        <input type="email" name="email" placeholder="Votre adresse email" required style="padding-left: 50px !important;">
                    </div>

                    <!-- Champ Téléphone -->
                    <div style="position: relative;">
                        <i class="fas fa-phone-alt" style="position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: var(--argent);"></i>
                        <input type="tel" name="phone" placeholder="Votre numéro de téléphone" style="padding-left: 50px !important;">
                    </div>

                    <!-- Champ Sujet -->
                    <div style="position: relative;">
                        <i class="fas fa-tag" style="position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: var(--argent); z-index: 10;"></i>
                        <select name="subject" required style="padding-left: 50px !important; cursor: pointer;">
                            <option value="">Sujet de votre demande</option>
                            <option>Achat immobilier</option>
                            <option>Location</option>
                            <option>Conciergerie</option>
                            <option>Autre</option>
                        </select>
                    </div>

                    <!-- Champ Message -->
                    <div style="position: relative;">
                        <i class="fas fa-comment-dots" style="position: absolute; left: 20px; top: 20px; color: var(--argent);"></i>
                        <textarea name="message" rows="5" placeholder="Décrivez votre projet..." required style="padding-left: 50px !important;"></textarea>
                    </div>
                    
                    <button type="submit" class="btn-primary" style="width: 100%; padding: 18px; font-size: 1rem;">
                        <i class="fas fa-paper-plane"></i> Envoyer le message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>