<?php

// Configura headers CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

// Obtém o serviço da query string
$service = $_GET['service'] ?? '';

if ($service == "posts") {
    $method = $_SERVER['REQUEST_METHOD'];

    // Inclui o arquivo de funções
    include "src/services/post.php";

    if ($method == 'GET') {
        if (isset($_GET['key'])) {
            // Se for ?key=ID (número), assume que é para ver um post específico
            if (isset($_GET['action']) && $_GET['action'] == 'see') {
                seePost($_GET['key']);
            } else {
                // Caso contrário, lista todos os posts do usuário
                getPosts($_GET['key']);
            }
        } else {
            header("Content-Type: application/json");
            echo json_encode(["error" => "Não conseguimos encontrar a postagem que você queria"]);
            http_response_code(404);
        }
    }

    if ($method == 'POST') {
        // Para criar post (com ou sem foto)
        if (isset($_POST['key']) && isset($_POST['content'])) {
            $photo = isset($_POST['photo']) ? $_POST['photo'] : null;
            createPost($_POST['key'], $_POST['content'], $photo);
        } 
        // Para curtir/descurtir
        elseif (isset($_POST['action']) && $_POST['action'] == 'like' && isset($_POST['post_id']) && isset($_POST['user_id'])) {
            likePost($_POST['post_id'], $_POST['user_id']);
        } 
        elseif (isset($_POST['action']) && $_POST['action'] == 'unlike' && isset($_POST['post_id']) && isset($_POST['user_id'])) {
            unlikePost($_POST['post_id'], $_POST['user_id']);
        } 
        else {
            header("Content-Type: application/json");
            echo json_encode(["error" => "Desculpe, você não vai conseguir postar ou realizar a ação, tente mais tarde"]);
            http_response_code(400); // Bad Request
        }
    }

    if ($method == 'PUT') {
        // Parseia o corpo da requisição (JSON ou FormData)
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        if (isset($input['key']) && isset($input['content']) && isset($input['user_id'])) {
            editPost($input['key'], $input['content'], $input['user_id']);
        } else {
            header("Content-Type: application/json");
            echo json_encode(["error" => "Desculpe, mas não conseguirá editar suas postagens agora, por favor tente mais tarde"]);
            http_response_code(400);
        }
    }

    if ($method == 'DELETE') {
        if (isset($_GET['key']) && isset($_GET['user_id'])) {
            deletePost($_GET['user_id'], $_GET['key']);
        } else {
            header("Content-Type: application/json");
            echo json_encode(["error" => "Desculpe, por enquanto não poderá deletar seus posts, por favor tente mais tarde"]);
            http_response_code(400);
        }
    }
} else {
    header("Content-Type: application/json");
    echo json_encode(["error" => "Serviço inválido"]);
    http_response_code(400);
}