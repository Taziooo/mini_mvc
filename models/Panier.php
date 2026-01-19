<?php

class Panier {
    private $conn;
    private $table = 'paniers';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function ajouter($userId, $produitId, $quantite) {
        $existing = $this->verifierExistant($userId, $produitId);

        if($existing) {
            $query = "UPDATE " . $this->table . " SET quantite = quantite + ? WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$quantite, $existing['id']]);
        } else {
            $query = "INSERT INTO " . $this->table . " (utilisateur_id, produit_id, quantite) VALUES (?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$userId, $produitId, $quantite]);
        }
    }

    public function verifierExistant($userId, $produitId) {
        $query = "SELECT id, quantite FROM " . $this->table . " WHERE utilisateur_id = ? AND produit_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$userId, $produitId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function recupererParUtilisateur($userId) {
        $query = "SELECT p.id as panier_id, p.quantite, pr.id as produit_id, pr.nom, pr.prix
                  FROM " . $this->table . " p
                  JOIN produits pr ON p.produit_id = pr.id
                  WHERE p.utilisateur_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function supprimer($panierId, $userId) {
        $query = "DELETE FROM " . $this->table . " WHERE id = ? AND utilisateur_id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$panierId, $userId]);
    }

    public function modifierQuantite($panierId, $userId, $quantite) {
        $query = "UPDATE " . $this->table . " SET quantite = ? WHERE id = ? AND utilisateur_id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$quantite, $panierId, $userId]);
    }

    public function vider($userId) {
        $query = "DELETE FROM " . $this->table . " WHERE utilisateur_id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$userId]);
    }
}

?>
