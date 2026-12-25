<?php
require_once "config.php";
require_once "includes/functions.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$recipe = $id ? getRecipeById($pdo, $id) : false;
if (!$recipe) {
    http_response_code(404);
    $pageTitle = "Recipe not found | TasteNest";
    require "includes/header.php";
    echo '<section class="container section-pad"><div class="empty-state"><h1>Recipe not found</h1><p>This recipe may have been removed or is not published.</p><a class="btn btn-taste" href="index.php">Back home</a></div></section>';
    require "includes/footer.php";
    exit;
}
$pageTitle = $recipe["title"] . " | TasteNest";
require "includes/header.php";
?>
<section class="detail-hero">
    <div class="container"><a class="text-link" href="index.php#recipes">← Back to recipes</a>
        <div class="row align-items-end mt-3">
            <div class="col-lg-8"><span class="category-pill"><?= e($recipe["category_name"]) ?></span>
                <h1 class="display-4 mt-3"><?= e($recipe["title"]) ?></h1>
                <p class="text-secondary mb-0"><?= e($recipe["excerpt"]) ?></p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3"><span class="small text-secondary">Added <?= e(date("M j, Y", strtotime($recipe["created_at"]))) ?></span></div>
        </div>
    </div>
</section>
<section class="container section-pad">
    <div class="row g-5">
        <div class="col-lg-7"><img class="detail-img" src="<?= e(recipeImage($recipe["image_url"])) ?>" alt="<?= e($recipe["title"]) ?>"></div>
        <div class="col-lg-5">
            <h2 class="h3 mb-3">Ingredients & instructions</h2>
            <div class="detail-content"><?= e($recipe["content"]) ?></div>
        </div>
    </div>
</section>
<?php require "includes/footer.php"; ?>