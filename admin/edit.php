<?php
include 'auth.php';
include 'db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid ID");
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("No record found");
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Post | Store Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .form-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 550px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: none;
        }

        .form-control,
        .form-select,
        .input-group-text {
            background-color: #f8f9fa;
            border: 1px solid #eaedf2;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
        }

        .input-group>.input-group-text {
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
        }

        .input-group>.form-control {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        .form-control:focus,
        .form-select:focus {
            box-shadow: none;
            border-color: #0984E3;
            background-color: #fff;
        }

        .input-group:focus-within .input-group-text {
            border-color: #0984E3;
            background-color: #fff;
        }

        .img-preview-box {
            border: 1px dashed #ced4da;
            border-radius: 12px;
            padding: 8px;
            background: #f8f9fa;
            display: inline-block;
        }
    </style>
</head>

<body class="p-4 p-md-0">

    <div class="form-card mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Update Item</h4>
                <p class="text-muted small mb-0">Editing Item #<?php echo htmlspecialchars($row['id']); ?></p>
            </div>
            <a href="index.php" class="btn btn-light border rounded-circle p-2 d-flex align-items-center justify-content-center text-muted" style="width: 40px; height: 40px; transition: all 0.2s;">
                <i class="bi bi-x-lg"></i>
            </a>
        </div>

        <form action="update.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">

            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">Item Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($row['name']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">Category</label>
                <select name="category" class="form-select" required>
                    <option value="" disabled>Select a category</option>
                    <?php
                    $cat_query = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");
                    while ($cat = $cat_query->fetch_assoc()) {
                        $selected = ($cat['category_name'] == $row['category']) ? 'selected' : '';
                        echo "<option value='{$cat['category_name']}' $selected>{$cat['category_name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label class="form-label small fw-bold text-muted">Price / Day</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted fw-bold">₹</span>
                        <input type="number" min="0" step="0.01" name="price" class="form-control border-start-0 ps-0" value="<?php echo htmlspecialchars($row['price']); ?>" required>
                    </div>
                </div>
                <div class="col-sm-6">
                    <label class="form-label small fw-bold text-muted">Late Fee</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted fw-bold">₹</span>
                        <input type="number" min="0" step="0.01" name="latefee" class="form-control border-start-0 ps-0" value="<?php echo htmlspecialchars($row['latefee']); ?>" required>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-muted">Description</label>
                <textarea name="description" class="form-control" rows="3" required><?php echo htmlspecialchars($row['description']); ?></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-muted d-block">Item Image</label>
                <div class="d-flex align-items-center gap-3">
                    <div class="img-preview-box">
                        <img src="uploads/<?php echo htmlspecialchars($row['img']); ?>" width="60" height="60" style="object-fit: cover;" class="rounded shadow-sm">
                    </div>
                    <div class="flex-grow-1">
                        <input type="file" name="img" class="form-control" accept="image/*">
                        <small class="text-muted mt-2 d-block" style="font-size: 0.8rem;">
                            <i class="bi bi-info-circle me-1"></i>Leave blank to keep the current image
                        </small>
                    </div>
                </div>
            </div>

            <hr class="border-secondary opacity-10 mb-4">

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4 py-2 fw-medium flex-grow-1" style="background-color: #0984E3; border: none; border-radius: 10px;">Update Product</button>
                <a href="index.php" class="btn btn-light border px-4 py-2 fw-medium text-dark" style="border-radius: 10px;">Cancel</a>
            </div>

        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>