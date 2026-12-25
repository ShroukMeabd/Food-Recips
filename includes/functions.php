<?php
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
function getCategories($pdo) {
    return $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
}
function getPublishedRecipes($pdo) {
    $sql = "SELECT posts.*, categories.name AS category_name
            FROM posts INNER JOIN categories ON posts.category_id = categories.id
            WHERE posts.status = 'published' ORDER BY posts.created_at DESC";
    return $pdo->query($sql)->fetchAll();
}
function getRecipeById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT posts.*, categories.name AS category_name
        FROM posts INNER JOIN categories ON posts.category_id = categories.id
        WHERE posts.id = :id AND posts.status = 'published'");
    $stmt->execute(["id" => $id]);
    return $stmt->fetch();
}
function recipeImage($url) {
    if (!empty($url) && filter_var($url, FILTER_VALIDATE_URL)) return $url;
    return "https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=1000&q=80";
}
