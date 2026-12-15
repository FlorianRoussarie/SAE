<?php

/**
 * @brief Accès aux vidéos dans la base de données.
 */
class VideoDAO
{
    private ?PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->setPDO($pdo);
    }

    public function getPDO(): ?PDO
    {
        return $this->pdo;
    }

    public function setPDO(?PDO $pdo): void
    {
        $this->pdo = $pdo;
    }

    /**
     * @brief Récupère une vidéo au hasard.
     * @param int|null $idExclu Identifiant d'une vidéo à ne pas renvoyer
     * (la vidéo affichée, pour le défilement de l'US06), ou null.
     * @return Video|null Vidéo aléatoire, ou null s'il n'en existe aucune.
     */
    public function getVideoAleatoire(?int $idExclu = null): ?Video
    {
        if ($idExclu === null) {
            $sql = "SELECT * FROM " . PREFIXE_TABLE . "Video ORDER BY RAND() LIMIT 1";
            $parametres = array();
        } else {
            // Défilement (US06) : on exclut la vidéo affichée pour en montrer une autre
            $sql = "SELECT * FROM " . PREFIXE_TABLE . "Video
                    WHERE id <> :id ORDER BY RAND() LIMIT 1";
            $parametres = array(':id' => $idExclu);
        }

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute($parametres);
        $donnees = $pdoStatement->fetch(PDO::FETCH_ASSOC);

        if ($donnees === false) {
            return null;
        }

        return new Video(
            (int) $donnees["id"],
            $donnees["titre"],
            $donnees["description"],
            $donnees["chemin_video"],
            (int) $donnees["taille_fichier"],
            (int) $donnees["id_auteur"]
        );
    }
  
    public function obtenirTousLesComptes() {
        $sql = "SELECT * FROM " . PREFIXE_TABLE . "Compte";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'Compte'); 
    }
    /**
     * @brief Récupère une vidéo à partir de son identifiant (US06).
     * @param int $id Identifiant de la vidéo.
     * @return Video|null Vidéo trouvée, ou null si aucune vidéo n'a cet identifiant.
     */
    public function find(int $id): ?Video
    {
        $sql = "SELECT id, titre, description, chemin_video,
                       taille_fichier, id_auteur
                FROM " . PREFIXE_TABLE . "Video
                WHERE id = :id";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array(':id' => $id));

        $pdoStatement->setFetchMode(
            PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE,
            'Video'
        );

        $video = $pdoStatement->fetch();

        if ($video === false) {
            return null;
        }

        return $video;
    }

    /**
     * @brief Enregistre les métadonnées d'une nouvelle vidéo.
     * @param Video $video Vidéo à publier, associée à l'auteur connecté.
     * @return void
     * @throws PDOException Si l'insertion échoue.
     */
    public function enregistrerVideo(Video $video): void
    {
        $sql = 'INSERT INTO ' . PREFIXE_TABLE . 'Video
                (titre, description, chemin_video, taille_fichier, id_auteur)
                VALUES (:titre, :description, :chemin_video,
                        :taille_fichier, :id_auteur)';

        $pdoStatement = $this->pdo->prepare($sql);

        $pdoStatement->execute(array(
            ':titre' => $video->getTitre(),
            ':description' => $video->getDescription(),
            ':chemin_video' => $video->getCheminVideo(),
            ':taille_fichier' => $video->getTailleFichier(),
            ':id_auteur' => $video->getIdAuteur()
        ));
    }

    /**
     * @brief Récupère une vidéo via son id .
     * @param int|null $idExclu Identifiant d'une vidéo à ne pas renvoyer
     * (la vidéo affichée, pour le défilement de l'US06), ou null.
     * @return Video|null Vidéo choisis, ou null s'il n'en existe aucune.
     */
    public function getVideo(?int $idExclu = null): ?Video
    {
    
        // $idExclu : identifiant de vidéo recherché (null par défaut pour récupérer la première vidéo)
        if ($idExclu === null) {
            // $sql : requête SQL renvoyant la première vidéo triée par id croissant
           $sql = "SELECT * FROM " . PREFIXE_TABLE . "Video  ORDER BY id ASC LIMIT 1";
           // $parametres : tableau des paramètres liés à la requête 
            $parametres = array();
        } else {
            // $sql : requête SQL filtrant la vidéo correspondant exactement à l'id passé
            $sql = "SELECT * FROM " . PREFIXE_TABLE . "Video
                    WHERE id > :id ORDER BY id ASC LIMIT 1";
            // $parametres : tableau associatif reliant le marqueur :id à $idExclu
            $parametres = array(':id' => $idExclu);
        }
        // $pdoStatement : requête préparée PDO prête à être exécutée
        $pdoStatement = $this->pdo->prepare($sql);
        // Exécution de la requête avec les paramètres liés
        $pdoStatement->execute($parametres);
        // $donnees : ligne récupérée sous forme de tableau associatif, ou false si aucun résultat
        $donnees = $pdoStatement->fetch(PDO::FETCH_ASSOC);

        // Si on était sur la dernière vidéo (aucun id > $idExclu), on boucle sur la première vidéo
        if ($donnees === false && $idExclu !== null) {
            return $this->getVideo(null);
        }

        if ($donnees === false) {
            return null;
        }
        // Instanciation de l'objet Video à partir des colonnes de $donnees
        return new Video(
            (int) $donnees["id"],// $donnees["id"] : identifiant unique de la vidéo
            $donnees["titre"],// $donnees["titre"] : titre de la vidéo
            $donnees["description"],// $donnees["description"] : description de la vidéo
            $donnees["chemin_video"],// $donnees["chemin_video"] : chemin du fichier vidéo
            (int) $donnees["taille_fichier"],// $donnees["taille_fichier"] : taille du fichier en octets
            (int) $donnees["id_auteur"]// $donnees["id_auteur"] : identifiant de l'auteur
        );
    }

    /**
     * @brief Récupère toutes les vidéos d'un auteur donné, triées par id croissant.
     * @param int $idAuteur Identifiant de l'auteur (id_auteur).
     * @return Video[] Tableau d'objets Video appartenant à cet auteur.
     */
     public function getVideoParAuteur(?int $idAuteur = null): array
    {
     // Requête SQL simple filtrant uniquement sur id_auteur
        $sql = "SELECT * FROM " . PREFIXE_TABLE . "Video WHERE id_auteur = :id_auteur ORDER BY id ASC";
        
        // $pdoStatement : requête préparée PDO prête à être exécutée
        $pdoStatement = $this->pdo->prepare($sql);

        // Exécution de la requête avec les paramètres liés
        $pdoStatement->execute(array(':id_auteur'=>$idAuteur));
        // Récupère toutes les lignes correspondantes
        $lignes=$pdoStatement->fetchAll(PDO::FETCH_ASSOC);
        // Tableau qui contiendra les objets Video de cet auteur
        $videos=array();

        // Transforme chaque ligne SQL en objet Video
        foreach ($lignes as $donnees) {
        $videos[]=new Video(
            (int) $donnees["id"],// $donnees["id"] : identifiant unique de la vidéo
            $donnees["titre"],// $donnees["titre"] : titre de la vidéo
            $donnees["description"],// $donnees["description"] : description de la vidéo
            $donnees["chemin_video"],// $donnees["chemin_video"] : chemin du fichier vidéo
            (int) $donnees["taille_fichier"],// $donnees["taille_fichier"] : taille du fichier en octets
            (int) $donnees["id_auteur"]// $donnees["id_auteur"] : identifiant de l'auteur
            );

        }
        return $videos;
    }
    public function supprimer(int $id): bool
    {
        $sql = "DELETE FROM " . PREFIXE_TABLE . "Video
                WHERE id = :id";
        
        $stmt = $this->pdo->prepare($sql);

        $stmt->execute(array(":id"=> $id));

        return $stmt->rowCount() > 0;
    }
}

?>