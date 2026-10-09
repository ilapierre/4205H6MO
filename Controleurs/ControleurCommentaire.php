<?php

declare(strict_types=1);

class ControleurCommentaire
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

    public function afficherFormulaire(int $livreId): void
    {
        $livre = $this->livres->obtenirParId($livreId);

        if ($livre === null) {
            $this->erreurs->afficher('Livre introuvable.', 404);
            return;
        }

        $this->vue->afficher('commentaires/ajouter', [
            'livre'   => $livre,
            'erreurs' => [],
            'valeurs' => [],
        ], 'Ajouter un commentaire');
    }

    public function ajouter(array $donnees): void
    {
        $livreId = filter_var($donnees['livre_id'] ?? null, FILTER_VALIDATE_INT);
        $contenu = trim((string) ($donnees['contenu'] ?? ''));
        $erreurs = [];

        if ($livreId === false || $livreId === null) {
            throw new InvalidArgumentException('Identifiant invalide.', 400);
        }

        $livre = $this->livres->obtenirParId($livreId);

        if ($livre === null) {
            $this->erreurs->afficher('Livre introuvable.', 404);
            return;
        }

        if (mb_strlen($contenu) < 3 || mb_strlen($contenu) > 1000) {
            $erreurs['contenu'] = 'Le commentaire doit contenir de 3 à 1000 caractères.';
        }

        if ($erreurs !== []) {
            $this->vue->afficher('commentaires/ajouter', [
                'livre'   => $livre,
                'erreurs' => $erreurs,
                'valeurs' => ['contenu' => $contenu],
            ], 'Ajouter un commentaire');
            return;
        }

        $this->commentaires->ajouter($livreId, $contenu);
        header('Location: index.php?action=livre&id=' . $livreId);
        exit;
    }

    public function confirmerSuppression(int $id): void
    {
        $commentaire = $this->commentaires->obtenirParId($id);

        if ($commentaire === null) {
            $this->erreurs->afficher('Commentaire introuvable.', 404);
            return;
        }

        $this->vue->afficher('commentaires/confirmer-suppression', [
            'commentaire' => $commentaire,
        ], 'Confirmer la suppression');
    }

    public function supprimer(int $id): void
    {
        $commentaire = $this->commentaires->obtenirParId($id);

        if ($commentaire === null) {
            $this->erreurs->afficher('Commentaire introuvable.', 404);
            return;
        }

        $this->commentaires->supprimer($id);
        header('Location: index.php?action=livre&id=' . $commentaire['livre_id']);
        exit;
    }
}
