<?php require_once 'views/layouts/header.php'; ?>

<div class="produit-detail">
    <h2><?php echo $produit['nom']; ?></h2>
    <p class="categorie">Catégorie: <?php echo $produit['categorie_nom']; ?></p>
    <p class="description"><?php echo $produit['description']; ?></p>
    <p class="prix-detail"><?php echo number_format($produit['prix'], 2); ?> € / kg</p>

    <?php if(!isset($_SESSION['user_id'])): ?>
        <p class="message">Vous devez etre connecté pour ajouter au panier</p>
        <a href="index.php?page=connexion" class="btn">Se connecter</a>
    <?php else: ?>
        <form method="POST" action="index.php?page=ajouter_panier">
            <input type="hidden" name="produit_id" value="<?php echo $produit['id']; ?>">
            <label>Quantité (kg):</label>
            <input type="number" name="quantite" value="1" min="1" max="50">
            <button type="submit" name="ajouter_panier" class="btn">Ajouter au panier</button>
        </form>
    <?php endif; ?>

    <a href="index.php" class="btn-retour">Retour aux produits</a>
</div>

<?php require_once 'views/layouts/footer.php'; ?>
