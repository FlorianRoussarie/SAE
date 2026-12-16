<?php

/** @brief Message privé enregistré dans la messagerie SHARE. */
class Message
{
    private ?int $id;
    private ?string $message;
    private ?string $date;
    private ?int $id_envoyeur;
    private ?int $id_receveur;
    private ?int $id_annonce;

    /**
     * @brief Initialise les données du message.
     * @param int|null $id Identifiant du message.
     * @param string|null $message Texte du message.
     * @param string|null $date Date d’envoi.
     * @param int|null $id_envoyeur Identifiant de l’expéditeur.
     * @param int|null $id_receveur Identifiant du destinataire.
     * @param int|null $id_annonce Identifiant facultatif de l’annonce.
     */
    public function __construct(
        ?int $id = null,
        ?string $message = null,
        ?string $date = null,
        ?int $id_envoyeur = null,
        ?int $id_receveur = null,
        ?int $id_annonce = null
    ) {
        $this->setId($id);
        $this->setMessage($message);
        $this->setDate($date);
        $this->setIdEnvoyeur($id_envoyeur);
        $this->setIdReceveur($id_receveur);
        $this->setIdAnnonce($id_annonce);
    }

    /** @brief Identifiant du message. @return int|null */
    public function getId(): ?int
    {
        return $this->id;
    }

    /** @brief Modifie la valeur. @param int|null $id Identifiant du message. */
    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    /** @brief Texte du message. @return string|null */
    public function getMessage(): ?string
    {
        return $this->message;
    }

    /** @brief Modifie la valeur. @param string|null $message Texte du message. */
    public function setMessage(?string $message): void
    {
        $this->message = $message;
    }

    /** @brief Date d’envoi. @return string|null */
    public function getDate(): ?string
    {
        return $this->date;
    }

    /** @brief Modifie la valeur. @param string|null $date Date d’envoi. */
    public function setDate(?string $date): void
    {
        $this->date = $date;
    }

    /** @brief Identifiant de l’expéditeur. @return int|null */
    public function getIdEnvoyeur(): ?int
    {
        return $this->id_envoyeur;
    }

    /** @brief Modifie la valeur. @param int|null $id_envoyeur Identifiant de l’expéditeur. */
    public function setIdEnvoyeur(?int $id_envoyeur): void
    {
        $this->id_envoyeur = $id_envoyeur;
    }

    /** @brief Identifiant du destinataire. @return int|null */
    public function getIdReceveur(): ?int
    {
        return $this->id_receveur;
    }

    /** @brief Modifie la valeur. @param int|null $id_receveur Identifiant du destinataire. */
    public function setIdReceveur(?int $id_receveur): void
    {
        $this->id_receveur = $id_receveur;
    }

    /** @brief Identifiant facultatif de l’annonce. @return int|null */
    public function getIdAnnonce(): ?int
    {
        return $this->id_annonce;
    }

    /** @brief Modifie la valeur. @param int|null $id_annonce Identifiant facultatif de l’annonce. */
    public function setIdAnnonce(?int $id_annonce): void
    {
        $this->id_annonce = $id_annonce;
    }
}
