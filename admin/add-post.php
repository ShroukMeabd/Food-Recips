<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../includes/functions.php";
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
    if ($title === "" || $excerpt === "" || $content === "" || !$categoryId) {
        $error = "Please complete all required fields.";
    } elseif (!in_array($status, ["published", "draft"], true)) {
        $error = "Please choose a valid status.";
    } elseif ($imageUrl !== "" && !filter_var($imageUrl, FILTER_VALIDATE_URL)) {
        $error = "Please enter a valid image URL or leave it empty.";
    } else {
        $check = $pdo->prepare("SELECT id FROM categories WHERE id=:id");
        $check->execute(["id" => $categoryId]);
        if (!$check->fetch()) {
            $error = "Please choose an existing category.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO posts(title,excerpt,content,category_id,status,image_url) VALUES(:title,:excerpt,:content,:category_id,:status,:image_url)");
            $stmt->execute(["title" => $title, "excerpt" => $excerpt, "content" => $content, "category_id" => $categoryId, "status" => $status, "image_url" => $imageUrl]);
            $success = "Recipe saved successfully.";
        }
    }
}
$pageTitle = "Add Recipe | TasteNest";
$assetPrefix = "../";
$homePrefix = "../";
require "../includes/header.php";
?>
<section class="admin-shell">
    <div class="container"><a class="text-link" href="index.php">← Dashboard</a>
        <h1 class="section-title mt-2 mb-4">Add a new recipe</h1>
        <div class="admin-panel">
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
            <form method="post">
                <div class="row g-3">
                    <div class="col-md-8"><label class="form-label">Recipe title *</label><input class="form-control" name="title" maxlength="150" required></div>
                    <div class="col-md-4"><label class="form-label">Category *</label><select class="form-select" name="category_id" required>
                            <option value="">Choose category</option><?php foreach ($categories as $cat): ?><option value="<?= (int)$cat["id"] ?>"><?= e($cat["name"]) ?></option><?php endforeach; ?>
                        </select></div>
                    <div class="col-12"><label class="form-label">Short description *</label><input class="form-control" name="excerpt" maxlength="255" required></div>
                    <div class="col-12"><label class="form-label">Image URL (optional)</label><input class="form-control" type="url" name="image_url" placeholder="https://example.com/recipe-photo.jpg"></div>
                    <div class="col-12"><label class="form-label">Ingredients and cooking instructions *</label><textarea class="form-control" name="content" rows="10" required placeholder="Ingredients&#10;- ...&#10;&#10;Steps&#10;1. ..."></textarea></div>
                    <div class="col-md-4"><label class="form-label">Publication status</label><select class="form-select" name="status">
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                        </select></div>
                    <div class="col-12"><button class="btn btn-taste">Save recipe</button> <a class="btn btn-outline-secondary rounded-pill" href="posts.php">Cancel</a></div>
                </div>
            </form>
        </div>
    </div>
</section>
<?php require "../includes/footer.php"; ?>