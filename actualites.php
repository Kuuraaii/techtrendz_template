<?php
require_once __DIR__ . "/lib/config.php";
require_once __DIR__ . "/lib/pdo.php";
require_once __DIR__ . "/lib/article.php";
require_once __DIR__ . "/templates/header.php";

$articles = getArticles($pdo);

?>

<h1>TechTrendz Actualités</h1>

<div class="row text-center">

    <?php if ($articles) { ?>
        <?php foreach ($articles as $article) { ?>
            <?php
            $imagePath = $article['image']
                ? _ARTICLES_IMAGES_FOLDER_ . $article['image']
                : _ASSETS_IMAGES_FOLDER_ . 'default-article.jpg';
            ?>
            <div class="col-md-4 my-2 d-flex">
                <div class="card">
                    <img src="<?= htmlspecialchars($imagePath) ?>" class="card-img-top" alt="<?= htmlspecialchars($article['title']) ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($article['title']) ?></h5>
                        <a href="actualite.php?id=<?= (int) $article['id'] ?>" class="btn btn-primary">Lire la suite</a>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <p>Aucun article pour le moment.</p>
    <?php } ?>

</div>

<?php require_once __DIR__ . "/templates/footer.php"; ?>