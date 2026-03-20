<?php
include '../../Controllers/CategoryController.php';
require_once __DIR__ . '/../../Models/Category.php';
$categoryController = new CategoryController();
$categories = $categoryController->listCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des catégories</title>
</head>
<body>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?= htmlspecialchars($category->getTitle()) ?></td>
                    <td><?= htmlspecialchars($category->getDescription()) ?></td>
                    <td>
                        <button type="button"
                                onclick="window.location.href='editCategory.php?id=<?= $category->getId() ?>'">
                            modifier
                        </button>
                        <button type="button"
                                onclick="if(confirm('Supprimer ?')) window.location.href='deleteCategory.php?id=<?= $category->getId() ?>'">
                            delete
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>