<?php
include 'auth.php';
include 'db.php';

// --- ADD CATEGORY ---
if (isset($_POST['add_cat'])) {
    $name = trim($_POST['new_cat']);

    if (!empty($name)) {
        // Use a prepared statement for security
        $stmt = $conn->prepare("INSERT INTO categories (category_name) VALUES (?)");
        $stmt->bind_param("s", $name);

        if ($stmt->execute()) {
            // Redirect back with a success flag
            header("Location: index.php?cat_status=added");
            exit();
        } else {
            // Likely a duplicate entry error
            header("Location: index.php?cat_status=error");
            exit();
        }
    }
}

// --- DELETE CATEGORY ---
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: index.php?cat_status=deleted");
        exit();
    }
}

// If someone tries to access this file directly without POST/GET, send them home
header("Location: index.php");
exit();
