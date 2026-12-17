<?php

class ControllerSignalement extends Controller {

    //constructeur
    public function __construct(\TWIG\Environment $twig, \TWIG\Loader\FilesystemLoader $loader) {
        parent::__construct($twig, $loader);
    }

    //affichage d'un seul signalement
    public function afficher(){
         if(!isset($_SESSION['id_compte'])
            ||(int) ($_SESSION['est_admin']??0) !==1){
         throw new Exception("Accès non autorisé : cette page est réservée aux adminsitrateurs"); 
         }
        $id_signalement = isset($_GET['id'])?$_GET['id']:null;
        $managerSignalement = new SignalementDao($this->getPdo());
        $signalement = $managerSignalement->find($id_signalement);
        $_SESSION['csrf_suppression'] ??= bin2hex(random_bytes(32));
        $template = $this->getTwig()->load('signalement.html.twig');
        echo $template->render(array(
                'signalement' => $signalement,
                'menu' => 'signalement',
                'jetonSuppression' => $_SESSION['csrf_suppression']
            ));
    }

    //liste des signalements
    public function lister() {
         if(!isset($_SESSION['id_compte'])
            ||(int) ($_SESSION['est_admin']??0) !==1){
         throw new Exception("Accès non autorisé : cette page est réservée aux adminsitrateurs"); 
         }
        $managerSignalement = new SignalementDao($this->getPdo());
        $signalements = $managerSignalement->findAll();
        $template = $this->getTwig()->load('liste_signalements.html.twig');
        echo $template->render(array(
                'signalements' => $signalements,
                'menu' => 'liste_signalements'
            ));
    }

    /**
     * @brief Motifs proposés dans le formulaire de signalement (US09).
     * @details Clé : valeur envoyée par le formulaire. Valeur : libellé enregistré en début de raison.
     */
    private const MOTIFS = array(
        'inapproprie' => 'Contenu inapproprié',
        'spam' => 'Spam ou publicité',
        'dangereux' => 'Recette dangereuse',
        'autre' => 'Autre'
    );

    /** @brief Longueur maximale de la précision saisie (la colonne raison fait 300 caractères). */
    private const LONGUEUR_MAX_PRECISION = 250;

    /**
     * @brief Affiche le formulaire de signalement d'une vidéo (US09).
     * @details Paramètre GET id_video : la vidéo à signaler. Page réservée aux comptes connectés.
     * @return void
     * @throws Exception Si la vidéo n'existe pas.
     */
    public function afficherFormulaireSignalement(): void
    {
        $this->verifierConnexion();

        $idVideo = filter_input(INPUT_GET, 'id_video', FILTER_VALIDATE_INT);
        $video = $this->chargerVideo($idVideo);

        $this->afficherFormulaire($video, null, '', '');
    }

    /**
     * @brief Valide le formulaire de signalement puis enregistre le signalement (US09).
     * @details L'auteur est le compte connecté ; la cible est l'auteur de la vidéo, lu en base
     * (jamais reçu du formulaire). Après l'enregistrement, redirection vers la vidéo (Post/Redirect/Get).
     * En cas d'erreur de saisie, le formulaire est réaffiché avec un message.
     * @return void
     * @throws Exception Si la vidéo n'existe pas.
     */
    public function traiterFormulaireSignalement(): void
    {
        $this->verifierConnexion();

        $post = $this->getPost() ?? array();

        $idVideo = filter_var($post['id_video'] ?? null, FILTER_VALIDATE_INT);
        $video = $this->chargerVideo($idVideo);

        $motif = is_string($post['motif'] ?? null) ? $post['motif'] : '';
        $precision = is_string($post['precision'] ?? null) ? trim($post['precision']) : '';

        // Nombre de caractères de la précision ; false si le texte n'est pas en UTF-8 valide
        $longueurPrecision = preg_match_all('/./us', $precision);

        $jetonRecu = $post['csrf_signalement'] ?? null;
        $jetonSession = $_SESSION['csrf_signalement'] ?? null;

        // Validation côté serveur
        $erreur = null;

        if (
            !is_string($jetonSession)
            || !is_string($jetonRecu)
            || !hash_equals($jetonSession, $jetonRecu)
        ) {
            $erreur = 'Le formulaire a expiré. Réessayez.';
        } elseif ($video->getIdAuteur() === (int) $_SESSION['id_compte']) {
            $erreur = 'Vous ne pouvez pas signaler votre propre vidéo.';
        } elseif (!array_key_exists($motif, self::MOTIFS)) {
            $erreur = 'Choisissez un motif de signalement.';
        } elseif ($longueurPrecision === false) {
            $erreur = 'La précision contient des caractères non valides.';
            $precision = '';
        } elseif ($motif === 'autre' && $precision === '') {
            $erreur = 'Précisez le motif du signalement.';
        } elseif ($longueurPrecision > self::LONGUEUR_MAX_PRECISION) {
            $erreur = 'La précision ne doit pas dépasser ' . self::LONGUEUR_MAX_PRECISION . ' caractères.';
        }

        if ($erreur !== null) {
            $this->afficherFormulaire($video, $erreur, $motif, $precision);
            return;
        }

        // Raison enregistrée : "<motif>" ou "<motif>: <précision>"
        $raison = self::MOTIFS[$motif];

        if ($precision !== '') {
            $raison .= ': ' . $precision;
        }

        // Date du signalement à l'heure française (PHP est réglé sur UTC par défaut)
        $date = new DateTime('now', new DateTimeZone('Europe/Paris'));

        $signalement = new Signalement(
            null,
            $raison,
            $date->format('Y-m-d H:i:s'),
            null,
            $video->getId(),
            (int) $_SESSION['id_compte'],
            $video->getIdAuteur()
        );

        $managerSignalement = new SignalementDao($this->getPdo());
        $managerSignalement->enregistrerSignalement($signalement);

        unset($_SESSION['csrf_signalement']);
        $_SESSION['signalement_reussi'] = true;

        header('Location: index.php?controleur=video&methode=afficher&id_video=' . $video->getId());
        exit;
    }

    /**
     * @brief Charge la vidéo à signaler.
     * @param int|false|null $idVideo Identifiant reçu (false ou null s'il est absent ou invalide).
     * @return Video Vidéo trouvée.
     * @throws Exception Si l'identifiant est invalide ou si la vidéo n'existe pas.
     */
    private function chargerVideo(int|false|null $idVideo): Video
    {
        $video = null;

        if ($idVideo !== null && $idVideo !== false) {
            $managerVideo = new VideoDAO($this->getPdo());
            $video = $managerVideo->find($idVideo);
        }

        if ($video === null) {
            throw new Exception('Vidéo introuvable : impossible de la signaler.');
        }

        return $video;
    }

    /**
     * @brief Affiche le template du formulaire de signalement.
     * @param Video $video Vidéo signalée.
     * @param string|null $erreur Message d'erreur à afficher, ou null.
     * @param string $motif Motif déjà choisi (pour le réafficher après une erreur).
     * @param string $precision Précision déjà saisie (pour la réafficher après une erreur).
     * @return void
     */
    private function afficherFormulaire(Video $video, ?string $erreur, string $motif, string $precision): void
    {
        $_SESSION['csrf_signalement'] ??= bin2hex(random_bytes(32));

        $template = $this->getTwig()->load('signalement_video.html.twig');
        echo $template->render(array(
            'video' => $video,
            'motifs' => self::MOTIFS,
            'motif' => $motif,
            'precision' => $precision,
            'longueurMaxPrecision' => self::LONGUEUR_MAX_PRECISION,
            'erreur' => $erreur,
            'jetonSignalement' => $_SESSION['csrf_signalement'],
            'menu' => 'signalement_video'
        ));
    }

    public function traiterSignalement() {
        if(!isset($_SESSION['id_compte'])
            ||(int) ($_SESSION['est_admin']??0) !==1){
         throw new Exception("Accès non autorisé : cette page est réservée aux adminsitrateurs"); 
         }
        try{
        $id_signalement = isset($_GET['id'])?$_GET['id']:null;
        $id_cible = isset($_GET['id_cible'])?$_GET['id_cible']:null;
        $action = isset($_GET['action'])?$_GET['action']:null;
        $managerSignalement = new SignalementDao($this->getPdo());
        $managerSignalement->traiterSignalement($action, $id_signalement, $id_cible);        
        // Redirige vers la liste des signalements après le signalement
         header('Location: index.php?controleur=signalement&methode=lister');
            exit();
        }catch(Exception $e){
            echo $e->getMessage();
            echo"<br> <a href='index.php?controleur=compte&methode=lister'> Retour à la gestion des comptes</a>";
        }

    }
}