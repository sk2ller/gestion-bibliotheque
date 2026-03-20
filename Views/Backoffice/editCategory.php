<?php
include '../../Controllers/CategoryController.php';
require_once __DIR__ . '/../../Models/Category.php';

$categoryController = new CategoryController();
$error = "";
$category = null;

// Get category ID from URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $category = $categoryController->getCategoryById($id);
    
    if (!$category) {
        $error = "Catégorie non trouvée.";
    }
} else {
    $error = "ID de catégorie manquant.";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $category) {
    if (isset($_POST["title"]) && !empty($_POST["title"])) {
        $category->setTitle($_POST["title"]);
        $category->setDescription($_POST["description"] ?? "");
        
        $categoryController->updateCategory($category);
        header("Location: categoryList.php?success=1");
        exit;
    } else {
        $error = "Le titre est obligatoire.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier catégorie</title>
    <link rel="stylesheet" type="text/css" href="/Views/assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="/Views/assets/css/style.css">
</head>
<body>
    <main>
        <section class="pt-4">
            <div class="container vstack gap-4">
                <div class="row">
                    <div class="col-12">
                        <h1 class="fs-4 mb-0"><i class="bi bi-pencil fa-fw me-1"></i>Modifier catégorie</h1>
                    </div>
                </div>

                <div class="content mt-4">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <?php if ($category): ?>
                        <form action="" method="POST">
                            <div class="mb-3">
                                <label for="title" class="form-label">Titre <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?= htmlspecialchars($category->getTitle()) ?>" 
                                       placeholder="Titre de la catégorie">
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4" 
                                          placeholder="Description optionnelle"><?= htmlspecialchars($category->getDescription() ?? "") ?></textarea>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Mettre à jour
                                </button>
                                <a href="categoryList.php" class="btn btn-secondary">
                                    <i class="bi bi-list"></i> Annuler
                                </a>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

    <script src="/Views/assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/Views/assets/js/functions.js"></script>
</body>
</html>