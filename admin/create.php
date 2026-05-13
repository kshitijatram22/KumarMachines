<?php
include 'auth.php';
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // ✅ Capture form data safely
    $name = $_POST['name'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $price = (float) $_POST['price'];
    $latefee = (float) $_POST['latefee'];

    // ✅ FIX 1: Proper file check
    if (isset($_FILES['img']) && $_FILES['img']['error'] == 0) {

        $imageName = time() . "_" . basename($_FILES["img"]["name"]);
        $target = "uploads/" . $imageName;

        // ✅ FIX 2: Validate file type
        $allowedTypes = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'avif'];
        $ext = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedTypes)) {
            die("Invalid file type. Allowed: JPG, JPEG, PNG, WEBP, GIF.");
        }

        // ✅ FIX 3: Ensure uploads folder exists
        if (!is_dir("uploads")) {
            mkdir("uploads", 0777, true);
        }

        if (move_uploaded_file($_FILES['img']['tmp_name'], $target)) {

            // ✅ FIX 4: Correct data types (IMPORTANT)
            $sql = "INSERT INTO posts(name, description, category, price, latefee, img) VALUES(?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);

            if (!$stmt) {
                die("Prepare failed: " . mysqli_error($conn));
            }

            // ✅ FIX 5: Correct bind types
            mysqli_stmt_bind_param(
                $stmt,
                "sssdds", // s=string, d=double
                $name,
                $description,
                $category,
                $price,
                $latefee,
                $imageName
            );

            // ✅ FIX 6: Execute check
            if (mysqli_stmt_execute($stmt)) {
                header("Location: index.php?status=success");
                exit();
            } else {
                echo "ERROR: " . mysqli_stmt_error($stmt);
            }

            mysqli_stmt_close($stmt);
        } else {
            echo "Failed to upload image.";
        }
    } else {
        echo "Please select an image.";
    }
}
