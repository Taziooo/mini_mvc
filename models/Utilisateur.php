<?php

class Utilisateur {
    private $conn;
    private $table = 'utilisateurs';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function inscrire($nom, $email, $password) {
        $query = "INSERT INTO " . $this->table . " (nom, email, mot_de_passe) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $hash = password_hash($password, PASSWORD_DEFAULT);
        return $stmt->execute([$nom, $email, $hash]);
    }

    public function verifierEmail($email) {
        $query = "SELECT id FROM " . $this->table . " WHERE email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function connecter($email, $password) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($password, $user['mot_de_passe'])) {
            return $user;
        }
        return false;
    }
}

?>
