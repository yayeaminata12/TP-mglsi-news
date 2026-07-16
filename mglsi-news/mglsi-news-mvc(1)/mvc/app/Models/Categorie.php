<?php

namespace App\Models;

use App\Core\Database;

class Categorie
{
    /**
     * Retourne toutes les catégories, triées par libellé.
     */
    public static function findAll(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT * FROM Categorie ORDER BY libelle");
        return $stmt->fetchAll();
    }

    /**
     * Retourne une catégorie par son id, ou null si introuvable.
     */
    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM Categorie WHERE id = ?");
        $stmt->execute([$id]);
        $categorie = $stmt->fetch();
        return $categorie ?: null;
    }
}
