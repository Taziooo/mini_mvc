<?php

class Produit {
    private $conn;
    private $table = 'produits';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function recupererTous() {
        $query = "SELECT p.*, c.nom as categorie_nom
                  FROM " . $this->table . " p
                  LEFT JOIN categories c ON p.categorie_id = c.id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function recupererParId($id) {
        $query = "SELECT p.*, c.nom as categorie_nom
                  FROM " . $this->table . " p
                  LEFT JOIN categories c ON p.categorie_id = c.id
                  WHERE p.id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

?>
