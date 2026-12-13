<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="data:,">
    
    <!-- Titre & Meta SEO -->
    <title><?= e($pageTitle ?? 'Immo Colucci | Agence Immobilière à Agadir') ?></title>
    <meta name="description" content="<?= e($pageDescription ?? 'Découvrez notre sélection de villas, riads et appartements d\'exception à Agadir. Vente, location et conciergerie.') ?>">
    <?php if (!empty($pageCanonical)): ?><link rel="canonical" href="<?= e($pageCanonical) ?>"><?php endif; ?>
            <!-- ===== OPEN GRAPH (Partage Réseaux Sociaux) ===== -->
    <?php 
        // On vérifie si une image a été définie par le contrôleur, sinon on met une image par défaut
        $metaImage = $ogImage ?? (BASE_PATH . '/public/assets/img/placeholder.png'); 
    ?>
    <meta property="og:title" content="<?= e($pageTitle ?? 'Immo Colucci | Agence Immobilière à Agadir') ?>">
    <meta property="og:description" content="<?= e($pageDescription ?? 'Découvrez notre sélection de biens d\'exception à Agadir.') ?>">
    <meta property="og:image" content="<?= e($metaImage) ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]" ?>">
    
    <!-- Pour Twitter (X) -->
    <meta name="twitter:card" content="summary_large_image">

    <!-- Polices (Tenor Sans + FontAwesome) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tenor+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- Styles CSS -->
    <link rel="stylesheet" href="<?= BASE_PATH ?>/public/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/public/assets/css/chatbot.css">
    <?php if (!empty($css)): ?>
        <link rel="stylesheet" href="<?= BASE_PATH ?>/public/assets/css/<?= e($css) ?>.css">
    <?php endif; ?>
</head>
<body>

<header class="header">
    <div class="container">
        
        <!-- Logo Image -->
        <div class="logo">
            <a href="<?= BASE_PATH ?>/public/">
                <img src="<?= BASE_PATH ?>/public/assets/img/colucci.jpg" alt="Immo Colucci">
            </a>
        </div>

        <!-- Navigation -->
        <nav class="nav" id="mainNav">
            <ul>
                <li><a href="<?= BASE_PATH ?>/public/">Accueil</a></li>
                <li><a href="<?= BASE_PATH ?>/public/biens">Biens</a></li>
                <li><a href="<?= BASE_PATH ?>/public/conciergerie">Conciergerie</a></li>
                <li><a href="<?= BASE_PATH ?>/public/services">Services</a></li>
                <li><a href="<?= BASE_PATH ?>/public/blog">Blog</a></li>
                <li><a href="<?= BASE_PATH ?>/public/emploi">Carrières</a></li>
                <li><a href="<?= BASE_PATH ?>/public/#about">À propos</a></li>
            </ul>
        </nav>

        <!-- Bouton Contact & Burger -->
        <a href="<?= BASE_PATH ?>/public/contact" class="header-cta">Contact</a>
        
        <button class="hamburger" id="hamburgerBtn" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<main>