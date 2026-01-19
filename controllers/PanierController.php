<?php

require_once 'models/Panier.php';

class PanierController {
    private $db;
    private $panierModel;

    public function __construct($db) {
        $this->db = $db;
        $this->panierModel = new Panier($db);
    }

    public function ajouter() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=connexion');
            exit;
        }

        if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajouter_panier'])) {
            $produitId = $_POST['produit_id'];
            $quantite = isset($_POST['quantite']) ? (int)$_POST['quantite'] : 1;

            $this->panierModel->ajouter($_SESSION['user_id'], $produitId, $quantite);
            header('Location: index.php?page=panier');
            exit;
        }
    }

    public function voir() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=connexion');
            exit;
        }

        if(isset($_POST['supprimer'])) {
            $this->panierModel->supprimer($_POST['panier_id'], $_SESSION['user_id']);
        }

        if(isset($_POST['modifier_quantite'])) {
            $quantite = (int)$_POST['quantite'];
            if($quantite > 0) {
                $this->panierModel->modifierQuantite($_POST['panier_id'], $_SESSION['user_id'], $quantite);
            }
        }

        $items = $this->panierModel->recupererParUtilisateur($_SESSION['user_id']);

        $total = 0;
        foreach($items as $item) {
            $total += $item['prix'] * $item['quantite'];
        }

        require_once 'views/panier/index.php';
    }
}

?>
