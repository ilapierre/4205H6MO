<?php

declare(strict_types=1);

require_once __DIR__ . '/Modele.php';

class Commentaire extends Modele
{
    public function obtenirPourLivre(int $livreId): array
    {
        return $this->executer(
            'SELECT id, livre_id, contenu, date_creation
             FROM commentaires
             WHERE livre_id = :livre_id
             ORDER BY date_creation DESC, id DESC',
            ['livre_id' => $livreId]
        )->fetchAll();
    }

    public function obtenirParId(int $id): ?array
    {
        $commentaire = $this->executer(
            'SELECT id, livre_id, contenu, date_creation
             FROM commentaires
             WHERE id = :id',
            ['id' => $id]
        )->fetch();

        return $commentaire ?: null;
    }

    public function ajouter(int $livreId, string $contenu): int
    {
        $this->executer(
            'INSERT INTO commentaires (livre_id, contenu)
             VALUES (:livre_id, :contenu)',
            ['livre_id' => $livreId, 'contenu' => $contenu]
        );

        return (int) $this->pdo->lastInsertId();
    }

    public function supprimer(int $id): bool
    {
        $requete = $this->executer(
            'DELETE FROM commentaires WHERE id = :id',
            ['id' => $id]
        );

        return $requete->rowCount() === 1;
    }
}
