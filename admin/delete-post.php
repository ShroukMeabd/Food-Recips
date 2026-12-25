<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../includes/functions.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
}

$post = false;
if ($id) {
    $stmt = $pdo->prepare("SELECT id, title FROM posts WHERE id = :id");
    $stmt->execute(["id" => $id]);
    $post = $stmt->fetch();
}

if ($post && $_SERVER["REQUEST_METHOD"] === "POST") {
    $delete = $pdo->prepare("DELETE FROM posts WHERE id = :id");
    $delete->execute(["id" => $post["id"]]);
    header("Location: posts.php?deleted=1");
    exit;
}

$pageTitle = "Delete Recipe | TasteNest";
$assetPrefix = "../";
$homePrefix = "../";
require "../includes/header.php";
?>
<section class="admin-shell">
    <div class="container">
        <a class="text-link" href="posts.php">← All recipes</a>
        <div class="row justify-content-center mt-3">
            <div class="col-md-8 col-lg-6">
                <div class="admin-panel text-center">
                    <?php if (!$post): ?>
                        <h1 class="h4">Recipe not found</h1>
                        <p class="text-secondary">This recipe may already have been deleted.</p>
                        <a class="btn btn-taste" href="posts.php">Back to recipes</a>
                    <?php else: ?>
                        <h1 class="h4 text-danger">Delete this recipe?</h1>
                        <p class="text-secondary mb-1">You are about to delete:</p>
                        <p class="fw-semibold fs-5"><?= e($post["title"]) ?></p>
                        <p class="text-secondary">This action cannot be undone.</p>
                        <form method="post" action="delete-post.php" class="d-flex justify-content-center gap-2 flex-wrap">
                            <input type="hidden" name="id" value="<?= (int)$post["id"] ?>">
                            <button type="submit" class="btn btn-danger rounded-pill">Yes, delete it</button>
                            <a href="posts.php" class="btn btn-outline-secondary rounded-pill">Cancel</a>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require "../includes/footer.php"; ?>
