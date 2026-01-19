<?php require_once 'views/layouts/header.php'; ?>

<div class="form-container">
    <h2>Inscription</h2>

    <?php if(isset($erreur) && $erreur): ?>
        <div class="erreur"><?php echo $erreur; ?></div>
    <?php endif; ?>

    <?php if(isset($succes) && $succes): ?>
        <div class="succes"><?php echo $succes; ?></div>
        <p><a href="index.php?page=connexion">Se connecter</a></p>
    <?php else: ?>
        <form method="POST">
            <div class="form-group">
                <label>Nom complet:</label>
                <input type="text" name="nom" required>
            </div>

            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Mot de passe:</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label>Confirmer mot de passe:</label>
                <input type="password" name="password2" required>
            </div>

            <button type="submit" name="inscription" class="btn">S'inscrire</button>
        </form>

        <p>Deja un compte ? <a href="index.php?page=connexion">Se connecter</a></p>
    <?php endif; ?>
</div>

<?php require_once 'views/layouts/footer.php'; ?>
