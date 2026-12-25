<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../includes/functions.php";
$categories = $pdo->query("SELECT categories.*, COUNT(posts.id) AS recipe_count FROM categories LEFT JOIN posts ON posts.category_id=categories.id GROUP BY categories.id ORDER BY categories.name")->fetchAll();
$pageTitle = "All Categories | TasteNest";
$assetPrefix = "../";
$homePrefix = "../";
require "../includes/header.php";
?>
<section class="admin-shell">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div><a class="text-link" href="index.php">← Dashboard</a>
                <h1 class="section-title mt-2 mb-0">Manage Categories</h1>
            </div><a class="btn btn-taste" href="add-category.php">+ Create Category</a>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-6"><a class="admin-action-card" href="add-category.php"><strong>＋ Create Category</strong><span>Add a new category</span></a></div>
            <div class="col-md-6"><a class="admin-action-card" href="posts.php"><strong>☷ View Recipes</strong><span>Choose a category to filter recipes</span></a></div>
        </div>
        <div class="admin-panel">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Recipes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?><tr>
                                <td><?= e($cat["emoji"]) ?> <?= e($cat["name"]) ?></td>
                                <td><?= e($cat["description"]) ?></td>
                                <td><?= (int)$cat["recipe_count"] ?></td>
                                <td>
                                    <div class="action-buttons"><a class="btn btn-sm btn-outline-primary" href="view-category.php?id=<?= (int)$cat["id"] ?>">View</a><a class="btn btn-sm btn-outline-secondary" href="edit-category.php?id=<?= (int)$cat["id"] ?>">Edit</a>
                                        <form method="post" action="delete-category.php" onsubmit="return confirm('Delete this category? Categories containing recipes cannot be deleted.');"><input type="hidden" name="id" value="<?= (int)$cat["id"] ?>"><button class="btn btn-sm btn-outline-danger" type="submit" <?= (int)$cat["recipe_count"] > 0 ? "disabled" : "" ?>>Delete</button></form>
                                    </div>
                                </td>
                            </tr><?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<?php require "../includes/footer.php"; ?>