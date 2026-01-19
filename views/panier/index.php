<?php require_once 'views/layouts/header.php'; ?>

<h2>Mon Panier</h2>

<?php if(empty($items)): ?>
    <p>Votre panier est vide</p>
    <a href="index.php" class="btn">Continuer mes achats</a>
<?php else: ?>
    <table class="panier-table">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Prix unitaire</th>
                <th>Quantité</th>
                <th>Sous-total</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($items as $item): ?>
                <tr>
                    <td><?php echo $item['nom']; ?></td>
                    <td><?php echo number_format($item['prix'], 2); ?> €</td>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="panier_id" value="<?php echo $item['panier_id']; ?>">
                            <input type="number" name="quantite" value="<?php echo $item['quantite']; ?>" min="1" max="50" style="width:60px;">
                            <button type="submit" name="modifier_quantite" class="btn-small">OK</button>
                        </form>
                    </td>
                    <td><?php echo number_format($item['prix'] * $item['quantite'], 2); ?> €</td>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="panier_id" value="<?php echo $item['panier_id']; ?>">
                            <button type="submit" name="supprimer" class="btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="panier-total">
        <h3>Total: <?php echo number_format($total, 2); ?> €</h3>
        <a href="index.php" class="btn">Continuer mes achats</a>
        <a href="index.php?page=commande" class="btn btn-primary">Valider ma commande</a>
    </div>
<?php endif; ?>

<?php require_once 'views/layouts/footer.php'; ?>
