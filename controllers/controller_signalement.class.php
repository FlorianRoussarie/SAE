<?php
/**
 * @file    controller_signalement.class.php
 * @author  Nino CLAUDEPIERRE--LASSALLE
 * @brief   Définit le contrôleur permettant de gérer les signalements dans
 *          l'application SHARE : affichage du détail d'un signalement et
 *          consultation de la liste des signalements. Ces fonctionnalités
 *          sont accessibles uniquement aux administrateurs.
 * @version 0.1
 * @date    14/12/2026
 */

/**
 * @brief Contrôleur permettant de gérer les signalements de SHARE.
 *
 * @details Cette classe permet aux administrateurs de consulter les signalements
 * effectués sur les vidéos ou les contenus de l'application.
 *
 * Elle permet d'afficher les informations détaillées d'un signalement à partir
 * de son identifiant, ainsi que de consulter la liste de tous les signalements
 * enregistrés dans la base de données.
 *
 * L'accès à ces fonctionnalités est réservé aux administrateurs connectés.
 *
 * Cette classe hérite de Controller et utilise SignalementDAO pour récupérer
 * les signalements dans la base de données, ainsi que Twig pour afficher
 * les différentes vues.
 */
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
}