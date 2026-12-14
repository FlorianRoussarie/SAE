<?php
/**
 * @file    bd.class.php
 * @author  Florian ROUSSARIE
 * @brief   Définit une classe permettant de gérer la connexion à la base de
 *          données MySQL à l'aide du modèle Singleton.
 * @version 0.1
 * @date    14/12/2026
 */

/**
 * @brief Classe permettant de gérer la connexion à la base de données MySQL de SHARE.
 *
 * @details Cette classe utilise le patron de conception Singleton afin de garantir
 * qu'une seule instance de connexion à la base de données soit créée et partagée
 * dans toute l'application.
 *
 * Elle établit une connexion avec la base de données à partir des informations
 * de configuration chargées depuis le fichier .env et configure PDO pour gérer
 * les erreurs sous forme d'exceptions.
 *
 * Elle fournit un accès à la connexion partagée et empêche la création de plusieurs
 * instances, le clonage et la désérialisation de l'objet.
 *
 * Cette classe est notamment utilisée par les contrôleurs pour accéder à la base
 * de données à travers les différents DAO de l'application.
 */
class Bd
{
    private static ?Bd $instance = null;
    private ?PDO $pdo;

    /** @brief Ouvre la connexion avec les secrets déjà chargés depuis .env. */
    private function __construct()
    {
        try {
            $this->pdo = new PDO(
                'mysql:host=' . $_ENV['DB_HOST'] . ';dbname=' . $_ENV['DB_NAME'] . ';charset=utf8mb4',
                $_ENV['DB_USER'],
                $_ENV['DB_PASS']
            );
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die('Connexion à la base de données échouée.');
        }
    }

    /** @brief Retourne l'unique instance. @return Bd Singleton. */
    public static function getInstance(): Bd
    {
        if (self::$instance === null) {
            self::$instance = new Bd();
        }
        return self::$instance;
    }

    /** @brief Retourne la connexion partagée. @return PDO Connexion MySQL. */
    public function getConnexion(): PDO
    {
        return $this->pdo;
    }

    /** @brief Empêche le clonage du singleton. */
    private function __clone()
    {
    }

    /** @brief Empêche la désérialisation. @throws Exception Toujours. @return void */
    public function __wakeup(): void
    {
        throw new Exception('Un singleton ne doit pas être désérialisé');
    }
}
