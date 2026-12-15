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