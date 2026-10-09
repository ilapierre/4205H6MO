<?php

declare(strict_types=1);

class ControleurUtilisateur
{
    private $membres;
    private $authentification;
    private $vue;

    public function __construct(Membre $membres, Authentification $authentification, Vue $vue)
    {
        $this->membres = $membres;
        $this->authentification = $authentification;
        $this->vue = $vue;
    }

    public function connexion(?string $erreur = null, string $courriel = ''): void
    {
        if ($this->authentification->utilisateur() !== null) {
            header('Location: index.php?action=livres');
            exit();
        }

        $this->vue->afficher('utilisateurs/connexion', compact('erreur', 'courriel'), 'Connexion');
    }

    public function authentifier(array $donnees): void
    {
        $courriel = trim((string) ($donnees['courriel'] ?? ''));
        $motDePasse = (string) ($donnees['mot_de_passe'] ?? '');
        $membre = $this->membres->trouverParCourriel($courriel);

        if ($membre === null || !password_verify($motDePasse, $membre['mot_de_passe'])) {
            $this->connexion('Identifiant ou mot de passe invalide.', $courriel);
            return;
        }

        $this->authentification->connecter($membre);
        header('Location: index.php?action=livres');
        exit();
    }

    public function deconnecter(): void
    {
        $this->authentification->deconnecter();
        header('Location: index.php?action=livres');
        exit();
    }

    public function inscription(array $erreurs = [], array $valeurs = []): void
    {
        if ($this->authentification->utilisateur() !== null) {
            header('Location: index.php?action=livres');
            exit();
        }

        $this->vue->afficher('utilisateurs/inscription', compact('erreurs', 'valeurs'), 'Créer un compte');
    }

    public function inscrire(array $donnees): void
    {
        $nom = trim((string) ($donnees['nom'] ?? ''));
        $courriel = trim((string) ($donnees['courriel'] ?? ''));
        $motDePasse = (string) ($donnees['mot_de_passe'] ?? '');
        $confirmation = (string) ($donnees['mot_de_passe_confirm'] ?? '');
        $erreurs = [];

        if ($nom === '') {
            $erreurs['nom'] = 'Le nom est obligatoire.';
        }

        if ($courriel === '' || !filter_var($courriel, FILTER_VALIDATE_EMAIL)) {
            $erreurs['courriel'] = 'Un courriel valide est obligatoire.';
        } elseif ($this->membres->existeParCourriel($courriel)) {
            $erreurs['courriel'] = 'Ce courriel est déjà utilisé.';
        }

        if (mb_strlen($motDePasse) < 8) {
            $erreurs['mot_de_passe'] = 'Le mot de passe doit contenir au moins 8 caractères.';
        } elseif ($motDePasse !== $confirmation) {
            $erreurs['mot_de_passe_confirm'] = 'Les mots de passe ne correspondent pas.';
        }

        if ($erreurs !== []) {
            $this->inscription($erreurs, ['nom' => $nom, 'courriel' => $courriel]);
            return;
        }

        $hachage = password_hash($motDePasse, PASSWORD_DEFAULT);
        $id = $this->membres->inscrire($nom, $courriel, $hachage);
        $utilisateur = ['id' => $id, 'nom' => $nom, 'courriel' => $courriel];
        $this->authentification->connecter($utilisateur);
        header('Location: index.php?action=livres');
        exit();
    }
}
