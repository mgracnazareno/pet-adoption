<?php

if (isset($_GET['delete'])) {
    $idToDelete = (int)$_GET['delete'];

    $deleteStmt = $conn->prepare("DELETE FROM pets WHERE id = ?");
    $deleteStmt->bind_param("i", $idToDelete);

    if ($deleteStmt->execute()) {
        header("Location: index.php?deleted=" . $idToDelete);
        exit;
    } else {
        die("Delete failed: " . $deleteStmt->error);
    }
}