<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../includes/functions.php";
$totalPosts = (int)$pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$publishedPosts = (int)$pdo->query("SELECT COUNT(*) FROM posts WHERE status='published'")->fetchColumn();
$totalCategories = (int)$pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$recent = $pdo->query("SELECT posts.id,posts.title,posts.status,categories.name AS category_name FROM posts INNER JOIN categories ON posts.category_id=categories.id ORDER BY posts.created_at DESC LIMIT 5")->fetchAll();
$pageTitle = "Admin Dashboard | TasteNest";
$assetPrefix = "../";
$homePrefix = "../";
require "../includes/header.php";
?>
<section class="admin-shell">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="section-kicker">Welcome back</div>
                <h1 class="section-title mb-0">Admin dashboard</h1>
            </div>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="admin-panel">
                    <div class="text-secondary small">All recipes</div>
                    <div class="display-5 fw-bold"><?= $totalPosts ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="admin-panel">
                    <div class="text-secondary small">Published recipes</div>
                    <div class="display-5 fw-bold"><?= $publishedPosts ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="admin-panel">
                    <div class="text-secondary small">Categories</div>
                    <div class="display-5 fw-bold"><?= $totalCategories ?></div>
                </div>
            </div>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-3"><a class="admin-action-card" href="add-post.php"><strong>＋ Create Recipe</strong><span>Add a recipe</span></a></div>
            <div class="col-md-3"><a class="admin-action-card" href="posts.php"><strong>☷ View Recipes</strong><span>View, edit and delete</span></a></div>
            <div class="col-md-3"><a class="admin-action-card" href="add-category.php"><strong>＋ Create Category</strong><span>Add a category</span></a></div>
            <div class="col-md-3"><a class="admin-action-card" href="categories.php"><strong>▦ View Categories</strong><span>Manage categories</span></a></div>
        </div>
        <div class="row g-4">
            <div class="col-lg-3">
                <div class="admin-panel admin-nav">
                    <h2 class="h5 mb-3">Manage content</h2><a href="add-post.php">＋ Add a recipe</a><a href="posts.php">☷ View all recipes</a><a href="add-category.php">＋ Add a category</a><a href="categories.php">▦ View categories</a><a href="../index.php" target="_blank">↗ View public website</a>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="admin-panel">
                    <h2 class="h4 mb-3">Recently added recipes</h2><?php if ($recent): ?><div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Status</th>
                                        <th>View</th>
                                    </tr>
                                </thead>
                                <tbody><?php foreach ($recent as $row): ?><tr>
                                            <td><?= e($row["title"]) ?></td>
                                            <td><?= e($row["category_name"]) ?></td>
                                            <td><span class="status-pill <?= $row["status"] === "published" ? "status-published" : "status-draft" ?>"><?= e(ucfirst($row["status"])) ?></span></td>
                                            <td><a class="btn btn-sm btn-outline-primary" href="view-post.php?id=<?= (int)$row["id"] ?>">View</a></td>
                                        </tr><?php endforeach; ?></tbody>
                            </table>
                        </div><?php else: ?><p class="text-secondary">No recipes found.</p><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require "../includes/footer.php"; ?>