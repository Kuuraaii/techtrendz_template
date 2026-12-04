<?php
require_once 'lib/config.php';
require_once 'lib/session.php';
require_once 'lib/pdo.php';
require_once 'lib/user.php';

$errors = [];
$messages = [];

// Si le formulaire a été soumis
if (isset($_POST['loginUser'])) {
    $user = verifyUserLoginPassword($pdo, $_POST['email'], $_POST['password']);

    if ($user) {
        // On régénère l'id de session (protection contre la fixation de session)
        session_regenerate_id(true);

        // On ne garde pas le mot de passe (même hashé) en session
        unset($user['password']);
        $_SESSION['user'] = $user;

        if ($user['role'] === 'admin') {
            header('Location: admin/index.php');
        } else {
            header('Location: index.php');
        }
        exit();
    } else {
        $errors[] = "Email ou mot de passe incorrect";
    }
}

// Le header (HTML) est inclus APRÈS le traitement, pour que la redirection fonctionne
require_once 'templates/header.php';
?>

<h1>Login</h1>

<?php foreach ($errors as $error) { ?>
    <div class="alert alert-danger" role="alert">
        <?= htmlspecialchars($error) ?>
    </div>
<?php } ?>

<form method="POST">
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email">
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Mot de passe</label>
        <input type="password" class="form-control" id="password" name="password">
    </div>

    <input type="submit" name="loginUser" class="btn btn-primary" value="Enregistrer">
</form>

<?php
require_once 'templates/footer.php';
?>