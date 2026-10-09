<?php

declare(strict_types=1);

class Routeur
{
    private $controleurLivre;
    private $controleurCommentaire;
    private $controleurUtilisateur;
    private $controleurErreur;
    private $controleurRecit;

    public function __construct(
        ControleurLivre $controleurLivre,
        ControleurCommentaire $controleurCommentaire,
        ControleurUtilisateur $controleurUtilisateur,
        ControleurErreur $controleurErreur,
        ControleurRecit $controleurRecit
    ) {
        $this->controleurLivre       = $controleurLivre;
        $this->controleurCommentaire = $controleurCommentaire;
        $this->controleurUtilisateur = $controleurUtilisateur;
        $this->controleurErreur      = $controleurErreur;
        $this->controleurRecit       = $controleurRecit;
    }

    public function router(): void
    {
        $action = $_GET['action'] ?? 'accueil';

        switch ($action) {
            case 'accueil':
                $this->controleurLivre->accueil();
                break;

            case 'livres':
                $this->controleurLivre->index();
                break;

            case 'livre':
                $this->controleurLivre->afficher($this->lireIdGet());
                break;

            case 'livre-modifier':
                $this->controleurLivre->modifier($this->lireIdGet());
                break;

            case 'livre-mettre-a-jour':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurLivre->mettreAJour($this->lireIdPost(), $_POST);
                break;

            case 'commentaire-formulaire':
                $this->controleurCommentaire->afficherFormulaire($this->lireIdGet());
                break;

            case 'commentaire-ajouter':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurCommentaire->ajouter($_POST);
                break;

            case 'confirmer-suppression':
                $this->controleurCommentaire->confirmerSuppression($this->lireIdGet());
                break;

            case 'supprimer-commentaire':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurCommentaire->supprimer($this->lireIdPost());
                break;

            case 'recits':
                $this->controleurRecit->recits();
                break;

            case 'connexion':
                $this->controleurUtilisateur->connexion();
                break;

            case 'authentifier':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurUtilisateur->authentifier($_POST);
                break;

            case 'deconnexion':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurUtilisateur->deconnecter();
                break;

            case 'inscription':
                $this->controleurUtilisateur->inscription();
                break;

            case 'inscrire':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurUtilisateur->inscrire($_POST);
                break;

            default:
                $this->controleurErreur->afficher('Page introuvable.', 404);
        }
    }

    private function lireIdGet(): int
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null) {
            throw new InvalidArgumentException('Identifiant invalide.', 400);
        }

        return $id;
    }

    private function lireIdPost(): int
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null) {
            throw new InvalidArgumentException('Identifiant invalide.', 400);
        }

        return $id;
    }

    private function exigerEcriture($jeton): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            throw new RuntimeException('Méthode non permise.', 405);
        }

        if (!verifierJetonCsrf($jeton)) {
            throw new RuntimeException('Requête refusée.', 403);
        }
    }
}
