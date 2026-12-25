<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../includes/functions.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: categories.php");
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id=:id");
$stmt->execute(["id" => $id]);
$category = $stmt->fetch();
if (!$category) {
    header("Location: categories.php");
    exit;
}
$q = $pdo->prepare("SELECT id,title,status FROM posts WHERE category_id=:id ORDER BY created_at DESC");
$q->execute(["id" => $id]);
$recipes = $q->fetchAll();
$pageTitle = "View Category | TasteNest";
$assetPrefix = "../";
$homePrefix = "../";
require "../includes/header.php";
?>
<section class="admin-shell">
    <div class="container"><a class="text-link" href="categories.php">← All categories</a>
        <div class="admin-panel mt-3">
            <h1 class="section-title"><?= e($category["emoji"]) ?> <?= e($category["name"]) ?></h1>
            <p class="text-secondary"><?= e($category["description"]) ?></p>
            <h2 class="h5 mt-4">Recipes in this category</h2><?php if ($recipes): ?><ul><?php foreach ($recipes as $recipe): ?><li><a href="view-post.php?id=<?= (int)$recipe["id"] ?>"><?= e($recipe["title"]) ?></a> — <?= e($recipe["status"]) ?></li><?php endforeach; ?></ul><?php else: ?><p>No recipes in this category yet.</p><?php endif; ?><a class="btn btn-taste" href="edit-category.php?id=<?= (int)$id ?>">Edit category</a>
        </div>
    </div>
</section>
<?php require "../includes/footer.php"; ?>