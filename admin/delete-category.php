<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../includes/functions.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);
    if ($id) {
        $check = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE category_id=:id");
        $check->execute(["id" => $id]);
        if ((int)$check->fetchColumn() === 0) {
            $del = $pdo->prepare("DELETE FROM categories WHERE id=:id");
            $del->execute(["id" => $id]);
        }
    }
}
header("Location: categories.php");
exit;
