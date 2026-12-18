<?php

/** @brief Affiche les conversations privées et traite l’envoi de messages. */
class ControllerMessagerie extends Controller
{
    /**
     * @brief Affiche la messagerie et, si demandé, une conversation.
     * @param int|null $idInterlocuteur Destinataire à réafficher après un envoi refusé.
     * @param string $brouillon Texte à conserver après un envoi refusé.
     * @param string|null $erreur Message d’erreur à afficher.
     * @return void
     * @throws \Twig\Error\Error Si la vue Twig ne peut pas être affichée.
     */
    public function afficher(?int $idInterlocuteur = null, string $brouillon = '', ?string $erreur = null): void
    {
        $this->verifierConnexion();
        $idCompte = (int) $_SESSION['id_compte'];
        $idDemande = $idInterlocuteur ?? ($this->getGet()['id_receveur'] ?? null);
        $idReceveur = filter_var($idDemande, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
        $destinataires = array();
        $messages = array();
        $interlocuteur = null;

        try {
            $managerMessage = new MessageDao($this->getPdo());
            $destinataires = $managerMessage->listerDestinataires($idCompte);
            foreach ($destinataires as $destinataire) {
                if ((int) $destinataire['id'] === $idReceveur) {
                    $interlocuteur = $destinataire;
                    break;
                }
            }
            if ($interlocuteur !== null) {
                $messages = $managerMessage->trouverConversation($idCompte, (int) $interlocuteur['id']);
            } elseif ($idDemande !== null && $idDemande !== '') {
                $erreur ??= 'Destinataire introuvable.';
            }
        } catch (PDOException $e) {
            $interlocuteur = null;
            $erreur = 'La messagerie est temporairement indisponible.';
            error_log('Lecture de la messagerie impossible (SQLSTATE ' . $e->getCode() . ').');
        }

        $_SESSION['csrf_messagerie'] ??= bin2hex(random_bytes(32));
        $template = $this->getTwig()->load('messagerie.html.twig');
        echo $template->render(array(
            'menu' => 'messagerie',
            'destinataires' => $destinataires,
            'interlocuteur' => $interlocuteur,
            'messages' => $messages,
            'brouillon' => $brouillon,
            'erreur' => $erreur,
            'idCompte' => $idCompte,
            'jetonMessagerie' => $_SESSION['csrf_messagerie']
        ));
    }

    /**
     * @brief Valide et enregistre un message envoyé par le compte connecté.
     * @return void
     * @throws \Twig\Error\Error Si le formulaire en erreur ne peut pas être affiché.
     */
    public function envoyer(): void
    {
        $this->verifierConnexion();
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            header('Allow: POST');
            http_response_code(405);
            return;
        }

        $post = $this->getPost() ?? array();
        $jetonRecu = $post['csrf_messagerie'] ?? null;
        $jetonSession = $_SESSION['csrf_messagerie'] ?? null;
        if (!is_string($jetonRecu) || !is_string($jetonSession) || !hash_equals($jetonSession, $jetonRecu)) {
            http_response_code(403);
            $this->afficher(null, '', 'Le formulaire a expiré. Ouvre la conversation et réessaie.');
            return;
        }

        $idCompte = (int) $_SESSION['id_compte'];
        $idReceveur = filter_var($post['id_receveur'] ?? null, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
        $texte = is_string($post['message'] ?? null) ? trim($post['message']) : '';
        $longueur = preg_match_all('/./us', $texte);
        if ($idReceveur === false || $idReceveur === $idCompte) {
            $this->afficher(null, $texte, 'Choisis un destinataire valide.');
            return;
        }
        if ($longueur === false || $longueur < 1 || $longueur > 1000) {
            $this->afficher($idReceveur, $texte, 'Écris un message de 1 à 1 000 caractères.');
            return;
        }

        try {
            $managerMessage = new MessageDao($this->getPdo());
            if ($managerMessage->enregistrerMessage(new Message(null, $texte, null, $idCompte, $idReceveur))) {
                header('Location: index.php?controleur=messagerie&methode=afficher&id_receveur=' . $idReceveur, true, 303);
                exit;
            }
            $erreur = 'Destinataire introuvable.';
        } catch (PDOException $e) {
            $erreur = 'L’envoi du message a échoué. Réessaie.';
            error_log('Envoi du message impossible (SQLSTATE ' . $e->getCode() . ').');
        }
        $this->afficher($idReceveur, $texte, $erreur);
    }
}
