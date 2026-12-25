<?php
require_once "config.php"; require_once "includes/functions.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$category = false; $recipes = [];
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = :id");
    $stmt->execute(["id" => $id]);
    $category = $stmt->fetch();
}
if ($category) {
    $stmt = $pdo->prepare("SELECT posts.*, categories.name AS category_name
        FROM posts INNER JOIN categories ON posts.category_id = categories.id
        WHERE posts.category_id = :id AND posts.status = 'published'
        ORDER BY posts.created_at DESC");
    $stmt->execute(["id" => $id]);
    $recipes = $stmt->fetchAll();
}
if (!$category) { http_response_code(404); }
$pageTitle = $category ? $category["name"] . " Recipes | TasteNest" : "Category not found | TasteNest";
require "includes/header.php";
?>
<section class="detail-hero"><div class="container">
<a class="text-link" href="index.php#categories">← All categories</a>
<?php if ($category): ?>
<div class="eyebrow mt-4">Explore the collection</div>
<h1 class="display-3 mt-2"><?= e($category["emoji"] ?: "🍽️") ?> <?= e($category["name"]) ?></h1>
<p class="text-secondary mb-0"><?= e($category["description"]) ?></p>
<?php else: ?><h1 class="display-4 mt-3">Category not found</h1><p class="text-secondary">This category may have been removed.</p><?php endif; ?>
</div></section>
<section class="container section-pad">
<?php if ($category && $recipes): ?>
<div class="d-flex justify-content-between align-items-end mb-4"><div><div class="section-kicker">Made for your table</div><h2 class="section-title mb-0"><?= count($recipes) ?> recipes</h2></div></div>
<div class="row g-4"><?php foreach ($recipes as $recipe): ?>
<div class="col-md-6 col-lg-4"><article class="recipe-card">
<a href="recipe.php?id=<?= (int)$recipe["id"] ?>"><img class="recipe-img" src="<?= e(recipeImage($recipe["image_url"])) ?>" alt="<?= e($recipe["title"]) ?>"></a>
<div class="recipe-body"><span class="category-pill"><?= e($category["name"]) ?></span><h3><?= e($recipe["title"]) ?></h3>
<p><?= e(substr($recipe["excerpt"],0,115)) ?><?= strlen($recipe["excerpt"])>115?"…":"" ?></p>
<a class="text-link" href="recipe.php?id=<?= (int)$recipe["id"] ?>">View recipe →</a></div></article></div>
<?php endforeach; ?></div>
<?php elseif ($category): ?><div class="empty-state"><h2>No recipes in this category yet</h2><p>New recipes will appear here when they are published.</p><a class="btn btn-taste" href="index.php">Back to home</a></div>
<?php else: ?><div class="empty-state"><a class="btn btn-taste" href="index.php">Back to home</a></div><?php endif; ?>
</section>
<?php require "includes/footer.php"; ?>
