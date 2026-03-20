<?php
require_once(__DIR__ . '/../config.php');
require_once(__DIR__ . '/../Models/Category.php');
class CategoryController
{

    public function addCategory(Category $category)
    {
        $sql = "INSERT INTO category (title, descreption) VALUES (:title, :descreption)";
        $db = Config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'title' => $category->getTitle(),
                'descreption' => $category->getDescription()
            ]);
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

    public function listCategories()
    {
        $sql = "SELECT * FROM category";
        $db = Config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute();
            $categoriesData = $query->fetchAll();

            $categories = [];
            foreach ($categoriesData as $row) {
                $category = new Category($row['title'], $row['descreption']);
                $category->setId($row['id']);
                $categories[] = $category;
            }
            return $categories;
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
            return [];
        }
    }

    public function getCategoryById($id)
    {
        $sql = "SELECT * FROM category WHERE id = :id";
        $db = Config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['id' => $id]);
            $row = $query->fetch();
            
            if ($row) {
                $category = new Category($row['title'], $row['descreption']);
                $category->setId($row['id']);
                return $category;
            }
            return null;
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
            return null;
        }
    }

    public function updateCategory(Category $category)
    {
        $sql = "UPDATE category SET title = :title, descreption = :descreption WHERE id = :id";
        $db = Config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'title' => $category->getTitle(),
                'descreption' => $category->getDescription(),
                'id' => $category->getId()
            ]);
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

    public function deleteCategory($id)
    {
        $sql = "DELETE FROM category WHERE id = :id";
        $db = Config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['id' => $id]);
            return true;
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
            return false;
        }
    }
}