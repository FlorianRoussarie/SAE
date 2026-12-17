<?php
/**
 * @file    signalement.dao.php
 * @author  Nino CLAUDEPIERRE--LASSALLE
 * @brief   Définit une classe permettant d'effectuer les opérations d'accès
 *          aux données des signalements : recherche d'un signalement par son
 *          identifiant, récupération de l'ensemble des signalements et
 *          transformation des résultats SQL en objets Signalement.
 * @version 0.1
 * @date    14/12/2026
 */

/**
 * @brief Classe SignalementDao permettant d'accéder aux données des signalements de SHARE.
 * 
 * @details Cette classe assure les interactions entre l'application et la table
 * Signalement de la base de données.
 * 
 * Elle permet de rechercher un signalement à partir de son identifiant ou de
 * récupérer l'ensemble des signalements enregistrés. Les résultats des requêtes
 * peuvent ensuite être transformés en objets Signalement grâce aux méthodes
 * d'hydratation.
 * 
 * Les requêtes SQL utilisent également des jointures avec les tables Compte
 * et Video afin de récupérer les informations associées aux signalements,
 * notamment les pseudos des utilisateurs concernés et le titre de la vidéo.
 * 
 * Cette classe utilise PDO pour exécuter les requêtes SQL.
 */
class SignalementDao {
    private ?PDO $pdo;  ///< Connexion à la base de données.

    /**
     * @brief Construit le DAO du signalement.
     * @param PDO|null $pdo Connexion à la base.
     */
    public function __construct(?PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * @brief Retourne la connexion.
     * @param PDO|null $pdo Connexion à la base.
     * @return array Données du signalement.
     */
    public function getPdo(): ?PDO {return $this->pdo;}
    public function setPdo(?PDO $pdo): void {$this->pdo = $pdo;}

    public function find(?int $id): array {

        $sql = "SELECT S.id, S.raison, S.date, S.statut,
                       S.id_video, S.id_auteur, S.id_cible,
                       auteur.pseudo AS pseudo_auteur,
                       cible.pseudo AS pseudo_cible,
                       V.titre AS titre_video
                FROM " . PREFIXE_TABLE . "Signalement S
                LEFT JOIN " . PREFIXE_TABLE . "Compte auteur ON S.id_auteur = auteur.id
                LEFT JOIN " . PREFIXE_TABLE . "Compte cible ON S.id_cible = cible.id
                LEFT JOIN " . PREFIXE_TABLE . "Video V ON S.id_video = V.id
                WHERE S.id = :id
                ORDER BY S.date DESC, S.id DESC ";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array("id" => $id));
        return $pdoStatement->fetch();
        
    }
   
    public function findAll(): array
    {
        $sql = "SELECT S.id, S.raison, S.date, S.statut,
                       S.id_video, S.id_auteur, S.id_cible,
                       auteur.pseudo AS pseudo_auteur,
                       cible.pseudo AS pseudo_cible,
                       V.titre AS titre_video
                FROM " . PREFIXE_TABLE . "Signalement S
                LEFT JOIN " . PREFIXE_TABLE . "Compte auteur ON S.id_auteur = auteur.id
                LEFT JOIN " . PREFIXE_TABLE . "Compte cible ON S.id_cible = cible.id
                LEFT JOIN " . PREFIXE_TABLE . "Video V ON S.id_video = V.id
                ORDER BY S.date DESC, S.id DESC ";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        return $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
    }


    public function hydrate($tab_assoc): ?Signalement {

        $signalement = new Signalement();
        $signalement->setId($tab_assoc['id']);    
        $signalement->setRaison($tab_assoc['raison']);    
        $signalement->setDate($tab_assoc['date']);    
        $signalement->setStatut($tab_assoc['statut']);    
        $signalement->setIdAuteur($tab_assoc['id_auteur']);    
        $signalement->setIdCible($tab_assoc['id_cible']);    
        $signalement->setIdVideo($tab_assoc['id_video']);  
      
        return $signalement;
    }
    public function hydrateAll($tab): ?array {

        $signalements = [];
        foreach($tab as $tab_assoc) {
            $signalement = $this->hydrate($tab_assoc);
            $signalements[] = $signalement;
        }
        return $signalements;
    }

    /*public function traiterSignalement($action, $id_cible) {
        if ($action = "bannir") {
            
        }
        if ($action = "signaler") {

        }
        if ($action = "ignorer") {

        }
    }*/
}