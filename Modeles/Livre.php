<?php

declare(strict_types=1);

require_once __DIR__ . '/Modele.php';

class Livre extends Modele
{
    public function obtenirTous(): array
    {
        return $this->executer(
            'SELECT id, titre, resume, genre, auteur_id, statut, date_lecture, image
             FROM livres
             ORDER BY date_lecture DESC, id DESC'
        )->fetchAll();
    }

    public function obtenirParId(int $id): ?array
    {
        $livre = $this->executer(
            'SELECT l.id, l.titre, l.resume, l.genre, l.statut, l.date_lecture, l.image,
                    a.nom AS auteur_nom
             FROM livres l
             JOIN auteurs a ON l.auteur_id = a.id
             WHERE l.id = :id',
            ['id' => $id]
        )->fetch();

        return $livre ?: null;
    }

    public function modifier(int $id, string $titre, string $resume, string $genre, string $statut): bool
    {
        $requete = $this->executer(
            'UPDATE livres
             SET titre = :titre, resume = :resume, genre = :genre, statut = :statut
             WHERE id = :id',
            ['titre' => $titre, 'resume' => $resume, 'genre' => $genre, 'statut' => $statut, 'id' => $id]
        );

        return $requete->rowCount() === 1;
    }
}
