<?php
class OffreEmploi {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getPdo();
    }

    public function getAll(): array {
        return $this->pdo->query("SELECT * FROM offres_emploi WHERE statut = 'ouvert' ORDER BY date_creation DESC")->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM offres_emploi WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function getBySlug(string $slug): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM offres_emploi WHERE slug = ? AND statut = 'ouvert'");
        $stmt->execute([$slug]);
        return $stmt->fetch() ?: null;
    }

    public function genererSlug(string $titre): string {
        $slug = slugify($titre);
        $base = $slug;
        $i = 1;
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM offres_emploi WHERE slug = ?");
        while (true) {
            $stmt->execute([$slug]);
            if ((int)$stmt->fetchColumn() === 0) break;
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}