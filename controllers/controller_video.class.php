<?php

/**
 * @brief Contrôleur permettant de gérer les vidéos.
 */
class ControllerVideo extends Controller
{
    /**
     * @brief Constructeur du contrôleur vidéo.
     * @param \Twig\Environment $twig Environnement Twig.
     * @param \Twig\Loader\FilesystemLoader $loader Chargeur des vues.
     */
    public function __construct(
        \Twig\Environment $twig,
        \Twig\Loader\FilesystemLoader $loader
    ) {
        parent::__construct($twig, $loader);
    }

    /**
     * @brief Affiche la page d'une vidéo, avec la vidéo suivante pour le défilement.
     * @details Paramètre GET facultatif id_video : la vidéo à afficher.
     * S'il est absent ou invalide, une vidéo est tirée au hasard.
     * Page réservée aux comptes connectés.
     * @return void
     */
    public function afficher(): void
    {
        $this->verifierConnexion();

        $idVideo = filter_input(INPUT_GET, 'id_video', FILTER_VALIDATE_INT);
        $managerVideo = new VideoDAO($this->getPdo());

        // Récupération de la vidéo
        $video = null;

        if ($idVideo !== null && $idVideo !== false) {
            $video = $managerVideo->find($idVideo);
        }

        if ($video === null) {
            $video = $managerVideo->getVideoAleatoire();
        }

        // Vidéo suivante : une autre vidéo au hasard
        $videoSuivante = null;

        if ($video !== null) {
            $videoSuivante = $managerVideo->getVideoAleatoire($video->getId());
        }

        // Affichage de la vue
        $template = $this->getTwig()->load('video.html.twig');

        echo $template->render(array(
            'video' => $video,
            'videoSuivante' => $videoSuivante
        ));
    }

    /**
     * @brief Affiche le formulaire de recherche de vidéos et les résultats.
     * @details Paramètre GET facultatif recherche : texte cherché dans le titre et la description.
     * Page réservée aux comptes connectés.
     * @return void
     */
    public function rechercheVideo(): void
    {
        $this->verifierConnexion();

        $get = $this->getGet() ?? array();
        $terme = '';

        if (is_string($get['recherche'] ?? null)) {
            $terme = trim($get['recherche']);
        }

        // Sans terme saisi, on affiche seulement le formulaire
        $videos = array();
        $erreur = null;

        if ($terme !== '') {
            try {
                $managerVideo = new VideoDAO($this->getPdo());
                $videos = $managerVideo->rechercheVideo($terme);
            } catch (PDOException $e) {
                // Le détail reste dans le journal, il n'est pas montré à l'utilisateur
                error_log('Échec de la recherche de vidéos : ' . $e->getMessage());
                $erreur = 'La recherche est momentanément indisponible.';
            }
        }

        $template = $this->getTwig()->load('recherche_video.html.twig');

        echo $template->render(array(
            'videos' => $videos,
            'terme' => $terme,
            'erreur' => $erreur,
            'menu' => 'recherche'
        ));
    }

    /**
     * @brief Affiche le formulaire ou enregistre une vidéo du compte connecté.
     * @return void
     * @throws \Twig\Error\Error Si le formulaire Twig ne peut pas être affiché.
     * @throws \Exception Si un jeton de formulaire ne peut pas être généré.
     */
    public function publier(): void
    {
        $this->verifierConnexion();

        $titre = '';
        $description = '';
        $erreur = null;
        $message = null;

        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            $post = $this->getPost() ?? array();

            // Un champ absent ou qui n'est pas du texte reste vide
            if (is_string($post['titre'] ?? null)) {
                $titre = trim($post['titre']);
            }

            if (is_string($post['description'] ?? null)) {
                $description = trim($post['description']);
            }

            $jetonRecu = $post['csrf_publication'] ?? null;
            $jetonSession = $_SESSION['csrf_publication'] ?? null;

            // preg_match_all compte les caractères (un accent compte pour un)
            // et renvoie false si le texte n'est pas en UTF-8
            $longueurTitre = preg_match_all('/./us', $titre);
            $longueurDescription = preg_match_all('/./us', $description);
            $descriptionNonTexte = isset($post['description']) && !is_string($post['description']);

            if (empty($post) && empty($_FILES)) {
                $erreur = 'Aucune vidéo reçue. Vérifiez la limite de taille d’envoi.';
            } elseif (
                !is_string($jetonSession)
                || !is_string($jetonRecu)
                || !hash_equals($jetonSession, $jetonRecu)
            ) {
                http_response_code(403);
                $erreur = 'Le formulaire a expiré. Réessayez.';
            } elseif ($titre === '' || $longueurTitre === false || $longueurTitre > 100) {
                $erreur = 'Saisissez un titre valide de 100 caractères maximum.';
            } elseif ($descriptionNonTexte || $longueurDescription === false || $longueurDescription > 1000) {
                $erreur = 'Saisissez une description valide de 1 000 caractères maximum.';
            } else {
                $erreur = $this->enregistrerPublication($titre, $description);

                if ($erreur === null) {
                    unset($_SESSION['csrf_publication']);
                    $_SESSION['publication_reussie'] = true;

                    header(
                        'Location: index.php?controleur=video&methode=publier',
                        true,
                        303
                    );
                    exit;
                }
            }
        } elseif (!empty($_SESSION['publication_reussie'])) {
            unset($_SESSION['publication_reussie']);
            $message = 'Votre vidéo a été publiée.';
        }

        $_SESSION['csrf_publication'] ??= bin2hex(random_bytes(32));

        $template = $this->getTwig()->load('publication_video.html.twig');

        echo $template->render(array(
            'titre' => $titre,
            'description' => $description,
            'erreur' => $erreur,
            'message' => $message,
            'jetonPublication' => $_SESSION['csrf_publication']
        ));
    }

    /**
     * @brief Stocke la vidéo envoyée et enregistre ses métadonnées.
     * @param string $titre Titre validé.
     * @param string $description Description validée.
     * @return string|null Message d'erreur ou null après enregistrement.
     */
    private function enregistrerPublication(
        string $titre,
        string $description
    ): ?string {
        $fichier = $_FILES['video'] ?? array();
        $codeEnvoi = $fichier['error'] ?? UPLOAD_ERR_NO_FILE;

        if ($codeEnvoi === UPLOAD_ERR_NO_FILE) {
            return 'Sélectionnez une vidéo.';
        }

        if ($codeEnvoi === UPLOAD_ERR_INI_SIZE || $codeEnvoi === UPLOAD_ERR_FORM_SIZE) {
            return 'La vidéo dépasse la limite de taille d’envoi.';
        }

        $cheminTemporaire = $fichier['tmp_name'] ?? null;

        if ($codeEnvoi !== UPLOAD_ERR_OK || !is_string($cheminTemporaire) || !is_uploaded_file($cheminTemporaire)) {
            return 'L’envoi de la vidéo a échoué.';
        }

        $taille = $fichier['size'] ?? null;
        $tailleMax = 100 * 1024 * 1024; // 100 Mio

        if (!is_int($taille) || $taille <= 0 || $taille > $tailleMax) {
            return 'Sélectionnez une vidéo non vide de 100 Mio maximum.';
        }

        $dossier = dirname(__DIR__) . '/videos/';

        if (!is_dir($dossier) || !is_writable($dossier)) {
            return 'Le stockage des vidéos est indisponible.';
        }

        // Type réel du fichier => extension utilisée pour l'enregistrer
        $formatsAutorises = array(
            'video/mp4' => 'mp4',
            'video/webm' => 'webm',
            'video/quicktime' => 'mov'
        );

        // Reste null tant que le fichier n'a pas été déplacé dans videos/
        $fichierStocke = null;

        try {
            $type = (new finfo(FILEINFO_MIME_TYPE))
                ->file($cheminTemporaire);

            if ($type === false || !isset($formatsAutorises[$type])) {
                return 'Sélectionnez une vidéo au format MP4, WebM ou MOV.';
            }

            // Nom aléatoire pour éviter que deux envois portent le même nom.
            $nomFichier = bin2hex(random_bytes(16)) . '.' . $formatsAutorises[$type];

            $destination = $dossier . $nomFichier;

            if (!@move_uploaded_file($cheminTemporaire, $destination)) {
                return 'Impossible de stocker la vidéo.';
            }

            $fichierStocke = $destination;

            $video = new Video(
                null,
                $titre,
                $description,
                'videos/' . $nomFichier,
                $taille,
                (int) $_SESSION['id_compte']
            );

            $managerVideo = new VideoDAO($this->getPdo());
            $managerVideo->enregistrerVideo($video);

        } catch (Throwable $e) {
            // En cas d'échec, on supprime le fichier déjà déplacé pour ne pas
            // garder une vidéo qui n'est pas enregistrée dans la base
            if ($fichierStocke !== null && !@unlink($fichierStocke)) {
                error_log('Impossible de supprimer une vidéo après un échec de publication.');
            }

            error_log('Échec de publication vidéo : ' . get_class($e));

            return 'Impossible d’enregistrer la vidéo. Réessayez.';
        }

        return null;
    }
}