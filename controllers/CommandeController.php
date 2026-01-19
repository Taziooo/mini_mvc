<?php

require_once 'models/Commande.php';
require_once 'models/Panier.php';

class CommandeController {
    private $db;
    private $commandeModel;
    private $panierModel;

    public function __construct($db) {
        $this->db = $db;
        $this->commandeModel = new Commande($db);
        $this->panierModel = new Panier($db);
    }

    public function valider() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=connexion');
            exit;
        }

        $items = $this->panierModel->recupererParUtilisateur($_SESSION['user_id']);

        if(empty($items)) {
            header('Location: index.php?page=panier');
            exit;
        }

        $total = 0;
        foreach($items as $item) {
            $total += $item['prix'] * $item['quantite'];
        }

        $message = '';
        if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['valider_commande'])) {
            try {
                $this->db->beginTransaction();

                $this->commandeModel->creer($_SESSION['user_id'], $total);
                $this->panierModel->vider($_SESSION['user_id']);

                $this->db->commit();
                $message = "Commande validé avec succes !";
            } catch(Exception $e) {
                $this->db->rollBack();
                $message = "Erreur lors de la validation";
            }
        }

        require_once 'views/commande/valider.php';
    }
}

?>
