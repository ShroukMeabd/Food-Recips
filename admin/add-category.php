<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../includes/functions.php";
$error = "";
$success = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $emoji = trim($_POST["emoji"] ?? "🍽️");
    if ($name === "" || strlen($name) > 80) {
        $error = "Please enter a category name (maximum 80 characters).";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO categories(name,description,emoji) VALUES(:name,:description,:emoji)");
            $stmt->execute(["name" => $name, "description" => $description, "emoji" => $emoji]);
            $success = "Category added successfully.";
        } catch (PDOException $e) {
            $error = "This category may already exist.";
        }
    }
}
$categories = getCategories($pdo);
$pageTitle = "Add Category | TasteNest";
$assetPrefix = "../";
$homePrefix = "../";
require "../includes/header.php";
?>
<section class="admin-shell">
    <div class="container">
        <div class="mb-4"><a class="text-link" href="index.php">← Dashboard</a>
            <h1 class="section-title mt-2">Categories</h1>
        </div>
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="admin-panel">
                    <h2 class="h4">Add new category</h2><?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
                    <form method="post">
                        <div class="mb-3"><label class="form-label">Category name</label><input class="form-control" name="name" maxlength="80" required></div>
                        <div class="mb-3"><label class="form-label">Short description</label><textarea class="form-control" name="description" rows="3"></textarea></div>
                        <div class="mb-3"><label class="form-label">Emoji (optional)</label><input class="form-control" name="emoji" maxlength="10" value="🍽️"></div><button class="btn btn-taste">Save category</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="admin-panel">
                    <h2 class="h4">All categories</h2>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody><?php foreach ($categories as $cat): ?><tr>
                                        <td><?= e($cat["emoji"]) ?> <?= e($cat["name"]) ?></td>
                                        <td><?= e($cat["description"]) ?></td>
                                    </tr><?php endforeach; ?></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require "../includes/footer.php"; ?>