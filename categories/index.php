<?php
require_once '../config/database.php';

$categories = $conn->query("
    SELECT id, category_name
    FROM categories
    ORDER BY category_name ASC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Thrift6109</title>
    <link rel="icon" type="image/png" href="../assets/images/logo.png">

    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <?php include '../includes/sidebar.php'; ?>

    <div class="main-content">
        <div class="container-fluid">
            <?php if (isset($_GET['success'])): ?>

                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php
                    if ($_GET['success'] === 'added') {
                        echo "Category added successfully!";
                    } elseif ($_GET['success'] === 'updated') {
                        echo "Category updated successfully!";
                    } elseif ($_GET['success'] === 'deleted') {
                        echo "Category deleted successfully!";
                    }
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>

            <?php elseif (isset($_GET['error'])): ?>

                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php
                    if ($_GET['error'] === 'empty') {
                        echo "Please enter a category name.";
                    } elseif ($_GET['error'] === 'duplicate') {
                        echo "This category already exists!";
                    } elseif ($_GET['error'] === 'in_use') {
                        echo "Cannot delete this category because products are assigned to it.";
                    } elseif ($_GET['error'] === 'invalid') {
                        echo "Invalid category information.";
                    } else {
                        echo "Something went wrong. Please try again.";
                    }
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>

            <?php endif; ?>

            <div class="topbar">
                <div>
                    <h1>Categories</h1>
                </div>
                <div class="avatar">A</div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Category List</h5>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                            data-bs-target="#addCategoryModal">
                            + Add Category
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Category Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($categories && $categories->num_rows > 0): ?>
                                    <?php while ($category = $categories->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= (int) $category['id']; ?></td>

                                            <td><?= htmlspecialchars($category['category_name']); ?></td>

                                            <td>
                                                <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#editCategoryModal<?= (int) $category['id']; ?>">
                                                    Edit
                                                </button>

                                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#deleteCategoryModal<?= (int) $category['id']; ?>">
                                                    Delete
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">
                                            No categories found.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
        <!-- Add Category Modal -->
        <div class="modal fade" id="addCategoryModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">

                    <form action="add_category.php" method="POST">

                        <div class="modal-header">
                            <h5 class="modal-title">Add Category</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <label for="categoryName" class="form-label">
                                Category Name
                            </label>

                            <input type="text" name="category_name" id="categoryName" class="form-control"
                                placeholder="Enter category name" required>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                                Cancel
                            </button>

                            <button type="submit" class="btn btn-primary btn-sm">
                                Save Category
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

        <!-- Edit Category Modals -->
        <?php
        $editCategories = $conn->query("
    SELECT id, category_name
    FROM categories
    ORDER BY category_name ASC
");

        while ($editCategory = $editCategories->fetch_assoc()):
            ?>

            <div class="modal fade" id="editCategoryModal<?= (int) $editCategory['id']; ?>" tabindex="-1">

                <div class="modal-dialog">
                    <div class="modal-content">

                        <form action="edit_category.php" method="POST">

                            <div class="modal-header">
                                <h5 class="modal-title">Edit Category</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">

                                <input type="hidden" name="id" value="<?= (int) $editCategory['id']; ?>">

                                <label class="form-label">Category Name</label>

                                <input type="text" name="category_name" class="form-control"
                                    value="<?= htmlspecialchars($editCategory['category_name'], ENT_QUOTES, 'UTF-8'); ?>"
                                    required>

                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                                    Cancel
                                </button>

                                <button type="submit" class="btn btn-primary btn-sm">
                                    Save Changes
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
            <!-- Delete Category Modal -->
            <div class="modal fade" id="deleteCategoryModal<?= (int) $editCategory['id']; ?>" tabindex="-1">

                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                        <form action="delete_category.php" method="POST">

                            <div class="modal-header">
                                <h5 class="modal-title">Delete Category</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">

                                <input type="hidden" name="id" value="<?= (int) $editCategory['id']; ?>">

                                <p>
                                    Are you sure you want to delete
                                    <strong><?= htmlspecialchars($editCategory['category_name'], ENT_QUOTES, 'UTF-8'); ?></strong>?
                                </p>

                                <small class="text-muted">
                                    Categories assigned to products cannot be deleted.
                                </small>

                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                                    Cancel
                                </button>

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Delete Category
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
                <!-- Delete Category Modal -->
                <div class="modal fade" id="deleteCategoryModal<?= (int) $editCategory['id']; ?>" tabindex="-1">

                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">

                            <form action="delete_category.php" method="POST">

                                <div class="modal-header">
                                    <h5 class="modal-title">Delete Category</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">

                                    <input type="hidden" name="id" value="<?= (int) $editCategory['id']; ?>">

                                    <p>
                                        Are you sure you want to delete
                                        <strong><?= htmlspecialchars($editCategory['category_name'], ENT_QUOTES, 'UTF-8'); ?></strong>?
                                    </p>

                                    <small class="text-muted">
                                        Categories assigned to products cannot be deleted.
                                    </small>

                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                                        Cancel
                                    </button>

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Delete Category
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>

        <?php endwhile; ?>

    </div>

    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        setTimeout(function () {
            const alerts = document.querySelectorAll('.alert');

            alerts.forEach(function (alert) {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            });
        }, 1000);
    </script>

</body>

</html>