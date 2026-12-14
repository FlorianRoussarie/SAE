<?php
/**
 * @file    index.php
 * @author  Florian ROUSSARIE
 * @author  À compléter
 * @brief   Définit le point d'entrée unique de l'application SHARE et joue
 *          le rôle de contrôleur frontal. Récupère les paramètres de
 *          navigation transmis dans l'URL, détermine le contrôleur et la
 *          méthode à exécuter, gère l'affichage de la page d'accueil par
 *          défaut et centralise la gestion des exceptions.
 * @version 0.1
 * @date    14/12/2026
 */

//Ajout du code commun à toutes les pages
require_once __DIR__ . '/include.php';

try {
    if (isset($_GET['controleur'])) {
        $controllerName = $_GET['controleur'];
    } else {
        $controllerName = '';
    }

    if (isset($_GET['methode'])) {
        $methode = $_GET['methode'];
    } else {
        $methode = '';
    }

    //Gestion de la page d'accueil par défaut : le fil de vidéos
    //(la protection des pages renverra vers la connexion si besoin, tâche 0211)
    if ($controllerName == '' && $methode == '') {
        $controllerName = 'video';
        $methode = 'afficher';
    }

    if ($controllerName == '') {
        throw new Exception('Le controleur n\'est pas défini');
    }

    if ($methode == '') {
        throw new Exception('La méthode n\'est pas définie');
    }

    $controller = ControllerFactory::getController($controllerName, $loader, $twig);

    $controller->call($methode);
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}
