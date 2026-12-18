<?php
class SignalementDao {
    private ?PDO $pdo;

    public function __construct(?PDO $pdo)
    {
        $this->pdo = $pdo;
    }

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

    /**
     * @brief Enregistre un nouveau signalement de vidéo (US09).
     * @details Le statut n'est pas inséré : la base lui donne sa valeur par défaut 'a traiter'.
     * @param Signalement $signalement Signalement à enregistrer (raison, date, auteur, cible et vidéo renseignés).
     * @return void
     * @throws PDOException Si l'insertion échoue.
     */
    public function enregistrerSignalement(Signalement $signalement): void
    {
        $sql = 'INSERT INTO ' . PREFIXE_TABLE . 'Signalement
                (raison, date, id_auteur, id_cible, id_video)
                VALUES (:raison, :date, :id_auteur, :id_cible, :id_video)';

        $pdoStatement = $this->pdo->prepare($sql);

        $pdoStatement->execute(array(
            ':raison' => $signalement->getRaison(),
            ':date' => $signalement->getDate(),
            ':id_auteur' => $signalement->getIdAuteur(),
            ':id_cible' => $signalement->getIdCible(),
            ':id_video' => $signalement->getIdVideo()
        ));
    }

    //traitement des signalements
    public function traiterSignalement(string $action, int $id, int $id_cible, ?int $id_video = null) {

    $managerCompte =new CompteDAO($this->getPdo());

    if ($id_video != null) {
        $managerVideo =new VideoDAO($this->getPdo());
    }
    


    if ($action == "bannir") {
        $managerCompte->bannir($id_cible);

        $sql = "UPDATE Signalement SET statut = \"traite\" WHERE id = :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array("id" => $id));
        echo "Bannissement effectué. <br> <a class=\"btn btn-primary\" href=\"index.php?controleur=signalement&methode=lister\">Liste des signalements</a>";
        }
    else if ($action == "avertir") {
        $managerCompte->avertir($id_cible);

        $sql = "UPDATE Signalement SET statut = \"traite\" WHERE id = :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array("id" => $id));
        }
    else if ($action == "ignorer") {
        $sql = "UPDATE Signalement SET statut = \"ignore\" WHERE id = :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array("id" => $id));
        }
    else if ($id_video != null && $action = "supprimer") {
        //$managerVideo->suppr
    }

    else {
        echo "erreur: cette action n'existe pas";
        }
    }
}