<?php
session_start();

require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

$page = isset($_GET['page']) ? $_GET['page'] : 'accueil';

switch($page) {
    case 'accueil':
        require_once 'controllers/ProduitController.php';
        $controller = new ProduitController($db);
        $controller->index();
        break;

    case 'produit':
        require_once 'controllers/ProduitController.php';
        $controller = new ProduitController($db);
        $controller->voir();
        break;

    case 'inscription':
        require_once 'controllers/UtilisateurController.php';
        $controller = new UtilisateurController($db);
        $controller->inscription();
        break;

    case 'connexion':
        require_once 'controllers/UtilisateurController.php';
        $controller = new UtilisateurController($db);
        $controller->connexion();
        break;

    case 'deconnexion':
        require_once 'controllers/UtilisateurController.php';
        $controller = new UtilisateurController($db);
        $controller->deconnexion();
        break;

    case 'panier':
        require_once 'controllers/PanierController.php';
        $controller = new PanierController($db);
        $controller->voir();
        break;

    case 'ajouter_panier':
        require_once 'controllers/PanierController.php';
        $controller = new PanierController($db);
        $controller->ajouter();
        break;

    case 'commande':
        require_once 'controllers/CommandeController.php';
        $controller = new CommandeController($db);
        $controller->valider();
        break;

    default:
        require_once 'controllers/ProduitController.php';
        $controller = new ProduitController($db);
        $controller->index();
        break;
}
?>
