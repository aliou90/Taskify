
  <div class="container">
    <div class="row">
      <div class="col-sm-12 col-md-6 col-md-offset-3 mx-auto">
        <h2 class="text-center mt-5">Inscription</h2>
        <?php
        if (!empty($errors)) {
            $errorList = array_values($errors);
            echo '<div class="alert alert-danger">';
            echo '<ul>';
            foreach ($errorList as $error) {
                echo '<li>' . $error . '</li>';
            }
            echo '</ul>';
            echo '</div>';
        }
        ?>


        <form method="POST" action="signup.php">
          <div class="form-group">
            <label for="name">Nom:</label>
            <input type="text" class="form-control" name="name" id="name" value="<?= isset($name) ? $name : ''; ?>" required>
          </div>
          <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" class="form-control" name="email" id="email" value="<?= isset($email) ? $email : ''; ?>" required>
          </div>
          <div class="form-group">
            <label for="password">Mot de passe:</label>
            <input type="password" class="form-control" name="password" id="password" required>
          </div>
          <div class="form-group">
            <label for="confirm_password">Confirmer le mot de passe:</label>
            <input type="password" class="form-control" name="confirm_password" id="confirm_password" required>
        </div>
            <button type="submit" class="btn btn-primary mt-3">S'inscrire</button>
    </form>
<div class="text-center mt-3">
<a href="login.php">Déjà un compte ? Se connecter</a>
</div>
</div>
</div>

  </div>