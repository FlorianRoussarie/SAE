<?php
/**
 * @file    signalement.class.php
 * @author  Nino CLAUDEPIERRE--LASSALLE
 * @brief   Définit une classe permettant de représenter un signalement
 *          effectué par un utilisateur, avec sa raison, sa date, son statut
 *          ainsi que les identifiants de la vidéo, de l'auteur et de la cible
 *          concernés par le signalement.
 * @version 0.1
 * @date    14/12/2026
 */

/**
 * @brief Classe Signalement permettant de représenter un signalement dans SHARE.
 *
 * @details Cette classe permet de gérer les informations relatives à un
 * signalement effectué sur la plateforme, notamment son identifiant,
 * sa raison, sa date de création et son statut.
 *
 * Elle permet également d'identifier la vidéo concernée par le signalement,
 * ainsi que les comptes de l'auteur du signalement et de l'utilisateur ciblé.
 *
 * Cette classe représente les données métier d'un signalement et ne contient
 * aucun accès direct à la base de données.
 */
class Signalement {

    private int|null $id;
    private string|null $raison;
    private string|null $date;
    private string|null $statut;
    private int|null $id_video;
    private int|null $id_auteur;
    private int|null $id_cible;

    public function __construct(?int $id = null, ?string $raison = null, ?string $date = null, ?string $statut = null, 
                                ?int $id_video = null, ?int $id_auteur = null, ?int $id_cible = null, ) {

        $this->id = $id;
        $this->raison = $raison;
        $this->date = $date;
        $this->statut = $statut;
        $this->id_auteur = $id_auteur;
        $this->id_cible = $id_cible;
        $this->id_video = $id_video;
    }
    //getteurs et setteurs
    public function getId(): ?int { return $this->id; }
    //setId sera pas utilisé à priori vu que c'est un auto incrément
    public function setId(?int $id): void { $this->id = $id; } 

    public function getRaison(): ?string { return $this->raison; }
    public function setRaison(?string $raison): void { $this->raison = $raison; } 

    public function getDate(): ?string { return $this->date; }
    public function setDate(?string $date): void { $this->date = $date; } 

    public function getStatut(): ?string { return $this->statut; }
    public function setStatut(?string $statut): void { $this->statut = $statut; } 

    public function getIdAuteur(): ?int { return $this->id_auteur; }
    public function setIdAuteur(?int $id_auteur): void { $this->id_auteur = $id_auteur; } 

    public function getIdCible(): ?int { return $this->id_cible; }
    public function setIdCible(?int $id_cible): void { $this->id_cible = $id_cible; } 

    public function getIdVideo(): ?int { return $this->id_video; }
    public function setIdVideo(?int $id_video): void { $this->id_video = $id_video; } 
   
}