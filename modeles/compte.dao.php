<?php
/** @brief Accès aux comptes pour la seule création de compte. */
class CompteDao
{
    private ?PDO $pdo;

    /** @brief Initialise le DAO. @param PDO|null $pdo Connexion du contrôleur. */
    public function __construct(?PDO $pdo = null)
    {
        $this->setPdo($pdo);
    }

    /** @brief Retourne la connexion. @return PDO|null Connexion. */
    public function getPdo(): ?PDO
    {
        return $this->pdo;
    }

    /** @brief Affecte la connexion. @param PDO|null $pdo Connexion. @return void */
    public function setPdo(?PDO $pdo): void
    {
        $this->pdo = $pdo;
    }

    /**
     * @brief Recherche le compte associé à une adresse e-mail (connexion, US02).
     * @details Table simple sans jointure : récupération directe en objet Compte
     * avec FETCH_CLASS | FETCH_PROPS_LATE, comme CategorieDao::find() dans le cours.
     * @param string $adresseMail Adresse e-mail saisie dans le formulaire de connexion.
     * @return Compte|null Le compte trouvé (avec le hash du mot de passe), ou null si l'adresse est inconnue.
     * @throws PDOException Si la requête échoue.
     */
    public function findByAdresseMail(string $adresseMail): ?Compte
    {
        $sql = 'SELECT id, pseudo, prenom, nom, adresse_mail, telephone, mdp, date_naissance, adresse, statut, est_admin
                FROM ' . PREFIXE_TABLE . 'Compte
                WHERE adresse_mail = :adresse_mail';
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array(':adresse_mail' => $adresseMail));
        $pdoStatement->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Compte');
        $compte = $pdoStatement->fetch();
        if ($compte === false) {
            return null;
        }
        return $compte;
    }

    /**
     * @brief Recherche les collisions avec les trois contraintes d'unicité.
     * @param Compte $compte Données du compte à créer.
     * @return array Champs déjà utilisés : pseudo, adresse_mail ou telephone.
     */
    public function findDoublons(Compte $compte): array
    {
        // Les comparaisons SQL respectent la collation de la table, notamment pour les accents.
        // Une recherche par champ permet d'identifier exactement la contrainte concernée.
        $doublons = array();
        foreach (array('pseudo' => $compte->getPseudo(), 'adresse_mail' => $compte->getAdresseMail(), 'telephone' => $compte->getTelephone()) as $champ => $valeur) {
            if ($valeur === null) {
                continue;
            }
            $sql = 'SELECT id FROM ' . PREFIXE_TABLE . 'Compte WHERE ' . $champ . ' = :valeur LIMIT 1';
            $pdoStatement = $this->pdo->prepare($sql);
            $pdoStatement->execute(array(':valeur' => $valeur));
            if ($pdoStatement->fetchColumn() !== false) {
                $doublons[] = $champ;
            }
        }
        return $doublons;
    }

    /**
     * @brief Insère un compte ; la base attribue id, statut et est_admin.
     * @param Compte $compte Compte dont le mot de passe est déjà hashé.
     * @return void
     * @throws LengthException Si la colonne fournie ne peut pas contenir le hash.
     * @throws PDOException Si l'enregistrement échoue.
     */
    public function enregistrerCompte(Compte $compte): void
    {
        // L'élargissement de Compte.mdp à VARCHAR(255) sera effectué par l'utilisateur.
        if (strlen($compte->getMdp() ?? '') > 255) {
            throw new LengthException('Le hash du mot de passe dépasse la capacité de stockage prévue.');
        }

        try {
            $this->pdo->beginTransaction();
            $sql = 'INSERT INTO ' . PREFIXE_TABLE . 'Compte
                    (pseudo, prenom, nom, adresse_mail, telephone, mdp, date_naissance, adresse)
                    VALUES (:pseudo, :prenom, :nom, :adresse_mail, :telephone, :mdp, :date_naissance, :adresse)';
            $pdoStatement = $this->pdo->prepare($sql);
            $pdoStatement->execute(array(
                ':pseudo' => $compte->getPseudo(),
                ':prenom' => $compte->getPrenom(),
                ':nom' => $compte->getNom(),
                ':adresse_mail' => $compte->getAdresseMail(),
                ':telephone' => $compte->getTelephone(),
                ':mdp' => $compte->getMdp(),
                ':date_naissance' => $compte->getDateNaissance(),
                ':adresse' => $compte->getAdresse()
            ));
            $idCompte = (int) $this->pdo->lastInsertId();
            $this->pdo->commit();
            $compte->setId($idCompte);
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function bannir($id){
        $sqlcheck="SELECT est_admin,statut FROM". PREFIXE_TABLE . " Compte 
        WHERE id= ?";
        $stmtcheck =$this->pdo->prepare($sqlcheck);
        $stmtcheck->execute([$id]);
        $compte=$stmtcheck->fetch(PDO::FETCH_ASSOC);
        if($compte===false){
            throw new Exception("aucun utilisateur ne possede l'id $id");
        }
        if((int)$compte['est_admin']===1)
            {throw new Exception("Impossible de bannir un autre administrateur");}
        if($compte['statut']==='banni')
            {throw new Exception("Ce compte est déja banni");}

        $sql="UPDATE". PREFIXE_TABLE . " Compte 
        SET statut ='banni'
        WHERE id= ?";
        $stmt =$this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return true;
    }

    public function avertir($id){
        $sqlcheck="SELECT est_admin,statut FROM". PREFIXE_TABLE . " Compte 
        WHERE id= ?";
        $stmtcheck =$this->pdo->prepare($sqlcheck);
        $stmtcheck->execute([$id]);
        $compte=$stmtcheck->fetch(PDO::FETCH_ASSOC);
        if($compte===false){
            throw new Exception("aucun utilisateur ne possede l'id $id");
        }
        if((int)$compte['est_admin']===1)
            {throw new Exception("Impossible d'avertir un autre administrateur");}
        if($compte['statut']==='banni')
            {throw new Exception("Ce compte est déja banni");}
        $sql = "";
        if($compte['statut']==='actif')
            $sql="UPDATE". PREFIXE_TABLE . " Compte SET statut ='avertissement 1' WHERE id= ?";
        if($compte['statut']==='avertissement 1')
            $sql="UPDATE". PREFIXE_TABLE . " Compte SET statut ='avertissement 2' WHERE id= ?";
        if($compte['statut']==='avertissement 2')
            $sql="UPDATE". PREFIXE_TABLE . " Compte SET statut ='banni' WHERE id= ?";

        $stmt =$this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return true;
    }
  
    public function debannir($id){
        $sqlcheck="SELECT est_admin,statut FROM". PREFIXE_TABLE . " Compte 
        WHERE id= ?";
        $stmtcheck =$this->pdo->prepare($sqlcheck);
        $stmtcheck->execute([$id]);
         $compte=$stmtcheck->fetch(PDO::FETCH_ASSOC);
        if($compte===false){
            throw new Exception("aucun utilisateur ne possede l'id $id");
        }
        if($compte['statut']==='actif')
            {throw new Exception("Ce compte est actif(déja débanni)");
            }
        $sql="UPDATE". PREFIXE_TABLE . " Compte 
        SET statut ='actif'
        WHERE id= ?";
        $stmt =$this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return true;
    }
    public function rechercheUtilisateur($terme){
        $sql="SELECT c.id,c.pseudo,c.statut,p.chemin AS photo
        FROM " . PREFIXE_TABLE . " Compte c
        LEFT JOIN " . PREFIXE_TABLE . " Photos p ON c.id= p.id_compte 
        WHERE c.pseudo LIKE ? AND c.statut='actif'";
        $stmt= $this->pdo->prepare($sql);
        $searchItem='%' .$terme . '%';
        $stmt->execute([$searchItem]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
     public function getUtilisateurParID($id){
        $sql="SELECT c.id,c.pseudo,c.statut,p.chemin AS photo
        FROM " . PREFIXE_TABLE . " Compte c
        LEFT JOIN " . PREFIXE_TABLE . " Photos p ON c.id= p.id_compte 
        WHERE c.id = ? AND c.statut='actif'";
        $stmt= $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function getVideosParUtilisateur($id){
        $sql="SELECT * FROM " . PREFIXE_TABLE . " Video
        WHERE id_auteur = ? ";
        $stmt= $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getAnnoncesParUtilisateur($id){
        $sql="SELECT * FROM " . PREFIXE_TABLE . " Annonce
        WHERE id_vendeur = ? ";
        $stmt= $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function sauvegarderPhoto($idCompte, $cheminPhoto){
      $sqlVerif="SELECT id_compte FROM " . PREFIXE_TABLE ." Photos WHERE id_compte=? ";
      $stmtVerif= $this->pdo->prepare($sqlVerif);
      $stmtVerif->execute([$idCompte]);
      $existe= $stmtVerif->fetch(PDO::FETCH_ASSOC);
      if ($existe){
        //si la photo existe, on met a jour le chemin
        $sql="UPDATE ". PREFIXE_TABLE ." Photos SET chemin= ? WHERE id_compte =?";
        $stmt =$this->pdo->prepare($sql);
        $stmt->execute([$cheminPhoto, $idCompte]);
      }
      else {
       //si la photo n'existe pas , on l'insert
        $sql="INSERT INTO ". PREFIXE_TABLE ." Photos (id_compte, chemin) VALUES(?,?)";
        $stmt =$this->pdo->prepare($sql);
        $stmt->execute([$idCompte, $cheminPhoto]);
      }
    }
}
