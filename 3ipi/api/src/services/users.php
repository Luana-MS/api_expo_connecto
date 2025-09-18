<?php
function getUser($id) {
    require __DIR__ . '/../classes/database.php';
    $conn = getDbConnection();
    if (!$conn) {
        error_log("Database connection failed in getUser for id: $id");
        return false;
    }
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    if ($stmt === false) {
        error_log("Prepare failed in getUser for id: $id, Error: " . $conn->error);
        return false;
    }
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    return $user ?: false;
}

function updatePhot($photo, $id) {
    require __DIR__ . '/../classes/database.php';
    $conn = getDbConnection();
    if (!$conn) {
        error_log("Database connection failed in updatePhot for id: $id");
        return false;
    }
    error_log("Attempting updatePhot for id: $id with photo: $photo");
    $stmt = $conn->prepare("UPDATE users SET photo = ? WHERE id = ?");
    if ($stmt === false) {
        error_log("Prepare failed in updatePhot for id: $id, Error: " . $conn->error);
        return false;
    }
    $stmt->bind_param("si", $photo, $id);
    $success = $stmt->execute();
    if ($success) {
        error_log("updatePhot succeeded for id: $id");
    } else {
        error_log("updatePhot failed for id: $id, Error: " . $conn->error);
    }
    $stmt->close();
    return $success;
}

function updateBio($bio, $id) {
    require __DIR__ . '/../classes/database.php';
    $conn = getDbConnection();
    if (!$conn) {
        error_log("Database connection failed in updateBio for id: $id");
        return false;
    }
    error_log("Attempting updateBio for id: $id with bio: $bio");
    $stmt = $conn->prepare("UPDATE users SET bio = ? WHERE id = ?");
    if ($stmt === false) {
        error_log("Prepare failed in updateBio for id: $id, Error: " . $conn->error);
        return false;
    }
    $stmt->bind_param("si", $bio, $id);
    $success = $stmt->execute();
    if ($success) {
        error_log("updateBio succeeded for id: $id");
    } else {
        error_log("updateBio failed for id: $id, Error: " . $conn->error);
    }
    $stmt->close();
    return $success;
}

function updateName($name, $id) {
    require __DIR__ . '/../classes/database.php';
    $conn = getDbConnection();
    if (!$conn) {
        error_log("Database connection failed in updateName for id: $id");
        return false;
    }
    error_log("Attempting updateName for id: $id with name: $name");
    $stmt = $conn->prepare("UPDATE users SET name = ? WHERE id = ?");
    if ($stmt === false) {
        error_log("Prepare failed in updateName for id: $id, Error: " . $conn->error);
        return false;
    }
    $stmt->bind_param("si", $name, $id);
    $success = $stmt->execute();
    if ($success) {
        error_log("updateName succeeded for id: $id");
    } else {
        error_log("updateName failed for id: $id, Error: " . $conn->error);
    }
    $stmt->close();
    return $success;
}
?>