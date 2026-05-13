<?php
include 'auth.php';
include "db.php";

// 1. Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php?error=invalid_id");
    exit();
}

$id = (int) $_GET['id'];

// 2. Fetch the image name first so we can delete the file from the server
$stmt = $conn->prepare("SELECT img FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: index.php?error=not_found");
    exit();
}

$row = $result->fetch_assoc();
$image = $row['img'];

// 3. Delete the record from the database
$stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // 4. Delete the physical image file from the /uploads folder
    $filePath = "uploads/" . $image;
    if (!empty($image) && file_exists($filePath)) {
        unlink($filePath);
    }

    // Redirect back to main page with a success message
    header("Location: index.php?status=deleted");
    exit();
} else {
    echo "Error deleting record: " . $conn->error;
}
