<?php

require_once 'models/Utilisateur.php';

class UtilisateurController {
    private $db;
    private $userModel;

    public function __construct($db) {
        $this->db = $db;
        $this->userModel = new Utilisateur($db);
    }

    public function inscription() {
        $erreur = '';
        $succes = '';

        if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['inscription'])) {
            $nom = trim($_POST['nom']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $password2 = $_POST['password2'];

            if(empty($nom) || empty($email) || empty($password)) {
                $erreur = "Tous les champs sont obligatoires";
            } elseif($password != $password2) {
                $erreur = "Les mot de passe ne correspondent pas";
            } elseif(strlen($password) < 4) {
                $erreur = "Le mot de passe doit faire au moins 4 caractere";
            } else {
                if($this->userModel->verifierEmail($email)) {
                    $erreur = "Email deja utilisé";
                } else {
                    if($this->userModel->inscrire($nom, $email, $password)) {
                        $succes = "Inscription reussi ! Vous pouvez vous connecter";
                    } else {
                        $erreur = "Erreur inscription";
                    }
                }
            }
        }

        require_once 'views/utilisateurs/inscription.php';
    }

    public function connexion() {
        $erreur = '';

        if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['connexion'])) {
            $email = trim($_POST['email']);
            $password = $_POST['password'];

            if(empty($email) || empty($password)) {
                $erreur = "Tous les champs obligatoires";
            } else {
                $user = $this->userModel->connecter($email, $password);

                if($user) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_nom'] = $user['nom'];
                    header('Location: index.php');
                    exit;
                } else {
                    $erreur = "Email ou password incorrect";
                }
            }
        }

        require_once 'views/utilisateurs/connexion.php';
    }

    public function deconnexion() {
        session_destroy();
        header('Location: index.php');
        exit;
    }
}

?>
