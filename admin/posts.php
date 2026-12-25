<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../includes/functions.php";
$selectedCategory = filter_input(INPUT_GET, "category_id", FILTER_VALIDATE_INT) ?: 0;
$categories = getCategories($pdo);
$sql = "SELECT posts.*, categories.name AS category_name FROM posts INNER JOIN categories ON posts.category_id=categories.id";
$params = [];
if ($selectedCategory) {
    $sql .= " WHERE posts.category_id=:category_id";
    $params["category_id"] = $selectedCategory;
}
$sql .= " ORDER BY posts.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll();
$pageTitle = "Manage Recipes | TasteNest";
$assetPrefix = "../";
$homePrefix = "../";
require "../includes/header.php";
?>
<section class="admin-shell">
    <div class="container">
        <?php if (isset($_GET["deleted"])): ?><div class="alert alert-success">Recipe deleted successfully.</div><?php endif; ?>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div><a class="text-link" href="index.php">← Dashboard</a>
                <h1 class="section-title mt-2 mb-0">Manage recipes</h1>
            </div><a class="btn btn-taste" href="add-post.php">+ Create Recipe</a>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-4"><a class="admin-action-card" href="add-post.php"><strong>＋ Create</strong><span>Add a new recipe to the website</span></a></div>
            <div class="col-md-4"><a class="admin-action-card" href="posts.php"><strong>☷ View All</strong><span>Display and manage every recipe</span></a></div>
            <div class="col-md-4"><a class="admin-action-card" href="categories.php"><strong>▦ Categories</strong><span>View, create, edit and delete categories</span></a></div>
        </div>
        <div class="admin-panel">
            <form method="get" class="row g-2 align-items-end mb-3">
                <div class="col-md-5"><label class="form-label" for="category_id">Select Category</label><select class="form-select" id="category_id" name="category_id">
                        <option value="0">All categories</option><?php foreach ($categories as $cat): ?><option value="<?= (int)$cat["id"] ?>" <?= $selectedCategory === (int)$cat["id"] ? "selected" : "" ?>><?= e($cat["name"]) ?></option><?php endforeach; ?>
                    </select></div>
                <div class="col-auto"><button class="btn btn-outline-dark" type="submit">Filter</button><a class="btn btn-outline-secondary" href="posts.php">Reset</a></div>
            </form>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Recipe</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($posts as $post): ?><tr>
                                <td class="fw-semibold"><?= e($post["title"]) ?></td>
                                <td><?= e($post["category_name"]) ?></td>
                                <td><span class="status-pill <?= $post["status"] === "published" ? "status-published" : "status-draft" ?>"><?= e(ucfirst($post["status"])) ?></span></td>
                                <td><?= e(date("M j, Y", strtotime($post["created_at"]))) ?></td>
                                <td>
                                    <div class="action-buttons"><a class="btn btn-sm btn-outline-primary" href="view-post.php?id=<?= (int)$post["id"] ?>">View</a><a class="btn btn-sm btn-outline-secondary" href="edit-post.php?id=<?= (int)$post["id"] ?>">Edit</a><a class="btn btn-sm btn-outline-danger" href="delete-post.php?id=<?= (int)$post["id"] ?>">Delete</a></div>
                                </td>
                            </tr><?php endforeach; ?>
                    </tbody>
                </table>
            </div><?php if (!$posts): ?><p class="text-secondary mb-0">No recipes found in this category.</p><?php endif; ?>
        </div>
    </div>
</section>
<?php require "../includes/footer.php"; ?>