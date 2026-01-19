<?php require_once 'views/layouts/header.php'; ?>

<div class="commande-container">
    <h2>Validation de la commande</h2>

    <?php if(isset($message) && $message): ?>
        <div class="<?php echo strpos($message, 'succes') !== false ? 'succes' : 'erreur'; ?>">
            <?php echo $message; ?>
        </div>

        <?php if(strpos($message, 'succes') !== false): ?>
            <p><a href="index.php" class="btn">Retour a l'accueil</a></p>
        <?php endif; ?>

    <?php else: ?>
        <div class="recap-commande">
            <h3>Récapitulatif</h3>
            <p>Montant total: <strong><?php echo number_format($total, 2); ?> €</strong></p>
            <p>Nombre d'articles: <?php echo count($items); ?></p>
        </div>

        <form method="POST">
            <p>En validant cette commande, vous confirmez votre achat.</p>
            <button type="submit" name="valider_commande" class="btn btn-primary">Confirmer la commande</button>
            <a href="index.php?page=panier" class="btn">Retour au panier</a>
        </form>
    <?php endif; ?>
</div>

<?php require_once 'views/layouts/footer.php'; ?>
