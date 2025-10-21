<?php
function validateCliente($data, $requireAll = true) {
    $errors = [];

    // Campos obligatorios
    $required = ['nombres', 'apellidos', 'cuit', 'telefono', 'email'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            $errors[] = "El campo '$field' es obligatorio.";
        }
    }

    // Formatos específicos
    if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "El email no tiene un formato válido.";
    }

    if (!empty($data['fecha_nacimiento']) && !preg_match("/^\d{4}-\d{2}-\d{2}$/", $data['fecha_nacimiento'])) {
        $errors[] = "La fecha de nacimiento debe tener el formato YYYY-MM-DD.";
    }

    if (!empty($data['cuit']) && !preg_match("/^\d{2}-\d{8}-\d{1}$/", $data['cuit'])) {
        $errors[] = "El CUIT debe tener el formato XX-XXXXXXXX-X.";
    }

    return $errors;
}

function logError($message) {
    $logPath = __DIR__ . "/logs/api_errors.log";
    $date = date("Y-m-d H:i:s");
    file_put_contents($logPath, "[$date] $message\n", FILE_APPEND);
}

function jsonResponse($status, $message, $data = null) {
    echo json_encode([
        "status" => $status,
        "message" => $message,
        "data" => $data
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
?>
