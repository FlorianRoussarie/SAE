<?php
/**
 * @file    twig.php
 * @author  Florian ROUSSARIE
 * @brief   Initialise et configure l'environnement Twig de l'application SHARE.
 *          Définit le chargeur des templates, active le mode debug, configure
 *          le fuseau horaire, ajoute les extensions nécessaires et transmet
 *          les paramètres de configuration ainsi que les données de session
 *          aux vues.
 * @version 0.1
 * @date    14/12/2026
 */

/** @file twig.php @brief Initialisation unique des vues Twig de SHARE. */
use Twig\Extra\Intl\IntlExtension;

$loader = new Twig\Loader\FilesystemLoader(__DIR__ . '/../templates');
$twig = new Twig\Environment($loader, array('debug' => true));
$twig->getExtension(\Twig\Extension\CoreExtension::class)->setTimezone('Europe/Paris');
$twig->addExtension(new \Twig\Extension\DebugExtension());
$twig->addExtension(new IntlExtension());
$twig->addGlobal('config', Config::getConfig());
// Session lue par base_template (compte connecté dans la navbar, US02). session_start() est appelé avant, dans include.php.
$twig->addGlobal('session', $_SESSION);
