<?php

namespace App\Models;

use App\Core\Database;

class Article
{
    /**
     * Retourne tous les articles (avec le libellé de leur catégorie),
     * éventuellement filtrés par catégorie, triés du plus récent au plus ancien.
     */
    public static function findAll(?int $categorieId = null): array
    {
        $pdo = Database::getConnection();

        $sql = "SELECT Article.*, Categorie.libelle AS categorie_libelle
                FROM Article
                JOIN Categorie ON Article.categorie = Categorie.id";

        if ($categorieId) {
            $sql .= " WHERE Categorie.id = ?";
            $sql .= " ORDER BY dateCreation DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$categorieId]);
        } else {
            $sql .= " ORDER BY dateCreation DESC";
            $stmt = $pdo->query($sql);
        }

        return $stmt->fetchAll();
    }

    /**
     * Retourne un article (avec le libellé de sa catégorie) par son id,
     * ou null si introuvable.
     */
    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT Article.*, Categorie.libelle AS categorie_libelle
             FROM Article
             JOIN Categorie ON Article.categorie = Categorie.id
             WHERE Article.id = ?"
        );
        $stmt->execute([$id]);
        $article = $stmt->fetch();
        return $article ?: null;
    }
}
