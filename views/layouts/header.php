<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique Fruits et Legumes</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="index.php">La Bonne Recolte</a></h1>
            <nav>
                <a href="index.php">Accueil</a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="index.php?page=panier">Mon Panier</a>
                    <a href="index.php?page=deconnexion">Deconnexion</a>
                <?php else: ?>
                    <a href="index.php?page=connexion">Connexion</a>
                    <a href="index.php?page=inscription">Inscription</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="container">
