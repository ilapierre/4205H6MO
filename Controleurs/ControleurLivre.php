<?php

declare(strict_types=1);

class ControleurLivre
{
    private $livres;
    private $commentaires;
    private $vue;
    private $erreurs;

    public function __construct(
        Livre $livres,
        Commentaire $commentaires,
        Vue $vue,
        ControleurErreur $erreurs
    ) {
        $this->livres       = $livres;
        $this->commentaires = $commentaires;
        $this->vue          = $vue;
        $this->erreurs      = $erreurs;
    }

    public function accueil(): void
    {
        $this->vue->afficher('accueil', [], 'Bookino - Accueil');
    }

    public function index(): void
    {
        $this->vue->afficher('livres/index', [
            'livres' => $this->livres->obtenirTous(),
        ], 'Livres');
    }

    public function afficher(int $id): void
    {
        $livre = $this->livres->obtenirParId($id);

        if ($livre === null) {
            $this->erreurs->afficher('Livre introuvable.', 404);
            return;
        }

        $this->vue->afficher('livres/afficher', [
            'livre'        => $livre,
            'commentaires' => $this->commentaires->obtenirPourLivre($id),
        ], $livre['titre']);
    }

    public function modifier(int $id): void
    {
        $livre = $this->livres->obtenirParId($id);

        if ($livre === null) {
            $this->erreurs->afficher('Livre introuvable.', 404);
            return;
        }

        $this->vue->afficher('livres/modifier', [
            'livre'   => $livre,
            'erreurs' => [],
            'valeurs' => [],
        ], 'Modifier un livre');
    }

    public function mettreAJour(int $id, array $donnees): void
    {
        $livre = $this->livres->obtenirParId($id);

        if ($livre === null) {
            $this->erreurs->afficher('Livre introuvable.', 404);
            return;
        }

        $titre   = trim((string) ($donnees['titre'] ?? ''));
        $resume  = trim((string) ($donnees['resume'] ?? ''));
        $genre   = trim((string) ($donnees['genre'] ?? ''));
        $statuts = ['propose', 'vote_en_cours', 'lu'];
        $statut  = (string) ($donnees['statut'] ?? '');
        $erreurs = [];

        if ($titre === '') {
            $erreurs['titre'] = 'Le titre est obligatoire.';
        } elseif (mb_strlen($titre) > 200) {
            $erreurs['titre'] = 'Le titre ne peut pas dépasser 200 caractères.';
        }

        if ($resume === '') {
            $erreurs['resume'] = 'Le résumé est obligatoire.';
        }

        if (!in_array($statut, $statuts, true)) {
            $erreurs['statut'] = 'Le statut est invalide.';
        }

        if ($erreurs !== []) {
            $this->vue->afficher('livres/modifier', [
                'livre'   => $livre,
                'erreurs' => $erreurs,
                'valeurs' => ['titre' => $titre, 'resume' => $resume, 'genre' => $genre, 'statut' => $statut],
            ], 'Modifier un livre');
            return;
        }

        $this->livres->modifier($id, $titre, $resume, $genre, $statut);
        header('Location: index.php?action=livre&id=' . $id);
        exit;
    }
}
