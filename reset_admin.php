<?php
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/config/database.php';

$email = 'admin@immocolucci.ma';
$password = 'Admin1234!'; // Votre nouveau mot de passe
$nom = 'Administrateur Principal';

// On crypte le mot de passe pour qu'il soit sécurisé
$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    $pdo = Database::getInstance()->getPdo();
    
    // On supprime l'ancien compte avec cet email s'il existe
    $pdo->exec("DELETE FROM utilisateurs WHERE email = '$email'"); 
    
    // On insère le nouveau compte
    $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?, ?, ?, 'admin')");
    $stmt->execute([$nom, $email, $hash]);
    
    echo "<div style='font-family:sans-serif; padding:20px; background:#d4edda; color:#155724; border:1px solid #c3e6cb; max-width:600px; margin:50px auto;'>";
    echo "<h2>✅ Compte administrateur prêt !</h2>";
    echo "<p>Voici vos identifiants :</p>";
    echo "<ul>";
    echo "<li>Email : <strong>$email</strong></li>";
    echo "<li>Mot de passe : <strong>$password</strong></li>";
    echo "</ul>";
    echo "<p><a href='admin/login.php'>👉 Cliquez ici pour vous connecter</a></p>";
    echo "</div>";
} catch (Exception $e) {
    echo "<h2 style='color:red;'>❌ Erreur : " . $e->getMessage() . "</h2>";
    echo "<p>Vérifiez que la table s'appelle bien 'utilisateurs' dans phpMyAdmin.</p>";
}