<?php

class UserController {
    private $db;
    private $user;

    public function __construct($db) {
        $this->db = $db;
        $this->user = new User($db);
    }

    public function getAll() {
        $stmt = $this->user->getAll();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        http_response_code(200);
        echo json_encode([
            "status" => "success",
            "data" => $users
        ]);
    }

    public function getOne($id) {
        $this->user->id = $id;
        $stmt = $this->user->getOne();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user) {
            http_response_code(200);
            echo json_encode([
                "status" => "success",
                "data" => $user
            ]);
        } else {
            http_response_code(404);
            echo json_encode([
                "status" => "error",
                "message" => "Utilisateur non trouvé"
            ]);
        }
    }

    public function create() {
        $data = json_decode(file_get_contents("php://input"), true);

        if(empty($data["nom"]) || empty($data["email"])) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Nom et email sont obligatoires"
            ]);
            return;
        }

        $this->user->nom = $data["nom"];
        $this->user->email = $data["email"];

        if($this->user->create()) {
            http_response_code(201);
            echo json_encode([
                "status" => "success",
                "message" => "Utilisateur créé"
            ]);
        }
    }

    public function update($id) {
        $data = json_decode(file_get_contents("php://input"), true);

        if(empty($data["nom"]) || empty($data["email"])) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Nom et email sont obligatoires"
            ]);
            return;
        }

        $this->user->id = $id;
        $this->user->nom = $data["nom"];
        $this->user->email = $data["email"];

        if($this->user->update()) {
            http_response_code(200);
            echo json_encode([
                "status" => "success",
                "message" => "Utilisateur modifié"
            ]);
        }
    }

    public function delete($id) {
        $this->user->id = $id;

        if($this->user->delete()) {
            http_response_code(200);
            echo json_encode([
                "status" => "success",
                "message" => "Utilisateur supprimé"
            ]);
        }
    }
}