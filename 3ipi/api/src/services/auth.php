<?php

function createUser($email, $password) {
    require __DIR__ . '/../classes/database.php';
    $conn = getDbConnection();

    // Generate a random salt
    $salt = mt_rand(10000000, 99999999);
    $encrypted_password = hash('sha256', "$password:$salt");

    // Insert into login table using prepared statement
    $stmt = $conn->prepare("INSERT INTO login (email, password, salt) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $email, $encrypted_password, $salt);
    $stmt->execute();
    $last_id = $conn->insert_id;

    // Insert into users table
    $stmt = $conn->prepare("INSERT INTO users (login_id) VALUES (?)");
    $stmt->bind_param("i", $last_id);
    $stmt->execute();
    $new_user_id = $conn->insert_id;

    $stmt->close();
    return $new_user_id;
}

function authUser($email, $password) {
    require_once __DIR__ . '/../classes/database.php';
    $conn = getDbConnection();

    $stmt = $conn->prepare("SELECT * FROM login WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if ($user) {
        $cript_pass = hash('sha256', $password . ':' . $user['salt']);

        if ($cript_pass === $user['password']) {
            $momento = date("d/m/Y h:i:s");
            $hash = hash("sha256", $momento . ":" . $user['salt']);

            $login_id = $user['id'];
            $stmt = $conn->prepare("SELECT id FROM users WHERE login_id = ?");
            $stmt->bind_param("i", $login_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $user_id = $result->fetch_assoc()['id'];
            $stmt->close();

            $stmt = $conn->prepare("INSERT INTO apikey (hash, user_id, expires) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 7 DAY))");
            $stmt->bind_param("si", $hash, $user_id);
            $stmt->execute();
            $stmt->close();

            $resposta = ["user" => $user_id, "key" => $hash];
            http_response_code(201);
            echo json_encode($resposta);
        } else {
            http_response_code(401);
            echo json_encode(["error" => "Invalid password"]);
        }
    } else {
        http_response_code(404);
        echo json_encode(["error" => "User not found"]);
    }
}

function getUserByKey($hash) {
    require_once __DIR__ . '/../classes/database.php';
    $conn = getDbConnection();

    // Fetch API key
    $stmt = $conn->prepare("SELECT * FROM apikey WHERE hash = ? AND expires > NOW()");
    $stmt->bind_param("s", $hash);
    $stmt->execute();
    $result = $stmt->get_result();
    $apikey = $result->fetch_assoc();
    $stmt->close();

    if ($apikey) {
        $user_id = $apikey['user_id'];
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        http_response_code(200);
        echo json_encode($user);
    } else {
        http_response_code(401);
        echo json_encode(["error" => "Invalid or expired API key"]);
    }
}

?>