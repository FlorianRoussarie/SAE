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
    private ?int $id;
    private ?string $titre;
    private ?string $description;
    private ?string $chemin_video;
    private ?int $taille_fichier;
    private ?int $id_auteur;

    // CONSTRUCTEUR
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

    // GETTERS
    public function getId(): ?int {
        return $this->id;
    }

    public function getTitre(): ?string {
        return $this->titre;
    }

    public function getDescription(): ?string {
        return $this->description;
    }

    public function getCheminVideo(): ?string {
        return $this->chemin_video;
    }

    public function getTailleFichier(): ?int {
        return $this->taille_fichier;
    }

    public function getIdAuteur(): ?int {
        return $this->id_auteur;
    }
}

?>
