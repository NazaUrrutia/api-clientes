<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

include_once "db.php";
include_once "helpers.php";

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

function getBody() {
    return json_decode(file_get_contents("php://input"), true);
}

try {
    switch ($method) {

        //  GETALL / GET(ID) / SEARCH
        case 'GET':
            if ($id) {
                $stmt = $conn->prepare("SELECT * FROM clientes WHERE id = ?");
                $stmt->execute([$id]);
                $data = $stmt->fetch(PDO::FETCH_ASSOC);
                jsonResponse("success", $data ? "Cliente encontrado" : "Cliente no encontrado", $data);
            } elseif (isset($_GET['search'])) {
                $term = "%" . $_GET['search'] . "%";
                $stmt = $conn->prepare("SELECT * FROM clientes WHERE nombres LIKE ?");
                $stmt->execute([$term]);
                jsonResponse("success", "Resultados de búsqueda", $stmt->fetchAll(PDO::FETCH_ASSOC));
            } else {
                $stmt = $conn->query("SELECT * FROM clientes ORDER BY id DESC");
                jsonResponse("success", "Listado de clientes", $stmt->fetchAll(PDO::FETCH_ASSOC));
            }
            break;

        //  INSERT
        case 'POST':
            $data = getBody();
            $errors = validateCliente($data);
            if ($errors) {
                jsonResponse("error", "Validación fallida", $errors);
                exit;
            }

            // Evitar duplicado de ID manual
            if (!empty($data['id'])) {
                $stmt = $conn->prepare("SELECT id FROM clientes WHERE id = ?");
                $stmt->execute([$data['id']]);
                if ($stmt->fetch()) {
                    jsonResponse("error", "El ID ya existe.");
                    exit;
                }
            }

            $stmt = $conn->prepare("INSERT INTO clientes (nombres, apellidos, fecha_nacimiento, cuit, domicilio, telefono, email)
                                    VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $data['nombres'], $data['apellidos'], $data['fecha_nacimiento'],
                $data['cuit'], $data['domicilio'], $data['telefono'], $data['email']
            ]);
            jsonResponse("success", "Cliente agregado correctamente", ["id" => $conn->lastInsertId()]);
            break;

        //  UPDATE
        case 'PUT':
            if (!$id) { jsonResponse("error", "Debe especificar un ID"); exit; }
            $data = getBody();
            $errors = validateCliente($data, false);
            if ($errors) {
                jsonResponse("error", "Validación fallida", $errors);
                exit;
            }

            $stmt = $conn->prepare("UPDATE clientes 
                                    SET nombres=?, apellidos=?, fecha_nacimiento=?, cuit=?, domicilio=?, telefono=?, email=? 
                                    WHERE id=?");
            $stmt->execute([
                $data['nombres'], $data['apellidos'], $data['fecha_nacimiento'], 
                $data['cuit'], $data['domicilio'], $data['telefono'], $data['email'], $id
            ]);
            jsonResponse("success", "Cliente actualizado correctamente");
            break;

        //  DELETE (opcional)
        case 'DELETE':
            if (!$id) { jsonResponse("error", "Debe especificar un ID"); exit; }
            $stmt = $conn->prepare("DELETE FROM clientes WHERE id = ?");
            $stmt->execute([$id]);
            jsonResponse("success", "Cliente eliminado correctamente");
            break;

        default:
            jsonResponse("error", "Método no permitido");
    }

} catch (Exception $e) {
    logError($e->getMessage());
    jsonResponse("error", "Error interno del servidor", $e->getMessage());
}
?>
