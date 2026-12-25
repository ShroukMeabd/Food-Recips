<?php $pageTitle = $pageTitle ?? "TasteNest | Food & Recipes"; ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= $assetPrefix ?? '' ?>assets/css/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg sticky-top site-nav">
        <div class="container">
            <a class="navbar-brand brand-mark d-flex align-items-center gap-2" href="<?= $homePrefix ?? '' ?>index.php"><img src="<?= $assetPrefix ?? '' ?>assets/images/logo.svg" alt="" class="brand-logo"> <span>TasteNest</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <li class="nav-item"><a class="nav-link" href="<?= $homePrefix ?? '' ?>index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $homePrefix ?? '' ?>index.php#recipes">Recipes</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $homePrefix ?? '' ?>index.php#categories">Categories</a></li>
                    <li class="nav-item"><a class="nav-link nav-admin" href="<?= $homePrefix ?? '' ?>admin/index.php">Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <main>