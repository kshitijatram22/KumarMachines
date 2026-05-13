<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = (int) $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $price = (float) $_POST['price'];
    $latefee = (float) $_POST['latefee'];

    // ✅ FIX 1: Check if file exists properly
    if (isset($_FILES['img']) && $_FILES['img']['error'] == 0) {

        $imageName = time() . "_" . basename($_FILES['img']['name']);
        $target = "admin/uploads/" . $imageName;

        $allowedTypes = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'avif'];
        $ext = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));

        // ✅ FIX 2: Better validation message
        if (!in_array($ext, $allowedTypes)) {
            die("Invalid file type. Allowed: JPG, JPEG, PNG, WEBP, GIF.");
        }

        // ✅ FIX 3: Ensure uploads folder exists
        if (!is_dir("uploads")) {
            mkdir("uploads", 0777, true);
        }

        if (move_uploaded_file($_FILES['img']['tmp_name'], $target)) {

            // ✅ FIX 4: Correct SQL + binding
            $stmt = $conn->prepare("UPDATE posts SET name=?, description=?, category=?, price=?, latefee=?, img=? WHERE id=?");

            if (!$stmt) {
                die("Prepare failed: " . $conn->error);
            }

            $stmt->bind_param("sssdssi", $name, $description, $category, $price, $latefee, $imageName, $id);
        } else {
            die("Failed to upload image.");
        }
    } else {

        // ✅ FIX 5: No image update
        $stmt = $conn->prepare("UPDATE posts SET name=?, description=?, category=?, price=?, latefee=? WHERE id=?");

        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("sssddi", $name, $description, $category, $price, $latefee, $id);
    }

    // ✅ FIX 6: Execute check
    if ($stmt->execute()) {
        header("Location: index.php?status=updated");
        exit();
    } else {
        echo "Error updating record: " . $stmt->error;
    }
}
