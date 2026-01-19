<?php require_once 'views/layouts/header.php'; ?>

<div class="form-container">
    <h2>Connexion</h2>

    <?php if(isset($erreur) && $erreur): ?>
        <div class="erreur"><?php echo $erreur; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Mot de passe:</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" name="connexion" class="btn">Se connecter</button>
    </form>

    <p>Pas encore de compte ? <a href="index.php?page=inscription">S'inscrire</a></p>
</div>

<?php require_once 'views/layouts/footer.php'; ?>
