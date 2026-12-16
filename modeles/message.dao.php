<?php

/** @brief Accès aux messages privés et aux destinataires de SHARE. */
class MessageDao
{
    private PDO $pdo;

    /**
     * @brief Initialise le DAO.
     * @param PDO $pdo Connexion fournie par le contrôleur.
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * @brief Liste les autres comptes avec les seules données utiles au formulaire.
     * @param int $idCompte Identifiant du compte connecté.
     * @return array Identifiants et pseudos des destinataires.
     * @throws PDOException Si la lecture échoue.
     */
    public function listerDestinataires(int $idCompte): array
    {
        $sql = 'SELECT id, pseudo FROM ' . PREFIXE_TABLE . 'compte
                WHERE id <> :id_compte ORDER BY pseudo, id';
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array('id_compte' => $idCompte));
        return $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @brief Lit les messages échangés entre les deux comptes.
     * @param int $idCompte Identifiant du compte connecté.
     * @param int $idInterlocuteur Identifiant de l’autre compte.
     * @return Message[] Messages triés par date puis par identifiant.
     * @throws PDOException Si la lecture échoue.
     */
    public function trouverConversation(int $idCompte, int $idInterlocuteur): array
    {
        $sql = 'SELECT id, message, date, id_envoyeur, id_receveur, id_annonce
                FROM ' . PREFIXE_TABLE . 'messagerie
                WHERE (id_envoyeur = :envoyeur AND id_receveur = :receveur)
                   OR (id_envoyeur = :interlocuteur AND id_receveur = :compte)
                ORDER BY date, id';
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array(
            'envoyeur' => $idCompte,
            'receveur' => $idInterlocuteur,
            'interlocuteur' => $idInterlocuteur,
            'compte' => $idCompte
        ));
        return $pdoStatement->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Message::class);
    }

    /**
     * @brief Enregistre un message direct si le destinataire existe.
     * @param Message $message Message à envoyer.
     * @return bool Vrai si le message a été inséré.
     * @throws PDOException Si l’insertion échoue.
     */
    public function enregistrerMessage(Message $message): bool
    {
        $sql = 'INSERT INTO ' . PREFIXE_TABLE . 'messagerie (message, date, id_envoyeur, id_receveur)
                SELECT :message, NOW(), :envoyeur, id FROM ' . PREFIXE_TABLE . 'compte
                WHERE id = :receveur';
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array(
            'message' => $message->getMessage(),
            'envoyeur' => $message->getIdEnvoyeur(),
            'receveur' => $message->getIdReceveur()
        ));
        return $pdoStatement->rowCount() === 1;
    }
}
