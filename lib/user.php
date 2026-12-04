<?php

function addUser(PDO $pdo, string $first_name, string $last_name, string $email, string $password, $role = "user")
{
    $query = $pdo->prepare(
        "INSERT INTO users (first_name, last_name, email, password, role)
         VALUES (:first_name, :last_name, :email, :password, :role)"
    );

    // On ne stocke jamais le mot de passe en clair
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $query->bindValue(":first_name", $first_name, PDO::PARAM_STR);
    $query->bindValue(":last_name", $last_name, PDO::PARAM_STR);
    $query->bindValue(":email", $email, PDO::PARAM_STR);
    $query->bindValue(":password", $hashedPassword, PDO::PARAM_STR);
    $query->bindValue(":role", $role, PDO::PARAM_STR);

    return $query->execute();
}

function emailExists(PDO $pdo, string $email): bool
{
    $query = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = :email");
    $query->bindValue(":email", $email, PDO::PARAM_STR);
    $query->execute();
    return $query->fetchColumn() > 0;
}

function verifyUserLoginPassword(PDO $pdo, string $email, string $password)
{
    $query = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $query->bindValue(":email", $email, PDO::PARAM_STR);
    $query->execute();
    $user = $query->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }

    return false;
}