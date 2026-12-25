<?php
require_once "config.php"; require_once "includes/functions.php";
$recipes=getPublishedRecipes($pdo); $categories=getCategories($pdo);
$pageTitle="TasteNest | Discover Recipes"; require "includes/header.php";
?>
<section class="hero"><div class="container hero-inner"><div class="row align-items-center g-5"><div class="col-lg-7">
<div class="eyebrow mb-3">A little inspiration for every meal</div><h1>Good food brings <span>everyone</span> together.</h1>
<p class="hero-copy mt-4 mb-4">Find simple, delicious recipes for everyday cooking. Pick an idea, follow the steps, and make something lovely.</p>
<a class="btn btn-taste" href="#recipes">Explore recipes <span aria-hidden="true">→</span></a></div>
<div class="col-lg-5"><div class="hero-art"><div class="hero-plate">🥗</div><div class="floating-note note-one">Fresh ideas ✨</div><div class="floating-note note-two">Made with love ♡</div></div></div></div></div></section>
<section class="section-pad" id="categories"><div class="container"><div class="section-kicker">Browse by mood</div><h2 class="section-title mb-4">Find your kind of delicious</h2><div class="row g-3">
<?php foreach($categories as $category): ?><div class="col-6 col-lg-3"><a class="category-link" href="category.php?id=<?= (int)$category["id"] ?>"><div class="category-box"><div class="category-emoji"><?= e($category["emoji"] ?: "🍽️") ?></div><h3 class="h5 mt-3 mb-1"><?= e($category["name"]) ?></h3><p class="small text-secondary mb-2"><?= e($category["description"]) ?></p><span class="text-link">Explore category →</span></div></a></div><?php endforeach; ?>
</div></div></section>
<section class="section-pad pt-0" id="recipes"><div class="container"><div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4"><div><div class="section-kicker">From our kitchen</div><h2 class="section-title mb-0">Latest recipes</h2></div><span class="text-secondary small"><?= count($recipes) ?> recipes to explore</span></div>
<?php if($recipes): ?><div class="row g-4"><?php foreach($recipes as $recipe): ?><div class="col-md-6 col-lg-4"><article class="recipe-card">
<img class="recipe-img" src="<?= e(recipeImage($recipe["image_url"])) ?>" alt="<?= e($recipe["title"]) ?>"><div class="recipe-body"><span class="category-pill"><?= e($recipe["category_name"]) ?></span>
<h3><?= e($recipe["title"]) ?></h3><p><?= e(substr($recipe["excerpt"],0,115)) ?><?= strlen($recipe["excerpt"])>115?"…":"" ?></p>
<a class="text-link" href="recipe.php?id=<?= (int)$recipe["id"] ?>">View recipe →</a></div></article></div><?php endforeach; ?></div>
<?php else: ?><div class="empty-state">No published recipes yet. Please check back soon.</div><?php endif; ?></div></section>
<section class="container pb-5"><div class="p-4 p-lg-5 rounded-4" style="background:#f4e5d5"><div class="row align-items-center"><div class="col-lg-8"><div class="section-kicker">Your kitchen, your story</div><h2 class="section-title mb-2">Make today taste a little better.</h2><p class="mb-0 text-secondary">Explore the collection and discover your next favourite dish.</p></div><div class="col-lg-4 text-lg-end mt-3 mt-lg-0"><a class="btn btn-taste" href="#recipes">See all recipes</a></div></div></div></section>
<?php require "includes/footer.php"; ?>
