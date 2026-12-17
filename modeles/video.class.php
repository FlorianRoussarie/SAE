<?php
/**
 * @file    video.class.php
 * @author  Guilherme GRAVE SALGUEIRO
 * @brief   Définit une classe permettant de représenter une vidéo avec ses
 *          informations principales : titre, description, chemin du fichier,
 *          taille du fichier et identifiant de son auteur.
 * @version 0.1
 * @date    14/12/2026
 */

/**
 * @brief Classe Video permettant de représenter une vidéo publiée sur SHARE.
 *
 * @details Cette classe permet de gérer les informations relatives à une vidéo,
 * notamment son identifiant, son titre, sa description, son chemin de stockage
 * et sa taille en octets.
 *
 * Elle permet également d'associer chaque vidéo au compte de son auteur grâce
 * à son identifiant.
 *
 * Cette classe représente les données métier d'une vidéo et ne contient
 * aucun accès direct à la base de données.
 */
class Video{
    // ATTRIBUTS
    private ?int $id;               ///< Identifiant unique de la video.
    private ?string $titre;         ///< Titre de la vidéo.
    private ?string $description;   ///< Description de la vidéo.
    private ?string $chemin_video;  ///< Chemin du fichier vidéo sur le serveur.
    private ?int $taille_fichier;   ///< Taille du fichier en octets.
    private ?int $id_auteur;        ///< Identifiant du compte qui a publié la vidéo.

    /**
     * @brief Construit une vidéo.
     * @param int|null $id Identifiant de la vidéo.
     * @param string|null $titre Titre.
     * @param string|null $description Description.
     * @param string|null $chemin_video Chemin du fichier.
     * @param int|null $taille_fichier Taille en octets.
     * @param int|null $id_auteur Identifiant de l'auteur.
     */
    public function __construct(
        ?int $id = null, 
        ?string $titre = null, 
        ?string $description = null, 
        ?string $chemin_video = null, 
        ?int $taille_fichier = null, 
        ?int $id_auteur = null
    ){
        $this->id = $id;
        $this->titre = $titre;
        $this->description = $description;
        $this->chemin_video = $chemin_video;
        $this->taille_fichier = $taille_fichier;
        $this->id_auteur = $id_auteur;
    }

    /** 
     * @brief Retourne l'identifiant de la vidéo. 
     * @return int|null 
     */
    public function getId(): ?int {
        return $this->id;
    }

    /**
     * @brief Retourne le titre de la vidéo.
     * @return string|null
     */
    public function getTitre(): ?string {
        return $this->titre;
    }

    /**
     * @brief Retourne la description de la vidéo.
     * @return string|null
     */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * @brief Retourne le chemin du fichier de la vidéo.
     * @return string|null
     */
    public function getCheminVideo(): ?string {
        return $this->chemin_video;
    }

    /**
     * @brief Retourne la taille en octets de la vidéo.
     * @return int|null
     */
    public function getTailleFichier(): ?int {
        return $this->taille_fichier;
    }

    /**
     * @brief Retourne l'identifiant de l'auteur de la vidéo.
     * @return int|null
     */
    public function getIdAuteur(): ?int {
        return $this->id_auteur;
    }
}

?>
