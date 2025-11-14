<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card mt-5">
        <div class="card-body">
          <h5 class="card-title text-center">Connexion</h5>
          <form action="login.php" method="post">
            <!-- champs de saisie pour l'email et le mot de passe -->
            <?php if (isset($error)):?>
              <div class="alert alert-warning text-center"><span class="fas fa-warning"></span><?= $error; ?></div>
            <?php endif?>
            <div class="form-floating mb-3">
              <input type="email" name="email" class="form-control" id="email" placeholder="Email" required>
              <label for="email">Email</label>
            </div>
            <div class="form-floating mb-3">
              <input type="password" name="password" class="form-control" id="password" placeholder="Mot de passe" required>
              <label for="password">Mot de passe</label>
            </div>
            <!-- bouton de soumission -->
            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-primary">Se connecter</button>
            </div>
            <!-- lien pour créer un nouveau compte & mot de passe oublié -->
            <div class="d-flex justify-content-between align-items-center">
              <a href="signup.php"><i class="fas fa-user-plus"></i> Créer un compte</a>
              <a href="#" data-bs-toggle="modal" data-bs-target="#resetPasswordModal"><i class="fas fa-lock"></i> Mot de passe oublié ?</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>



<!-- Modal de réinitialisation de mot de passe -->
<div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-labelledby="resetPasswordModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="resetPasswordModalLabel">Réinitialiser votre mot de passe</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
        <i class="fas fa-times"></i>
      </button>
    </div>
      <div class="modal-body">
        <form action="reset_password.php" method="POST">
          <div class="mb-3">
            <label for="resetPasswordEmail" class="form-label">Adresse email</label>
            <input type="email" class="form-control" id="resetPasswordEmail" name="email" required>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
            <button type="submit" class="btn btn-primary">Réinitialiser le mot de passe</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
