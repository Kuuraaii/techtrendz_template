<?php
require_once __DIR__ . "/lib/config.php";
require_once __DIR__ . "/lib/pdo.php";
require_once __DIR__ . "/lib/article.php";
require_once __DIR__ . "/templates/header.php";

$article = false;

if (isset($_GET['id'])) {
    $article = getArticleById($pdo, (int) $_GET['id']);
}

?>

<?php if ($article) { ?>
    <?php
    $imagePath = $article['image']
        ? _ARTICLES_IMAGES_FOLDER_ . $article['image']
        : _ASSETS_IMAGES_FOLDER_ . 'default-article.jpg';
    ?>
    <div class="row flex-lg-row-reverse align-items-center g-5 py-5">
        <div class="col-10 col-sm-8 col-lg-6">
            <img src="<?= htmlspecialchars($imagePath) ?>" class="d-block mx-lg-auto img-fluid" alt="<?= htmlspecialchars($article['title']) ?>" width="700" height="500" loading="lazy">
        </div>
        <div class="col-lg-6">
            <h1 class="display-5 fw-bold text-body-emphasis lh-1 mb-3"><?= htmlspecialchars($article['title']) ?></h1>
            <p class="lead"><?= nl2br(htmlspecialchars($article['content'])) ?></p>
        </div>
    </div>
<?php } else { ?>
    <div class="alert alert-warning my-5">Cet article n'existe pas.</div>
<?php } ?>

<?php require_once __DIR__ . "/templates/footer.php"; ?>