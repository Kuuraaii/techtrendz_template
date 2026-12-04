<?php
require_once 'lib/config.php';
require_once 'lib/tools.php';
require_once 'lib/pdo.php';
require_once 'lib/user.php';

require_once 'templates/header.php';

$errors = [];
$messages = [];

// Valeurs réaffichées dans le formulaire en cas d'erreur
$first_name = '';
$last_name = '';
$email = '';

if (isset($_POST['addUser'])) {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($first_name === '' || $last_name === '' || $email === '' || $password === '') {
        $errors[] = "Tous les champs sont obligatoires";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'email n'est pas valide";
    } elseif (emailExists($pdo, $email)) {
        $errors[] = "Cet email est déjà utilisé";
    } else {
        if (addUser($pdo, $first_name, $last_name, $email, $password)) {
            $messages[] = "Merci pour votre inscription";
            // On vide le formulaire après un succès
            $first_name = '';
            $last_name = '';
            $email = '';
        } else {
            $errors[] = "Une erreur s'est produite lors de votre inscription";
        }
    }
}

?>
<h1>Inscription</h1>

<?php foreach ($messages as $message) { ?>
    <div class="alert alert-success" role="alert">
        <?= htmlspecialchars($message) ?>
    </div>
<?php } ?>

<?php foreach ($errors as $error) { ?>
    <div class="alert alert-danger" role="alert">
        <?= htmlspecialchars($error) ?>
    </div>
<?php } ?>

<form method="POST">
    <div class="mb-3">
        <label for="first_name" class="form-label">Prénom</label>
        <input type="text" class="form-control" id="first_name" name="first_name" value="<?= htmlspecialchars($first_name) ?>">
    </div>
    <div class="mb-3">
        <label for="last_name" class="form-label">Nom</label>
        <input type="text" class="form-control" id="last_name" name="last_name" value="<?= htmlspecialchars($last_name) ?>">
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($email) ?>">
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Mot de passe</label>
        <input type="password" class="form-control" id="password" name="password">
    </div>

    <input type="submit" name="addUser" class="btn btn-primary" value="Enregistrer">
</form>

<?php
require_once 'templates/footer.php';
?>