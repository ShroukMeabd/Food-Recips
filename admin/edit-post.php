<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../includes/functions.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: posts.php");
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = :id");
$stmt->execute(["id" => $id]);
$post = $stmt->fetch();
if (!$post) {
    header("Location: posts.php");
    exit;
}
$categories = getCategories($pdo);
$error = "";
$success = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $excerpt = trim($_POST["excerpt"] ?? "");
    $content = trim($_POST["content"] ?? "");
    $categoryId = filter_var($_POST["category_id"] ?? "", FILTER_VALIDATE_INT);
    $status = $_POST["status"] ?? "draft";
    $imageUrl = trim($_POST["image_url"] ?? "");
    if ($title === "" || $excerpt === "" || $content === "" || !$categoryId) $error = "Please complete all required fields.";
    elseif (!in_array($status, ["published", "draft"], true)) $error = "Choose a valid status.";
    elseif ($imageUrl !== "" && !filter_var($imageUrl, FILTER_VALIDATE_URL)) $error = "Enter a valid image URL or leave it empty.";
    else {
        $check = $pdo->prepare("SELECT id FROM categories WHERE id = :id");
        $check->execute(["id" => $categoryId]);
        if (!$check->fetch()) $error = "Choose an existing category.";
        else {
            $update = $pdo->prepare("UPDATE posts SET title=:title, excerpt=:excerpt, content=:content, category_id=:category_id, status=:status, image_url=:image_url WHERE id=:id");
            $update->execute(["title" => $title, "excerpt" => $excerpt, "content" => $content, "category_id" => $categoryId, "status" => $status, "image_url" => $imageUrl, "id" => $id]);
            $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = :id");
            $stmt->execute(["id" => $id]);
            $post = $stmt->fetch();
            $success = "Recipe updated successfully.";
        }
    }
}
$pageTitle = "Edit Recipe | TasteNest";
$assetPrefix = "../";
$homePrefix = "../";
require "../includes/header.php";
?>
<section class="admin-shell">
    <div class="container"><a class="text-link" href="posts.php">← All recipes</a>
        <h1 class="section-title mt-2 mb-4">Edit recipe</h1>
        <div class="admin-panel">
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
            <form method="post">
                <div class="row g-3">
                    <div class="col-md-8"><label class="form-label">Recipe title *</label><input class="form-control" name="title" maxlength="150" value="<?= e($post["title"]) ?>" required></div>
                    <div class="col-md-4"><label class="form-label">Category *</label><select class="form-select" name="category_id" required><?php foreach ($categories as $cat): ?><option value="<?= (int)$cat["id"] ?>" <?= (int)$post["category_id"] === (int)$cat["id"] ? "selected" : "" ?>><?= e($cat["name"]) ?></option><?php endforeach; ?></select></div>
                    <div class="col-12"><label class="form-label">Short description *</label><input class="form-control" name="excerpt" maxlength="255" value="<?= e($post["excerpt"]) ?>" required></div>
                    <div class="col-12"><label class="form-label">Image URL (optional)</label><input class="form-control" type="url" name="image_url" value="<?= e($post["image_url"]) ?>"></div>
                    <div class="col-12"><label class="form-label">Ingredients and cooking instructions *</label><textarea class="form-control" name="content" rows="10" required><?= e($post["content"]) ?></textarea></div>
                    <div class="col-md-4"><label class="form-label">Publication status</label><select class="form-select" name="status">
                            <option value="published" <?= $post["status"] === "published" ? "selected" : "" ?>>Published</option>
                            <option value="draft" <?= $post["status"] === "draft" ? "selected" : "" ?>>Draft</option>
                        </select></div>
                    <div class="col-12"><button class="btn btn-taste">Save changes</button> <a class="btn btn-outline-secondary rounded-pill" href="posts.php">Cancel</a></div>
                </div>
            </form>
        </div>
    </div>
</section>
<?php require "../includes/footer.php"; ?>