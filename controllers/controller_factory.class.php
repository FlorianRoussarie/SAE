<?php
/**
 * @file    controller_factory.class.php
 * @author  Florian ROUSSARIE
 * @brief   Définit une classe permettant de créer dynamiquement les contrôleurs
 *          de l'application SHARE en fonction du contrôleur demandé par
 *          le contrôleur frontal, en vérifiant l'existence de la classe
 *          correspondante.
 * @version 0.1
 * @date    14/12/2026
 */

/**
 * @brief Fabrique permettant de créer les contrôleurs de SHARE.
 *
 * @details Cette classe permet de construire dynamiquement un contrôleur
 * à partir du nom fourni par le contrôleur frontal de l'application.
 *
 * Elle vérifie que la classe du contrôleur demandé existe, puis instancie
 * celle-ci en lui transmettant l'environnement Twig et le chargeur de vues
 * nécessaires à son fonctionnement.
 *
 * Elle centralise ainsi la création des contrôleurs et facilite leur
 * utilisation dans l'architecture MVC de l'application.
 */
class ControllerFactory
{
    /**
     * @brief Construit le contrôleur demandé par le contrôleur frontal.
     * @param string $controleur Nom du contrôleur dans l'URL.
     * @param \Twig\Loader\FilesystemLoader $loader Chargeur des vues.
     * @param \Twig\Environment $twig Environnement Twig.
     * @return Controller Contrôleur demandé.
     * @throws Exception Si la classe demandée n'existe pas.
     */
    public static function getController(string $controleur, \Twig\Loader\FilesystemLoader $loader, \Twig\Environment $twig): Controller
    {
        $controllerName = 'Controller' . ucfirst($controleur);
        if (!class_exists($controllerName)) {
            throw new Exception("Le controleur $controllerName n'existe pas");
        }
        return new $controllerName($twig, $loader);
    }
}
