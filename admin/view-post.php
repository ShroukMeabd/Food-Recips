<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../includes/functions.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: posts.php");
    exit;
}
$stmt = $pdo->prepare("SELECT posts.*,categories.name AS category_name FROM posts INNER JOIN categories ON posts.category_id=categories.id WHERE posts.id=:id");
$stmt->execute(["id" => $id]);
$post = $stmt->fetch();
if (!$post) {
    header("Location: posts.php");
    exit;
}
$pageTitle = "View Recipe | TasteNest";
$assetPrefix = "../";
$homePrefix = "../";
require "../includes/header.php";
?>
<section class="admin-shell">
    <div class="container"><a class="text-link" href="posts.php">← All recipes</a>
        <div class="admin-panel mt-3">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div><span class="category-pill"><?= e($post["category_name"]) ?></span>
                    <h1 class="section-title mt-3"><?= e($post["title"]) ?></h1>
                    <p class="text-secondary"><?= e($post["excerpt"]) ?></p>
                </div><span class="status-pill <?= $post["status"] === "published" ? "status-published" : "status-draft" ?>"><?= e(ucfirst($post["status"])) ?></span>
            </div>
            <?php if ($post["image_url"]): ?><img src="<?= e($post["image_url"]) ?>" alt="<?= e($post["title"]) ?>" class="detail-img mb-4"><?php endif; ?><h2 class="h4">Ingredients and instructions</h2>
            <div class="detail-content"><?= e($post["content"]) ?></div>
            <div class="mt-4"><a class="btn btn-taste" href="edit-post.php?id=<?= (int)$post["id"] ?>">Edit recipe</a> <a class="btn btn-outline-secondary" href="posts.php">Back to recipes</a></div>
        </div>
    </div>
</section>
<?php require "../includes/footer.php"; ?>