<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

require_once "config/database.php";
require_once "models/User.php";
require_once "controllers/UserController.php";

$database = new Database();
$db = $database->getConnection();
$controller = new UserController($db);

$method = $_SERVER["REQUEST_METHOD"];
$uri = explode("/", trim($_SERVER["PATH_INFO"] ?? "", "/"));

// $uri[0] = "users"
// $uri[1] = id (optionnel)

$resource = $uri[0] ?? "";
$id = $uri[1] ?? null;

if($resource === "users") {
    if($method === "GET" && $id === null) {
        $controller->getAll();
    } elseif($method === "GET" && $id !== null) {
        $controller->getOne($id);
    } elseif($method === "POST") {
        $controller->create();
    } elseif($method === "PUT" && $id !== null) {
        $controller->update($id);
    } elseif($method === "DELETE" && $id !== null) {
        $controller->delete($id);
    }
} else {
    http_response_code(404);
    echo json_encode([
        "status" => "error",
        "message" => "Route non trouvée"
    ]);
}