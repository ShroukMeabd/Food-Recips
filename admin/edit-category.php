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
$error = "";
$success = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $emoji = trim($_POST["emoji"] ?? "🍽️");
    if ($name === "" || strlen($name) > 80) {
        $error = "Enter a category name (maximum 80 characters).";
    } else {
        try {
            $up = $pdo->prepare("UPDATE categories SET name=:name,description=:description,emoji=:emoji WHERE id=:id");
            $up->execute(["name" => $name, "description" => $description, "emoji" => $emoji, "id" => $id]);
            $category["name"] = $name;
            $category["description"] = $description;
            $category["emoji"] = $emoji;
            $success = "Category updated successfully.";
        } catch (PDOException $e) {
            $error = "This category name is already used.";
        }
    }
}
$pageTitle = "Edit Category | TasteNest";
$assetPrefix = "../";
$homePrefix = "../";
require "../includes/header.php";
?>
<section class="admin-shell">
    <div class="container"><a class="text-link" href="categories.php">← All categories</a>
        <h1 class="section-title mt-2 mb-4">Edit Category</h1>
        <div class="admin-panel"><?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?><form method="post">
                <div class="mb-3"><label class="form-label">Category name</label><input class="form-control" name="name" maxlength="80" value="<?= e($category["name"]) ?>" required></div>
                <div class="mb-3"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3"><?= e($category["description"]) ?></textarea></div>
                <div class="mb-3"><label class="form-label">Emoji</label><input class="form-control" name="emoji" maxlength="10" value="<?= e($category["emoji"]) ?>"></div><button class="btn btn-taste">Save changes</button> <a class="btn btn-outline-secondary" href="categories.php">Cancel</a>
            </form>
        </div>
    </div>
</section>
<?php require "../includes/footer.php"; ?>