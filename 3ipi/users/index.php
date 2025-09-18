<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, PATCH, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

require __DIR__ . "/src/services/users.php";

$method = $_SERVER['REQUEST_METHOD'];

// GET: retorna dados do usuário
if ($method == 'GET') {
   $id = $_GET['id'];
   $user = getUser($id);
   header("Content-Type: application/json");
   echo json_encode($user);
}

// PATCH: atualiza campos do usuário
if ($method == 'PATCH') {
   $data = json_decode(file_get_contents("php://input"), true);

   $id = $_GET['id'] ?? null;
   $field = $data['field'] ?? '';
   $value = $data['value'] ?? '';

   if (!$id) {
      echo json_encode(['success' => false, 'error' => 'ID não informado']);
      exit;
   }

   $allowedFields = ['name', 'bio', 'phot'];
   if (in_array($field, $allowedFields)) {
      $result = false;
      if ($field == 'name')
         $result = updateName($value, $id);
      if ($field == 'bio')
         $result = updateBio($value, $id);
      if ($field == 'phot')
         $result = updatePhot($value, $id);

      echo json_encode(['success' => $result]);
   } else {
      echo json_encode(['success' => false, 'error' => 'Campo não permitido']);
   }
}

