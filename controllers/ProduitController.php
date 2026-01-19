<?php

require_once 'models/Produit.php';

class ProduitController {
    private $db;
    private $produitModel;

    public function __construct($db) {
        $this->db = $db;
        $this->produitModel = new Produit($db);
    }

    public function index() {
        $produits = $this->produitModel->recupererTous();
        require_once 'views/produits/index.php';
    }

    public function voir() {
        if(!isset($_GET['id'])) {
            header('Location: index.php');
            exit;
        }

        $produit = $this->produitModel->recupererParId($_GET['id']);

        if(!$produit) {
            header('Location: index.php');
            exit;
        }

        require_once 'views/produits/detail.php';
    }
}

?>
