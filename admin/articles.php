<?php
require_once __DIR__ . "/../lib/config.php";
require_once __DIR__ . "/../lib/session.php";
adminOnly();

require_once __DIR__ . "/../lib/pdo.php";
require_once __DIR__ . "/../lib/article.php";
require_once __DIR__ . "/templates/header.php";

if (isset($_GET['page'])) {
  $page = max(1, (int)$_GET['page']);
} else {
  $page = 1;
}
$articles = getArticles($pdo, _ADMIN_ITEM_PER_PAGE_, $page);

$totalArticles = getTotalArticles($pdo);

$totalPages = max(1, (int) ceil($totalArticles / _ADMIN_ITEM_PER_PAGE_));

?>

<h1 class="display-5 fw-bold text-body-emphasis">Articles</h1>
<div class="d-flex gap-2 justify-content-left py-5">
  <a class="btn btn-primary d-inline-flex align-items-left" href="article.php">
    Ajouter un article
  </a>
</div>
<table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Titre</th>
      <th scope="col">Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php if ($articles) { ?>
      <?php foreach ($articles as $article) { ?>
        <tr>
          <th scope="row"><?= (int) $article['id'] ?></th>
          <td><?= htmlspecialchars($article['title']) ?></td>
          <td><a href="article.php?id=<?= (int) $article['id'] ?>">Modifier</a>
            | <a href="article_delete.php?id=<?= (int) $article['id'] ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')">Supprimer</a></td>
        </tr>
      <?php } ?>
    <?php } else { ?>
      <tr>
        <td colspan="3">Aucun article.</td>
      </tr>
    <?php } ?>
  </tbody>
</table>

<nav aria-label="Page navigation example">
  <ul class="pagination">
    <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
      <li class="page-item">
        <a class="page-link <?= ($i === $page) ? 'active' : '' ?>" href="?page=<?= $i ?>"><?= $i ?></a>
      </li>
    <?php } ?>
  </ul>
</nav>

<?php require_once __DIR__ . "/templates/footer.php"; ?>