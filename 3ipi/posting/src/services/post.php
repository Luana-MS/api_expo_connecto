<?php

require_once __DIR__ . "/../config/database.php";

// Diretório para salvar imagens
$upload_dir = __DIR__ . '/../uploads/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}
$base_url = 'http://localhost:83/3ipi/posting/'; // Ajuste para sua URL real

function getPosts($user_id) {
    if (!is_numeric($user_id)) {
        header("Content-Type: application/json");
        echo json_encode(["error" => "Usuário inválido"]);
        http_response_code(400);
        exit;
    }

    $conn = getDbConnection();
    $stmt = $conn->prepare("SELECT id, user_id, content, CONCAT(?, photo) as photo, likes, comments, created_at FROM posts WHERE user_id = ?");
    global $base_url;
    $stmt->bind_param("si", $base_url, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $posts = $result->fetch_all(MYSQLI_ASSOC);

    header("Content-Type: application/json");
    echo json_encode($posts);

    $stmt->close();
    $conn->close();
}

function createPost($user_id, $content, $photo_base64 = null) {
    if (!is_numeric($user_id) || !$content) {
        header("Content-Type: application/json");
        echo json_encode(["error" => "Dados obrigatórios não fornecidos"]);
        http_response_code(400);
        exit;
    }

    $photo_path = null;
    if ($photo_base64) {
        // Remove prefixo "data:image/jpeg;base64," se presente
        $photo_base64 = preg_replace('#^data:image/\w+;base64,#i', '', $photo_base64);
        $image_data = base64_decode($photo_base64);
        if ($image_data === false) {
            header("Content-Type: application/json");
            echo json_encode(["error" => "Imagem inválida"]);
            http_response_code(400);
            exit;
        }

        global $upload_dir;
        $file_name = uniqid('img_') . '.jpg';
        $photo_path = 'uploads/' . $file_name;
        if (!file_put_contents($upload_dir . $file_name, $image_data)) {
            header("Content-Type: application/json");
            echo json_encode(["error" => "Falha ao salvar imagem"]);
            http_response_code(500);
            exit;
        }
    }

    $conn = getDbConnection();
    $stmt = $conn->prepare("INSERT INTO posts (user_id, content, photo, likes, comments, created_at) VALUES (?, ?, ?, 0, 0, NOW())");
    $stmt->bind_param("iss", $user_id, $content, $photo_path);

    if ($stmt->execute()) {
        $post_id = $stmt->insert_id;
        header("Content-Type: application/json");
        global $base_url;
        echo json_encode([
            "message" => "Post criado com sucesso!",
            "post_id" => $post_id,
            "photo" => $photo_path ? $base_url . $photo_path : null
        ]);
        http_response_code(201);
    } else {
        header("Content-Type: application/json");
        echo json_encode(["error" => "Erro ao criar post"]);
        http_response_code(500);
    }

    $stmt->close();
    $conn->close();
}

function seePost($id) {
    if (!is_numeric($id)) {
        header("Content-Type: application/json");
        echo json_encode(["error" => "ID inválido"]);
        http_response_code(400);
        exit;
    }

    $conn = getDbConnection();
    $stmt = $conn->prepare("SELECT id, user_id, content, CONCAT(?, photo) as photo, likes, comments, created_at FROM posts WHERE id = ?");
    global $base_url;
    $stmt->bind_param("si", $base_url, $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $post = $result->fetch_assoc();

    if (!$post) {
        header("Content-Type: application/json");
        echo json_encode(["error" => "Postagem não encontrada"]);
        http_response_code(404);
        exit;
    }

    header("Content-Type: application/json");
    echo json_encode($post);

    $stmt->close();
    $conn->close();
}

function editPost($id, $content, $user_id) {
    if (!is_numeric($id) || !$content || !is_numeric($user_id)) {
        header("Content-Type: application/json");
        echo json_encode(["error" => "Dados obrigatórios não fornecidos"]);
        http_response_code(400);
        exit;
    }

    $conn = getDbConnection();
    $stmt = $conn->prepare("UPDATE posts SET content = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("sii", $content, $id, $user_id);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        header("Content-Type: application/json");
        echo json_encode(["message" => "Post atualizado com sucesso!"]);
        http_response_code(200);
    } else {
        header("Content-Type: application/json");
        echo json_encode(["error" => "Erro ao atualizar post ou post não encontrado"]);
        http_response_code(404);
    }

    $stmt->close();
    $conn->close();
}

function deletePost($user_id, $id) {
    if (!is_numeric($id) || !is_numeric($user_id)) {
        header("Content-Type: application/json");
        echo json_encode(["error" => "Dados inválidos"]);
        http_response_code(400);
        exit;
    }

    $conn = getDbConnection();
    $stmt = $conn->prepare("DELETE FROM posts WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id, $user_id);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        header("Content-Type: application/json");
        echo json_encode(["message" => "Post deletado com sucesso!"]);
        http_response_code(200);
    } else {
        header("Content-Type: application/json");
        echo json_encode(["error" => "Post não encontrado ou você não tem permissão"]);
        http_response_code(403);
    }

    $stmt->close();
    $conn->close();
}

function likePost($post_id, $user_id) {
    if (!is_numeric($post_id) || !is_numeric($user_id)) {
        header("Content-Type: application/json");
        echo json_encode(["error" => "Dados inválidos"]);
        http_response_code(400);
        exit;
    }

    $conn = getDbConnection();

    // Verifica se já curtiu
    $stmt = $conn->prepare("SELECT * FROM likes WHERE parent_type = 'post' AND parent_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $post_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        header("Content-Type: application/json");
        echo json_encode(["error" => "Você já curtiu este post"]);
        http_response_code(409);
        exit;
    }

    // Insere like
    $stmt = $conn->prepare("INSERT INTO likes (parent_type, parent_id, user_id) VALUES ('post', ?, ?)");
    $stmt->bind_param("ii", $post_id, $user_id);
    $stmt->execute();

    // Incrementa contagem no post
    $stmt = $conn->prepare("UPDATE posts SET likes = likes + 1 WHERE id = ?");
    $stmt->bind_param("i", $post_id);
    $stmt->execute();

    header("Content-Type: application/json");
    echo json_encode(["message" => "Post curtido com sucesso!"]);
    http_response_code(200);

    $stmt->close();
    $conn->close();
}

function unlikePost($post_id, $user_id) {
    if (!is_numeric($post_id) || !is_numeric($user_id)) {
        header("Content-Type: application/json");
        echo json_encode(["error" => "Dados inválidos"]);
        http_response_code(400);
        exit;
    }

    $conn = getDbConnection();

    // Remove like
    $stmt = $conn->prepare("DELETE FROM likes WHERE parent_type = 'post' AND parent_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $post_id, $user_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        // Decrementa contagem
        $stmt = $conn->prepare("UPDATE posts SET likes = likes - 1 WHERE id = ?");
        $stmt->bind_param("i", $post_id);
        $stmt->execute();
        header("Content-Type: application/json");
        echo json_encode(["message" => "Like removido com sucesso!"]);
        http_response_code(200);
    } else {
        header("Content-Type: application/json");
        echo json_encode(["error" => "Você não curtiu este post"]);
        http_response_code(404);
    }

    $stmt->close();
    $conn->close();
}

?>