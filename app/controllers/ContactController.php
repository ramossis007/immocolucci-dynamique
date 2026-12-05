<?php
declare(strict_types=1);

class ContactController {

    /** GET /contact — page de contact générique */
    public function index(): void {
        $view = __DIR__ . '/../views/pages/contact.php';
        if (!is_file($view)) {
            http_response_code(404);
            print('<h1>404 — Page contact introuvable</h1>');
            return;
        }
        require $view;
    }

    /** POST /contact — traitement du formulaire (AJAX OU form classique) */
    public function send(): void {
        exigerPost();

        // Détection du mode : requête AJAX / JSON accepté → réponse JSON, sinon redirection
        $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])
                    && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
                || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

        // Petit utilitaire local pour ne pas dupliquer la logique de sortie
        $respond = function (bool $ok, string $msg, int $httpCode = 200, ?string $redirectTo = null) use ($isAjax): void {
            if ($isAjax) {
                jsonResponse(['success' => $ok, 'message' => $msg], $ok ? 200 : $httpCode);
            }
            flash($ok ? 'success' : 'error', $msg);
            redirect($redirectTo ?? url('biens'));
        };

        // ---- 1. CSRF ----
        if (!verifierCsrf($_POST['csrf_token'] ?? null)) {
            $respond(false, 'Session expirée, merci de recharger la page.', 403, url('contact'));
        }

        // ---- 2. Honeypot (bots silencieux) ----
        if (!empty($_POST['website'])) {
            $respond(true, 'Message envoyé.');
        }

        // ---- 3. Rate limiting (5 envois / 10 min / IP) ----
        $ip  = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $cle = 'contact:' . $ip;
        if (throttleRestant($cle, 5, 600) > 0) {
            $respond(false, 'Trop de demandes. Réessayez dans quelques minutes.', 429, url('contact'));
        }

        // ---- 4. Validation ----
        $nom     = trim((string)($_POST['name']    ?? ''));
        $email   = trim((string)($_POST['email']   ?? ''));
        $phone   = trim((string)($_POST['phone']   ?? ''));
        $sujet   = trim((string)($_POST['subject'] ?? ''));
        $message = trim((string)($_POST['message'] ?? ''));
        $bienId  = (int)   ($_POST['bien_id']      ?? 0);
        $slug    = trim((string)($_POST['bien_slug'] ?? ''));

        $errors = [];
        if ($nom === '')                                            $errors[] = 'nom';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))             $errors[] = 'email';
        if ($sujet === '')                                          $errors[] = 'disponibilité';

        if ($errors) {
            $respond(false, 'Champs invalides : ' . implode(', ', $errors), 400, url('biens'));
        }

        // ---- 5. Insertion BDD ----
        try {
            $pdo  = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare(
                "INSERT INTO messages (nom, email, telephone, sujet, message, bien_id, lu, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, 0, NOW())"
            );
            $stmt->execute([
                mb_substr($nom, 0, 150),
                $email,
                mb_substr($phone, 0, 30),
                mb_substr($sujet, 0, 100),
                mb_substr($message, 0, 2000),
                $bienId > 0 ? $bienId : null,
            ]);

            throttleSucces($cle); // succès → pas de compteur d'échecs

            $target = $slug !== ''
                ? url('bien/' . $slug)
                : ($bienId > 0 ? url('biens') : url('biens'));

            $respond(true, 'Votre demande a bien été envoyée. Nous vous recontactons rapidement.', 200, $target);
        } catch (Throwable $e) {
            error_log('[CONTACT] ' . $e->getMessage());
            throttleEchec($cle, 5, 600);
            $respond(false, 'Erreur serveur, réessayez plus tard.', 500, url('contact'));
        }
    }
}