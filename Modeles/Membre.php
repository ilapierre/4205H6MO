<?php

declare(strict_types=1);

require_once __DIR__ . '/Modele.php';

class Membre extends Modele
{
    public function trouverParCourriel(string $courriel): ?array
    {
        $membre = $this->executer(
            'SELECT id, nom, courriel, mot_de_passe
             FROM membres
             WHERE courriel = :courriel',
            ['courriel' => $courriel]
        )->fetch();

        return $membre ?: null;
    }

    public function inscrire(string $nom, string $courriel, string $motDePasse): int
    {
        $this->executer(
            'INSERT INTO membres (nom, courriel, mot_de_passe)
             VALUES (:nom, :courriel, :mot_de_passe)',
            ['nom' => $nom, 'courriel' => $courriel, 'mot_de_passe' => $motDePasse]
        );

        return (int) $this->pdo->lastInsertId();
    }

    public function existeParCourriel(string $courriel): bool
    {
        return (int) $this->executer(
            'SELECT COUNT(*) FROM membres WHERE courriel = :courriel',
            ['courriel' => $courriel]
        )->fetchColumn() > 0;
    }
}
