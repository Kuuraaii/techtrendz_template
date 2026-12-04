<?php

function getArticleById(PDO $pdo, int $id):array|bool
{
    $query = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
    $query->bindValue(":id", $id, PDO::PARAM_INT);
    $query->execute();
    return $query->fetch(PDO::FETCH_ASSOC);
}

function getArticles(PDO $pdo, ?int $limit = null, ?int $page = null):array|bool
{
    $sql = "SELECT * FROM articles ORDER BY id DESC";

    if ($limit !== null) {
        $sql .= " LIMIT :limit";
        if ($page !== null) {
            $sql .= " OFFSET :offset";
        }
    }

    $query = $pdo->prepare($sql);

    if ($limit !== null) {
        $query->bindValue(":limit", $limit, PDO::PARAM_INT);
        if ($page !== null) {
            $offset = (max(1, $page) - 1) * $limit;
            $query->bindValue(":offset", $offset, PDO::PARAM_INT);
        }
    }

    $query->execute();
    return $query->fetchAll(PDO::FETCH_ASSOC);
}

function getTotalArticles(PDO $pdo):int|bool
{
    $query = $pdo->prepare("SELECT COUNT(*) AS total FROM articles");
    $query->execute();
    $result = $query->fetch(PDO::FETCH_ASSOC);
    return (int) $result['total'];
}

function saveArticle(PDO $pdo, string $title, string $content, ?string $image, int $category_id, ?int $id = null):bool
{
    if ($id === null) {
        $query = $pdo->prepare(
            "INSERT INTO articles (title, content, image, category_id)
             VALUES (:title, :content, :image, :category_id)"
        );
    } else {
        $query = $pdo->prepare(
            "UPDATE articles
             SET title = :title, content = :content, image = :image, category_id = :category_id
             WHERE id = :id"
        );
        $query->bindValue(':id', $id, PDO::PARAM_INT);
    }

    // Valeurs communes à l'insertion et à la modification
    $query->bindValue(':title', $title, PDO::PARAM_STR);
    $query->bindValue(':content', $content, PDO::PARAM_STR);
    $query->bindValue(':image', $image, PDO::PARAM_STR);
    $query->bindValue(':category_id', $category_id, PDO::PARAM_INT);

    return $query->execute();
}

function deleteArticle(PDO $pdo, int $id):bool
{
    $query = $pdo->prepare("DELETE FROM articles WHERE id = :id");
    $query->bindValue(':id', $id, PDO::PARAM_INT);
    $query->execute();

    return $query->rowCount() > 0;
}