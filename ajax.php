<?php


require "./connection.php";

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] == "POST"):
    $action = $_POST["action"];
    $task = $_POST["task"];

    switch ($action):
        case "delete":
            $id = $_POST["id"] ?? "";
            $sql = "DELETE FROM todo WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('i', $id);
            if ($stmt->execute()):
                echo json_encode(["status" => "success", "message" => "deletado"]);
            else:
                echo json_encode(["status" => "error", "message" => "Deu ruim"]);
            endif;
            break;
        case "edit":
            $id = $_POST["id"];
            $sql = "UPDATE todo SET task = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('si', $task, $id);
            if ($stmt->execute()):
                echo json_encode(["status" => "success", "message" => "Editado"]);
            else:
                echo json_encode(["status" => "error", "message" => "Deu ruim"]);
            endif;
            break;

        case 'createTask':
            if (empty($task)):
                echo json_encode(["status" => "error",
                 "message" => "Todos os campos são obrigatórios"
                ]);
                exit;
            endif;

            $sql = "INSERT INTO todo (task) VALUES (?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('s', $task);
            if ($stmt->execute()) {
                echo json_encode(["status" => "success", "message" => "Task Cadastrada com sucesso"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Erro ao cadastrar: " . $stmt->error]);
            }
            $stmt->close();
            break;

        default:
            # code...
            break;
    endswitch;
endif;
