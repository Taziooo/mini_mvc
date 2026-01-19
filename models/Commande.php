<?php

class Commande {
    private $conn;
    private $table = 'commandes';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function creer($userId, $total) {
        $query = "INSERT INTO " . $this->table . " (utilisateur_id, total, statut) VALUES (?, ?, 'validee')";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$userId, $total]);
    }
}

?>
