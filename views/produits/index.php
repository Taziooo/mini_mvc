<?php require_once 'views/layouts/header.php'; ?>

<h2>Nos Produits Frais</h2>

<div class="produits-grid">
    <?php foreach($produits as $produit): ?>
        <div class="produit-card">
            <h3><?php echo $produit['nom']; ?></h3>
            <p class="categorie"><?php echo $produit['categorie_nom']; ?></p>
            <p class="prix"><?php echo number_format($produit['prix'], 2); ?> €</p>
            <a href="index.php?page=produit&id=<?php echo $produit['id']; ?>" class="btn">Voir details</a>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once 'views/layouts/footer.php'; ?>
