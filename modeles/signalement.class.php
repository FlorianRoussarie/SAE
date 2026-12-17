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

    private int|null $id;           ///< Identifiant unique du signalement.
    private string|null $raison;    ///< Motif du signalement.
    private string|null $date;      ///< Date et heure du signalement.
    private string|null $statut;    ///< État : a traiter, traite ou ignore.
    private int|null $id_video;     ///< Vidéo concernée (null si aucune).
    private int|null $id_auteur;    ///< Compte qui a fait le signalement.
    private int|null $id_cible;     ///< Compte signalé.

    /**
     * @brief Construit un signalement.
     * @param int|null $id Identifiant.
     * @param string|null $raison Motif.
     * @param string|null $date Date et heure.
     * @param string|null $status État du signalement.
     * @param int|null $id_video Vidéo concernée.
     * @param int|null $id_auteur Auteur du signalement.
     * @param int|null $id_cible Compte signalé.
     */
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
    
    // getteurs et setteurs

    /** 
     * @brief Retourne l'identifiant du signalement. 
     * @return int|null 
     */
    public function getId(): ?int { return $this->id; }
    /** 
     * @brief Modifie l'identifiant du signalement. 
     * @details setId sera pas utilisé à priori vu que c'est un auto incrément
     * @param int|null $id
     * @return void
     */
    public function setId(?int $id): void { $this->id = $id; } 

    /** 
     * @brief Retourne le motif du signalement. 
     * @return string|null
     */
    public function getRaison(): ?string { return $this->raison; }
    /** 
     * @brief Modifie le motif du signalement.
     * @param string|null $raison
     * @return void
     */
    public function setRaison(?string $raison): void { $this->raison = $raison; } 

    /** 
     * @brief Retourne la date du signalement. 
     * @return string|null
     */
    public function getDate(): ?string { return $this->date; }
    /** 
     * @brief Modifie la date du signalement.
     * @param string|null $date
     * @return void
     */
    public function setDate(?string $date): void { $this->date = $date; } 

    /** 
     * @brief Retourne le statut du signalement. 
     * @return string|null
     */
    public function getStatut(): ?string { return $this->statut; }
    /** 
     * @brief Modifie le motif le statut du signalement.
     * @param string|null $statut
     * @return void
     */
    public function setStatut(?string $statut): void { $this->statut = $statut; } 

    /** 
     * @brief Retourne l'auteur du signalement. 
     * @return int|null
     */
    public function getIdAuteur(): ?int { return $this->id_auteur; }
    /** 
     * @brief Modifie l'auteur du signalement.
     * @param int|null $id_auteur
     * @return void
     */
    public function setIdAuteur(?int $id_auteur): void { $this->id_auteur = $id_auteur; } 

    /** 
     * @brief Retourne le compte signalé.
     * @return int|null
     */
    public function getIdCible(): ?int { return $this->id_cible; }
    /** 
     * @brief Modifie le compte signalé.
     * @param int|null $id_cible
     * @return void
     */
    public function setIdCible(?int $id_cible): void { $this->id_cible = $id_cible; } 

    /** 
     * @brief Retourne la vidéo concernée par le signalement.
     * @return int|null
     */
    public function getIdVideo(): ?int { return $this->id_video; }
    /** 
     * @brief Modifie la vidéo concernée par le signalement.
     * @param int|null $id_video
     * @return void
     */
    public function setIdVideo(?int $id_video): void { $this->id_video = $id_video; } 
}